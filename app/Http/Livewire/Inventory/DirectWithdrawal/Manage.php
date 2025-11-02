<?php

namespace App\Http\Livewire\Inventory\DirectWithdrawal;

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
    /* ===================== Header ===================== */
    public string $movement_date;
    public ?int $warehouse_id = null;
    public ?int $supplier_id  = null;           // اختياري لو عندك مورد مرتجع له
    public ?string $manual_ref = null;
    public ?string $notes      = null;

    /* ====== Warehouse search ====== */
    public string $warehouseSearch = '';
    /** @var array<int,array{id:int,label:string}> */
    public array $warehouseOptions = [];
    public int $warehousePage = 1;

    /* ====== Suppliers (اختياري) ====== */
    /** @var array<int,array{id:int,name:string}> */
    public array $suppliers = [];

    /* ===================== Details ===================== */
    /**
     * Each row:
     * product_id, productSearch, unit_id, onhand, qty, expiry_date, batch_no, reason
     * @var array<int,array{
     *   product_id:int|null,
     *   productSearch:string,
     *   unit_id:int|null,
     *   onhand:float|int,
     *   qty:float|int|null,
     *   expiry_date:string|null,
     *   batch_no:string|null,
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

    // Services (safe for Livewire hydration)
    protected ?UnitConversionService $converter = null;
    protected ?StoreBalanceService   $store     = null;

    protected string  $productTable;
    protected ?string $productNameCol = null;

    /* ===================== Lifecycle ===================== */

    public function mount(): void
    {
        $this->movement_date = now()->toDateString();

        // Detect product name columns
        $this->productTable = (new Product)->getTable();
        foreach (['name','title','product_name','ar_name','name_ar','en_name','name_en','label'] as $col) {
            if (Schema::hasColumn($this->productTable, $col)) {
                $this->productNameCol = $col;
                break;
            }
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

    public function boot(): void { $this->initServices(); }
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
        return view('livewire.inventory.direct-withdrawal.manage');
    }

    /* ===================== Validation ===================== */

    protected function rules(): array
    {
        $prodTable = $this->productTable ?? (new Product)->getTable();

        return [
            'movement_date'         => ['required','date'],
            'warehouse_id'          => ['required', Rule::exists('warehouses','id')],
            'supplier_id'           => ['nullable','integer'],
            'manual_ref'            => ['nullable','string','max:190'],
            'notes'                 => ['nullable','string','max:500'],

            'rows'                  => ['required','array','min:1'],
            'rows.*.product_id'     => ['required', Rule::exists($prodTable,'id')],
            'rows.*.unit_id'        => ['required', Rule::exists('unit','id')],
            'rows.*.qty'            => ['required','numeric','gt:0'],
            'rows.*.batch_no'       => ['required','string','max:190'], // في الصرف لازم باتش موجود
            'rows.*.reason'         => ['nullable','string','max:250'],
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
        'rows.*.batch_no.required'   => 'اختر رقم الباتش.',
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
        if ($loc === 'ar' && isset($p->name_ar) && $p->name_ar !== '') return (string)$p->name_ar;
        if ($loc === 'en' && isset($p->name_en) && $p->name_en !== '') return (string)$p->name_en;
        if (isset($p->name_ar) && $p->name_ar !== '') return (string)$p->name_ar;
        if (isset($p->name_en) && $p->name_en !== '') return (string)$p->name_en;
        foreach (['name','title','product_name','label','description'] as $col) {
            if (isset($p->{$col}) && $p->{$col} !== '') return $this->t($p->{$col});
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
            'onhand'        => 0.0,
            'qty'           => null,
            'expiry_date'   => null,
            'batch_no'      => null,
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
            $this->rows[$i]['batch_no']    = null;
            $this->rows[$i]['expiry_date'] = null;
            $this->loadBatchesForRow($i);
            $this->refreshOnhand($i);
        }

        if (preg_match('/^rows\.(\d+)\.batch_no$/', $name, $m)) {
            $i = (int)$m[1];
            $this->handleBatchSelection($i);
            $this->refreshOnhand($i);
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
            $qb->where(function ($w) use ($q) {
                $w->where('code','like',"%{$q}%")
                  ->orWhere('name_ar','like',"%{$q}%")
                  ->orWhere('name_en','like',"%{$q}%");
            });
        }

        $list = $qb->orderBy('code')->limit(30)->get();

        $this->productOptions[$i] = $list->map(function($p){
            $label = $this->makeLabel($p->code ?? null, $this->resolveProductName($p));
            return ['id'=>(int)$p->id, 'label'=> $label !== '' ? $label : (string)($p->code ?? $p->id)];
        })->toArray();
    }

    public function selectProductFromSelect(int $i): void
    {
        $pid = $this->rows[$i]['product_id'] ?? null;
        if (!$pid) return;

        $rec = collect($this->productOptions[$i] ?? [])->firstWhere('id', (int)$pid);
        if (!$rec) {
            if ($p = Product::find($pid)) {
                $rec = [
                    'id'    => (int)$p->id,
                    'label' => $this->makeLabel($p->code ?? null, $this->resolveProductName($p)),
                ];
            }
        }
        if ($rec) $this->rows[$i]['productSearch'] = $rec['label'];

        $this->loadUnitsForProduct($i);
        $this->loadBatchesForRow($i);
        $this->refreshOnhand($i);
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

        // factor to selected unit
        $factor = (float) DB::table('product_units')
            ->where('product_id', $pid)
            ->where('unit_id',    $uid)
            ->value('conversion_factor');
        if ($factor <= 0) $factor = 1.0;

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
            $avail = max(((float)$r->qty_base - (float)$r->qty_res), 0) / $factor;
            $bn  = $r->batch_no ?: 'بدون رقم';
            $exp = $r->expiry_date ? (string)$r->expiry_date : '—';
            $label = "{$bn} — " . number_format($avail, 4) . " (ينتهي: {$exp})";
            return [
                'value'  => (string)$r->batch_no,
                'label'  => $label,
                'onhand' => round($avail, 4),
                'expiry' => $r->expiry_date ? (string)$r->expiry_date : null,
            ];
        })->toArray();

        // reset invalid choice
        if ($this->rows[$i]['batch_no'] && !collect($this->batchOptions[$i])->pluck('value')->contains($this->rows[$i]['batch_no'])) {
            $this->rows[$i]['batch_no']    = null;
            $this->rows[$i]['expiry_date'] = null;
        }
    }

    protected function handleBatchSelection(int $i): void
    {
        $selected = $this->rows[$i]['batch_no'] ?? null;

        if (!$selected) {
            $this->loadBatchesForRow($i);
            $this->rows[$i]['expiry_date'] = null;
            return;
        }

        $opt = collect($this->batchOptions[$i] ?? [])->firstWhere('value', $selected);
        if ($opt) {
            $this->rows[$i]['expiry_date'] = $opt['expiry'] ?? null;
            $this->batchOptions[$i] = [ $opt ]; // show only selected batch
        } else {
            // في الصرف: لا نقبل باتش جديد
            $this->rows[$i]['batch_no']    = null;
            $this->rows[$i]['expiry_date'] = null;
            $this->loadBatchesForRow($i);
        }
    }

    /* ===================== Onhand ===================== */

    protected function refreshOnhand(int $i): void
    {
        $wid = $this->warehouse_id;
        $pid = $this->rows[$i]['product_id'] ?? null;
        $uid = $this->rows[$i]['unit_id'] ?? null;

        $this->rows[$i]['onhand'] = 0.0;
        if (!$wid || !$pid || !$uid) return;

        $factor = (float) DB::table('product_units')
            ->where('product_id', $pid)
            ->where('unit_id',    $uid)
            ->value('conversion_factor');
        if ($factor <= 0) $factor = 1.0;

        $q = ProductStoreBalance::query()
            ->where('store_id',   $wid)
            ->where('product_id', $pid)
            ->where('status','active');

        $batch = $this->rows[$i]['batch_no'] ?? null;
        if ($batch !== null && $batch !== '') $q->where('batch_no', $batch);

        $agg = $q->selectRaw('COALESCE(SUM(quantity),0) as qty_base, COALESCE(SUM(reserved_quantity),0) as qty_res')->first();

        $qtyBase      = (float)($agg->qty_base ?? 0);
        $qtyReserved  = (float)($agg->qty_res ?? 0);
        $qtyAvailBase = max($qtyBase - $qtyReserved, 0);

        $this->rows[$i]['onhand'] = round($qtyAvailBase / $factor, 4);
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
        $this->validate();

        // تحقق: ما تصرفش أكتر من الرصيد
        foreach ($this->rows as $i => $r) {
            $qty = (float)$r['qty'];
            $onh = (float)($r['onhand'] ?? 0);
            if ($qty > $onh) {
                $this->addError("rows.$i.qty", __('pos.direct_withdraw.err_exceeds_onhand'));
            }
        }
        if ($this->getErrorBag()->isNotEmpty()) return;

        DB::transaction(function () {
            foreach ($this->rows as $r) {
                // يفضل يكون عندك withdrawStock()، لو غير متوفرة استخدم addStock بكمية سالبة
                if (method_exists($this->store, 'withdrawStock')) {
                    $this->store->withdrawStock([
                        'product_id'  => (int)$r['product_id'],
                        'store_id'    => (int)$this->warehouse_id,
                        'unit_id'     => (int)$r['unit_id'],
                        'supplier_id' => $this->supplier_id,
                        'quantity'    => (float)$r['qty'],
                        'batch_no'    => $r['batch_no'],
                        'expiry_date' => $r['expiry_date'],
                        'notes'       => $r['reason'] ?: $this->notes,
                        'ref'         => $this->manual_ref,
                        'movement_at' => $this->movement_date,
                        'movement_type' => 'withdrawal',
                    ]);
                } else {
                    // بديل آمن: خصم بكمية سالبة
                    $this->store->addStock([
                        'product_id'  => (int)$r['product_id'],
                        'store_id'    => (int)$this->warehouse_id,
                        'unit_id'     => (int)$r['unit_id'],
                        'supplier_id' => $this->supplier_id,
                        'quantity'    => -1 * (float)$r['qty'],
                        'unit_cost'   => 0.0,
                        'batch_no'    => $r['batch_no'],
                        'expiry_date' => $r['expiry_date'],
                        'notes'       => $r['reason'] ?: $this->notes,
                        'ref'         => $this->manual_ref,
                        'movement_at' => $this->movement_date,
                        'movement_type' => 'withdrawal',
                    ]);
                }
            }
        });

        session()->flash('success', __('pos.direct_withdraw.saved'));
        return redirect()->route('inventory.transaction.withdrawal.manage');
    }
}
