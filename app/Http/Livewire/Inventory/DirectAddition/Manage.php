<?php

namespace App\Http\Livewire\Inventory\DirectAddition;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

// Models
use App\models\inventory\warehouse as Warehouse;
use App\models\product\product as Product;
use App\models\product\productunit as ProductUnit;
use App\models\inventory\productstorebalance as ProductStoreBalance;

// Services
use App\Services\Inventory\UnitConversionService;
use App\Services\Inventory\StoreBalanceService;

class Manage extends Component
{
    /* ====== قابلة للتخصيص في الشاشات المشتقة (مرتجع / تسوية زيادة) ====== */
    protected string $movementType = 'direct_addition';
    protected string $redirectRoute = 'inventory.transaction.directaddition.manage';
    protected string $successMessage = 'تمت الإضافة المباشرة بنجاح.';
    public ?string $pageTitle = null;

    /* ===================== Header ===================== */
    public string $movement_date;
    public ?int $warehouse_id = null;
    public ?int $supplier_id  = null;
    public ?string $manual_ref = null;
    public ?string $notes      = null;

    /* ====== Warehouse search ====== */
    public string $warehouseSearch = '';
    /** @var array<int,array{id:int,label:string}> */
    public array $warehouseOptions = [];
    public int $warehousePage = 1;

    /* ====== Suppliers ====== */
    /** @var array<int,array{id:int,name:string}> */
    public array $suppliers = [];

    /* ===================== Details ===================== */
    /**
     * Each row:
     * product_id, productSearch, unit_id, onhand_small, qty, expiry_date,
     * batch_select('__NEW__'|existing), batch_no, reason
     * @var array<int,array{
     *   product_id:int|null,
     *   productSearch:string,
     *   unit_id:int|null,
     *   onhand:float|int,          // ✅ بالوحدة الصغرى
     *   qty:float|int|null,        // كمية الإدخال (بوحدة الإدخال)
     *   expiry_date:string|null,
     *   batch_select:string|null,  // '__NEW__' | batch_no موجود
     *   batch_no:string|null,      // إدخال يدوي عند اختيار NEW
     *   reason:string|null
     * }>
     */
    public array $rows = [];

    /** @var array<int,array<int,array{id:int,label:string}>> */
    public array $productOptions = [];
    /** @var array<int,array<int,array{id:int,name:string,default:bool}>> */
    public array $unitsOptions   = [];
    /** @var array<int,array<int,array{value:string,label:string,onhand:float,expiry:?string}>> */
    public array $batchOptions   = [];

    // Services
    protected ?UnitConversionService $converter = null;
    protected ?StoreBalanceService   $store     = null;

    // product table / name column detection (optional fallback)
    protected string $productTable;
    protected ?string $productNameCol = null;

    /* ===================== Lifecycle ===================== */

    public function mount(): void
    {
        $this->movement_date = now()->toDateString();

        // Detect product name column (fallbacks)
        $this->productTable = (new Product)->getTable();
        foreach (['name','title','product_name','ar_name','en_name','label'] as $col) {
            if (Schema::hasColumn($this->productTable, $col)) { $this->productNameCol = $col; break; }
        }

        $this->loadSuppliers();

        $this->rows = [];
        $this->productOptions = [];
        $this->unitsOptions   = [];
        $this->batchOptions   = [];
        $this->addRow();

        $this->refreshWarehouseOptions();
        $this->initServices();
    }

    public function boot(): void    { $this->initServices(); }
    public function hydrate(): void { $this->initServices(); }

    protected function initServices(): void
    {
        $this->converter ??= app(UnitConversionService::class);
        $this->store     ??= app()->make(StoreBalanceService::class, [
            'converter' => $this->converter,
        ]);
    }

    public function render()
    {
        return view('livewire.inventory.direct-addition.manage');
    }

    /* ===================== Validation ===================== */

    protected function rules(): array
    {
        $prodTable = $this->productTable ?? (new Product)->getTable();

        return [
            'movement_date'           => ['required','date'],
            'warehouse_id'            => ['required', Rule::exists('warehouses','id')],
            'supplier_id'             => ['nullable','integer'],
            'manual_ref'              => ['nullable','string','max:190'],
            'notes'                   => ['nullable','string','max:500'],

            'rows'                    => ['required','array','min:1'],
            'rows.*.product_id'       => ['required', Rule::exists($prodTable,'id')],
            'rows.*.unit_id'          => ['required', Rule::exists('unit','id')],
            'rows.*.qty'              => ['required','numeric','gt:0'],
            'rows.*.expiry_date'      => ['nullable','date'],
            'rows.*.batch_no'         => ['nullable','string','max:190'],
            'rows.*.reason'           => ['nullable','string','max:250'],
        ];
    }

    protected array $messages = [
        'movement_date.required'     => 'تاريخ الحركة مطلوب.',
        'warehouse_id.required'      => 'اختر المخزن.',
        'rows.*.product_id.required' => 'اختر المنتج.',
        'rows.*.unit_id.required'    => 'اختر الوحدة.',
        'rows.*.qty.required'        => 'الكمية مطلوبة.',
        'rows.*.qty.numeric'         => 'الكمية رقم.',
        'rows.*.qty.gt'              => 'الكمية أكبر من صفر.',
    ];

    /* ===================== Locale helpers ===================== */

    protected function locale(): string { return app()->getLocale() ?: 'ar'; }

    protected function t(mixed $value, ?string $fallback = null): string
    {
        $loc = $this->locale();
        if (is_array($value)) return $value[$loc] ?? ($value['ar'] ?? ($value['en'] ?? ($fallback ?? '')));
        if (is_string($value)) {
            $d = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($d)) {
                return $d[$loc] ?? ($d['ar'] ?? ($d['en'] ?? ($fallback ?? '')));
            }
            return $value;
        }
        return $fallback ?? '';
    }

    protected function makeLabel(?string $code, mixed $name): string
    {
        $parts = [];
        if ($code) $parts[] = $code;
        $nm = trim($this->t($name));
        if ($nm !== '') $parts[] = $nm;
        return implode(' - ', $parts) ?: ($code ?: $nm);
    }

    protected function resolveProductName(object $p): string
    {
        $loc = $this->locale();
        if ($loc === 'ar' && !empty($p->name_ar)) return (string)$p->name_ar;
        if ($loc === 'en' && !empty($p->name_en)) return (string)$p->name_en;
        if (!empty($p->name_ar)) return (string)$p->name_ar;
        if (!empty($p->name_en)) return (string)$p->name_en;
        foreach (['name','title','product_name','label','description'] as $col) {
            if (!empty($p->{$col})) return $this->t($p->{$col});
        }
        return '';
    }

    /* ===================== Warehouses ===================== */

    public function updatedWarehouseSearch(): void { $this->refreshWarehouseOptions(); }

    public function refreshWarehouseOptions(): void
    {
        $q = trim($this->warehouseSearch);

        $query = Warehouse::query()->select('id','name','code');

        if ($q !== '') {
            $query->where(function($w) use ($q){
                $w->where('code','like',"%{$q}%")
                  ->orWhere('name','like',"%{$q}%")
                  ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.ar'))"), 'like', "%{$q}%")
                  ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.en'))"), 'like', "%{$q}%");
            });
        }

        $items = $query->orderBy('id','desc')->limit(30)->get();

        $this->warehouseOptions = $items->map(fn($w) => [
            'id' => (int)$w->id,
            'label' => $this->makeLabel($w->code ?? null, $w->name),
        ])->toArray();
    }

    public function selectWarehouseFromSelect(): void
    {
        foreach ($this->rows as $i => $r) {
            $this->rows[$i]['product_id']    = null;
            $this->rows[$i]['productSearch'] = '';
            $this->rows[$i]['unit_id']       = null;
            $this->rows[$i]['batch_select']  = '__NEW__';
            $this->rows[$i]['batch_no']      = null;
            $this->rows[$i]['expiry_date']   = null;
            $this->rows[$i]['onhand']        = 0;
            $this->productOptions[$i]        = [];
            $this->unitsOptions[$i]          = [];
            $this->batchOptions[$i]          = [];
            $this->searchProductsForRow($i);
        }
    }

    /* ===================== Suppliers ===================== */

    protected function loadSuppliers(): void
    {
        $this->suppliers = [];
        if (!Schema::hasTable('suppliers')) return;

        $rows = DB::table('suppliers')->select('id','name','code')
            ->orderBy('id','desc')->limit(200)->get();

        $this->suppliers = $rows->map(fn($r) => [
            'id'   => (int)$r->id,
            'name' => $this->makeLabel($r->code ?? null, $r->name),
        ])->toArray();
    }

    /* ===================== Rows Mgmt ===================== */

    public function addRow(): void
    {
        $this->rows[] = [
            'product_id'    => null,
            'productSearch' => '',
            'unit_id'       => null,
            'onhand'        => 0.0,   // ✅ بالوحدة الصغرى
            'qty'           => null,  // بوحدة الإدخال
            'expiry_date'   => null,
            'batch_select'  => '__NEW__', // NEW | existing
            'batch_no'      => null,      // إدخال يدوي عند NEW
            'reason'        => null,
        ];
        $this->productOptions[] = [];
        $this->unitsOptions[]   = [];
        $this->batchOptions[]   = [];

        $idx = count($this->rows) - 1;
        if ($this->warehouse_id) $this->searchProductsForRow($idx);
    }

    public function removeRow(int $i): void
    {
        unset($this->rows[$i], $this->productOptions[$i], $this->unitsOptions[$i], $this->batchOptions[$i]);
        $this->rows           = array_values($this->rows);
        $this->productOptions = array_values($this->productOptions);
        $this->unitsOptions   = array_values($this->unitsOptions);
        $this->batchOptions   = array_values($this->batchOptions);
    }

    /* ===================== Triggers ===================== */

    public function updated($name, $value)
    {
        if (preg_match('/^rows\.(\d+)\.productSearch$/', $name, $m)) {
            $this->searchProductsForRow((int)$m[1]);
        }

        if (preg_match('/^rows\.(\d+)\.unit_id$/', $name, $m)) {
            $i = (int)$m[1];
            $this->rows[$i]['batch_select'] = '__NEW__';
            $this->rows[$i]['batch_no']     = null;
            $this->rows[$i]['expiry_date']  = null;
            $this->loadBatchesForRow($i);
            $this->refreshOnhand($i); // ✅ يحسب بالوحدة الصغرى
        }

        if (preg_match('/^rows\.(\d+)\.batch_select$/', $name, $m)) {
            $i = (int)$m[1];
            $this->handleBatchSelectChange($i);
            $this->refreshOnhand($i); // ✅ يحسب بالوحدة الصغرى
        }

        if (preg_match('/^rows\.(\d+)\.batch_no$/', $name, $m)) {
            $i = (int)$m[1];
            $this->refreshOnhand($i); // ✅ يحسب بالوحدة الصغرى
        }
    }

    /* ===================== Products search / select ===================== */

    protected function searchProductsForRow(int $i): void
    {
        $q = trim($this->rows[$i]['productSearch'] ?? '');
        $this->productOptions[$i] = [];

        if (!$this->warehouse_id) return;

        $productIds = [];
        if (Schema::hasTable('warehouse_product')) {
            $productIds = DB::table('warehouse_product')
                ->where('warehouse_id', $this->warehouse_id)
                ->pluck('product_id')->all();
        }

        $qb = Product::query()->select(['id','code','name_ar','name_en']);
        if (!empty($productIds)) $qb->whereIn('id', $productIds);

        if ($q !== '') {
            $qb->where(function($w) use ($q){
                $w->where('code','like',"%{$q}%")
                  ->orWhere('name_ar','like',"%{$q}%")
                  ->orWhere('name_en','like',"%{$q}%");
            });
        }

        $list = $qb->orderBy('code')->limit(30)->get();

        $this->productOptions[$i] = $list->map(function($p){
            $name  = $this->resolveProductName($p);
            $label = $this->makeLabel($p->code ?? null, $name);
            return ['id'=>(int)$p->id, 'label'=> $label !== '' ? $label : (string)($p->code ?? $p->id)];
        })->toArray();
    }

    public function selectProductFromSelect(int $i): void
    {
        $pid = $this->rows[$i]['product_id'] ?? null;
        if (!$pid) return;

        $rec = collect($this->productOptions[$i] ?? [])->firstWhere('id', (int)$pid);
        if (!$rec && ($p = Product::find($pid))) {
            $rec = ['id'=>(int)$p->id, 'label'=>$this->makeLabel($p->code ?? null, $this->resolveProductName($p))];
        }
        if ($rec) $this->rows[$i]['productSearch'] = $rec['label'];

        $this->loadUnitsForProduct($i);

        $this->rows[$i]['batch_select'] = '__NEW__';
        $this->rows[$i]['batch_no']     = null;
        $this->rows[$i]['expiry_date']  = null;

        $this->loadBatchesForRow($i);
        $this->refreshOnhand($i); // ✅ يحسب بالوحدة الصغرى
    }

    protected function loadUnitsForProduct(int $i): void
    {
        $pid = $this->rows[$i]['product_id'] ?? null;
        $this->unitsOptions[$i] = [];
        $this->rows[$i]['unit_id'] = null;
        if (!$pid) return;

        $units = ProductUnit::query()
            ->where('product_id', $pid)
            ->join('unit','unit.id','=','product_units.unit_id')
            ->select([
                'product_units.unit_id as id',
                'unit.name as name',
                'product_units.level',
                'product_units.is_default',
            ])
            ->orderByDesc('product_units.is_default')
            ->orderBy('product_units.level')
            ->get();

        $this->unitsOptions[$i] = $units->map(function($u){
            $unitName = $this->t($u->name);
            $level = match ($u->level) {
                'large'  => 'كبيرة',
                'medium' => 'وسطى',
                default  => 'صغرى',
            };
            return ['id'=>(int)$u->id, 'name'=> "{$unitName} • {$level}", 'default'=>(bool)$u->is_default];
        })->toArray();

        if ($def = collect($this->unitsOptions[$i])->firstWhere('default', true)) {
            $this->rows[$i]['unit_id'] = $def['id'];
        }
    }

    /* ===================== Batches ===================== */

    protected function loadBatchesForRow(int $i): void
    {
        $this->batchOptions[$i] = [];

        $wid = $this->warehouse_id;
        $pid = $this->rows[$i]['product_id'] ?? null;
        $uid = $this->rows[$i]['unit_id'] ?? null;

        if (!$wid || !$pid || !$uid) return;

        // عامل التحويل للوحدة المختارة (للعرض فقط داخل الليبل)
        $factor = (float) DB::table('product_units')
            ->where('product_id', $pid)
            ->where('unit_id',    $uid)
            ->value('conversion_factor');
        if ($factor <= 0) $factor = 1.0;

        // إجمالي كل Batch بالوحدة الصغرى (من التراكم) — هنقسمه داخل الليبل فقط
        $rows = ProductStoreBalance::query()
            ->where('store_id',   $wid)
            ->where('product_id', $pid)
            ->where('status','active')
            ->selectRaw('batch_no, expiry_date, COALESCE(SUM(quantity),0) as qty_base, COALESCE(SUM(reserved_quantity),0) as qty_res')
            ->groupBy('batch_no','expiry_date')
            ->havingRaw('COALESCE(SUM(quantity),0) <> 0 OR COALESCE(SUM(reserved_quantity),0) <> 0')
            ->orderBy('expiry_date')
            ->get();

        $this->batchOptions[$i] = $rows->map(function($r) use ($factor){
            $avail_base = max(((float)$r->qty_base - (float)$r->qty_res), 0); // ✅ بالوحدة الصغرى
            $avail_in_unit = $avail_base / $factor;                           // للعرض فقط
            $bn  = $r->batch_no ?: 'بدون رقم';
            $exp = $r->expiry_date ? (string)$r->expiry_date : '—';
            $label = "{$bn} — ".number_format($avail_in_unit, 4)." (ينتهي: {$exp})";
            return [
                'value'  => (string)$r->batch_no,
                'label'  => $label,
                'onhand' => round($avail_in_unit, 4), // للعرض
                'expiry' => $r->expiry_date ? (string)$r->expiry_date : null,
            ];
        })->toArray();

        if (($this->rows[$i]['batch_select'] ?? '__NEW__') !== '__NEW__'
            && !collect($this->batchOptions[$i])->pluck('value')->contains($this->rows[$i]['batch_select'])) {
            $this->rows[$i]['batch_select'] = '__NEW__';
            $this->rows[$i]['batch_no']     = null;
            $this->rows[$i]['expiry_date']  = null;
        }
    }

    protected function handleBatchSelectChange(int $i): void
    {
        $selected = $this->rows[$i]['batch_select'] ?? '__NEW__';

        if ($selected === '__NEW__') {
            // باتش جديد: اترك الإدخال المفتوح ولا تثبّت expiry
            $this->rows[$i]['batch_no']    = $this->rows[$i]['batch_no'] ?? null;
            $this->rows[$i]['expiry_date'] = $this->rows[$i]['expiry_date'] ?? null;
            $this->loadBatchesForRow($i);
            return;
        }

        $opt = collect($this->batchOptions[$i] ?? [])->firstWhere('value', $selected);
        if ($opt) {
            $this->rows[$i]['batch_no']    = (string)$opt['value'];
            $this->rows[$i]['expiry_date'] = $opt['expiry'] ?? null;
            $this->batchOptions[$i] = [$opt]; // عرض الباتش المختار فقط
        } else {
            $this->rows[$i]['batch_select'] = '__NEW__';
            $this->rows[$i]['batch_no']     = null;
            $this->rows[$i]['expiry_date']  = null;
            $this->loadBatchesForRow($i);
        }
    }

    /* ===================== Onhand (Smallest Unit via Service) ===================== */

    protected function refreshOnhand(int $i): void
    {
        $this->initServices();

        $wid = $this->warehouse_id;
        $pid = $this->rows[$i]['product_id'] ?? null;

        $this->rows[$i]['onhand'] = 0.0; // ✅ بالوحدة الصغرى
        if (!$wid || !$pid) return;

        // لو اختار باتش موجود → فلترة بالباتش، لو NEW → إجمالي كل الباتشات
        $batchSelect = $this->rows[$i]['batch_select'] ?? '__NEW__';
        $batchNo     = $this->rows[$i]['batch_no'] ?? null;
        $batchFilter = ($batchSelect !== '__NEW__' && !empty($batchNo)) ? $batchNo : null;

        // ✅ استخدام الخدمة لحساب الرصيد بالوحدة الصغرى
        $baseBalance = $this->store->getCurrentBalance((int)$pid, (int)$wid, $batchFilter);

        // عرض مباشر (لا نحول لوحدة الإدخال)
        $this->rows[$i]['onhand'] = round((float)$baseBalance, 4);
    }

    /* ===================== Reset & Save ===================== */

    public function resetForm(): void
    {
        $this->movement_date = now()->toDateString();
        $this->warehouse_id  = null;
        $this->supplier_id   = null;
        $this->manual_ref    = null;
        $this->notes         = null;

        $this->warehouseSearch = '';
        $this->refreshWarehouseOptions();

        $this->rows = [];
        $this->productOptions = [];
        $this->unitsOptions   = [];
        $this->batchOptions   = [];
        $this->addRow();
    }

    public function save()
    {
        $this->initServices();

        // تحقق إضافي: عند اختيار NEW يجب إدخال batch_no
        foreach ($this->rows as $i => $r) {
            if (($r['batch_select'] ?? '__NEW__') === '__NEW__' && empty($r['batch_no'])) {
                $this->addError("rows.$i.batch_no", 'رقم الباتش مطلوب عند اختيار باتش جديد.');
            }
        }
        if ($this->getErrorBag()->isNotEmpty()) return;

        $this->validate();

        DB::transaction(function () {
            foreach ($this->rows as $r) {
                $this->store->addStock([
                    'product_id'  => (int)$r['product_id'],
                    'store_id'    => (int)$this->warehouse_id,
                    'unit_id'     => (int)$r['unit_id'],       // هيتم التحويل داخل السيرفس
                    'supplier_id' => $this->supplier_id,
                    'quantity'    => (float)$r['qty'],         // بوحدة الإدخال
                    'unit_cost'   => 0.0,
                    'batch_no'    => $r['batch_no'] ?: null,   // NEW أو موجود
                    'expiry_date' => $r['expiry_date'] ?: null,
                    'notes'       => $r['reason'] ?: $this->notes,
                    'reference_no'  => $this->manual_ref,
                    'movement_at'   => $this->movement_date,
                    'movement_type' => $this->movementType,
                ]);
            }
        });

        session()->flash('success', $this->successMessage);
        return redirect()->route($this->redirectRoute);
    }
}
