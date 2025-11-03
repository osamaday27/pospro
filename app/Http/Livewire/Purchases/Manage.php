<?php

namespace App\Http\Livewire\Purchases;

use App\models\inventory\warehouse as Warehouse;
use App\models\product\product as Product;
use App\models\purchases\purchase as Purchase;
use App\models\purchases\purchase_line as PurchaseLine;
// Models
use App\models\supplier\supplier as Supplier;
use App\models\unit\Unit;
use App\Services\Inventory\StoreBalanceService;
use App\Services\Inventory\UnitConversionService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
// Services
use Illuminate\Validation\Rule;
use Livewire\Component;

class Manage extends Component
{
    public ?int $purchase_id = null;

    public ?string $purchase_date = null;

    public ?string $delivery_date = null;

    public $warehouse_id = null;

    public $supplier_id = null;

    public ?string $notes_ar = null;

    public ?string $notes_en = null;

    /** @var array<int,array{
     *  category_id:int|null, product_id:int|null, code:?string, unit_id:int|null,
     *  qty:float|int|null, unit_price:float|int|null,
     *  onhand:float, has_expiry:bool, expiry_date:?string, batch_no:?string
     * }> */
    public array $rows = [];

    public array $warehouses = [];

    public array $suppliers = [];

    public array $categories = [];

    public array $products = [];

    public array $units = [];

    protected $listeners = ['deleteConfirmed' => 'removeRow'];

    // Services
    protected ?UnitConversionService $converter = null;

    protected ?StoreBalanceService $store = null;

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
            'category_id' => null,
            'product_id' => null,
            'code' => null,
            'unit_id' => null,
            'qty' => null,
            'unit_price' => null,
            'onhand' => 0.0,  // ✅ بالوحدة الصغرى
            'has_expiry' => false,
            'expiry_date' => null,
            'batch_no' => null,
        ];
    }

    private function initServices(): void
    {
        $this->converter ??= app(UnitConversionService::class);
        $this->store ??= app()->make(StoreBalanceService::class, [
            'converter' => $this->converter,
        ]);
    }

    /* ========================= Mount / Edit loader ======================= */
    public function mount(?int $purchaseId = null): void
    {
        $this->initServices();

        $this->purchase_id = $purchaseId;
        $this->purchase_date = $this->purchase_date ?: Carbon::now()->toDateString();
        $this->delivery_date = $this->delivery_date ?: null;

        // Warehouses / Suppliers / Units
        $this->warehouses = Warehouse::orderBy('id', 'desc')
            ->get(['id', 'name'])
            ->map(fn ($w) => ['id' => (int) $w->id, 'name' => $this->t($w->name)])
            ->toArray();

        $this->suppliers = Supplier::orderBy('id', 'desc')
            ->get(['id', 'name'])
            ->map(fn ($s) => ['id' => (int) $s->id, 'name' => $this->t($s->name)])
            ->toArray();

        $this->units = Unit::orderBy('id', 'asc')
            ->get(['id', 'name'])
            ->map(fn ($u) => ['id' => (int) $u->id, 'name' => $this->t($u->name)])
            ->toArray();

        // Categories (لو جدولك مختلف غير السطر ده)
        $this->categories = DB::table('categories')->select('id', 'name')->orderBy('id', 'desc')->get()
            ->map(fn ($c) => ['id' => (int) $c->id, 'name' => $this->t($c->name)])
            ->toArray();

        // ✅ Products: اختَر الأعمدة الموجودة فقط
        $select = ['id'];
        if (Schema::hasColumn('products', 'category_id')) {
            $select[] = 'category_id';
        }
        if (Schema::hasColumn('products', 'code')) {
            $select[] = 'code';
        }
        if (Schema::hasColumn('products', 'barcode')) {
            $select[] = 'barcode';
        }
        if (Schema::hasColumn('products', 'name_ar')) {
            $select[] = 'name_ar';
        }
        if (Schema::hasColumn('products', 'name_en')) {
            $select[] = 'name_en';
        }
        if (Schema::hasColumn('products', 'name')) {
            $select[] = 'name';
        }

        $this->products = Product::query()
            ->select($select)
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($p) {
                // اسم العرض: يختار الموجود
                $name = $p->name_ar ?? $p->name_en ?? $p->name ?? '';
                if (is_string($name) && $name !== '' && $name[0] === '{') {
                    $arr = json_decode($name, true) ?: [];
                    $name = $arr[app()->getLocale()] ?? ($arr['ar'] ?? $name);
                }

                return [
                    'id' => (int) $p->id,
                    'name' => (string) $name,
                    'category_id' => property_exists($p, 'category_id') ? (int) $p->category_id : null,
                    'code' => property_exists($p, 'code') ? (string) $p->code : null,
                    'barcode' => property_exists($p, 'barcode') ? (string) $p->barcode : null,
                ];
            })
            ->toArray();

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

    protected function loadForEdit(int $id): void
    {
        $this->initServices();

        $p = Purchase::with(['warehouse', 'supplier', 'lines.product', 'lines.unit'])->findOrFail($id);

        $this->purchase_date = $p->purchase_date ? (string) $p->purchase_date : Carbon::now()->toDateString();
        $this->delivery_date = $p->supply_date ? (string) $p->supply_date : null;
        $this->warehouse_id = $p->warehouse_id;
        $this->supplier_id = $p->supplier_id;

        $notes = is_array($p->notes) ? $p->notes : (json_decode((string) $p->notes, true) ?: []);
        $this->notes_ar = $notes['ar'] ?? null;
        $this->notes_en = $notes['en'] ?? null;

        $this->rows = [];
        foreach ($p->lines as $line) {
            $prod = $line->product;
            $code = $prod?->code ?? $prod?->barcode ?? '';

            // ✅ الرصيد الحالي بالوحدة الصغرى (بدون فلترة باتش)
            $onhandSmall = $this->getOnHandSmall((int) $this->warehouse_id, (int) $line->product_id);

            $this->rows[] = [
                'category_id' => $prod?->category_id,
                'product_id' => (int) $line->product_id,
                'code' => $code ?: null,
                'unit_id' => (int) $line->unit_id,
                'qty' => (float) $line->qty,
                'unit_price' => (float) ($line->unit_price ?? 0),
                'onhand' => $onhandSmall,
                'has_expiry' => ! empty($line->expiry_date),
                'expiry_date' => $line->expiry_date ? (string) $line->expiry_date : null,
                'batch_no' => $line->batch_no ?: null,
            ];
        }

        if (empty($this->rows)) {
            $this->rows = [$this->blankRow()];
        }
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
            'product_id' => null,
            'code' => null,
            'unit_id' => null,
            'qty' => null,
            'unit_price' => null,
            'onhand' => 0.0,
            'has_expiry' => false,
            'expiry_date' => null,
            'batch_no' => null,
        ]);
    }

    public function rowProductChanged(int $i): void
    {
        if (! isset($this->rows[$i])) {
            return;
        }

        $pid = (int) ($this->rows[$i]['product_id'] ?? 0);
        if (! $pid) {
            $this->rows[$i]['code'] = null;
            $this->rows[$i]['onhand'] = 0.0;

            return;
        }

        $p = collect($this->products)->firstWhere('id', $pid);
        $code = $p['code'] ?? ($p['barcode'] ?? '');
        $this->rows[$i]['code'] = $code ?: null;
        $this->rows[$i]['onhand'] = $this->getOnHandSmall((int) $this->warehouse_id, $pid);
    }

    /** ✅ الرصيد بالوحدة الصغرى عبر StoreBalanceService */
    protected function getOnHandSmall(int $warehouseId, int $productId, ?string $batchNo = null): float
    {
        if (! $warehouseId || ! $productId) {
            return 0.0;
        }
        $this->initServices();
        try {
            return round((float) $this->store->getCurrentBalance($productId, $warehouseId, $batchNo), 4);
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
            'warehouse_id' => ['required', Rule::exists('warehouses', 'id')],
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')],

            'rows' => ['required', 'array', 'min:1'],
            'rows.*.category_id' => ['required', 'integer'],
            'rows.*.product_id' => ['required', Rule::exists((new Product)->getTable(), 'id')],
            'rows.*.unit_id' => ['required', Rule::exists('unit', 'id')],
            'rows.*.qty' => ['required', 'numeric', 'gt:0'],
            'rows.*.unit_price' => ['nullable', 'numeric', 'gte:0'],
            'rows.*.expiry_date' => ['nullable', 'date'],
            'rows.*.batch_no' => ['nullable', 'string', 'max:100'],
        ];
    }

    protected function messages(): array
    {
        return [
            'purchase_date.required' => __('pos.v_required'),
            'warehouse_id.required' => __('pos.v_required'),
            'supplier_id.required' => __('pos.v_required'),
            'rows.required' => __('pos.v_at_least_one_row'),
            'rows.*.qty.gt' => __('pos.v_gt_zero'),
        ];
    }

    public function save()
    {
        $this->initServices();
        $this->validate();

        // اجمالي الفاتورة
        $grand = 0;
        foreach ($this->rows as $r) {
            $q = (float) ($r['qty'] ?? 0);
            $u = (float) ($r['unit_price'] ?? 0);
            $grand += ($q * $u);
        }

        DB::transaction(function () use ($grand) {
            // إنشاء/تحديث رأس أمر الشراء
            if ($this->purchase_id) {
                $p = Purchase::lockForUpdate()->findOrFail($this->purchase_id);
            } else {
                $p = new Purchase;
                $p->purchase_no = $this->generateNo();
                $p->status = 'approved';
            }

            $p->purchase_date = $this->purchase_date;
            $p->supply_date = $this->delivery_date;
            $p->warehouse_id = (int) $this->warehouse_id;
            $p->supplier_id = (int) $this->supplier_id;
            $p->notes = json_encode([
                'ar' => $this->notes_ar,
                'en' => $this->notes_en,
            ], JSON_UNESCAPED_UNICODE);

            $p->subtotal = $grand;
            $p->discount = 0;
            $p->tax = 0;
            $p->grand_total = $grand;
            $p->save();

            // إعادة بناء خطوط الشراء
            if ($this->purchase_id) {
                PurchaseLine::where('purchase_id', $p->id)->delete();
            }

            foreach ($this->rows as $r) {
                $line = new PurchaseLine;
                $line->purchase_id = $p->id;
                $line->product_id = (int) $r['product_id'];
                $line->unit_id = (int) $r['unit_id'];
                $line->qty = (float) $r['qty'];
                $line->unit_price = (float) ($r['unit_price'] ?? 0);
                $line->expiry_date = ! empty($r['has_expiry']) ? ($r['expiry_date'] ?: null) : null;
                $line->batch_no = $r['batch_no'] ?: null;
                $line->save();

                // ✅ إضافة المخزون عبر السيرفِس (نوع حركة مشتريات = normal_addition)
                $this->store->addStock([
                    'product_id' => (int) $r['product_id'],
                    'store_id' => (int) $this->warehouse_id,
                    'unit_id' => (int) $r['unit_id'],        // هيتم التحويل داخليًا للصغرى
                    'supplier_id' => (int) $this->supplier_id,
                    'quantity' => (float) $r['qty'],          // بوحدة الإدخال
                    'unit_cost' => (float) ($r['unit_price'] ?? 0),
                    'batch_no' => $r['batch_no'] ?: null,
                    'expiry_date' => (! empty($r['has_expiry']) ? ($r['expiry_date'] ?: null) : null),
                    'notes' => $this->notes_ar ?: $this->notes_en,
                    'ref' => $p->purchase_no,
                    'movement_at' => $this->purchase_date,
                    'movement_type' => 'normal_addition',         // مهم يتوافق مع ENUM عندك
                ]);
            }

            $this->purchase_id = $p->id;
        });

        session()->flash('success', __('pos.saved_ok'));

        return redirect()->route('purchases.index');
    }

    protected function generateNo(): string
    {
        $prefix = 'PO-'.Carbon::now()->format('Ymd').'-';
        $lastId = (int) (DB::table('purchases')->max('id') ?? 0);

        return $prefix.str_pad((string) ($lastId + 1), 5, '0', STR_PAD_LEFT);
    }

    public function render()
    {
        return view('livewire.purchases.manage');
    }
}
