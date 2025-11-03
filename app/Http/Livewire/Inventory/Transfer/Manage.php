<?php

namespace App\Http\Livewire\Inventory\Transfer;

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
    public ?int $from_warehouse_id = null;
    public ?int $to_warehouse_id   = null;
    public ?string $manual_ref      = null;

    /* ====== Warehouse search & options ====== */
    public string $fromSearch = '';
    public string $toSearch   = '';
    /** @var array<int,array{id:int,label:string}> */
    public array $fromOptions = [];
    /** @var array<int,array{id:int,label:string}> */
    public array $toOptions   = [];

    /* ===================== Details ===================== */
    /**
     * @var array<int,array{
     *   product_id:int|null,
     *   productSearch:string,
     *   unit_id:int|null,
     *   onhand:float,           // رصيد بالوحدة الصغرى دائمًا
     *   small_unit:?string,
     *   qty:float|int|null,     // الكمية بوحدة الإدخال
     *   qty_select:int|string|null, // من الدروب داون أو "__custom"
     *   qty_custom:float|int|null,  // إن تم اختيار "__custom"
     *   batch_select:string|null,   // ✅ اختياري
     *   expiry_date:?string,
     *   reason:?string
     * }>
     */
    public array $rows = [];

    /** @var array<int,array<int,array{id:int,label:string}>> */
    public array $productOptions = [];
    /** @var array<int,array<int,array{id:int,name:string,default:bool}>> */
    public array $unitsOptions   = [];
    /** @var array<int,array<int,array{value:string,label:string,onhand:float,expiry:?string}>> */
    public array $batchOptions   = [];
    /** @var array<int,array<int,int>> */
    public array $qtyOptions     = [];

    // Services
    protected ?UnitConversionService $converter = null;
    protected ?StoreBalanceService   $store     = null;

    /* ===================== Lifecycle ===================== */
    public function mount(): void
    {
        $this->movement_date = now()->toDateString();

        // تهيئة صف واحد افتراضي
        $this->rows = [];
        $this->productOptions = [];
        $this->unitsOptions   = [];
        $this->batchOptions   = [];
        $this->qtyOptions     = [];
        $this->addRow();

        // تحميل المخازن مباشرة
        $this->refreshFromWarehouseOptions();
        $this->refreshToWarehouseOptions();

        $this->converter = app(UnitConversionService::class);
        $this->store     = app(StoreBalanceService::class);
    }

    public function hydrate(): void
    {
        $this->converter ??= app(UnitConversionService::class);
        $this->store     ??= app(StoreBalanceService::class);

        // ضمان استمرار ظهور المخازن بعد كل تحديث
        if (empty($this->fromOptions)) $this->refreshFromWarehouseOptions();
        if (empty($this->toOptions))   $this->refreshToWarehouseOptions();
    }

    public function render()
    {
        return view('livewire.inventory.transfer.manage');
    }

    /* ===================== Validation ===================== */
    protected function rules(): array
    {
        return [
            'movement_date'       => ['required','date'],
            'from_warehouse_id'   => ['required', Rule::exists('warehouses','id')],
            'to_warehouse_id'     => ['required', Rule::exists('warehouses','id'), 'different:from_warehouse_id'],
            'manual_ref'          => ['nullable','string','max:190'],

            'rows'                => ['required','array','min:1'],
            'rows.*.product_id'   => ['required', Rule::exists((new Product)->getTable(),'id')],
            'rows.*.unit_id'      => ['required', Rule::exists('unit','id')],
            'rows.*.qty'          => ['required','numeric','gt:0'],
            // ✅ الباتش أصبح اختياري
            'rows.*.batch_select' => ['nullable','string','max:190'],
        ];
    }

    protected array $messages = [
        'from_warehouse_id.required' => 'اختر المخزن المحوَّل منه.',
        'to_warehouse_id.required'   => 'اختر المخزن المحوَّل إليه.',
        'to_warehouse_id.different'  => 'لا يمكن التحويل لنفس المخزن.',
        'rows.*.qty.required'        => 'اختر الكمية.',
    ];

    /* ===================== Reactivity (auto hooks) ===================== */
    public function updatedFromWarehouseId($value): void
    {
        // عند تغيير مخزن المصدر: صفّر كل الصفوف وأعد تحميل الخيارات
        foreach ($this->rows as $i => $_) {
            $this->rows[$i] = [
                'product_id'    => null,
                'productSearch' => '',
                'unit_id'       => null,
                'onhand'        => 0.0,
                'small_unit'    => null,
                'qty'           => null,
                'qty_select'    => null,
                'qty_custom'    => null,
                'batch_select'  => null,
                'expiry_date'   => null,
                'reason'        => null,
            ];
            $this->productOptions[$i] = [];
            $this->unitsOptions[$i]   = [];
            $this->batchOptions[$i]   = [];
            $this->qtyOptions[$i]     = [];
            $this->searchProductsForRow($i);
        }
    }

    public function updatedFromSearch(): void { $this->refreshFromWarehouseOptions(); }
    public function updatedToSearch(): void   { $this->refreshToWarehouseOptions(); }

    /* ===================== Warehouses ===================== */
    protected function refreshFromWarehouseOptions(): void
    {
        $q = trim($this->fromSearch);
        $items = Warehouse::query()->select('id','name','code')
            ->when($q !== '', fn($qq) => $qq->where(function($w) use ($q){
                $w->where('code','like',"%{$q}%")
                  ->orWhere('name','like',"%{$q}%")
                  ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.ar'))"), 'like', "%{$q}%")
                  ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.en'))"), 'like', "%{$q}%");
            }))
            ->orderBy('id','desc')
            ->limit(50)
            ->get();

        $this->fromOptions = $items->map(
            fn($w)=>['id'=>$w->id,'label'=>$this->makeLabel($w->code??null,$w->name)]
        )->toArray();
    }

    protected function refreshToWarehouseOptions(): void
    {
        $q = trim($this->toSearch);
        $items = Warehouse::query()->select('id','name','code')
            ->when($q !== '', fn($qq) => $qq->where(function($w) use ($q){
                $w->where('code','like',"%{$q}%")
                  ->orWhere('name','like',"%{$q}%")
                  ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.ar'))"), 'like', "%{$q}%")
                  ->orWhere(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name,'$.en'))"), 'like', "%{$q}%");
            }))
            ->orderBy('id','desc')
            ->limit(50)
            ->get();

        $this->toOptions = $items->map(
            fn($w)=>['id'=>$w->id,'label'=>$this->makeLabel($w->code??null,$w->name)]
        )->toArray();
    }

    /* ===================== Locale helpers ===================== */
    protected function t(mixed $value, ?string $fallback = null): string
    {
        $loc = app()->getLocale() ?: 'ar';
        if (is_array($value)) {
            return $value[$loc] ?? ($value['ar'] ?? ($value['en'] ?? ($fallback ?? '')));
        }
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
        $loc = app()->getLocale() ?: 'ar';
        if ($loc === 'ar' && !empty($p->name_ar)) return (string)$p->name_ar;
        if ($loc === 'en' && !empty($p->name_en)) return (string)$p->name_en;
        if (!empty($p->name_ar)) return (string)$p->name_ar;
        if (!empty($p->name_en)) return (string)$p->name_en;
        foreach (['name','title','product_name','label','description'] as $col) {
            if (!empty($p->{$col})) return $this->t($p->{$col});
        }
        return '';
    }

    /* ===================== Rows Mgmt ===================== */
    public function addRow(): void
    {
        $this->rows[] = [
            'product_id'    => null,
            'productSearch' => '',
            'unit_id'       => null,
            'onhand'        => 0.0,
            'small_unit'    => null,
            'qty'           => null,
            'qty_select'    => null,
            'qty_custom'    => null,
            'batch_select'  => null,   // ✅ اختياري
            'expiry_date'   => null,
            'reason'        => null,
        ];
        $this->productOptions[] = [];
        $this->unitsOptions[]   = [];
        $this->batchOptions[]   = [];
        $this->qtyOptions[]     = [];

        $idx = count($this->rows) - 1;
        if ($this->from_warehouse_id) $this->searchProductsForRow($idx);
    }

    public function removeRow(int $i): void
    {
        unset($this->rows[$i], $this->productOptions[$i], $this->unitsOptions[$i], $this->batchOptions[$i], $this->qtyOptions[$i]);
        $this->rows = array_values($this->rows);
        $this->productOptions = array_values($this->productOptions);
        $this->unitsOptions   = array_values($this->unitsOptions);
        $this->batchOptions   = array_values($this->batchOptions);
        $this->qtyOptions     = array_values($this->qtyOptions);
    }

    /* ===================== Triggers ===================== */
    public function updated($name, $value)
    {
        // بحث المنتج
        if (preg_match('/^rows\.(\d+)\.productSearch$/', $name, $m)) {
            $this->searchProductsForRow((int)$m[1]);
        }

        // تغيير الوحدة => صفّر الكمية والباتش واحسب الرصيد وابنِ قائمة الكميات
        if (preg_match('/^rows\.(\d+)\.unit_id$/', $name, $m)) {
            $i = (int)$m[1];
            $this->rows[$i]['batch_select'] = null;
            $this->rows[$i]['expiry_date']  = null;
            $this->rows[$i]['qty_select']   = null;
            $this->rows[$i]['qty_custom']   = null;
            $this->rows[$i]['qty']          = null;
            $this->loadBatchesForRow($i);
            $this->refreshOnhand($i);
        }

        // اختيار الباتش (اختياري) => إعادة حساب الرصيد وبناء الكميات
        if (preg_match('/^rows\.(\d+)\.batch_select$/', $name, $m)) {
            $i = (int)$m[1];
            $this->handleBatchSelect($i);
            $this->refreshOnhand($i);
        }

        // اختيار الكمية من الدروب داون
        if (preg_match('/^rows\.(\d+)\.qty_select$/', $name, $m)) {
            $i = (int)$m[1];
            if (($this->rows[$i]['qty_select'] ?? null) === '__custom') {
                $this->rows[$i]['qty'] = $this->rows[$i]['qty_custom'] ?? null;
            } else {
                $this->rows[$i]['qty']        = ($value === null || $value === '') ? null : (float)$value;
                $this->rows[$i]['qty_custom'] = null;
            }
        }

        // كتابة كمية مخصصة
        if (preg_match('/^rows\.(\d+)\.qty_custom$/', $name, $m)) {
            $i = (int)$m[1];
            if (($this->rows[$i]['qty_select'] ?? null) === '__custom') {
                $this->rows[$i]['qty'] = ($value === null || $value === '') ? null : (float)$value;
            }
        }
    }

    /* ===================== Products ===================== */
    protected function searchProductsForRow(int $i): void
    {
        $q = trim($this->rows[$i]['productSearch'] ?? '');
        $this->productOptions[$i] = [];
        if (!$this->from_warehouse_id) return;

        $productIds = [];
        if (Schema::hasTable('warehouse_product')) {
            $productIds = DB::table('warehouse_product')
                ->where('warehouse_id', $this->from_warehouse_id)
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

        $list = $qb->orderBy('code')->limit(50)->get();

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
            $rec = ['id'=>(int)$p->id, 'label'=>$this->makeLabel($p->code??null, $this->resolveProductName($p))];
        }
        if ($rec) $this->rows[$i]['productSearch'] = $rec['label'];

        $this->loadUnitsForProduct($i);

        // تصفير وإعادة تحميل
        $this->rows[$i]['batch_select'] = null;
        $this->rows[$i]['expiry_date']  = null;
        $this->rows[$i]['qty_select']   = null;
        $this->rows[$i]['qty_custom']   = null;
        $this->rows[$i]['qty']          = null;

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

    /* ===================== Helpers (factors & small unit) ===================== */
    protected function factorForUnit(int $productId, int $unitId): float
    {
        $f = (float) DB::table('product_units')
            ->where('product_id', $productId)
            ->where('unit_id',    $unitId)
            ->value('conversion_factor');
        return $f > 0 ? $f : 1.0;
    }

    protected function smallUnitInfo(int $productId): array
    {
        $row = DB::table('product_units')
            ->join('unit','unit.id','=','product_units.unit_id')
            ->where('product_units.product_id', $productId)
            ->orderByRaw("CASE WHEN level='small' THEN 0 WHEN level='medium' THEN 1 ELSE 2 END")
            ->select('product_units.unit_id as id','unit.name as name')
            ->first();

        return [
            'id'   => (int) ($row->id   ?? 0),
            'name' => $this->t($row->name ?? ''),
        ];
    }

    protected function buildQtyOptions(int $i, float $qtyAvailBase, ?int $unitId, int $productId): void
    {
        if (!$unitId) { $this->qtyOptions[$i] = []; return; }

        $factor   = $this->factorForUnit($productId, $unitId); // كم "صغرى" في وحدة الإدخال
        $maxUnits = (int) floor($qtyAvailBase / $factor);
        $maxUnits = max(min($maxUnits, 50), 0);

        $this->qtyOptions[$i] = $maxUnits > 0 ? range(1, $maxUnits) : [];

        if (!in_array((int)($this->rows[$i]['qty_select'] ?? 0), $this->qtyOptions[$i], true)
            && (($this->rows[$i]['qty_select'] ?? null) !== '__custom')) {
            $this->rows[$i]['qty_select'] = null;
            $this->rows[$i]['qty']        = null;
            $this->rows[$i]['qty_custom'] = null;
        }
    }

    /* ===================== Batches & Onhand ===================== */
    protected function loadBatchesForRow(int $i): void
    {
        $this->batchOptions[$i] = [];

        $wid = $this->from_warehouse_id;
        $pid = $this->rows[$i]['product_id'] ?? null;
        $uid = $this->rows[$i]['unit_id'] ?? null;
        if (!$wid || !$pid || !$uid) return;

        $factor = $this->factorForUnit((int)$pid, (int)$uid);

        $rows = ProductStoreBalance::query()
            ->where('store_id', $wid)
            ->where('product_id', $pid)
            ->where('status', 'active')
            ->selectRaw('batch_no, expiry_date, COALESCE(SUM(quantity),0) as qty_base, COALESCE(SUM(reserved_quantity),0) as qty_res')
            ->groupBy('batch_no','expiry_date')
            ->havingRaw('COALESCE(SUM(quantity),0) - COALESCE(SUM(reserved_quantity),0) > 0')
            ->orderBy('expiry_date')
            ->get();

        $this->batchOptions[$i] = $rows->map(function($r) use ($factor){
            $avail = max(((float)$r->qty_base - (float)$r->qty_res), 0) / $factor;
            $bn  = $r->batch_no ?: 'بدون رقم';
            $exp = $r->expiry_date ? (string)$r->expiry_date : '—';
            $label = "{$bn} — ".number_format($avail, 4)." (ينتهي: {$exp})";
            return [
                'value'  => (string)$r->batch_no,
                'label'  => $label,
                'onhand' => round($avail, 4),
                'expiry' => $r->expiry_date ? (string)$r->expiry_date : null,
            ];
        })->toArray();

        if (($this->rows[$i]['batch_select'] ?? null)
            && !collect($this->batchOptions[$i])->pluck('value')->contains($this->rows[$i]['batch_select'])) {
            $this->rows[$i]['batch_select'] = null;
            $this->rows[$i]['expiry_date']  = null;
        }
    }

    protected function handleBatchSelect(int $i): void
    {
        $selected = $this->rows[$i]['batch_select'] ?? null;
        if (!$selected) {
            // لم يختر باتش → اترك الصلاحية فارغة وأظهر كل الباتشات
            $this->rows[$i]['expiry_date'] = null;
            $this->loadBatchesForRow($i);
            return;
        }

        $opt = collect($this->batchOptions[$i] ?? [])->firstWhere('value', $selected);
        if ($opt) {
            $this->rows[$i]['expiry_date'] = $opt['expiry'] ?? null;
            $this->batchOptions[$i] = [$opt]; // عرض الباتش المختار فقط
        } else {
            $this->rows[$i]['expiry_date'] = null;
        }
    }

    protected function refreshOnhand(int $i): void
    {
        $wid = $this->from_warehouse_id;
        $pid = $this->rows[$i]['product_id'] ?? null;
        $uid = $this->rows[$i]['unit_id'] ?? null;

        $this->rows[$i]['onhand']     = 0.0;
        $this->rows[$i]['small_unit'] = null;
        if (!$wid || !$pid) return;

        // 1) اجلب الرصيد بالوحدة الصغرى من السيرفس (مع تصفية بالباتش لو موجود)
        $batch   = $this->rows[$i]['batch_select'] ?? null;
        $qtyBase = (float) $this->store->getCurrentBalance((int)$pid, (int)$wid, $batch);

        // 2) عرّف اسم الوحدة الصغرى للعرض
        $small = $this->smallUnitInfo((int)$pid);
        $this->rows[$i]['small_unit'] = $small['name'] ?: null;

        // 3) خزّن الرصيد (صغرى)
        $this->rows[$i]['onhand'] = round($qtyBase, 4);

        // 4) ابنِ خيارات الكميات (تحتاج اختيار وحدة إدخال)
        $this->buildQtyOptions($i, $qtyBase, $uid ? (int)$uid : null, (int)$pid);
    }

    /* ===================== Save (via Service) ===================== */
   public function save()
{
    $this->validate();

    // منع تجاوز المتاح (بالوحدة المختارة)
    foreach ($this->rows as $idx => $r) {
        $pid    = (int) ($r['product_id'] ?? 0);
        $uid    = (int) ($r['unit_id'] ?? 0);
        $qty    = (float) ($r['qty'] ?? 0);
        $base   = (float) ($this->rows[$idx]['onhand'] ?? 0); // رصيد صغرى
        $factor = $uid ? (float) DB::table('product_units')
            ->where('product_id', $pid)->where('unit_id', $uid)->value('conversion_factor') : 1.0;
        $factor = $factor > 0 ? $factor : 1.0;
        $maxByUnit = floor($base / $factor);
        if ($qty > $maxByUnit) {
            $this->addError("rows.$idx.qty", 'الكمية المطلوبة أكبر من المتاح.');
        }
    }
    if ($this->getErrorBag()->isNotEmpty()) return;

    DB::transaction(function () {
        foreach ($this->rows as $r) {
            $payload = [
                'product_id'   => (int) $r['product_id'],
                'unit_id'      => (int) $r['unit_id'],
                'quantity'     => (float) $r['qty'],        // قيمة إدخال المستخدم
                'batch_no'     => $r['batch_select'] ?: null,
                'expiry_date'  => $r['expiry_date'] ?? null,
                'notes'        => $r['reason'] ?? null,
                'ref'          => $this->manual_ref,
                'movement_at'  => $this->movement_date,
                // supplier_id غير مطلوب في التحويل عادة
            ];

            // 1) خصم من مخزن المصدر كـ withdrawal
            $this->store->withdrawStock($payload + [
                'store_id'      => (int) $this->from_warehouse_id,
                'movement_type' => 'withdrawal',        // ✅ قيمة مسموحة
            ]);

            // 2) إضافة إلى مخزن المستلم كـ normal_addition
            $this->store->addStock($payload + [
                'store_id'      => (int) $this->to_warehouse_id,
                'movement_type' => 'normal_addition',   // ✅ قيمة مسموحة
            ]);
        }
    });

    session()->flash('success', 'تم التحويل بين المخازن بنجاح.');
    return redirect()->route('inventory.transaction.transfer.manage');
}

}
