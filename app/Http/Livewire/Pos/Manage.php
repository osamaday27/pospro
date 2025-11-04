<?php

namespace App\Http\Livewire\Pos;

use App\models\currencies\currencies as Currency;
use App\models\customer\customer as Customer;
use App\models\finance\finance_movement as FinanceMovement;
use App\models\finance\finance_settings as FinanceSettings;
use App\models\inventory\warehouse as Warehouse;
use App\models\offers\coupons as Coupon;
use App\models\pos\Pos;
use App\models\pos\PosLine;
use App\models\product\category as Category;
use App\models\product\product as Product;
use App\models\unit\unit as Unit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Manage extends Component
{
    public string $barcode = '';

    public string $filterProductText = '';

    public $activeCategoryId = null;

    public $warehouse_id = null;        // المختار فعليًا

    public string $warehouseSearch = ''; // الحقل الموحّد: "الاسم — (#ID)"

    public $customer_id = null;

    public string $new_customer_name = '';

    public string $customerSearch = '';

    public string $categorySearch = '';

    public string $pos_date = '';

    public string $notes_ar = '';

    public float $discount = 0.0;

    public float $tax = 0.0;

    public float $subtotal = 0.0;

    public float $grand = 0.0;

    public string $coupon_code = '';

    public float $coupon_value = 0.0;

    public bool $coupon_applied = false;

    public string $coupon_note = '';

    public string $coupon_error = '';

    public string $payment_method = 'cash'; // cash|card|instapay|wallet

    public $currency_id = null;

    public $finance_settings_id = null;

    public float $amount_paid = 0.0;

    public float $change_due = 0.0;

    /** @var array<int,array> */
    public array $rows = [];

    // Lookups
    public $products = [];

    public $categories = [];

    public $customers;

    public $warehouses;

    public $currencies;

    public $finSettings;

    public $pos_id = null;

    protected array $rules = [
        'warehouse_id' => 'required|integer',
        'customer_id' => 'nullable|integer',
        'new_customer_name' => 'nullable|string|max:255',
        'pos_date' => 'required|date',
        'discount' => 'nullable|numeric|min:0',
        'tax' => 'nullable|numeric|min:0',
        'rows' => 'array|min:1',
        'rows.*.product_id' => 'required|integer',
        'rows.*.qty' => 'required|numeric|min:0.01',
        'rows.*.unit_price' => 'required|numeric|min:0',
        'payment_method' => 'required|in:cash,card,instapay,wallet',
        'currency_id' => 'required|integer',
        'finance_settings_id' => 'required|integer',
        'amount_paid' => 'nullable|numeric|min:0',
    ];

    public function mount($id = null, ?int $posId = null): void
    {
        $this->pos_id = $posId ?? (is_numeric($id) ? (int) $id : null);
        $this->pos_date = Carbon::today()->toDateString();

        // Warehouses (بدون select name_ar/en – العمود عندك اسمه name فقط)
        $this->warehouses = Warehouse::query()
            ->select(['id', 'name'])
            ->orderBy('id')
            ->get()
            ->map(function ($w) {
                $w->label = $this->warehouseLabel($w);

                return $w;
            });

        $this->customers = Customer::query()->latest('id')->limit(500)->get();
        $this->currencies = Currency::query()->orderBy('id')->get();
        $this->finSettings = FinanceSettings::query()->where('is_available', 1)->orderBy('id')->get();

        if (blank($this->finance_settings_id) && $this->finSettings->count() >= 1) {
            $this->finance_settings_id = (int) $this->finSettings->first()->id;
        }
        if (blank($this->currency_id) && $this->currencies->count() >= 1) {
            $def = $this->currencies->firstWhere('is_default', 1) ?: $this->currencies->first();
            $this->currency_id = (int) $def->id;
        }

        // وضع التعديل
        if ($this->pos_id) {
            $pos = Pos::with('lines.product')->find($this->pos_id);
            if ($pos) {
                $this->warehouse_id = (int) ($pos->warehouse_id ?? 0) ?: null;
                $this->customer_id = (int) ($pos->customer_id ?? 0) ?: null;
                $this->pos_date = (string) $pos->pos_date;
                $this->notes_ar = (string) ($pos->notes ?? '');
                $this->discount = (float) $pos->discount;
                $this->tax = (float) $pos->tax;

                if ($this->warehouse_id) {
                    $this->reloadCatalogForWarehouse();
                    $this->setWarehouseSearchText();
                }

                if ($pos->lines->isNotEmpty()) {
                    $lineProductIds = $pos->lines->pluck('product_id')->all();
                    $missingIds = array_diff($lineProductIds, collect($this->products)->pluck('id')->all());
                    if (! empty($missingIds)) {
                        $extra = Product::whereIn('id', $missingIds)->get();
                        $this->products = collect($this->products)->merge($extra)->unique('id')->values()->all();
                    }
                }

                $this->rows = [];
                foreach ($pos->lines as $line) {
                    $p = $line->product ?: Product::find($line->product_id);
                    if (! $p) {
                        continue;
                    }

                    $units = $this->loadUnitOptions($p);
                    $unitKey = $units['defaultUnitId'];

                    if (! empty($line->uom_text)) {
                        foreach ($units['map'] as $k => $info) {
                            if (trim((string) $info['uom']) === trim((string) $line->uom_text)) {
                                $unitKey = $k;
                                break;
                            }
                        }
                    }

                    $price = (float) ($line->unit_price ?? 0);
                    if ($price <= 0 && isset($units['map'][$unitKey]['price'])) {
                        $price = (float) $units['map'][$unitKey]['price'];
                    }

                    $pname = $this->productName($p);

                    $this->rows[] = [
                        'product_id' => (int) $line->product_id,
                        'qty' => (float) $line->qty,
                        'unit_id' => $unitKey,
                        'unit_price' => $price,
                        'unit_options' => $units['options'],
                        'preview' => [
                            'name' => $pname,
                            'uom' => $units['map'][$unitKey]['uom'] ?? ($line->uom_text ?? __('pos.unit')),
                            'image' => $this->productThumbUrl($p),
                            'code' => $p->code ?? null,
                            'barcode' => $p->barcode ?? null,
                        ],
                    ];
                }
            }
        }

        $this->recomputeTotals();
    }

    /* ================= Helpers: أسماء ================= */

    private function productName(?Product $p): string
    {
        if (! $p) {
            return '';
        }
        $locale = app()->getLocale() ?: 'ar';

        // عندك في جدول products: name_ar / name_en
        $val = $locale === 'en' ? (string) ($p->name_en ?? '') : (string) ($p->name_ar ?? '');
        if (trim($val) === '') {
            $val = $locale === 'en' ? (string) ($p->name_ar ?? '') : (string) ($p->name_en ?? '');
        }
        if (trim($val) !== '') {
            return $val;
        }

        // fallback لو عمود name موجود كـ JSON
        $val = $this->jsonName($p->name ?? '');
        if (trim($val) !== '') {
            return $val;
        }

        return (string) ($p->code ?? $p->barcode ?? __('pos.product'));
    }

    private function warehouseLabel($w): string
    {
        // warehouses.name قد يكون نص عادي أو JSON
        $label = $this->jsonName($w->name ?? '');
        if (trim($label) !== '') {
            return $label;
        }

        // Fallback عربي/إنجليزي لو مضاف مستقبلاً
        if (isset($w->name_ar) || isset($w->name_en)) {
            $locale = app()->getLocale() ?: 'ar';
            $label = $locale === 'en' ? (string) ($w->name_en ?? '') : (string) ($w->name_ar ?? '');
            if (trim($label) !== '') {
                return $label;
            }
        }

        return 'المخزن #'.(string) ($w->id ?? '');
    }

    private function jsonName($raw): string
    {
        $locale = app()->getLocale() ?: 'ar';
        if (is_null($raw)) {
            return '';
        }

        if (is_array($raw)) {
            foreach ([$locale, 'ar', 'en'] as $k) {
                if (! empty($raw[$k])) {
                    return (string) $raw[$k];
                }
            }
            foreach ($raw as $v) {
                if (! empty($v)) {
                    return (string) $v;
                }
            }

            return '';
        }

        if (is_string($raw)) {
            $t = trim($raw);
            if ($t !== '' && (Str::startsWith($t, '{') || Str::startsWith($t, '['))) {
                $arr = json_decode($t, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($arr)) {
                    foreach ([$locale, 'ar', 'en'] as $k) {
                        if (! empty($arr[$k])) {
                            return (string) $arr[$k];
                        }
                    }
                    foreach ($arr as $v) {
                        if (! empty($v)) {
                            return (string) $v;
                        }
                    }

                    return '';
                }
            }

            return $t;
        }

        return (string) $raw;
    }

    private function setWarehouseSearchText(): void
    {
        $wid = (int) ($this->warehouse_id ?? 0);
        $w = $this->warehouses->firstWhere('id', $wid);

        $label = $w ? $this->warehouseLabel($w) : '';
        if ($label === '' && $wid) {
            $db = Warehouse::select(['id', 'name'])->find($wid);
            if ($db) {
                $label = $this->warehouseLabel($db);
            }
        }

        // اكتب الاسم ثم (#ID). لو الاسم فاضي هيظهر (فقط) رقم المخزن
        $this->warehouseSearch = ($label !== '' ? ($label.' — ') : '').'(#'.$wid.')';
    }

    /* ============== تغيّر اختيار المخزن / الحقل الموحّد ============== */

    public function updatedWarehouseId($value): void
    {
        $this->warehouse_id = (is_numeric($value) && (int) $value > 0) ? (int) $value : null;

        if ($this->warehouse_id === null) {
            $this->products = [];
            $this->categories = [];
            $this->activeCategoryId = null;
            $this->warehouseSearch = '';

            return;
        }

        $this->reloadCatalogForWarehouse();
        if (blank($this->pos_date)) {
            $this->pos_date = Carbon::today()->toDateString();
        }
        $this->setWarehouseSearchText();
    }

    public function selectWarehouseUnified(): void
    {
        $val = trim((string) $this->warehouseSearch);

        if (preg_match('/\(#(\d+)\)\s*$/u', $val, $m)) {
            $this->warehouse_id = (int) $m[1] ?: null;
        } else {
            $match = $this->warehouses->first(function ($w) use ($val) {
                return (string) $this->warehouseLabel($w) === $val;
            });
            $this->warehouse_id = $match?->id ? (int) $match->id : null;
        }

        if ($this->warehouse_id) {
            $this->reloadCatalogForWarehouse();
            $this->setWarehouseSearchText();
        } else {
            $this->products = [];
            $this->categories = [];
            $this->activeCategoryId = null;
        }
    }

    public function updatedCustomerId($value): void
    {
        $this->customer_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
    }

    public function updatedCurrencyId($value): void
    {
        $this->currency_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
    }

    public function updatedFinanceSettingsId($value): void
    {
        $this->finance_settings_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
    }

    /* ============== تحميل كتالوج المخزن ============== */

    private function reloadCatalogForWarehouse(): void
    {
        $wid = (int) ($this->warehouse_id ?? 0);

        $prodIds = DB::table('warehouse_product')
            ->where('warehouse_id', $wid)
            ->pluck('product_id')->unique()->values()->all();

        $this->products = Product::whereIn('id', $prodIds)->orderBy('id')->get();

        $catIds = Product::whereIn('id', $prodIds)
            ->whereNotNull('department_id')
            ->pluck('department_id')->unique()->values();

        $this->categories = Category::whereIn('id', $catIds)->orderBy('id')->get();
    }

    /* ============== العرض ============== */

    public function render()
    {
        // تأمين اسم المنتج داخل الصفوف (لو ناقص)
        foreach ($this->rows as $i => $r) {
            if (empty($r['preview']['name'])) {
                $prod = collect($this->products)->firstWhere('id', $r['product_id']) ?? Product::find($r['product_id']);
                if ($prod) {
                    $this->rows[$i]['preview']['name'] = $this->productName($prod);
                    $this->rows[$i]['preview']['image'] = $this->productThumbUrl($prod);
                    $this->rows[$i]['preview']['code'] = $this->rows[$i]['preview']['code'] ?? ($prod->code ?? null);
                    $this->rows[$i]['preview']['barcode'] = $this->rows[$i]['preview']['barcode'] ?? ($prod->barcode ?? null);
                }
            }
        }

        return view('livewire.pos.manage', [
            'products' => collect($this->products),
            'categories' => collect($this->categories),
            'warehouses' => $this->warehouses,
            'customers' => $this->customers,
            'currencies' => $this->currencies,
            'finSettings' => $this->finSettings,
            'catalogProducts' => null,
        ]);
    }

    /* ============== Helpers متنوعة ============== */

    private function productThumbUrl(?Product $p): ?string
    {
        if (! $p || empty($p->image_path)) {
            return null;
        }

        return asset('attachments/'.ltrim($p->image_path, '/'));
    }

    private function loadUnitOptions(Product $product): array
    {
        $options = [];
        $map = [];
        $default = null;

        $pus = DB::table('product_units')
            ->where('product_id', $product->id)
            ->orderByRaw("FIELD(level,'small','medium','large')")
            ->get();

        foreach ($pus as $pu) {
            $unitName = null;
            if ($pu->unit_id) {
                $unit = Unit::find($pu->unit_id);
                if ($unit) {
                    // unit.name قد يكون JSON
                    $unitName = $this->jsonName($unit->name ?? '');
                }
            }
            if (! $unitName) {
                $unitName = ucfirst((string) $pu->level);
            }

            $key = match ($pu->level) {
                'small' => 'minor',
                'medium' => 'middle',
                'large' => 'major',
                default => strtolower($pu->level ?? 'minor'),
            };

            $options[$key] = $unitName;
            $map[$key] = [
                'price' => (float) ($pu->sale_price ?? 0),
                'uom' => $unitName,
                'unit_id' => (int) ($pu->unit_id ?? 0),
            ];
            if ($pu->is_default && ! $default) {
                $default = $key;
            }
        }

        if (! $default && ! empty($options)) {
            $default = array_key_first($options);
        }

        if (empty($options)) {
            $unitName = __('pos.unit');
            $options = ['base' => $unitName];
            $map = ['base' => ['price' => 0.0, 'uom' => $unitName, 'unit_id' => null]];
            $default = 'base';
        }

        return ['options' => $options, 'map' => $map, 'defaultUnitId' => $default];
    }

    public function selectCategory($categoryId): void
    {
        $this->activeCategoryId = (is_numeric($categoryId) && (int) $categoryId > 0) ? (int) $categoryId : null;
    }

    public function selectCustomerBySearch(): void
    {
        $name = trim($this->customerSearch);
        if ($name === '') {
            return;
        }
        $match = $this->customers->first(fn ($c) => $this->jsonName($c->name) === $name);
        if ($match) {
            $this->customer_id = (int) $match->id;
        }
    }

    public function selectCategoryBySearch(): void
    {
        $name = trim($this->categorySearch);
        if ($name === '' || empty($this->categories)) {
            return;
        }
        $match = collect($this->categories)->first(fn ($cat) => $this->jsonName($cat->name) === $name);
        $this->activeCategoryId = $match ? (int) $match->id : null;
    }

    /* ============== السلة ============== */

    public function addByBarcode(): void
    {
        $code = trim($this->barcode);
        if ($code === '') {
            return;
        }

        $product = collect($this->products)->first(fn ($p) => (string) ($p->barcode ?? '') === $code)
            ?? Product::where('barcode', $code)->first();

        if (! $product) {
            session()->flash('success', __('لم يتم العثور على منتج بهذا الباركود'));
            $this->barcode = '';

            return;
        }

        $this->addProductToCart((int) $product->id);
        $this->barcode = '';
    }

    public function addProductToCart(int $productId): void
    {
        // نجيب المنتج (من الكتالوج الحالي أو من الـ DB)
        $product = collect($this->products)->firstWhere('id', $productId) ?? Product::find($productId);
        if (! $product) {
            return;
        }

        // نقرأ وحدات المنتج ونحدد وحدة الإدراج الافتراضية
        $units = $this->loadUnitOptions($product);
        $unitId = $units['defaultUnitId'];
        $info = $units['map'][$unitId];

        // ✅ لو فيه صف لنفس المنتج ونفس "الوحدة" → نزود الكمية
        $existingIndex = null;
        foreach ($this->rows as $i => $r) {
            if ((int) $r['product_id'] === (int) $productId && ($r['unit_id'] ?? null) === $unitId) {
                $existingIndex = $i;
                break;
            }
        }

        if ($existingIndex !== null) {
            $this->rows[$existingIndex]['qty'] = max(0.01, ((float) $this->rows[$existingIndex]['qty']) + 1);
            $this->recomputeTotals();

            return;
        }

        // ✅ وإلا نضيف صف جديد (وبكده تقدر تكرر نفس الصنف بوحدة مختلفة)
        $pname = $this->productName($product);
        $this->rows[] = [
            'product_id' => (int) $product->id,
            'qty' => 1,
            'unit_id' => $unitId,
            'unit_price' => (float) $info['price'],
            'unit_options' => $units['options'],
            'preview' => [
                'name' => $pname,
                'uom' => $info['uom'],
                'image' => $this->productThumbUrl($product),
                'code' => $product->code ?? null,
                'barcode' => $product->barcode ?? null,
            ],
        ];

        $this->recomputeTotals();
    }

    private function sanitizeQuantities(): void
    {
        foreach ($this->rows as $i => $r) {
            $q = isset($r['qty']) ? (float) $r['qty'] : 0;
            if (! is_numeric($q) || $q <= 0) {
                $q = 0.01;
            }
            $this->rows[$i]['qty'] = round($q, 2);
        }
    }

    public function rowUnitChanged(int $index): void
    {
        if (! array_key_exists($index, $this->rows)) {
            return;
        }

        $row = $this->rows[$index];
        $product = collect($this->products)->firstWhere('id', $row['product_id']) ?? Product::find($row['product_id']);
        if (! $product) {
            return;
        }

        $units = $this->loadUnitOptions($product);
        $unitId = $row['unit_id'] ?? $units['defaultUnitId'];
        if (! isset($units['map'][$unitId])) {
            $unitId = $units['defaultUnitId'];
        }

        $info = $units['map'][$unitId];
        $this->rows[$index]['unit_id'] = $unitId;
        $this->rows[$index]['unit_price'] = (float) $info['price'];
        $this->rows[$index]['preview']['uom'] = $info['uom'];
        // الاسم موجود في preview.name
        $this->recomputeTotals();
    }

    public function incQty(int $index): void
    {
        if (! isset($this->rows[$index])) {
            return;
        }
        $this->rows[$index]['qty'] = max(0.01, ((float) $this->rows[$index]['qty']) + 1);
        $this->recomputeTotals();
    }

    public function decQty(int $index): void
    {
        if (! isset($this->rows[$index])) {
            return;
        }
        $this->rows[$index]['qty'] = max(0.01, ((float) $this->rows[$index]['qty']) - 1);
        $this->recomputeTotals();
    }

    public function removeRow(int $index): void
    {
        if (! isset($this->rows[$index])) {
            return;
        }
        unset($this->rows[$index]);
        $this->rows = array_values($this->rows);
        $this->recomputeTotals();
    }

    public function clearCart(): void
    {
        $this->rows = [];
        $this->coupon_applied = false;
        $this->coupon_value = 0.0;
        $this->coupon_note = '';
        $this->coupon_error = '';
        $this->recomputeTotals();
    }

    /* ============== المجاميع والكوبون ============== */

    private function recomputeTotals(): void
    {
        $sub = 0.0;
        foreach ($this->rows as $r) {
            $sub += (float) ($r['qty'] ?? 0) * (float) ($r['unit_price'] ?? 0);
        }
        $this->subtotal = round($sub, 2);
        $gross = $this->subtotal - (float) $this->discount - (float) $this->coupon_value + (float) $this->tax;
        $this->grand = round(max(0, $gross), 2);
        $this->change_due = round(max(0, (float) $this->amount_paid - $this->grand), 2);
    }

    public function updatedDiscount()
    {
        $this->recomputeTotals();
    }

    public function updatedTax()
    {
        $this->recomputeTotals();
    }

    public function updatedAmountPaid()
    {
        $this->recomputeTotals();
    }

    public function updatedRows()
    {
        $this->sanitizeQuantities();
        $this->recomputeTotals();
    }

    public function applyCoupon(): void
    {
        $this->coupon_error = '';
        $this->coupon_applied = false;
        $this->coupon_value = 0;
        $this->coupon_note = '';

        $code = trim($this->coupon_code);
        if ($code === '') {
            $this->coupon_error = __('يرجى إدخال كود الكوبون');

            return;
        }

        $now = Carbon::now();
        $coupon = Coupon::where('code', $code)
            ->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('start_at')->orWhere('start_at', '<=', $now))
            ->where(fn ($q) => $q->whereNull('end_at')->orWhere('end_at', '>=', $now))
            ->first();

        if (! $coupon) {
            $this->coupon_error = __('الكوبون غير صالح');

            return;
        }

        $value = $coupon->type === 'percentage'
            ? round(($this->subtotal * (float) $coupon->discount_value) / 100, 2)
            : round((float) $coupon->discount_value, 2);

        $this->coupon_value = min($value, $this->subtotal);
        $this->coupon_applied = true;
        $this->coupon_note = $this->jsonName($coupon->name ?? '') ?: $coupon->code;

        $this->recomputeTotals();
    }

    /* ============== حفظ ============== */

    public function save()
    {
        $this->validate();

        if (empty($this->rows)) {
            $this->addError('rows', __('السلة فارغة'));

            return;
        }

        DB::transaction(function () {
            if (blank($this->customer_id) && trim($this->new_customer_name) !== '') {
                $name = ['ar' => $this->new_customer_name, 'en' => $this->new_customer_name];
                $cust = Customer::create(['name' => $name, 'status' => 'active']);
                $this->customer_id = (int) $cust->id;
            }

            $isUpdate = ! empty($this->pos_id);
            $pos = $isUpdate ? Pos::lockForUpdate()->find($this->pos_id) : null;

            $payload = [
                'pos_date' => $this->pos_date,
                'warehouse_id' => (int) $this->warehouse_id,
                'customer_id' => $this->customer_id ? (int) $this->customer_id : null,
                'user_id' => auth()->id(),
                'subtotal' => $this->subtotal,
                'discount' => $this->discount + $this->coupon_value,
                'tax' => $this->tax,
                'grand_total' => $this->grand,
                'notes' => $this->notes_ar,
            ];

            if ($pos) {
                $pos->update($payload + ['status' => $pos->status ?? 'draft']);
            } else {
                $pos = Pos::create($payload + [
                    'pos_no' => $this->generatePosNo(),
                    'status' => 'draft',
                ]);
            }

            $this->pos_id = (int) $pos->id;

            PosLine::where('pos_id', $pos->id)->delete();
            foreach ($this->rows as $r) {
                $product = collect($this->products)->firstWhere('id', $r['product_id']) ?? Product::find($r['product_id']);
                if (! $product) {
                    continue;
                }

                $qty = (float) ($r['qty'] ?? 0);
                $price = (float) ($r['unit_price'] ?? 0);
                $uomText = $r['preview']['uom'] ?? ($r['uom_text'] ?? null);
                $code = $product?->code ?: ($product?->barcode ?: null);

                PosLine::create([
                    'pos_id' => $pos->id,
                    'product_id' => (int) $r['product_id'],
                    'unit_id' => null,
                    'code' => $code,
                    'uom_text' => $uomText,
                    'qty' => $qty,
                    'unit_price' => $price,
                    'line_total' => $qty * $price,
                    'expiry_date' => null,
                    'batch_no' => null,
                    'notes' => null,
                    'warehouse_id' => (int) $this->warehouse_id,
                ]);
            }

            FinanceMovement::create([
                'finance_settings_id' => (int) $this->finance_settings_id,
                'movement_date' => $this->pos_date,
                'direction' => 'in',
                'amount' => $this->grand,
                'currency_id' => (int) $this->currency_id,
                'method' => $this->payment_method === 'card' ? 'bank'
                                         : ($this->payment_method === 'cash' ? 'cash' : 'pos'),
                'doc_no' => $pos->pos_no,
                'reference' => 'POS#'.$pos->id,
                'status' => 'posted',
                'notes' => 'POS sale',
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);
        });

        $this->dispatchBrowserEvent('pos-saved', ['pos_id' => $this->pos_id]);
        $this->clearCart();
        session()->flash('success', __('تم حفظ/تحديث الفاتورة بنجاح'));
    }

    private function generatePosNo(): string
    {
        $date = date('Ymd');
        $nextId = (int) (Pos::max('id') + 1);
        $seq = str_pad((string) ($nextId % 100000), 5, '0', STR_PAD_LEFT);

        return "POS-{$date}-{$seq}";
    }
}
