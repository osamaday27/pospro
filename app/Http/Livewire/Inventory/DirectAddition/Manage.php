<?php

namespace App\Http\Livewire\Inventory\DirectAddition;

use App\models\inventory\productstorebalance as ProductStoreBalance;
use App\models\inventory\warehouse as Warehouse;
use App\models\product\product as Product;
use App\models\product\productunit as ProductUnit;
// Models
use App\models\unit as Unit;
use App\Services\Inventory\StoreBalanceService;
use App\Services\Inventory\UnitConversionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
// Services
use Illuminate\Validation\Rule;
use Livewire\Component;

class Manage extends Component
{
    /* ===================== Header ===================== */
    public string $movement_date;

    public ?int $warehouse_id = null;

    public ?int $supplier_id = null;

    public ?string $manual_ref = null;

    public ?string $notes = null;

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
     * product_id, productSearch, unit_id, onhand, qty, expiry_date,
     * batch_select('__NEW__'|existing batch value), batch_no, reason
     *
     * @var array<int,array{
     *   product_id:int|null,
     *   productSearch:string,
     *   unit_id:int|null,
     *   onhand:float|int,
     *   qty:float|int|null,
     *   expiry_date:string|null,
     *   batch_select:string|null,
     *   batch_no:string|null,
     *   reason:string|null
     * }>
     */
    public array $rows = [];

    /** @var array<int,array<int,array{id:int,label:string}>> */
    public array $productOptions = [];

    /** @var array<int,array<int,array{id:int,name:string,default:bool}>> */
    public array $unitsOptions = [];

    /** @var array<int,array<int,array{value:string,label:string,onhand:float,expiry:?string}>> */
    public array $batchOptions = [];

    // Services (nullable + safe init for Livewire hydration)
    protected ?UnitConversionService $converter = null;

    protected ?StoreBalanceService $store = null;

    // product table / name column detection (optional fallback)
    protected string $productTable;

    protected ?string $productNameCol = null;

    /* ===================== Lifecycle ===================== */

    public function mount(): void
    {
        $this->movement_date = now()->toDateString();

        // Detect product name column (fallbacks only)
        $this->productTable = (new Product)->getTable();
        foreach (['name', 'title', 'product_name', 'ar_name', 'en_name', 'label'] as $col) {
            if (Schema::hasColumn($this->productTable, $col)) {
                $this->productNameCol = $col;
                break;
            }
        }

        $this->loadSuppliers();

        $this->rows = [];
        $this->productOptions = [];
        $this->unitsOptions = [];
        $this->batchOptions = [];
        $this->addRow();

        $this->refreshWarehouseOptions();

        // initialize services safely
        $this->initServices();
    }

    public function boot(): void
    {
        $this->initServices();
    }

    public function hydrate(): void
    {
        $this->initServices();
    }

    protected function initServices(): void
    {
        $this->converter ??= app(UnitConversionService::class);
        $this->store ??= app()->make(StoreBalanceService::class, [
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
            'movement_date' => ['required', 'date'],
            'warehouse_id' => ['required', Rule::exists('warehouses', 'id')],
            'supplier_id' => ['nullable', 'integer'],
            'manual_ref' => ['nullable', 'string', 'max:190'],
            'notes' => ['nullable', 'string', 'max:500'],

            'rows' => ['required', 'array', 'min:1'],
            'rows.*.product_id' => ['required', Rule::exists($prodTable, 'id')],
            'rows.*.unit_id' => ['required', Rule::exists('unit', 'id')],
            'rows.*.qty' => ['required', 'numeric', 'gt:0'],
            'rows.*.expiry_date' => ['nullable', 'date'],
            'rows.*.batch_no' => ['nullable', 'string', 'max:190'],
            'rows.*.reason' => ['nullable', 'string', 'max:250'],
        ];
    }

    protected array $messages = [
        'movement_date.required' => 'تاريخ الحركة مطلوب.',
        'warehouse_id.required' => 'اختر المخزن.',
        'rows.*.product_id.required' => 'اختر المنتج.',
        'rows.*.unit_id.required' => 'اختر الوحدة.',
        'rows.*.qty.required' => 'الكمية مطلوبة.',
        'rows.*.qty.numeric' => 'الكمية رقم.',
        'rows.*.qty.gt' => 'الكمية أكبر من صفر.',
    ];

    /* ===================== Locale helpers ===================== */

    protected function locale(): string
    {
        return app()->getLocale() ?: 'ar';
    }

    protected function t(mixed $value, ?string $fallback = null): string
    {
        $loc = $this->locale();

        if (is_array($value)) {
            return $value[$loc] ?? ($value['ar'] ?? ($value['en'] ?? ($fallback ?? '')));
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded[$loc] ?? ($decoded['ar'] ?? ($decoded['en'] ?? ($fallback ?? '')));
            }

            return $value;
        }

        return $fallback ?? '';
    }

    protected function makeLabel(?string $code, mixed $name): string
    {
        $parts = [];
        if ($code) {
            $parts[] = $code;
        }
        $nm = trim($this->t($name));
        if ($nm !== '') {
            $parts[] = $nm;
        }

        return implode(' - ', $parts) ?: ($code ?: $nm);
    }

    protected function decodeAnyName(mixed $val): string
    {
        return $this->t($val);
    }

    protected function resolveProductName(object $p): string
    {
        $loc = $this->locale();

        // أسماء مباشرة ar/en
        if ($loc === 'ar' && isset($p->name_ar) && $p->name_ar !== '') {
            return (string) $p->name_ar;
        }
        if ($loc === 'en' && isset($p->name_en) && $p->name_en !== '') {
            return (string) $p->name_en;
        }

        // fallback
        if (isset($p->name_ar) && $p->name_ar !== '') {
            return (string) $p->name_ar;
        }
        if (isset($p->name_en) && $p->name_en !== '') {
            return (string) $p->name_en;
        }

        // أعمدة أخرى محتملة
        foreach (['name', 'title', 'product_name', 'label', 'description'] as $col) {
            if (isset($p->{$col}) && $p->{$col} !== '') {
                return $this->t($p->{$col});
            }
        }

        return '';
    }

    /* ===================== Warehouses ===================== */

    public function updatedWarehouseSearch(): void
    {
        $this->refreshWarehouseOptions();
    }

    public function refreshWarehouseOptions(): void
    {
        $q = trim($this->warehouseSearch);

        $query = Warehouse::query()->select('id', 'name', 'code');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('code', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%")
                  // JSON name search
                    ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.ar'))"), 'like', "%{$q}%")
                    ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.en'))"), 'like', "%{$q}%");
            });
        }

        $items = $query->orderBy('id', 'desc')->limit(30)->get();

        $this->warehouseOptions = $items->map(function ($w) {
            return [
                'id' => (int) $w->id,
                'label' => $this->makeLabel($w->code ?? null, $w->name),
            ];
        })->toArray();
    }

    public function selectWarehouseFromSelect(): void
    {
        // Reset rows on warehouse change
        foreach ($this->rows as $i => $r) {
            $this->rows[$i]['product_id'] = null;
            $this->rows[$i]['productSearch'] = '';
            $this->rows[$i]['unit_id'] = null;
            $this->rows[$i]['batch_select'] = '__NEW__';
            $this->rows[$i]['batch_no'] = null;
            $this->rows[$i]['expiry_date'] = null;
            $this->rows[$i]['onhand'] = 0;
            $this->productOptions[$i] = [];
            $this->unitsOptions[$i] = [];
            $this->batchOptions[$i] = [];
            $this->searchProductsForRow($i);
        }
    }

    /* ===================== Suppliers ===================== */

    protected function loadSuppliers(): void
    {
        $this->suppliers = [];
        if (! Schema::hasTable('suppliers')) {
            return;
        }

        $rows = DB::table('suppliers')->select('id', 'name', 'code')
            ->orderBy('id', 'desc')->limit(200)->get();

        $this->suppliers = $rows->map(fn ($r) => [
            'id' => (int) $r->id,
            'name' => $this->makeLabel($r->code ?? null, $r->name),
        ])->toArray();
    }

    /* ===================== Rows Mgmt ===================== */

    public function addRow(): void
    {
        $this->rows[] = [
            'product_id' => null,
            'productSearch' => '',
            'unit_id' => null,
            'onhand' => 0.0,
            'qty' => null,
            'expiry_date' => null,
            'batch_select' => '__NEW__', // NEW | existing batch value
            'batch_no' => null,      // text for new batch
            'reason' => null,
        ];
        $this->productOptions[] = [];
        $this->unitsOptions[] = [];
        $this->batchOptions[] = [];

        $idx = count($this->rows) - 1;
        if ($this->warehouse_id) {
            $this->searchProductsForRow($idx);
        }
    }

    public function removeRow(int $i): void
    {
        unset($this->rows[$i], $this->productOptions[$i], $this->unitsOptions[$i], $this->batchOptions[$i]);
        $this->rows = array_values($this->rows);
        $this->productOptions = array_values($this->productOptions);
        $this->unitsOptions = array_values($this->unitsOptions);
        $this->batchOptions = array_values($this->batchOptions);
    }

    /* ===================== Triggers ===================== */

    public function updated($name, $value)
    {
        // rows.X.productSearch -> live search
        if (preg_match('/^rows\.(\d+)\.productSearch$/', $name, $m)) {
            $this->searchProductsForRow((int) $m[1]);
        }

        // rows.X.unit_id -> reload batches & onhand and clear batch
        if (preg_match('/^rows\.(\d+)\.unit_id$/', $name, $m)) {
            $i = (int) $m[1];
            $this->rows[$i]['batch_select'] = '__NEW__';
            $this->rows[$i]['batch_no'] = null;
            $this->rows[$i]['expiry_date'] = null;
            $this->loadBatchesForRow($i);
            $this->refreshOnhand($i);
        }

        // rows.X.batch_select -> handle new/existing selection
        if (preg_match('/^rows\.(\d+)\.batch_select$/', $name, $m)) {
            $i = (int) $m[1];
            $this->handleBatchSelectChange($i);
            $this->refreshOnhand($i);
        }

        // لو المستخدم كتب باتش جديد في الـ input
        if (preg_match('/^rows\.(\d+)\.batch_no$/', $name, $m)) {
            $i = (int) $m[1];
            // لا نقفل الصلاحية هنا (باتش جديد)، بس نحدّث الرصيد بدون فلترة على باتش بعينه
            $this->refreshOnhand($i);
        }
    }

    /* ===================== Products search / select ===================== */

    protected function searchProductsForRow(int $i): void
    {
        $q = trim($this->rows[$i]['productSearch'] ?? '');
        $this->productOptions[$i] = [];

        if (! $this->warehouse_id) {
            return;
        }

        // Optional: restrict by pivot warehouse_product
        $productIds = [];
        if (Schema::hasTable('warehouse_product')) {
            $productIds = DB::table('warehouse_product')
                ->where('warehouse_id', $this->warehouse_id)
                ->pluck('product_id')->all();
        }

        $qb = Product::query();

        // Make sure we have both AR/EN names
        $qb->select(['id', 'code', 'name_ar', 'name_en']);

        if (! empty($productIds)) {
            $qb->whereIn('id', $productIds);
        }

        if ($q !== '') {
            $qb->where(function ($w) use ($q) {
                $w->where('code', 'like', "%{$q}%")
                    ->orWhere('name_ar', 'like', "%{$q}%")
                    ->orWhere('name_en', 'like', "%{$q}%");
            });
        }

        $list = $qb->orderBy('code')->limit(30)->get();

        $this->productOptions[$i] = $list->map(function ($p) {
            $name = $this->resolveProductName($p);
            $label = $this->makeLabel($p->code ?? null, $name);

            return ['id' => (int) $p->id, 'label' => $label !== '' ? $label : (string) ($p->code ?? $p->id)];
        })->toArray();
    }

    public function selectProductFromSelect(int $i): void
    {
        $pid = $this->rows[$i]['product_id'] ?? null;
        if (! $pid) {
            return;
        }

        // Fix search label
        $rec = collect($this->productOptions[$i] ?? [])->firstWhere('id', (int) $pid);
        if (! $rec) {
            if ($p = Product::find($pid)) {
                $rec = [
                    'id' => (int) $p->id,
                    'label' => $this->makeLabel($p->code ?? null, $this->resolveProductName($p)),
                ];
            }
        }
        if ($rec) {
            $this->rows[$i]['productSearch'] = $rec['label'];
        }

        // Units + batches + onhand
        $this->loadUnitsForProduct($i);

        // صفّر الباتش لاختيارات جديدة
        $this->rows[$i]['batch_select'] = '__NEW__';
        $this->rows[$i]['batch_no'] = null;
        $this->rows[$i]['expiry_date'] = null;

        $this->loadBatchesForRow($i);
        $this->refreshOnhand($i);
    }

    protected function loadUnitsForProduct(int $i): void
    {
        $pid = $this->rows[$i]['product_id'] ?? null;
        $this->unitsOptions[$i] = [];
        $this->rows[$i]['unit_id'] = null;

        if (! $pid) {
            return;
        }

        $units = ProductUnit::query()
            ->where('product_id', $pid)
            ->join('unit', 'unit.id', '=', 'product_units.unit_id')
            ->select([
                'product_units.unit_id as id',
                'unit.name as name',
                'product_units.level',
                'product_units.is_default',
            ])
            ->orderByDesc('product_units.is_default')
            ->orderBy('product_units.level')
            ->get();

        $this->unitsOptions[$i] = $units->map(function ($u) {
            $unitName = $this->t($u->name);
            $level = match ($u->level) {
                'large' => 'كبيرة',
                'medium' => 'وسطى',
                default => 'صغرى',
            };

            return ['id' => (int) $u->id, 'name' => "{$unitName} • {$level}", 'default' => (bool) $u->is_default];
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

        if (! $wid || ! $pid || ! $uid) {
            return;
        }

        // Unit conversion factor to selected unit
        $factor = (float) DB::table('product_units')
            ->where('product_id', $pid)
            ->where('unit_id', $uid)
            ->value('conversion_factor');
        if ($factor <= 0) {
            $factor = 1.0;
        }

        // Aggregate available per batch (base unit), then convert
        $rows = ProductStoreBalance::query()
            ->where('store_id', $wid)
            ->where('product_id', $pid)
            ->where('status', 'active')
            ->selectRaw('batch_no, expiry_date, COALESCE(SUM(quantity),0) as qty_base, COALESCE(SUM(reserved_quantity),0) as qty_res')
            ->groupBy('batch_no', 'expiry_date')
            ->havingRaw('COALESCE(SUM(quantity),0) <> 0 OR COALESCE(SUM(reserved_quantity),0) <> 0')
            ->orderBy('expiry_date')
            ->get();

        $this->batchOptions[$i] = $rows->map(function ($r) use ($factor) {
            $avail = max(((float) $r->qty_base - (float) $r->qty_res), 0) / $factor;
            $bn = $r->batch_no ?: 'بدون رقم';
            $exp = $r->expiry_date ? (string) $r->expiry_date : '—';
            $label = "{$bn} — ".number_format($avail, 4)." (ينتهي: {$exp})";

            return [
                'value' => (string) $r->batch_no,
                'label' => $label,
                'onhand' => round($avail, 4),
                'expiry' => $r->expiry_date ? (string) $r->expiry_date : null,
            ];
        })->toArray();

        // لو الاختيار الحالي باتش موجود ولم يعد ضمن الخيارات -> رجّع للجديد
        if (
            ($this->rows[$i]['batch_select'] ?? '__NEW__') !== '__NEW__' &&
            ! collect($this->batchOptions[$i])->pluck('value')->contains($this->rows[$i]['batch_select'])
        ) {
            $this->rows[$i]['batch_select'] = '__NEW__';
            $this->rows[$i]['batch_no'] = null;
            $this->rows[$i]['expiry_date'] = null;
        }
    }

    protected function handleBatchSelectChange(int $i): void
    {
        $selected = $this->rows[$i]['batch_select'] ?? '__NEW__';

        if ($selected === '__NEW__') {
            // باتش جديد: افتح الإدخال يدويًا ولا تقفل الصلاحية
            $this->rows[$i]['batch_no'] = $this->rows[$i]['batch_no'] ?? null;
            $this->rows[$i]['expiry_date'] = $this->rows[$i]['expiry_date'] ?? null;
            // أعرض كل الباتشات المتاحة
            $this->loadBatchesForRow($i);

            return;
        }

        // باتش موجود: ثبّت batch_no و expiry وأعرض خيار واحد فقط
        $opt = collect($this->batchOptions[$i] ?? [])->firstWhere('value', $selected);
        if ($opt) {
            $this->rows[$i]['batch_no'] = (string) $opt['value'];
            $this->rows[$i]['expiry_date'] = $opt['expiry'] ?? null;
            $this->batchOptions[$i] = [$opt]; // عرض الباتش المختار فقط
        } else {
            // fallback: ارجع لوضع "باتش جديد"
            $this->rows[$i]['batch_select'] = '__NEW__';
            $this->rows[$i]['batch_no'] = null;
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
        if (! $wid || ! $pid || ! $uid) {
            return;
        }

        // factor
        $factor = (float) DB::table('product_units')
            ->where('product_id', $pid)
            ->where('unit_id', $uid)
            ->value('conversion_factor');
        if ($factor <= 0) {
            $factor = 1.0;
        }

        $q = ProductStoreBalance::query()
            ->where('store_id', $wid)
            ->where('product_id', $pid)
            ->where('status', 'active');

        // فلترة الرصيد على الباتش فقط إذا كان الاختيار باتش موجود
        $batchSelect = $this->rows[$i]['batch_select'] ?? '__NEW__';
        $batchNo = $this->rows[$i]['batch_no'] ?? null;

        if ($batchSelect !== '__NEW__' && $batchNo !== null && $batchNo !== '') {
            $q->where('batch_no', $batchNo);
        }

        $agg = $q->selectRaw('COALESCE(SUM(quantity),0) as qty_base, COALESCE(SUM(reserved_quantity),0) as qty_res')->first();

        $qtyBase = (float) ($agg->qty_base ?? 0);
        $qtyReserved = (float) ($agg->qty_res ?? 0);
        $qtyAvailBase = max($qtyBase - $qtyReserved, 0);

        $this->rows[$i]['onhand'] = round($qtyAvailBase / $factor, 4);
    }

    /* ===================== Reset & Save ===================== */

    public function resetForm(): void
    {
        $this->movement_date = now()->toDateString();
        $this->warehouse_id = null;
        $this->supplier_id = null;
        $this->manual_ref = null;
        $this->notes = null;

        $this->warehouseSearch = '';
        $this->refreshWarehouseOptions();

        $this->rows = [];
        $this->productOptions = [];
        $this->unitsOptions = [];
        $this->batchOptions = [];
        $this->addRow();
    }

    public function save()
    {
        // ensure services initialized on any event call
        $this->initServices();

        // تحقق إضافي: لو اختار "باتش جديد" وتارك batch_no فاضي
        foreach ($this->rows as $i => $r) {
            if (($r['batch_select'] ?? '__NEW__') === '__NEW__' && empty($r['batch_no'])) {
                $this->addError("rows.$i.batch_no", __('pos.direct_add.err_new_batch_required') ?? 'رقم الباتش مطلوب عند اختيار باتش جديد.');
            }
        }
        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        $this->validate();

        DB::transaction(function () {
            foreach ($this->rows as $r) {
                $this->store->addStock([
                    'product_id' => (int) $r['product_id'],
                    'store_id' => (int) $this->warehouse_id,
                    'unit_id' => (int) $r['unit_id'],
                    'supplier_id' => $this->supplier_id,
                    'quantity' => (float) $r['qty'],
                    'unit_cost' => 0.0,
                    'batch_no' => $r['batch_no'] ?: null,     // existing or new
                    'expiry_date' => $r['expiry_date'] ?: null,  // locked when existing batch
                    'notes' => $r['reason'] ?: $this->notes,
                    'ref' => $this->manual_ref,
                    'movement_at' => $this->movement_date,
                ]);
            }
        });

        session()->flash('success', 'تمت الإضافة المباشرة بنجاح.');

        return redirect()->route('inventory.transaction.directaddition.manage');
    }
}
