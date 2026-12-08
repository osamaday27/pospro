<?php

namespace Database\Seeders;

use App\models\finance\finance_movement as FinanceMovement;
use App\models\finance\finance_receipt as FinanceReceipt;
use App\models\purchases\purchase_line as PurchaseLine;
use App\models\purchases\purchases as Purchase;
use App\Services\Inventory\StoreBalanceService;
use App\Services\Pos\PosSaleService;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * بيانات تجريبية: 10 سجلات لكل موديول — محل إلكترونيات وكمبيوتر في السوق المصري.
 *
 * التشغيل:  php artisan db:seed --class=DemoDataSeeder
 *
 * - المشتريات والمبيعات والتحويلات تمر عبر الخدمات الحقيقية (StoreBalanceService / PosSaleService)
 *   فتتطابق الأرصدة وحركات المخزن والخزينة تماماً كما لو أُدخلت من الشاشات.
 * - الأسعار بالجنيه المصري وتقريبية لأغراض العرض فقط.
 * - آمن للتشغيل أكثر من مرة: يتوقف لو وجد البيانات التجريبية موجودة.
 */
class DemoDataSeeder extends Seeder
{
    private int $userId;

    private Carbon $now;

    /** @var array<string,int> */
    private array $units = [];

    private array $ids = [];

    public function run(): void
    {
        if (DB::table('products')->where('code', 'EL-1001')->exists()) {
            $this->command?->warn('البيانات التجريبية موجودة بالفعل — لم يتم إضافة شيء.');

            return;
        }

        $this->now = now();
        $this->userId = $this->actingUser();

        DB::transaction(function () {
            $this->seedLocations();
            $this->seedCurrencies();
            $this->seedBranchesAndWarehouses();
            $this->seedUnits();
            $this->seedCategories();
            $this->seedSuppliers();
            $this->seedProducts();
            $this->seedCustomers();
            $this->seedServices();
            $this->seedCashboxes();
            $this->seedOffersAndCoupons();
            $this->seedPurchases();
            $this->seedTransfers();
            $this->seedSales();
            $this->seedFinanceReceipts();
            $this->seedHandovers();
        });

        $this->command?->info('✅ تم إنشاء البيانات التجريبية (10 سجلات لكل موديول).');
    }

    /* ===================================================================== */

    private function actingUser(): int
    {
        $user = User::where('email', 'admin@admin.com')->first() ?? User::first();

        if (! $user) {
            $this->call(SecuritySeeder::class);
            $user = User::where('email', 'admin@admin.com')->firstOrFail();
        }

        Auth::login($user);   // الخدمات تسجّل المستخدم المنفّذ للحركة

        return (int) $user->id;
    }

    private function tr(string $ar, string $en): string
    {
        return json_encode(['ar' => $ar, 'en' => $en], JSON_UNESCAPED_UNICODE);
    }

    private function insert(string $table, array $row): int
    {
        return DB::table($table)->insertGetId($row + ['created_at' => $this->now, 'updated_at' => $this->now]);
    }

    /* ======================== الأماكن ======================== */

    private function seedLocations(): void
    {
        $countries = [
            ['مصر', 'Egypt', 'EG'], ['السعودية', 'Saudi Arabia', 'SA'], ['الإمارات', 'UAE', 'AE'],
            ['الصين', 'China', 'CN'], ['تايوان', 'Taiwan', 'TW'], ['كوريا الجنوبية', 'South Korea', 'KR'],
            ['اليابان', 'Japan', 'JP'], ['الولايات المتحدة', 'United States', 'US'], ['ألمانيا', 'Germany', 'DE'],
            ['تركيا', 'Turkey', 'TR'],
        ];
        foreach ($countries as [$ar, $en, $code]) {
            $this->ids['country'][] = $this->insert('country', [
                'name' => $this->tr($ar, $en), 'code' => $code, 'status' => 'active', 'user_add' => $this->userId,
            ]);
        }
        $egypt = $this->ids['country'][0];

        // محافظة ← مدينة ← منطقة
        $places = [
            ['القاهرة', 'Cairo', 'مدينة نصر', 'Nasr City', 'عباس العقاد', 'Abbas El Akkad'],
            ['الجيزة', 'Giza', 'الدقي', 'Dokki', 'شارع التحرير', 'Tahrir St.'],
            ['الإسكندرية', 'Alexandria', 'سموحة', 'Smouha', 'فوزي معاذ', 'Fawzy Moaz'],
            ['الدقهلية', 'Dakahlia', 'المنصورة', 'Mansoura', 'المشاية', 'El Mashaya'],
            ['الشرقية', 'Sharqia', 'الزقازيق', 'Zagazig', 'القومية', 'El Qawmeya'],
            ['القليوبية', 'Qalyubia', 'بنها', 'Banha', 'الفلل', 'El Felal'],
            ['الغربية', 'Gharbia', 'طنطا', 'Tanta', 'شارع البحر', 'El Bahr St.'],
            ['أسيوط', 'Assiut', 'أسيوط', 'Assiut', 'شارع الجمهورية', 'Gomhoreya St.'],
            ['المنيا', 'Minya', 'المنيا', 'Minya', 'كورنيش النيل', 'Nile Corniche'],
            ['بورسعيد', 'Port Said', 'بورفؤاد', 'Port Fouad', 'الحي الأول', 'District 1'],
        ];
        foreach ($places as [$gAr, $gEn, $cAr, $cEn, $aAr, $aEn]) {
            $gov = $this->insert('governorate', ['name' => $this->tr($gAr, $gEn), 'country_id' => $egypt, 'status' => 'active', 'user_add' => $this->userId]);
            $city = $this->insert('city', ['name' => $this->tr($cAr, $cEn), 'country_id' => $egypt, 'governorate_ides' => $gov, 'status' => 'active', 'user_add' => $this->userId]);
            $area = $this->insert('area', ['name' => $this->tr($aAr, $aEn), 'country_id' => $egypt, 'governorate_ides' => $gov, 'city_id' => $city, 'status' => 'active', 'user_add' => $this->userId]);
            $this->ids['places'][] = compact('gov', 'city', 'area') + ['label' => "$cAr - $gAr", 'area_ar' => $aAr];
        }
    }

    /* ======================== العملات ======================== */

    private function seedCurrencies(): void
    {
        $currencies = [
            ['EGP', 'جنيه مصري', 'Egyptian Pound', 'ج.م', 1, true],
            ['USD', 'دولار أمريكي', 'US Dollar', '$', 48.50, false],
            ['EUR', 'يورو', 'Euro', '€', 52.80, false],
            ['SAR', 'ريال سعودي', 'Saudi Riyal', 'ر.س', 12.93, false],
            ['AED', 'درهم إماراتي', 'UAE Dirham', 'د.إ', 13.20, false],
            ['GBP', 'جنيه إسترليني', 'British Pound', '£', 61.40, false],
            ['CNY', 'يوان صيني', 'Chinese Yuan', '¥', 6.70, false],
            ['KWD', 'دينار كويتي', 'Kuwaiti Dinar', 'د.ك', 157.60, false],
            ['JPY', 'ين ياباني', 'Japanese Yen', '¥', 0.32, false],
            ['TRY', 'ليرة تركية', 'Turkish Lira', '₺', 1.42, false],
        ];

        if (DB::table('currencies')->where('code', 'EGP')->exists()) {
            $currencies = array_values(array_filter($currencies, fn ($c) => ! DB::table('currencies')->where('code', $c[0])->exists()));
        }

        foreach ($currencies as [$code, $ar, $en, $symbol, $rate, $default]) {
            $this->insert('currencies', [
                'code' => $code, 'name' => $this->tr($ar, $en), 'symbol' => $symbol, 'decimal_places' => 2,
                'thousand_separator' => ',', 'decimal_separator' => '.', 'exchange_rate' => $rate,
                'is_default' => $default && ! DB::table('currencies')->where('is_default', 1)->exists(),
                'status' => 'active', 'created_by' => $this->userId,
            ]);
        }

        $this->ids['egp'] = (int) DB::table('currencies')->where('code', 'EGP')->value('id');
    }

    /* ======================== الفروع والمخازن ======================== */

    private function seedBranchesAndWarehouses(): void
    {
        foreach ($this->ids['places'] as $i => $place) {
            $n = $i + 1;
            [$cityAr] = explode(' - ', $place['label']);

            $branch = $this->insert('branches', [
                'name' => $this->tr("فرع $cityAr", "Branch $n"),
                'address' => $place['area_ar'] . '، ' . $place['label'],
                'status' => 'active',
            ]);
            $this->ids['branch'][] = $branch;

            $this->ids['warehouse'][] = $this->insert('warehouses', [
                'name' => $this->tr($n === 1 ? 'المخزن الرئيسي - مدينة نصر' : "مخزن فرع $cityAr", $n === 1 ? 'Main Warehouse' : "Warehouse $n"),
                'code' => sprintf('WH-%02d', $n),
                'branch_id' => $branch,
                'status' => 'active',
                'warehouse_type' => $n === 1 ? 'main' : 'sub',
                'country_id' => $this->ids['country'][0],
                'governorate_id' => $place['gov'],
                'city_id' => $place['city'],
                'area_id' => $place['area'],
            ]);
        }
    }

    /* ======================== الوحدات والتصنيفات ======================== */

    private function seedUnits(): void
    {
        $units = [
            'piece' => ['قطعة', 'Piece'], 'box' => ['علبة', 'Box'], 'carton' => ['كرتونة', 'Carton'],
            'dozen' => ['دستة', 'Dozen'], 'meter' => ['متر', 'Meter'], 'roll' => ['بكرة', 'Roll'],
            'set' => ['طقم', 'Set'], 'pack' => ['باكو', 'Pack'], 'device' => ['جهاز', 'Device'],
            'pallet' => ['بالتة', 'Pallet'],
        ];
        foreach ($units as $key => [$ar, $en]) {
            $this->units[$key] = $this->insert('unit', ['name' => $this->tr($ar, $en), 'status' => 'active']);
        }
    }

    private function seedCategories(): void
    {
        $categories = [
            ['لابتوبات', 'Laptops'], ['كمبيوتر مكتبي', 'Desktop PCs'], ['شاشات', 'Monitors'],
            ['موبايلات', 'Mobile Phones'], ['تابلت', 'Tablets'], ['ملحقات الكمبيوتر', 'PC Accessories'],
            ['طابعات', 'Printers'], ['شبكات وراوترات', 'Networking'], ['وحدات تخزين', 'Storage'],
            ['سماعات وصوتيات', 'Audio'],
        ];
        foreach ($categories as [$ar, $en]) {
            $this->ids['category'][] = $this->insert('categories', [
                'name' => $this->tr($ar, $en),
                'description' => $this->tr("قسم $ar", "$en department"),
                'status' => 'active',
            ]);
        }
    }

    /* ======================== الموردين ======================== */

    private function seedSuppliers(): void
    {
        $categories = [
            ['موزع معتمد', 'Authorized distributor'], ['مستورد', 'Importer'], ['تاجر جملة', 'Wholesaler'],
            ['وكيل شبكات', 'Networking agent'], ['موزع موبايلات', 'Mobile distributor'], ['موزع طابعات', 'Printers distributor'],
            ['موزع اكسسوارات', 'Accessories distributor'], ['تجميع محلي', 'Local assembler'], ['مستلزمات صيانة', 'Repair parts'],
            ['خدمات لوجستية', 'Logistics'],
        ];
        foreach ($categories as [$ar, $en]) {
            $this->ids['supplier_category'][] = $this->insert('supplier_categories', ['name' => $this->tr($ar, $en), 'status' => 'active']);
        }

        $terms = [
            ['نقدي عند الاستلام', 'Cash on delivery', 0], ['آجل 7 أيام', 'Net 7', 7], ['آجل 15 يوم', 'Net 15', 15],
            ['آجل 30 يوم', 'Net 30', 30], ['آجل 45 يوم', 'Net 45', 45], ['آجل 60 يوم', 'Net 60', 60],
            ['آجل 90 يوم', 'Net 90', 90], ['دفعة مقدمة 50%', '50% advance', 30], ['شيكات شهرية', 'Monthly cheques', 30],
            ['تحويل بنكي مقدم', 'Bank transfer in advance', 0],
        ];
        foreach ($terms as [$ar, $en, $days]) {
            $this->ids['payment_term'][] = $this->insert('payment_terms', [
                'name' => $this->tr($ar, $en), 'due_days' => $days, 'allow_partial' => $days > 0, 'status' => 'active',
            ]);
        }

        // أسماء شركات افتراضية (غير حقيقية)
        $suppliers = [
            ['النيل لتوزيع اللابتوب', 'Nile Laptop Distribution', 'أحمد سمير', 'مدير مبيعات'],
            ['الدلتا للحاسبات', 'Delta Computers', 'محمد عبد الرحمن', 'مسؤول حسابات'],
            ['الأهرام للشاشات', 'Pyramids Displays', 'كريم فؤاد', 'مندوب مبيعات'],
            ['المصرية لتوزيع الهواتف', 'Egyptian Mobile Distribution', 'مصطفى حسن', 'مدير فرع'],
            ['سمارت تاب للتجارة', 'Smart Tab Trading', 'هبة عادل', 'مسؤولة مشتريات'],
            ['كي بورد للإكسسوارات', 'Keyboard Accessories Co.', 'عمرو يوسف', 'مندوب مبيعات'],
            ['برينت لاين للطابعات', 'PrintLine Egypt', 'سارة محمود', 'مديرة حسابات'],
            ['نت ويف للشبكات', 'NetWave Networks', 'إسلام طارق', 'مهندس مبيعات'],
            ['ستورج بلس', 'Storage Plus', 'ياسر إبراهيم', 'مدير مبيعات'],
            ['ساوند هاوس', 'Sound House', 'نورهان علي', 'مسؤولة علاقات'],
        ];
        foreach ($suppliers as $i => [$ar, $en, $contact, $role]) {
            $place = $this->ids['places'][$i];
            $id = $this->insert('suppliers', [
                'code' => sprintf('SUP-%03d', $i + 1),
                'name' => $this->tr($ar, $en),
                'commercial_register' => (string) (100000 + $i * 7391),
                'tax_number' => sprintf('%03d-%03d-%03d', 200 + $i, 415 + $i * 3, 730 + $i * 5),
                'category_id' => $this->ids['supplier_category'][$i],
                'payment_term_id' => $this->ids['payment_term'][$i],
                'country_id' => $this->ids['country'][0],
                'governorate_id' => $place['gov'],
                'city_id' => $place['city'],
                'area_id' => $place['area'],
                'status' => 'active',
            ]);
            $this->ids['supplier'][] = $id;

            $this->insert('supplier_contacts', [
                'supplier_id' => $id,
                'name' => $this->tr($contact, $contact),
                'role' => $this->tr($role, $role),
                'phone' => '01' . [0, 1, 2, 5][$i % 4] . sprintf('%08d', 23456780 + $i * 1111),
                'email' => 'sales' . ($i + 1) . '@supplier-demo.test',
                'is_primary' => true,
            ]);
            $this->insert('supplier_addresses', [
                'supplier_id' => $id,
                'label' => $this->tr('المقر الرئيسي', 'Head office'),
                'address_line' => $this->tr($place['area_ar'] . '، ' . $place['label'], 'Head office address'),
                'country_id' => $this->ids['country'][0],
                'governorate_id' => $place['gov'],
                'city_id' => $place['city'],
                'area_id' => $place['area'],
                'is_default' => true,
            ]);
        }
    }

    /* ======================== الأصناف ======================== */

    private function seedProducts(): void
    {
        // [كود, باركود, عربي, إنجليزي, تصنيف, تكلفة القطعة, سعر بيع القطعة, وحدة أكبر, عدد القطع فيها]
        $products = [
            ['EL-1001', '6221000100014', 'لابتوب لينوفو أيديا باد سليم 3 - كور i5 الجيل 12 - 8 جيجا - 512 SSD', 'Lenovo IdeaPad Slim 3 i5-12450H 8GB 512GB SSD', 0, 24500, 27999, 'carton', 2],
            ['EL-1002', '6221000100021', 'كمبيوتر ديل أوبتي بليكس 7010 - كور i5 - 8 جيجا - 256 SSD', 'Dell OptiPlex 7010 i5 8GB 256GB SSD', 1, 21000, 24500, 'carton', 1],
            ['EL-1003', '6221000100038', 'شاشة سامسونج 24 بوصة فول HD - LS24C310', 'Samsung 24" FHD Monitor LS24C310', 2, 4600, 5299, 'carton', 2],
            ['EL-1004', '6221000100045', 'موبايل سامسونج جالاكسي A55 - 256 جيجا - 8 رام', 'Samsung Galaxy A55 5G 256GB 8GB RAM', 3, 17800, 19999, 'carton', 10],
            ['EL-1005', '6221000100052', 'تابلت أبل آيباد الجيل العاشر - 64 جيجا - واي فاي', 'Apple iPad 10th Gen 64GB Wi-Fi', 4, 17500, 19999, 'carton', 10],
            ['EL-1006', '6221000100069', 'طقم كيبورد وماوس لاسلكي لوجيتك MK270', 'Logitech MK270 Wireless Combo', 5, 950, 1199, 'carton', 20],
            ['EL-1007', '6221000100076', 'طابعة ليزر إتش بي LaserJet Pro M211dw', 'HP LaserJet Pro M211dw', 6, 7800, 8999, 'carton', 1],
            ['EL-1008', '6221000100083', 'راوتر تي بي لينك Archer C6 - AC1200', 'TP-Link Archer C6 AC1200 Router', 7, 1350, 1650, 'carton', 10],
            ['EL-1009', '6221000100090', 'فلاشة سانديسك ألترا 64 جيجا USB 3.0', 'SanDisk Ultra 64GB USB 3.0 Flash Drive', 8, 230, 299, 'box', 10],
            ['EL-1010', '6221000100106', 'سماعة جي بي إل Tune 520BT بلوتوث', 'JBL Tune 520BT Bluetooth Headphones', 9, 2300, 2750, 'carton', 10],
        ];

        foreach ($products as $i => [$code, $barcode, $ar, $en, $cat, $cost, $price, $bigUnit, $perBig]) {
            $id = $this->insert('products', [
                'code' => $code,
                'barcode' => $barcode,
                'name_ar' => $ar,
                'name_en' => $en,
                'description_ar' => "$ar — ضمان الوكيل في مصر",
                'description_en' => "$en — local warranty",
                'department_id' => $this->ids['category'][$cat],
                'category_id' => $this->ids['category'][$cat],
                'supplier_id' => $this->ids['supplier'][$i],
                'default_unit_id' => $this->units['piece'],
                'sale_unit_id' => $this->units['piece'],
                'purchase_unit_id' => $this->units[$bigUnit],
                'has_expiry' => false,
                'status' => 'active',
                'user_id' => $this->userId,
            ]);

            // conversion_factor = عدد الوحدات الأصغر داخل الوحدة (القطعة = 1)
            DB::table('product_units')->insert([
                ['product_id' => $id, 'unit_id' => $this->units['piece'], 'level' => 'small', 'cost_price' => $cost, 'sale_price' => $price, 'conversion_factor' => 1, 'is_default' => 1, 'created_at' => $this->now, 'updated_at' => $this->now],
                ['product_id' => $id, 'unit_id' => $this->units[$bigUnit], 'level' => 'large', 'cost_price' => $cost * $perBig, 'sale_price' => $price * $perBig, 'conversion_factor' => $perBig, 'is_default' => 0, 'created_at' => $this->now, 'updated_at' => $this->now],
            ]);

            foreach ($this->ids['warehouse'] as $wh) {
                DB::table('warehouse_product')->insert(['warehouse_id' => $wh, 'product_id' => $id, 'status' => 'active', 'created_at' => $this->now, 'updated_at' => $this->now]);
            }

            $this->ids['product'][] = ['id' => $id, 'cost' => $cost, 'price' => $price, 'big' => $this->units[$bigUnit], 'per_big' => $perBig, 'code' => $code];
        }

        foreach ($this->ids['warehouse'] as $i => $wh) {
            DB::table('warehouse_category')->insert(['warehouse_id' => $wh, 'category_id' => $this->ids['category'][$i], 'status' => 'active', 'created_at' => $this->now, 'updated_at' => $this->now]);
        }
    }

    /* ======================== العملاء ======================== */

    private function seedCustomers(): void
    {
        $groups = [
            ['أفراد', 'Individuals', 'RETAIL'], ['شركات', 'Corporates', 'CORP'], ['تجار جملة', 'Wholesalers', 'WHOLESALE'],
            ['موزعين', 'Resellers', 'RESELLER'], ['مدارس', 'Schools', 'SCHOOL'], ['جامعات', 'Universities', 'UNI'],
            ['جهات حكومية', 'Government', 'GOV'], ['سايبر وكافيهات', 'Internet cafes', 'CYBER'],
            ['فنيين صيانة', 'Technicians', 'TECH'], ['عملاء مميزين', 'VIP', 'VIP'],
        ];
        foreach ($groups as [$ar, $en, $code]) {
            $this->ids['customer_group'][] = $this->insert('customer_groups', ['name' => $this->tr($ar, $en), 'code' => $code]);
        }

        // [اسم, نوع, مجموعة, موبايل]
        $customers = [
            ['محمد أحمد عبد الله', 'person', 0, '01012345678'],
            ['شركة الأمل للبرمجيات', 'company', 1, '01123456789'],
            ['محلات النور للكمبيوتر', 'company', 2, '01234567890'],
            ['منى إبراهيم حسن', 'person', 9, '01512345678'],
            ['مدرسة المستقبل الدولية', 'company', 4, '01098765432'],
            ['كلية الهندسة - جامعة المنصورة', 'company', 5, '01187654321'],
            ['مديرية التربية والتعليم بالشرقية', 'company', 6, '01276543210'],
            ['سايبر النجوم', 'company', 7, '01065432109'],
            ['أحمد خالد - فني صيانة', 'person', 8, '01154321098'],
            ['يوسف محمود السيد', 'person', 0, '01043210987'],
        ];
        foreach ($customers as $i => [$name, $type, $group, $mobile]) {
            $place = $this->ids['places'][$i];
            $id = $this->insert('customer', [
                'customer_group_id' => $this->ids['customer_group'][$group],
                'code' => sprintf('CUST-%06d', 900001 + $i),
                'type' => $type,
                'name' => $this->tr($name, $name),
                'address' => $this->tr($place['area_ar'], $place['area_ar']),
                'city' => $this->tr($place['label'], $place['label']),
                'country' => 'مصر',
                'email' => 'customer' . ($i + 1) . '@demo.test',
                'mobile' => $mobile,
                'phone' => $type === 'company' ? '02' . sprintf('%08d', 24000000 + $i * 137) : null,
                'tax_no' => $type === 'company' ? sprintf('%03d-%03d-%03d', 310 + $i, 520 + $i, 640 + $i) : null,
                'status' => 'active',
                'user_id' => $this->userId,
            ]);
            $this->ids['customer'][] = $id;

            $this->insert('customer_visits', [
                'customer_id' => $id,
                'customer_name' => $name,
                'visit_at' => $this->now->copy()->subDays(10 - $i)->setTime(11 + $i % 6, 15),
                'description' => ['استفسار عن أسعار اللابتوبات', 'طلب عرض سعر لأجهزة مكتبية', 'متابعة طلبية جملة', 'استلام جهاز من الصيانة',
                    'معاينة معمل كمبيوتر', 'تجهيز معمل حاسبات', 'مناقصة توريد طابعات', 'تجديد أجهزة السايبر',
                    'شراء قطع غيار', 'استبدال سماعة تحت الضمان'][$i],
            ]);
        }
    }

    /* ======================== الخدمات ======================== */

    private function seedServices(): void
    {
        $services = [
            ['SRV-01', 'تسطيب ويندوز وتعريفات', 'Windows installation & drivers', 150, 350],
            ['SRV-02', 'صيانة لابتوب وتنظيف مراوح', 'Laptop maintenance & fan cleaning', 100, 300],
            ['SRV-03', 'تغيير شاشة موبايل', 'Mobile screen replacement', 900, 1400],
            ['SRV-04', 'تغيير معجون حراري', 'Thermal paste replacement', 50, 200],
            ['SRV-05', 'تركيب وترقية رامات', 'RAM installation & upgrade', 30, 150],
            ['SRV-06', 'استرجاع بيانات من هارد', 'Hard disk data recovery', 300, 1200],
            ['SRV-07', 'تأسيس شبكة لمكتب صغير', 'Small office network setup', 500, 1500],
            ['SRV-08', 'ضمان ممتد سنة إضافية', 'One-year extended warranty', 400, 900],
            ['SRV-09', 'فحص شامل للجهاز', 'Full device diagnostics', 30, 120],
            ['SRV-10', 'تجميع جهاز كمبيوتر', 'PC assembly', 100, 400],
        ];
        foreach ($services as $i => [$code, $ar, $en, $cost, $price]) {
            $this->ids['service'][] = $this->insert('services', [
                'code' => $code, 'barcode' => sprintf('62290000%05d', $i + 1), 'name_ar' => $ar, 'name_en' => $en,
                'description_ar' => $ar, 'description_en' => $en, 'cost_price' => $cost, 'sale_price' => $price, 'status' => 'active',
            ]);
        }
    }

    /* ======================== الخزائن ======================== */

    private function seedCashboxes(): void
    {
        foreach ($this->ids['places'] as $i => $place) {
            [$cityAr] = explode(' - ', $place['label']);
            $this->ids['cashbox'][] = $this->insert('finance_settings', [
                'name' => $this->tr("خزينة فرع $cityAr", 'Cashbox ' . ($i + 1)),
                'branch_id' => $this->ids['branch'][$i],
                'warehouse_id' => $this->ids['warehouse'][$i],
                'currency_id' => $this->ids['egp'],
                'is_available' => 1,
                'allow_negative_stock' => 0,
                'return_window_days' => 14,
                'require_return_approval' => $i === 0 ? 1 : 0,
                'approval_over_amount' => 10000,
                'receipt_prefix' => sprintf('BR%02d', $i + 1),
                'next_return_number' => 1,
                'created_by' => $this->userId,
            ]);
        }
    }

    /* ======================== العروض والكوبونات ======================== */

    private function seedOffersAndCoupons(): void
    {
        $offers = [
            ['OFF-BTS', 'عرض العودة للمدارس', 'Back to school', 'percentage', 10, 2000],
            ['OFF-BF', 'الجمعة البيضاء', 'White Friday', 'percentage', 15, 5000],
            ['OFF-RAM', 'خصم رمضان', 'Ramadan discount', 'percentage', 8, 1500],
            ['OFF-LAP', 'خصم اللابتوبات', 'Laptop deal', 'fixed', 1000, null],
            ['OFF-ACC', 'خصم الإكسسوارات', 'Accessories deal', 'percentage', 20, 500],
            ['OFF-NET', 'عرض الشبكات', 'Networking offer', 'fixed', 150, null],
            ['OFF-PRN', 'عرض الطابعات', 'Printer offer', 'fixed', 500, null],
            ['OFF-STU', 'خصم الطلبة', 'Student discount', 'percentage', 5, 1000],
            ['OFF-CORP', 'خصم الشركات', 'Corporate discount', 'percentage', 7, 7000],
            ['OFF-EID', 'عرض العيد', 'Eid offer', 'percentage', 12, 3000],
        ];
        foreach ($offers as $i => [$code, $ar, $en, $type, $value, $max]) {
            $offer = $this->insert('offers', [
                'code' => $code, 'name' => $this->tr($ar, $en), 'description' => $this->tr("$ar على أصناف مختارة", "$en on selected items"),
                'type' => $type, 'discount_value' => $value, 'max_discount_per_order' => $max, 'is_stackable' => 0,
                'priority' => $i + 1, 'policy' => 'highest_priority', 'status' => $i < 7 ? 'active' : 'paused',
                'start_at' => $this->now->copy()->subDays(15), 'end_at' => $this->now->copy()->addDays(45),
            ]);
            DB::table('offer_branches')->insert(['offer_id' => $offer, 'branch_id' => $this->ids['branch'][$i]]);
            DB::table('offer_categories')->insert(['offer_id' => $offer, 'category_id' => $this->ids['category'][$i]]);
            DB::table('offer_products')->insert(['offer_id' => $offer, 'product_id' => $this->ids['product'][$i]['id'], 'min_qty' => 1]);
        }

        $coupons = [
            ['WELCOME10', 'كوبون ترحيب', 'Welcome', 'percentage', 10], ['SAVE200', 'خصم 200 جنيه', 'Save 200', 'fixed', 200],
            ['STUDENT5', 'كوبون الطلبة', 'Student', 'percentage', 5], ['VIP15', 'كوبون العملاء المميزين', 'VIP', 'percentage', 15],
            ['TECH50', 'كوبون الفنيين', 'Technicians', 'fixed', 50], ['SCHOOL7', 'كوبون المدارس', 'Schools', 'percentage', 7],
            ['FLASH100', 'خصم فلاش', 'Flash', 'fixed', 100], ['NEWYEAR', 'رأس السنة', 'New year', 'percentage', 12],
            ['APP25', 'خصم التطبيق', 'App', 'fixed', 25], ['LOYAL20', 'عملاء دائمين', 'Loyal', 'percentage', 20],
        ];
        foreach ($coupons as $i => [$code, $ar, $en, $type, $value]) {
            $coupon = $this->insert('coupons', [
                'code' => $code, 'name' => $this->tr($ar, $en), 'description' => $this->tr($ar, $en),
                'type' => $type, 'discount_value' => $value, 'max_uses_per_customer' => 1, 'max_total_uses' => 100,
                'used_count' => 0, 'is_stackable' => 0, 'status' => $i < 8 ? 'active' : 'paused',
                'start_at' => $this->now->copy()->subDays(10), 'end_at' => $this->now->copy()->addDays(60),
            ]);
            DB::table('coupon_branches')->insert(['coupon_id' => $coupon, 'branch_id' => $this->ids['branch'][$i], 'created_at' => $this->now, 'updated_at' => $this->now]);
            DB::table('coupon_customers')->insert(['coupon_id' => $coupon, 'customer_id' => $this->ids['customer'][$i], 'created_at' => $this->now, 'updated_at' => $this->now]);
        }
    }

    /* ======================== المشتريات (إضافة للمخزون) ======================== */

    private function seedPurchases(): void
    {
        $stock = app(StoreBalanceService::class);
        $mainWh = $this->ids['warehouse'][0];

        // كل فاتورة: المورد i يورّد صنفه (بالوحدة الكبرى) + صنف إضافي (بالقطعة)
        foreach ($this->ids['product'] as $i => $p) {
            $extra = $this->ids['product'][($i + 5) % 10];
            $date = $this->now->copy()->subDays(30 - $i);

            $lines = [
                ['product' => $p, 'unit' => $p['big'], 'qty' => max(2, intdiv(30, $p['per_big'])), 'price' => $p['cost'] * $p['per_big']],
                ['product' => $extra, 'unit' => $this->units['piece'], 'qty' => 5, 'price' => $extra['cost']],
            ];
            $total = array_sum(array_map(fn ($l) => $l['qty'] * $l['price'], $lines));

            $purchase = new Purchase();
            $purchase->forceFill([
                'purchase_no' => 'PO-' . $date->format('Ymd') . '-' . sprintf('%05d', $i + 1),
                'purchase_date' => $date->toDateString(),
                'supply_date' => $date->toDateString(),
                'warehouse_id' => $mainWh,
                'supplier_id' => $this->ids['supplier'][$i],
                'status' => 'approved',
                'notes' => ['ar' => 'فاتورة شراء تجريبية', 'en' => 'Demo purchase'],
                'subtotal' => $total, 'discount' => 0, 'tax' => 0, 'grand_total' => $total,
                'user_id' => $this->userId,
            ])->save();

            foreach ($lines as $l) {
                (new PurchaseLine())->forceFill([
                    'purchase_id' => $purchase->id,
                    'product_id' => $l['product']['id'],
                    'unit_id' => $l['unit'],
                    'qty' => $l['qty'],
                    'unit_price' => $l['price'],
                    'line_total' => $l['qty'] * $l['price'],
                    'batch_no' => 'LOT-' . $date->format('ymd') . '-' . $l['product']['code'],
                ])->save();

                $stock->addStock([
                    'product_id' => $l['product']['id'],
                    'store_id' => $mainWh,
                    'unit_id' => $l['unit'],
                    'supplier_id' => $this->ids['supplier'][$i],
                    'quantity' => $l['qty'],
                    'unit_cost' => $l['price'],
                    'batch_no' => 'LOT-' . $date->format('ymd') . '-' . $l['product']['code'],
                    'movement_type' => 'normal_addition',
                    'reference_type' => Purchase::class,
                    'reference_id' => $purchase->id,
                    'reference_no' => $purchase->purchase_no,
                    'movement_at' => $date,
                ]);
            }

            // خطة سداد للمورد (قسطين)
            foreach ([1, 2] as $n) {
                $this->insert('supplier_payment_plans', [
                    'supplier_id' => $this->ids['supplier'][$i], 'purchase_id' => $purchase->id, 'installment_no' => $n,
                    'due_date' => $date->copy()->addDays(15 * $n)->toDateString(), 'amount' => round($total / 2, 2),
                    'status' => $n === 1 ? 'paid' : 'pending', 'paid_at' => $n === 1 ? $date->copy()->addDays(15)->toDateString() : null,
                ]);
            }
        }
    }

    /* ======================== تحويلات بين المخازن ======================== */

    private function seedTransfers(): void
    {
        $stock = app(StoreBalanceService::class);

        // من المخزن الرئيسي لكل فرع (9 تحويلات) + إتلاف واحد = 10 حركات يدوية
        foreach (array_slice($this->ids['warehouse'], 1) as $i => $wh) {
            $p = $this->ids['product'][$i];
            $stock->transferStock([
                'product_id' => $p['id'],
                'store_id' => $this->ids['warehouse'][0],
                'unit_id' => $this->units['piece'],
                'quantity' => 3,
                'notes' => 'تغذية فرع',
                'reference_no' => sprintf('TRF-%03d', $i + 1),
                'movement_at' => $this->now->copy()->subDays(12 - $i),
            ], $wh);
        }

        $stock->withdrawStock([
            'product_id' => $this->ids['product'][9]['id'],
            'store_id' => $this->ids['warehouse'][0],
            'unit_id' => $this->units['piece'],
            'quantity' => 1,
            'movement_type' => 'writeoff',
            'notes' => 'تلف أثناء النقل',
            'reference_no' => 'WO-001',
        ]);
    }

    /* ======================== المبيعات (POS) ======================== */

    private function seedSales(): void
    {
        $sales = app(PosSaleService::class);
        $mainWh = $this->ids['warehouse'][0];

        foreach (range(0, 9) as $i) {
            $p = $this->ids['product'][$i];
            $accessory = $this->ids['product'][[5, 8, 9, 7][$i % 4]];
            $lines = [
                ['type' => 'product', 'product_id' => $p['id'], 'unit_id' => $this->units['piece'], 'qty' => 1, 'unit_price' => $p['price'], 'code' => $p['code']],
                ['type' => 'product', 'product_id' => $accessory['id'], 'unit_id' => $this->units['piece'], 'qty' => 1 + $i % 2, 'unit_price' => $accessory['price'], 'code' => $accessory['code']],
            ];

            if ($i % 3 === 0) {
                $lines[] = [
                    'type' => 'service', 'qty' => 1, 'unit_price' => 350, 'code' => 'SRV-01',
                    'notes' => ['service_id' => $this->ids['service'][0], 'serial' => sprintf('WIN-%04d', $i + 1), 'name' => 'تسطيب ويندوز وتعريفات'],
                ];
            }

            $subtotal = array_sum(array_map(fn ($l) => $l['qty'] * $l['unit_price'], $lines));
            $discount = $i % 4 === 0 ? round($subtotal * 0.05) : 0;

            $sales->save([
                'pos_date' => $this->now->copy()->subDays(9 - $i)->toDateString(),
                'warehouse_id' => $mainWh,
                'customer_id' => $this->ids['customer'][$i],
                'notes' => 'فاتورة بيع تجريبية',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => 0,
                'grand_total' => $subtotal - $discount,
                'finance_settings_id' => $this->ids['cashbox'][0],
                'currency_id' => $this->ids['egp'],
                'payment_method' => ['cash', 'card', 'instapay', 'wallet'][$i % 4],
            ], $lines, null, PosSaleService::MODE_POST, $this->demoPayment($i, $subtotal - $discount));
        }
    }

    /** خليط واقعي: أغلب الفواتير مدفوعة بالكامل، اثنتان جزئياً، وواحدة آجل بالكامل */
    private function demoPayment(int $i, float $total): float
    {
        return match ($i) {
            3, 7 => round($total / 2),
            9 => 0.0,
            default => $total,
        };
    }

    /* ======================== سندات القبض والصرف ======================== */

    private function seedFinanceReceipts(): void
    {
        $receipts = [
            ['in', 15000, 'تحصيل دفعة من شركة الأمل للبرمجيات', 1],
            ['in', 8500, 'تحصيل من محلات النور للكمبيوتر', 2],
            ['out', 3200, 'إيجار مخزن فرعي', null],
            ['out', 1850, 'فاتورة كهرباء الفرع', null],
            ['in', 22000, 'دفعة مقدمة توريد معمل مدرسة المستقبل', 4],
            ['out', 4500, 'رواتب فنيين صيانة (سلفة)', null],
            ['in', 6000, 'تحصيل صيانة أجهزة سايبر النجوم', 7],
            ['out', 950, 'مصاريف شحن ونقل', null],
            ['in', 12750, 'تحصيل من كلية الهندسة', 5],
            ['out', 2100, 'مستلزمات مكتبية وتغليف', null],
        ];

        foreach ($receipts as $i => [$type, $amount, $note, $customer]) {
            $date = $this->now->copy()->subDays(10 - $i)->setTime(13, 0);
            $receipt = FinanceReceipt::create([
                'finance_settings_id' => $this->ids['cashbox'][$i % 3],
                'receipt_date' => $date,
                'doc_no' => sprintf('RCPT-%06d', $i + 1),
                'reference' => $type === 'in' ? 'تحصيل' : 'مصروف',
                'method' => $i % 3 === 0 ? 'bank' : 'cash',
                'doc_type' => $type,
                'amount' => $amount,
                'amount_total' => $amount,
                'return_amount' => 0,
                'status' => FinanceReceipt::STATUS_POSTED,
                'notes' => $note,
                'currency_id' => $this->ids['egp'],
                'customer_id' => $customer !== null ? $this->ids['customer'][$customer] : null,
                'created_by' => $this->userId,
                'updated_by' => $this->userId,
            ]);

            // نفس ما تفعله شاشة السندات: كل سند مرحّل له حركة خزينة
            FinanceMovement::create([
                'finance_settings_id' => $receipt->finance_settings_id,
                'receipt_id' => $receipt->id,
                'movement_date' => $date->toDateString(),
                'direction' => $type,
                'amount' => $amount,
                'currency_id' => $this->ids['egp'],
                'method' => $receipt->method,
                'doc_no' => $receipt->doc_no,
                'reference' => $receipt->reference,
                'status' => 'posted',
                'notes' => $note,
                'created_by' => $this->userId,
                'updated_by' => $this->userId,
            ]);
        }
    }

    /* ======================== تسليم العُهد ======================== */

    private function seedHandovers(): void
    {
        $statuses = ['received', 'received', 'received', 'submitted', 'received', 'rejected', 'received', 'submitted', 'draft', 'received'];

        foreach ($statuses as $i => $status) {
            $expected = 5000 + $i * 1250;
            $counted = $status === 'rejected' ? $expected - 350 : $expected;
            $date = $this->now->copy()->subDays(10 - $i)->setTime(22, 0);

            $this->insert('finance_handovers', [
                'finance_settings_id' => $this->ids['cashbox'][$i],
                'delivered_by' => $this->userId,
                'received_by' => $this->userId,
                'handover_date' => $date,
                'received_at' => $status === 'received' ? $date->copy()->addMinutes(20) : null,
                'doc_no' => sprintf('HND-%05d', $i + 1),
                'amount_expected' => $expected,
                'amount_counted' => $counted,
                'difference' => $counted - $expected,
                'status' => $status,
                'notes' => $this->tr($status === 'rejected' ? 'عجز في العهدة' : 'تسليم وردية مسائية', 'Shift handover'),
                'created_by' => $this->userId,
                'updated_by' => $this->userId,
            ]);
        }
    }
}
