<?php

namespace App\Http\Livewire\Purchases;

use App\Exceptions\InsufficientStockException;
use App\models\inventory\warehouse as Warehouse;
use App\models\product\product as Product;
use App\models\purchases\purchases as Purchase;
use App\models\purchases\purchase_line as PurchaseLine;
use App\models\supplier\supplier as Supplier;
use App\models\unit\unit;
use App\Services\Inventory\StoreBalanceService;
use App\Services\Inventory\UnitConversionService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Manage extends Component
{
    public ?int $purchase_id = null;

    public ?string $purchase_date = null;
    public ?string $delivery_date = null;

    public $warehouse_id = null;
    public $supplier_id  = null;

    public ?string $notes_ar = null;
    public ?string $notes_en = null;

    /**
     * @var array<int,array{
     *   category_id:int|null,
     *   product_id:int|null,
     *   code:?string,
     *   unit_id:int|null,
     *   qty:float|int|null,
     *   unit_price:float|int|null,
     *   onhand:float,
     *   has_expiry:bool,
     *   expiry_date:?string,
     *   batch_no:?string,
     *   unit_options:array<int,array{id:int,name:string,cost_price:float,sale_price:float,conversion_factor:float,is_default:bool}>,
     *   batches:array<int,array{batch_no:string,expiry_date:?string,qty:float,average_cost:float}>
     * }>
     */
    public array $rows = [];

    public array $warehouses = [];
    public array $suppliers  = [];
    public array $categories = [];
    public array $products   = [];
    public array $units      = []; // احتياطي فقط

    protected $listeners = ['deleteConfirmed' => 'removeRow'];

    // Services
    protected ?UnitConversionService $converter = null;
    protected ?StoreBalanceService   $store     = null;

    /* ========================= Helpers ======================= */

    protected function t($value): string
    {
        $locale = app()->getLocale() ?: 'ar';

        if (is_array($value)) {
            return (string) ($value[$locale] ?? ($value['ar'] ?? reset($value) ?? ''));
        }

        if (is_string($value)) {
            $trim = trim($value);

            if ($trim !== '' && $trim[0] === '{') {
                $a = json_decode($value, true) ?: [];

                return (string) ($a[$locale] ?? ($a['ar'] ?? $value));
            }

            return $value;
        }

        return (string) $value;
    }

    protected function blankRow(): array
    {
        return [
            'category_id'  => null,
            'product_id'   => null,
            'code'         => null,
            'unit_id'      => null,
            'qty'          => null,
            'unit_price'   => null,
            'onhand'       => 0.0,  // بالوحدة الصغرى
            'has_expiry'   => false,
            'expiry_date'  => null,
            'batch_no'     => null,
            'unit_options' => [],
            'batches'      => [],
        ];
    }

    private function initServices(): void
    {
        $this->converter ??= app(UnitConversionService::class);
        $this->store     ??= app()->make(StoreBalanceService::class, [
            'converter' => $this->converter,
        ]);
    }

    /* ========================= Mount / Edit loader ======================= */

    public function mount(?int $purchaseId = null): void
    {
        $this->initServices();

        $this->purchase_id   = $purchaseId;
        $this->purchase_date = $this->purchase_date ?: Carbon::now()->toDateString();
        $this->delivery_date = $this->delivery_date ?: null;

        // Warehouses / Suppliers
        $this->warehouses = Warehouse::orderBy('id', 'desc')
            ->get(['id', 'name'])
            ->map(fn ($w) => [
                'id'   => (int) $w->id,
                'name' => $this->t($w->name),
            ])->toArray();

        $this->suppliers = Supplier::orderBy('id', 'desc')
            ->get(['id', 'name'])
            ->map(fn ($s) => [
                'id'   => (int) $s->id,
                'name' => $this->t($s->name),
            ])->toArray();

        // وحدات عامة (احتياطي لو منتج ليس له وحدات)
        $this->units = Unit::orderBy('id', 'asc')
            ->get(['id', 'name'])
            ->map(fn ($u) => [
                'id'   => (int) $u->id,
                'name' => $this->t($u->name),
            ])->toArray();

        // في البداية لا نحمل أقسام/منتجات حتى يختار المخزن
        $this->categories = [];
        $this->products   = [];

        if ($this->purchase_id) {
            $this->loadForEdit($this->purchase_id);
        } else {
            $this->rows = [$this->blankRow()];
        }
    }

    public function hydrate(): void
    {
        $this->initServices();
    }

    public function updatedWarehouseId($value): void
    {
        $this->reloadWarehouseData();

        // ريسيت الرصيد والباتشات عند تغيير المخزن
        foreach ($this->rows as $i => $row) {
            $this->rows[$i]['onhand']  = 0.0;
            $this->rows[$i]['batches'] = [];
        }
    }

    protected function reloadWarehouseData(): void
    {
        $wid = (int) $this->warehouse_id;

        if (! $wid) {
            $this->categories = [];
            $this->products   = [];

            return;
        }

        // الأقسام المربوطة بالمخزن فقط
        $this->categories = DB::table('categories')
            ->join('warehouse_category', function ($q) use ($wid) {
                $q->on('categories.id', '=', 'warehouse_category.category_id')
                    ->where('warehouse_category.warehouse_id', $wid)
                    ->where('warehouse_category.status', 'active');
            })
            ->select('categories.id', 'categories.name')
            ->distinct()
            ->orderBy('categories.id', 'asc')
            ->get()
            ->map(fn ($c) => [
                'id'   => (int) $c->id,
                'name' => $this->t($c->name),
            ])->toArray();

        // المنتجات المربوطة بالمخزن فقط
        $select = ['products.id', 'products.code', 'products.barcode', 'products.name_ar', 'products.name_en'];

        if (Schema::hasColumn('products', 'category_id')) {
            $select[] = 'products.category_id';
        }

        $this->products = Product::query()
            ->join('warehouse_product', function ($q) use ($wid) {
                $q->on('products.id', '=', 'warehouse_product.product_id')
                    ->where('warehouse_product.warehouse_id', $wid)
                    ->where('warehouse_product.status', 'active');
            })
            ->select($select)
            ->orderBy('products.id', 'desc')
            ->get()
            ->map(function ($p) {
                // اختار الاسم المناسب
                $name = $p->name_ar ?? $p->name_en ?? '';

                return [
                    'id'          => (int) $p->id,
                    'name'        => (string) $name,
                    'category_id' => property_exists($p, 'category_id') ? (int) $p->category_id : null,
                    'code'        => property_exists($p, 'code') ? (string) $p->code : null,
                    'barcode'     => property_exists($p, 'barcode') ? (string) $p->barcode : null,
                ];
            })
            ->toArray();
    }

    protected function loadForEdit(int $id): void
    {
        $this->initServices();

        $p = Purchase::with(['warehouse', 'supplier', 'lines.product', 'lines.unit'])->findOrFail($id);

        $this->purchase_date = $p->purchase_date ? (string) $p->purchase_date : Carbon::now()->toDateString();
        $this->delivery_date = $p->supply_date ? (string) $p->supply_date : null;
        $this->warehouse_id  = $p->warehouse_id;
        $this->supplier_id   = $p->supplier_id;

        $notes         = is_array($p->notes) ? $p->notes : (json_decode((string) $p->notes, true) ?: []);
        $this->notes_ar = $notes['ar'] ?? null;
        $this->notes_en = $notes['en'] ?? null;

        // حمّل الأقسام والمنتجات للمخزن الخاص بالفاتورة
        $this->reloadWarehouseData();

        $this->rows = [];

        foreach ($p->lines as $line) {
            $prod = $line->product;

            if (! $prod) {
                continue;
            }

            $code = $prod->code ?? $prod->barcode ?? '';

            // الرصيد الحالي بالوحدة الصغرى (مع مراعاة الباتش لو موجود)
            $onhandSmall = $this->getOnHandSmall(
                (int) $p->warehouse_id,
                (int) $line->product_id,
                $line->batch_no ?: null
            );

            $unitOptions = $this->getProductUnits((int) $line->product_id);
            $batches     = $this->getBatches((int) $p->warehouse_id, (int) $line->product_id);

            $this->rows[] = [
                'category_id'  => property_exists($prod, 'category_id') ? $prod->category_id : null,
                'product_id'   => (int) $line->product_id,
                'code'         => $code ?: null,
                'unit_id'      => (int) $line->unit_id,
                'qty'          => (float) $line->qty,
                'unit_price'   => (float) ($line->unit_price ?? 0),
                'onhand'       => $onhandSmall,
                'has_expiry'   => ! empty($line->expiry_date),
                'expiry_date'  => $line->expiry_date ? (string) $line->expiry_date : null,
                'batch_no'     => $line->batch_no ?: null,
                'unit_options' => $unitOptions,
                'batches'      => $batches,
            ];
        }

        if (empty($this->rows)) {
            $this->rows = [$this->blankRow()];
        }
    }

    /* ========================= Helpers: Product Units & Batches ======================= */

    protected function getProductUnits(int $productId): array
    {
        return DB::table('product_units')
            ->join('unit', 'product_units.unit_id', '=', 'unit.id')
            ->where('product_units.product_id', $productId)
            ->whereNull('product_units.deleted_at')
            ->orderBy('product_units.level', 'asc')
            ->get([
                'product_units.unit_id',
                'product_units.cost_price',
                'product_units.sale_price',
                'product_units.conversion_factor',
                'product_units.is_default',
                'unit.name',
            ])
            ->map(function ($row) {
                return [
                    'id'               => (int) $row->unit_id,
                    'name'             => $this->t($row->name),
                    'cost_price'       => (float) $row->cost_price,
                    'sale_price'       => (float) $row->sale_price,
                    'conversion_factor'=> (float) $row->conversion_factor,
                    'is_default'       => (bool) $row->is_default,
                ];
            })
            ->toArray();
    }

    protected function getBatches(int $warehouseId, int $productId): array
    {
        return DB::table('product_store_balances')
            ->where('store_id', $warehouseId)
            ->where('product_id', $productId)
            ->where('status', 'active')
            ->orderBy('expiry_date')
            ->orderBy('batch_no')
            ->get(['batch_no', 'expiry_date', 'quantity', 'average_cost'])
            ->map(function ($b) {
                return [
                    'batch_no'     => (string) $b->batch_no,
                    'expiry_date'  => $b->expiry_date ? (string) $b->expiry_date : null,
                    'qty'          => (float) $b->quantity,
                    'average_cost' => (float) $b->average_cost,
                ];
            })
            ->toArray();
    }

    /* ========================= Row ops ======================= */

    public function addRow(): void
    {
        $this->rows[] = $this->blankRow();
    }

    public function removeRow(int $idx): void
    {
        if (isset($this->rows[$idx])) {
            unset($this->rows[$idx]);
            $this->rows = array_values($this->rows);
        }
    }

    public function rowCategoryChanged(int $i): void
    {
        if (! isset($this->rows[$i])) {
            return;
        }

        $this->rows[$i] = array_merge($this->rows[$i], [
            'product_id'   => null,
            'code'         => null,
            'unit_id'      => null,
            'qty'          => null,
            'unit_price'   => null,
            'onhand'       => 0.0,
            'has_expiry'   => false,
            'expiry_date'  => null,
            'batch_no'     => null,
            'unit_options' => [],
            'batches'      => [],
        ]);
    }

    public function rowProductChanged(int $i): void
    {
        if (! isset($this->rows[$i])) {
            return;
        }

        $pid = (int) ($this->rows[$i]['product_id'] ?? 0);

        if (! $pid) {
            $this->rows[$i]['code']         = null;
            $this->rows[$i]['onhand']       = 0.0;
            $this->rows[$i]['unit_options'] = [];
            $this->rows[$i]['batches']      = [];
            $this->rows[$i]['unit_price']   = null;

            return;
        }

        $p    = collect($this->products)->firstWhere('id', $pid);
        $code = $p['code'] ?? ($p['barcode'] ?? '');

        $this->rows[$i]['code']   = $code ?: null;
        $this->rows[$i]['onhand'] = $this->getOnHandSmall((int) $this->warehouse_id, $pid, null);

        // وحدات المنتج وأسعارها
        $unitOptions = $this->getProductUnits($pid);
        $this->rows[$i]['unit_options'] = $unitOptions;

        // اختيار الوحدة الافتراضية إن وجدت
        $defaultUnit = collect($unitOptions)->firstWhere('is_default', true)
            ?? (collect($unitOptions)->first() ?: null);

        if ($defaultUnit) {
            $this->rows[$i]['unit_id']    = $defaultUnit['id'];
            $this->rows[$i]['unit_price'] = $defaultUnit['cost_price'];
        }

        // الباتشات المتاحة للمخزن/المنتج
        $this->rows[$i]['batches'] = $this->getBatches((int) $this->warehouse_id, $pid);
    }

    public function useBatch(int $i, string $batchNo): void
    {
        if (! isset($this->rows[$i])) {
            return;
        }

        $this->rows[$i]['batch_no'] = $batchNo;

        $pid = (int) ($this->rows[$i]['product_id'] ?? 0);

        if ($pid && $this->warehouse_id) {
            $this->rows[$i]['onhand'] = $this->getOnHandSmall(
                (int) $this->warehouse_id,
                $pid,
                $batchNo
            );
        }
    }

    /** الرصيد بالوحدة الصغرى عبر StoreBalanceService */
   /**
 * الرصيد بالوحدة الصغرى "إجمالي" لكل المخازن وكل الباتشات
 * يتم تجميع الكمية من جدول product_store_balances على مستوى المنتج فقط
 */
protected function getOnHandSmall(int $warehouseId, int $productId, ?string $batchNo = null): float
{
    if (! $productId) {
        return 0.0;
    }

    try {
        return round(
            (float) DB::table('product_store_balances')
                ->where('product_id', $productId)
                ->where('status', 'active')
                ->sum('quantity'),
            4
        );
    } catch (\Throwable $e) {
        return 0.0;
    }
}


    /* ========================= Validation & Save ======================= */

    protected function rules(): array
    {
        return [
            'purchase_date' => ['required', 'date'],
            'delivery_date' => ['nullable', 'date'],
            'warehouse_id'  => ['required', Rule::exists('warehouses', 'id')],
            'supplier_id'   => ['required', Rule::exists('suppliers', 'id')],

            'rows'                   => ['required', 'array', 'min:1'],
            'rows.*.category_id'     => ['required', 'integer'],
            'rows.*.product_id'      => ['required', Rule::exists((new Product)->getTable(), 'id')],
            'rows.*.unit_id'         => ['required', Rule::exists('unit', 'id')],
            'rows.*.qty'             => ['required', 'numeric', 'gt:0'],
            'rows.*.unit_price'      => ['nullable', 'numeric', 'gte:0'],
            'rows.*.expiry_date'     => ['nullable', 'date'],
            'rows.*.batch_no'        => ['nullable', 'string', 'max:100'],
        ];
    }

    protected function messages(): array
    {
        return [
            'rows.*.category_id.required' => __('pos.rows_category_required'),
            'rows.*.product_id.required'  => __('pos.rows_product_required'),
            'rows.*.unit_id.required'     => __('pos.rows_unit_required'),
            'rows.*.qty.required'         => __('pos.rows_qty_required'),

            // رسالة عامة لأي حقل required
            'required'                    => __('pos.v_required'),
        ];
    }

    public function save()
    {
        $this->initServices();
        $this->validate();

        // إجمالي الفاتورة
        $grand = 0;
        foreach ($this->rows as $r) {
            $q = (float) ($r['qty'] ?? 0);
            $u = (float) ($r['unit_price'] ?? 0);
            $grand += ($q * $u);
        }

        try {
            DB::transaction(fn () => $this->persist($grand));
        } catch (InsufficientStockException $e) {
            // تعديل فاتورة شراء بعد بيع جزء من كميتها: لا يمكن سحب ما تم بيعه
            $this->addError('rows', __('لا يمكن تعديل الفاتورة: جزء من كميتها تم صرفه أو بيعه بالفعل.'));

            return null;
        }

        session()->flash('success', __('pos.saved_ok'));

        return redirect()->route('purchases.index');
    }

    /** حفظ الفاتورة وأثرها على المخزون (يُستدعى داخل Transaction) */
    protected function persist(float $grand): void
    {
            // إنشاء/تحديث رأس أمر الشراء
            if ($this->purchase_id) {
                $p = Purchase::lockForUpdate()->findOrFail($this->purchase_id);

                abort_if($p->status === 'cancelled', 422, 'Cancelled purchase cannot be edited.');

                // ألغِ أثر الحفظ السابق على المخزون قبل إعادة تطبيق السطور الجديدة
                $this->store->reverseReference(Purchase::class, (int) $p->id);
            } else {
                $p               = new Purchase;
                $p->purchase_no  = 'PO-TMP-' . uniqid();
                $p->status       = 'approved';
                $p->user_id      = Auth::id();
            }

            $p->purchase_date = $this->purchase_date;
            $p->supply_date   = $this->delivery_date;
            $p->warehouse_id  = (int) $this->warehouse_id;
            $p->supplier_id   = (int) $this->supplier_id;
            $p->notes         = json_encode([
                'ar' => $this->notes_ar,
                'en' => $this->notes_en,
            ], JSON_UNESCAPED_UNICODE);

            $p->subtotal    = $grand;
            $p->discount    = 0;
            $p->tax         = 0;
            $p->grand_total = $grand;
            $p->save();

            // رقم المستند مبني على الـ id الفعلي ⇒ لا تكرار عند الحفظ المتزامن
            if (str_starts_with((string) $p->purchase_no, 'PO-TMP-')) {
                $p->purchase_no = $this->generateNo((int) $p->id);
                $p->save();
            }

            // إعادة بناء خطوط الشراء
            if ($this->purchase_id) {
                PurchaseLine::where('purchase_id', $p->id)->delete();
            }

            foreach ($this->rows as $r) {
                $line               = new PurchaseLine;
                $line->purchase_id  = $p->id;
                $line->product_id   = (int) $r['product_id'];
                $line->unit_id      = (int) $r['unit_id'];
                $line->qty          = (float) $r['qty'];
                $line->unit_price   = (float) ($r['unit_price'] ?? 0);
                $line->expiry_date  = ! empty($r['has_expiry']) ? ($r['expiry_date'] ?: null) : null;
                $line->batch_no     = $r['batch_no'] ?: null;
                $line->save();

                // ✅ إضافة للمخزون (store_movements + product_store_balances) عبر السيرفِس
                $this->store->addStock([
                    'product_id'    => (int) $r['product_id'],
                    'store_id'      => (int) $this->warehouse_id,
                    'unit_id'       => (int) $r['unit_id'],
                    'supplier_id'   => (int) $this->supplier_id,
                    'quantity'      => (float) $r['qty'],
                    'unit_cost'     => (float) ($r['unit_price'] ?? 0),
                    'batch_no'      => $r['batch_no'] ?: null,
                    'expiry_date'   => (! empty($r['has_expiry']) ? ($r['expiry_date'] ?: null) : null),
                    'notes'          => $this->notes_ar ?: $this->notes_en,
                    'reference_type' => Purchase::class,
                    'reference_id'   => (int) $p->id,
                    'reference_no'   => $p->purchase_no,
                    'movement_at'    => $this->purchase_date,
                    'movement_type'  => 'normal_addition', // متوافق مع ENUM في جدول store_movements
                ]);
            }

            $this->purchase_id = $p->id;
    }

    protected function generateNo(int $id): string
    {
        return 'PO-' . Carbon::now()->format('Ymd') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }

    public function render()
    {
        return view('livewire.purchases.manage');
    }
}
