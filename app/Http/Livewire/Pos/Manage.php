<?php

namespace App\Http\Livewire\Pos;

use App\models\currencies\currencies as Currency;
use App\models\customer\customer as Customer;
use App\models\finance\finance_movement as FinanceMovement;
use App\models\finance\finance_settings as FinanceSettings;
use App\models\inventory\warehouse as Warehouse;
use App\models\offers\coupons as Coupon;
use App\models\offers\offers as Offer;
use App\models\pos\Pos;
use App\models\pos\PosLine;
use App\models\product\category as Category;
use App\models\product\product as Product;
use App\models\service as Service;
use App\models\unit\Unit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Manage extends Component
{
    /* ===================== خصائص عامة ===================== */

    public string $barcode = '';

    public string $filterProductText = '';

    public $activeCategoryId = null;

    public $warehouse_id = null; // المخزن المختار فعليًا

    public string $warehouseSearch = '';   // الحقل الموحّد: "الاسم — (#ID)"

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

    // كوبون
    public string $coupon_code = '';

    public float $coupon_value = 0.0;

    public bool $coupon_applied = false;

    public string $coupon_note = '';

    public string $coupon_error = '';

    // عرض (Offer)
    public $offer_id = null;

    public float $offer_value = 0.0;

    public bool $offer_applied = false;

    public string $offer_note = '';

    public string $offer_error = '';

    public string $payment_method = 'cash'; // cash|card|instapay|wallet

    public $currency_id = null;

    public $finance_settings_id = null;

    public float $amount_paid = 0.0;

    public float $change_due = 0.0;

    /** @var array<int,array> */
    public array $rows = [];

    // تبويب السلة: products | services (للعرض فقط)
    public string $activeCartTab = 'products';

    /* ===================== الخدمات ===================== */

    public $services;              // قائمة الخدمات النشطة

    public $service_id = null;   // الخدمة المختارة

    public string $service_serial = '';

    public float $service_qty = 1.0;

    public float $service_price = 0.0; // يظهر للمستخدم ويمكن تعديله

    public string $serviceQuickSearch = '';

    /* ===================== Lookups ===================== */

    public $products = [];

    public $categories = [];

    public $customers;

    public $warehouses;

    public $currencies;

    public $finSettings;

    public $offers;

    /** تبويب التصفّح في اليسار: products | services */
    public string $browseTab = 'products';

    /** بحث نصي عن الخدمات في تاب الخدمات / قائمة الاختيار */
    public string $serviceSearch = '';

    // مخزون متاح لكل منتج بالمخزن الحالي
    public array $stockBalances = [];

    public $pos_id = null;

    /**
     * قواعد أساسية، وسيتم تعديلها ديناميكيًا في دالة rules()
     */
    protected array $rules = [
        'warehouse_id' => 'nullable|integer',
        'customer_id' => 'nullable|integer',
        'new_customer_name' => 'nullable|string|max:255',
        'pos_date' => 'required|date',
        'discount' => 'nullable|numeric|min:0',
        'tax' => 'nullable|numeric|min:0',
        'rows' => 'array|min:1',
        'rows.*.product_id' => 'nullable|integer',   // يسمح بصفوف الخدمات بدون product_id
        'rows.*.qty' => 'required|numeric|min:0.01',
        'rows.*.unit_price' => 'required|numeric|min:0',
        'payment_method' => 'required|in:cash,card,instapay,wallet',
        'currency_id' => 'required|integer',
        'finance_settings_id' => 'required|integer',
        'amount_paid' => 'nullable|numeric|min:0',
        'offer_id' => 'nullable|integer',
    ];

    /**
     * ✅ قواعد ديناميكية:
     * - لو في منتج واحد على الأقل في السلة ⇒ المخزن إجباري
     * - لو السلة خدمات فقط ⇒ المخزن اختياري
     */
    public function rules(): array
    {
        $rules = $this->rules;

        if ($this->hasProductRow()) {
            $rules['warehouse_id'] = 'required|integer';
        } else {
            $rules['warehouse_id'] = 'nullable|integer';
        }

        return $rules;
    }

    public function mount($id = null, ?int $posId = null): void
    {
        $this->pos_id = $posId ?? (is_numeric($id) ? (int) $id : null);
        $this->pos_date = Carbon::today()->toDateString();

        // بداية التصفح على المنتجات
        $this->browseTab = 'products';
        $this->serviceSearch = '';

        // Warehouses
        $this->warehouses = Warehouse::query()
            ->select(['id', 'name'])
            ->orderBy('id')
            ->get()
            ->map(function ($w) {
                $w->label = $this->warehouseLabel($w);

                return $w;
            });

        // Customers / currencies / treasury / offers
        $this->customers = Customer::query()->latest('id')->limit(500)->get();
        $this->currencies = Currency::query()->orderBy('id')->get();
        $this->finSettings = FinanceSettings::query()->where('is_available', 1)->orderBy('id')->get();
        $this->offers = Offer::query()->where('status', 'active')->orderBy('priority')->get();

        // Services (إدارة الخدمات)
        $this->services = Service::query()
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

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
                    $lineProductIds = $pos->lines->pluck('product_id')->filter()->all();
                    $missingIds = array_diff($lineProductIds, collect($this->products)->pluck('id')->all());
                    if (! empty($missingIds)) {
                        $extra = Product::whereIn('id', $missingIds)->get();
                        $this->products = collect($this->products)->merge($extra)->unique('id')->values()->all();
                    }
                }

                $this->rows = [];
                foreach ($pos->lines as $line) {
                    // لو السطر خدمة (نكتشفها من النوتس)
                    if (Str::startsWith((string) $line->notes, 'service_id:')) {
                        $serviceId = null;
                        $serial = null;

                        // notes: service_id:XX;serial:YY;name:ZZ
                        if (preg_match('/service_id:(\d+);/u', (string) $line->notes, $m)) {
                            $serviceId = (int) $m[1];
                        }
                        if (preg_match('/serial:([^;]+);/u', (string) $line->notes, $m)) {
                            $serial = $m[1];
                        }

                        $srv = $serviceId ? $this->services->firstWhere('id', $serviceId) : null;
                        $sName = $srv ? $this->serviceName($srv) : null;
                        if (! $sName) {
                            $sName = __('pos.service');
                        }

                        $this->rows[] = [
                            'type' => 'service',
                            'service_id' => $serviceId,
                            'serial' => $serial,
                            'product_id' => null,
                            'qty' => (float) $line->qty,
                            'unit_id' => null,
                            'unit_price' => (float) $line->unit_price,
                            'unit_options' => [],
                            'preview' => [
                                'name' => $sName,
                                'uom' => __('pos.service_uom') ?? 'خدمة',
                                'image' => null,
                                'code' => $srv->code ?? null,
                                'barcode' => null,
                            ],
                        ];

                        continue;
                    }

                    // سطر منتج عادي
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
                        'type' => 'product',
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

    /* ================= Helpers: أسماء / JSON ================= */

    // اسم المنتج
    protected function productName(?Product $p): string
    {
        if (! $p) {
            return '';
        }

        $locale = app()->getLocale() ?: 'ar';

        $val = $locale === 'en'
            ? (string) ($p->name_en ?? '')
            : (string) ($p->name_ar ?? '');

        if (trim($val) === '') {
            $val = $locale === 'en'
                ? (string) ($p->name_ar ?? '')
                : (string) ($p->name_en ?? '');
        }

        if (trim($val) !== '') {
            return $val;
        }

        $val = $this->jsonName($p->name ?? '');
        if (trim($val) !== '') {
            return $val;
        }

        return (string) ($p->code ?? $p->barcode ?? __('pos.product'));
    }

    // اسم الخدمة من name_ar / name_en
    protected function serviceName($srv): string
    {
        if (! $srv) {
            return '';
        }

        $locale = app()->getLocale() ?: 'ar';

        $val = $locale === 'en'
            ? (string) ($srv->name_en ?? '')
            : (string) ($srv->name_ar ?? '');

        if (trim($val) === '') {
            $val = $locale === 'en'
                ? (string) ($srv->name_ar ?? '')
                : (string) ($srv->name_en ?? '');
        }

        if (trim($val) !== '') {
            return $val;
        }

        return (string) ($srv->code ?? '');
    }

    protected function warehouseLabel($w): string
    {
        $label = $this->jsonName($w->name ?? '');
        if (trim($label) !== '') {
            return $label;
        }

        if (isset($w->name_ar) || isset($w->name_en)) {
            $locale = app()->getLocale() ?: 'ar';
            $label = $locale === 'en'
                ? (string) ($w->name_en ?? '')
                : (string) ($w->name_ar ?? '');
            if (trim($label) !== '') {
                return $label;
            }
        }

        return 'المخزن #'.(string) ($w->id ?? '');
    }

    protected function jsonName($raw): string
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

    protected function setWarehouseSearchText(): void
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

        $this->warehouseSearch = ($label !== '' ? ($label.' — ') : '').'(#'.$wid.')';
    }

    /* ============== تغيّر اختيار المخزن / العميل / ... ============== */

    public function updatedWarehouseId($value): void
    {
        $this->warehouse_id = (is_numeric($value) && (int) $value > 0) ? (int) $value : null;

        if ($this->warehouse_id === null) {
            $this->products = [];
            $this->categories = [];
            $this->activeCategoryId = null;
            $this->warehouseSearch = '';
            $this->stockBalances = [];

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
            $this->stockBalances = [];
        }
    }

    public function updatedCustomerId($value): void
    {
        $this->customer_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
        $this->loadLastServicePrice();
    }

    public function updatedCurrencyId($value): void
    {
        $this->currency_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
    }

    public function updatedFinanceSettingsId($value): void
    {
        $this->finance_settings_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
    }

    public function updatedOfferId($value): void
    {
        $this->offer_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
        $this->applySelectedOffer();
    }

    public function updatedServiceId($value): void
    {
        $this->service_id = is_numeric($value) && (int) $value > 0 ? (int) $value : null;
        $this->service_qty = 1.0;

        if ($this->service_id) {
            $srv = $this->services->firstWhere('id', $this->service_id);
            if ($srv) {
                // 👈 السعر الافتراضي من عمود sale_price ويمكن تعديله من input
                $this->service_price = (float) ($srv->sale_price ?? 0);
            }
        }

        $this->loadLastServicePrice();
    }

    /* ============== تحميل كتالوج المخزن والمخزون ============== */

    private function reloadCatalogForWarehouse(): void
    {
        $wid = (int) ($this->warehouse_id ?? 0);

        $prodIds = DB::table('warehouse_product')
            ->where('warehouse_id', $wid)
            ->pluck('product_id')
            ->unique()
            ->values()
            ->all();

        $this->products = Product::whereIn('id', $prodIds)->orderBy('id')->get();

        $catIds = Product::whereIn('id', $prodIds)
            ->whereNotNull('department_id')
            ->pluck('department_id')
            ->unique()
            ->values();

        $this->categories = Category::whereIn('id', $catIds)->orderBy('id')->get();

        $this->reloadStockBalances();
    }

    private function reloadStockBalances(): void
    {
        $wid = (int) ($this->warehouse_id ?? 0);

        $this->stockBalances = [];

        if ($wid <= 0) {
            return;
        }

        $rows = DB::table('product_store_balances')
            ->select('product_id', DB::raw('SUM(quantity) as qty'))
            ->where('store_id', $wid)
            ->where('status', 'active')
            ->groupBy('product_id')
            ->get();

        foreach ($rows as $row) {
            $this->stockBalances[(int) $row->product_id] = (float) $row->qty;
        }
    }

    /* ============== العرض ============== */

    public function render()
    {
        // تأمين اسم المنتج داخل الصفوف (لو ناقص)
        foreach ($this->rows as $i => $r) {
            if (($r['type'] ?? 'product') === 'product'
                && empty($r['preview']['name'])
                && ! empty($r['product_id'])
            ) {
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
            'offers' => $this->offers,
            'catalogProducts' => null,
            'stockBalances' => $this->stockBalances,
            'services' => $this->services,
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
                'factor' => (float) ($pu->conversion_rate ?? 1),
            ];

            if (! $default && ! empty($pu->is_default)) {
                $default = $key;
            }
        }

        if (! $default && ! empty($options)) {
            $default = array_key_first($options);
        }

        if (empty($options)) {
            $unitName = __('pos.unit');
            $options = ['base' => $unitName];
            $map = ['base' => ['price' => 0.0, 'uom' => $unitName, 'unit_id' => null, 'factor' => 1]];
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
        $term = trim($this->customerSearch);
        if ($term === '') {
            return;
        }

        $match = $this->customers->first(function ($c) use ($term) {
            $name = $this->jsonName($c->name);
            $phone = (string) ($c->phone ?? '');

            return Str::contains($name, $term) || ($phone !== '' && Str::contains($phone, $term));
        });

        if ($match) {
            $this->customer_id = (int) $match->id;
            $this->loadLastServicePrice();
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

    public function selectServiceBySearch(): void
    {
        $term = trim($this->serviceQuickSearch);
        if ($term === '' || empty($this->services)) {
            return;
        }

        $match = collect($this->services)->first(function ($srv) use ($term) {
            $name = $this->serviceName($srv);
            $code = (string) ($srv->code ?? '');
            $hay = mb_strtolower($name.' '.$code);
            $txt = mb_strtolower($term);

            return Str::contains($hay, $txt);
        });

        if ($match) {
            $this->service_id = (int) $match->id;
            // نعيد استخدام منطق ضبط السعر عند اختيار الخدمة
            $this->updatedServiceId($this->service_id);
        }
    }
    /* ============== السلة: بالباركود / منتج / خدمة ============== */

    public function addByBarcode(): void
    {
        $code = trim((string) $this->barcode);

        if ($code === '') {
            return;
        }

        // 1️⃣ جرّب الأول هل الباركود تابع لخدمة (بدون شرط مخزن)
        $service = collect($this->services ?? [])->first(function ($srv) use ($code) {
            $srvCode = $srv->code ?? null;
            $srvBarcode = $srv->barcode ?? null;

            return $srvCode === $code || $srvBarcode === $code;
        });

        if ($service) {
            // مجرد اختيار الخدمة في نموذج الخدمات
            $this->service_id = $service->id;
            $this->service_qty = 1.0;
            $this->service_price = (float) ($service->sale_price ?? 0); // 👈 من sale_price
            $this->service_serial = '';

            $this->browseTab = 'services';
            $this->barcode = '';

            // فوكس على حقل سيريال الخدمة لو موجود
            $this->dispatchBrowserEvent('focus-service-serial');

            return;
        }

        // 2️⃣ لو مش خدمة → نروح للمنتجات
        $product = Product::query()
            ->where('barcode', $code)
            ->orWhere('code', $code)
            ->first();

        if (! $product) {
            session()->flash('error', __('pos.product_not_found_by_barcode') ?? 'لا يوجد منتج بهذا الباركود.');
            $this->dispatchBrowserEvent('focus-barcode');

            return;
        }

        $this->addProductToCart($product->id);

        $this->browseTab = 'products';
        $this->barcode = '';
        $this->dispatchBrowserEvent('focus-barcode');
    }

    public function addProductToCart(int $productId): void
    {
        $product = collect($this->products)->firstWhere('id', $productId) ?? Product::find($productId);
        if (! $product) {
            return;
        }

        // ✅ لو فيه مخزن مختار → نفحص الرصيد
        if (! empty($this->warehouse_id)) {
            $available = (float) ($this->stockBalances[$product->id] ?? 0);
            if ($available <= 0) {
                session()->flash('error', __('pos.no_stock_for_product') ?? 'لا يوجد رصيد متاح لهذا المنتج في المخزن المختار.');

                return;
            }
        }

        $units = $this->loadUnitOptions($product);
        $unitId = $units['defaultUnitId'];
        $info = $units['map'][$unitId];

        $existingIndex = null;
        foreach ($this->rows as $i => $r) {
            if (
                ($r['type'] ?? 'product') === 'product'
                && (int) ($r['product_id'] ?? 0) === (int) $productId
                && ($r['unit_id'] ?? null) === $unitId
            ) {
                $existingIndex = $i;
                break;
            }
        }

        if ($existingIndex !== null) {
            $this->rows[$existingIndex]['qty'] = max(0.01, ((float) $this->rows[$existingIndex]['qty']) + 1);
            $this->recomputeTotals();

            return;
        }

        $pname = $this->productName($product);
        $this->rows[] = [
            'type' => 'product',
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
        $this->activeCartTab = 'products';
    }

    public function addServiceToCart(): void
    {
        $this->resetErrorBag('service_serial');

        $this->validate([
            'service_id' => 'required|integer',
            'service_serial' => 'nullable|string|max:190',
            'service_qty' => 'required|numeric|min:0.01',
            'service_price' => 'required|numeric|min:0',
        ]);

        // منع تكرار السيريال داخل نفس الفاتورة
        foreach ($this->rows as $r) {
            if (($r['type'] ?? 'product') === 'service' && ($r['serial'] ?? '') === $this->service_serial) {
                $this->addError('service_serial', __('pos.service_serial_used_in_invoice') ?? 'تم استخدام هذا السيريال بالفعل في هذه الفاتورة.');

                return;
            }
        }

        // منع تكرار السيريال في فواتير سابقة (باستخدام notes)
        $tag = 'serial:'.$this->service_serial.';';
        $exists = PosLine::query()
            ->whereNotNull('notes')
            ->where('notes', 'like', '%'.$tag.'%')
            ->exists();

        if ($exists) {
            $this->addError('service_serial', __('pos.service_serial_used_before') ?? 'تم استخدام هذا السيريال من قبل ولا يمكن استخدامه مرة أخرى.');

            return;
        }

        $srv = $this->services->firstWhere('id', (int) $this->service_id);
        if (! $srv) {
            $this->addError('service_id', __('pos.choose_service_first') ?? 'برجاء اختيار الخدمة.');

            return;
        }

        $name = $this->serviceName($srv);
        if ($name === '') {
            $name = __('pos.service');
        }

        $this->rows[] = [
            'type' => 'service',
            'service_id' => (int) $this->service_id,
            'serial' => $this->service_serial,
            'product_id' => null,
            'qty' => (float) $this->service_qty,
            'unit_id' => null,
            'unit_price' => (float) $this->service_price,
            'unit_options' => [],
            'preview' => [
                'name' => $name,
                'uom' => __('pos.service_uom') ?? 'خدمة',
                'image' => null,
                'code' => $srv->code ?? null,
                'barcode' => null,
            ],
        ];

        $this->recomputeTotals();
        $this->activeCartTab = 'services';

        // نفرّغ الحقول (ونترك السعر كآخر سعر)
        $this->service_serial = '';
        $this->service_qty = 1.0;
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

    /**
     * هل يوجد سطر واحد على الأقل من نوع "منتج" في السلة؟
     */
    private function hasProductRow(): bool
    {
        foreach ($this->rows as $r) {
            if (($r['type'] ?? 'product') === 'product' && ! empty($r['product_id'])) {
                return true;
            }
        }

        return false;
    }

    public function rowUnitChanged(int $index): void
    {
        if (! array_key_exists($index, $this->rows)) {
            return;
        }

        $row = $this->rows[$index];

        if (($row['type'] ?? 'product') === 'service') {
            return;
        }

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

        $this->offer_id = null;
        $this->offer_applied = false;
        $this->offer_value = 0.0;
        $this->offer_note = '';
        $this->offer_error = '';

        $this->recomputeTotals();
    }

    /* ============== المجاميع ============== */

    private function recomputeTotals(): void
    {
        $sub = 0.0;
        foreach ($this->rows as $r) {
            $sub += (float) ($r['qty'] ?? 0) * (float) ($r['unit_price'] ?? 0);
        }
        $this->subtotal = round($sub, 2);

        $gross = $this->subtotal
            - (float) $this->discount
            - (float) $this->coupon_value
            - (float) $this->offer_value
            + (float) $this->tax;

        $this->grand = round(max(0, $gross), 2);
        $this->change_due = round(max(0, (float) $this->amount_paid - $this->grand), 2);
    }

    public function updatedDiscount($value): void
    {
        $this->recomputeTotals();
    }

    public function updatedTax($value): void
    {
        $this->recomputeTotals();
    }

    public function updatedAmountPaid($value): void
    {
        $this->recomputeTotals();
    }

    public function updatedRows($value): void
    {
        $this->sanitizeQuantities();
        $this->recomputeTotals();
    }

    /* ============== كوبون / عروض ============== */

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
            ->where(function ($q) use ($now) {
                $q->whereNull('start_at')->orWhere('start_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_at')->orWhere('end_at', '>=', $now);
            })
            ->first();

        if (! $coupon) {
            $this->coupon_error = __('الكوبون غير صالح');

            return;
        }

        if (! is_null($coupon->max_total_uses) && $coupon->max_total_uses > 0 && $coupon->used_count >= $coupon->max_total_uses) {
            $this->coupon_error = __('تم الوصول للحد الأقصى لاستخدام هذا الكوبون');

            return;
        }

        $value = $coupon->type === 'percentage'
            ? round(($this->subtotal * (float) $coupon->discount_value) / 100, 2)
            : round((float) $coupon->discount_value, 2);

        if (! is_null($coupon->max_discount_per_order ?? null)) {
            $value = min($value, (float) $coupon->max_discount_per_order);
        }

        $this->coupon_value = min($value, $this->subtotal);
        $this->coupon_applied = $this->coupon_value > 0;
        $this->coupon_note = $this->jsonName($coupon->name ?? '') ?: $coupon->code;

        $this->recomputeTotals();
    }

    private function applySelectedOffer(): void
    {
        $this->offer_error = '';
        $this->offer_applied = false;
        $this->offer_value = 0;
        $this->offer_note = '';

        if (! $this->offer_id) {
            $this->recomputeTotals();

            return;
        }

        $offer = $this->offers->firstWhere('id', $this->offer_id) ?? Offer::find($this->offer_id);
        if (! $offer || $offer->status !== 'active') {
            $this->offer_error = __('العرض غير صالح');
            $this->offer_id = null;
            $this->recomputeTotals();

            return;
        }

        $now = Carbon::now();

        if ($offer->start_at && $offer->start_at > $now) {
            $this->offer_error = __('العرض لم يبدأ بعد');
            $this->offer_id = null;
            $this->recomputeTotals();

            return;
        }

        if ($offer->end_at && $offer->end_at < $now) {
            $this->offer_error = __('العرض منتهي');
            $this->offer_id = null;
            $this->recomputeTotals();

            return;
        }

        if (! empty($offer->days_of_week)) {
            $days = is_string($offer->days_of_week)
                ? json_decode($offer->days_of_week, true)
                : $offer->days_of_week;

            if (is_array($days) && ! empty($days)) {
                $todayName = strtolower($now->format('D')); // mon,tue,...
                if (! in_array($todayName, array_map('strtolower', $days), true)) {
                    $this->offer_error = __('العرض غير متاح اليوم');
                    $this->offer_id = null;
                    $this->recomputeTotals();

                    return;
                }
            }
        }

        $value = 0.0;
        switch ($offer->type) {
            case 'percentage':
                $value = round(($this->subtotal * (float) $offer->discount_value) / 100, 2);
                break;

            case 'fixed':
                $value = round((float) $offer->discount_value, 2);
                break;

            default:
                $value = 0.0;
                break;
        }

        if (! is_null($offer->max_discount_per_order)) {
            $value = min($value, (float) $offer->max_discount_per_order);
        }

        $this->offer_value = min($value, $this->subtotal);
        $this->offer_applied = $this->offer_value > 0;
        $this->offer_note = $this->jsonName($offer->name ?? '') ?: $offer->code;

        $this->recomputeTotals();
    }

    /* ============== خصم المخزون من product_store_balances ============== */

    private function deductStockForCurrentRows(): void
    {
        $wid = (int) ($this->warehouse_id ?? 0);
        if ($wid <= 0) {
            return;
        }

        foreach ($this->rows as $r) {
            if (($r['type'] ?? 'product') === 'service') {
                // الخدمات لا تخصم من المخزون
                continue;
            }

            $productId = (int) ($r['product_id'] ?? 0);
            $qty = (float) ($r['qty'] ?? 0);

            if ($productId <= 0 || $qty <= 0) {
                continue;
            }

            $product = collect($this->products)->firstWhere('id', $productId) ?? Product::find($productId);
            if (! $product) {
                continue;
            }

            $units = $this->loadUnitOptions($product);
            $unitId = $r['unit_id'] ?? $units['defaultUnitId'];
            if (! isset($units['map'][$unitId])) {
                $unitId = $units['defaultUnitId'];
            }

            $factor = (float) ($units['map'][$unitId]['factor'] ?? 1);
            $needBase = $qty * $factor;
            $remaining = $needBase;

            $batches = DB::table('product_store_balances')
                ->where('store_id', $wid)
                ->where('product_id', $productId)
                ->where('status', 'active')
                ->orderBy('expiry_date')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($batches as $batch) {
                if ($remaining <= 0) {
                    break;
                }

                $batchQty = (float) $batch->quantity;
                if ($batchQty <= 0) {
                    continue;
                }

                $take = min($batchQty, $remaining);
                $newQty = $batchQty - $take;

                DB::table('product_store_balances')
                    ->where('id', $batch->id)
                    ->update([
                        'quantity' => $newQty,
                        'last_movement_at' => now(),
                        'updated_at' => now(),
                    ]);

                $remaining -= $take;
            }

            if ($remaining > 0.000001) {
                throw new \RuntimeException('INSUFFICIENT_STOCK_PRODUCT_'.$productId);
            }
        }
    }

    /* ============== آخر سعر خدمة لنفس العميل ============== */

    private function loadLastServicePrice(): void
    {
        if (! $this->service_id || ! $this->customer_id) {
            return;
        }

        $pattern = 'service_id:'.$this->service_id.';';

        $last = PosLine::query()
            ->join('pos', 'pos.id', '=', 'pos_lines.pos_id')
            ->where('pos.customer_id', $this->customer_id)
            ->whereNotNull('pos_lines.notes')
            ->where('pos_lines.notes', 'like', $pattern.'%')
            ->orderByDesc('pos_lines.id')
            ->select('pos_lines.unit_price')
            ->first();

        if ($last) {
            $this->service_price = (float) $last->unit_price;
        }
    }

    /* ============== أكواد مساعدة أخرى ============== */

    private function generateCustomerCode(): string
    {
        $lastId = (int) (Customer::max('id') ?? 0);
        $next = $lastId + 1;

        return 'CUST-'.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    public function newInvoice()
    {
        $this->clearCart();
        $this->pos_id = null;
        $this->amount_paid = 0;
        $this->change_due = 0;
        $this->notes_ar = '';
        $this->discount = 0;
        $this->tax = 0;
        $this->coupon_code = '';
        $this->offer_id = null;
        $this->activeCartTab = 'products';
        $this->recomputeTotals();
    }

    /* ============== حفظ الفاتورة ============== */

    public function save()
    {
        $this->sanitizeQuantities();

        $hasProduct = $this->hasProductRow();

        // ✅ لو فيه منتجات لازم مخزن
        if ($hasProduct && empty($this->warehouse_id)) {
            $this->addError('warehouse_id', __('برجاء اختيار المخزن للمنتجات في الفاتورة'));

            return;
        }

        $this->validate();

        if (empty($this->rows)) {
            $this->addError('rows', __('السلة فارغة'));

            return;
        }

        try {
            DB::transaction(function () use ($hasProduct) {
                // عميل جديد سريع
                if (blank($this->customer_id) && trim($this->new_customer_name) !== '') {
                    $name = $this->new_customer_name;

                    $cust = Customer::create([
                        'code' => $this->generateCustomerCode(),
                        'name' => $name,
                        'type' => 'person',
                        'status' => 'active',
                        'user_id' => auth()->id(),
                    ]);

                    $this->customer_id = (int) $cust->id;
                }

                $isUpdate = ! empty($this->pos_id);
                $pos = $isUpdate
                    ? Pos::lockForUpdate()->find($this->pos_id)
                    : null;

                $payload = [
                    'pos_date' => $this->pos_date,
                    'warehouse_id' => $hasProduct ? (int) $this->warehouse_id : null, // خدمات فقط ⇒ null
                    'customer_id' => $this->customer_id ? (int) $this->customer_id : null,
                    'user_id' => auth()->id(),
                    'subtotal' => $this->subtotal,
                    'discount' => $this->discount + $this->coupon_value + $this->offer_value,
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
                    $type = $r['type'] ?? 'product';

                    // 🔹 سطر خدمة
                    if ($type === 'service') {
                        $qty = (float) ($r['qty'] ?? 0);
                        $price = (float) ($r['unit_price'] ?? 0);
                        if ($qty <= 0) {
                            continue;
                        }

                        $name = $r['preview']['name'] ?? __('pos.service');
                        $serial = $r['serial'] ?? null;
                        $serviceId = $r['service_id'] ?? null;
                        $code = $serial ?: ($r['preview']['code'] ?? null);

                        $notes = 'service_id:'.(int) $serviceId.';serial:'.(string) $serial.';name:'.$name;

                        PosLine::create([
                            'pos_id' => $pos->id,
                            'product_id' => null,
                            'unit_id' => null,
                            'code' => $code,
                            'uom_text' => __('pos.service_uom') ?? 'خدمة',
                            'qty' => $qty,
                            'unit_price' => $price,
                            'line_total' => $qty * $price,
                            'expiry_date' => null,
                            'batch_no' => null,
                            'notes' => $notes,
                            'warehouse_id' => $hasProduct ? (int) $this->warehouse_id : null,
                        ]);

                        continue;
                    }

                    // 🔹 سطر منتج
                    $product = collect($this->products)->firstWhere('id', $r['product_id'])
                        ?? Product::find($r['product_id']);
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

                // ✅ خصم الكميات من المخزون في حالة وجود منتجات فقط
                if ($hasProduct) {
                    $this->deductStockForCurrentRows();
                }

                // حركة مالية
                FinanceMovement::create([
                    'finance_settings_id' => (int) $this->finance_settings_id,
                    'movement_date' => $this->pos_date,
                    'direction' => 'in',
                    'amount' => $this->grand,
                    'currency_id' => (int) $this->currency_id,
                    'method' => $this->payment_method === 'card'
                        ? 'bank'
                        : ($this->payment_method === 'cash' ? 'cash' : 'pos'),
                    'doc_no' => $pos->pos_no,
                    'reference' => 'POS#'.$pos->id,
                    'status' => 'posted',
                    'notes' => 'POS sale',
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            });
        } catch (\RuntimeException $e) {
            if (strpos($e->getMessage(), 'INSUFFICIENT_STOCK_PRODUCT_') === 0) {
                $this->addError('rows', __('لا توجد كمية كافية في المخزن لبعض الأصناف'));

                return;
            }

            throw $e;
        }

        $this->reloadStockBalances();

        $this->dispatchBrowserEvent('pos-saved', ['pos_id' => $this->pos_id]);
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
