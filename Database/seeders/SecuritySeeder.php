<?php

namespace Database\Seeders;

use App\User; // لو مشروعك جديد وفيه App\Models\User عدِّل ال namespace هنا
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SecuritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // مسح الكاش الخاص بالصلاحيات
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | تعريف الصلاحيات حسب الموديول (متوافقة مع الـ Sidebar)
        |--------------------------------------------------------------------------
        |
        | كل عنصر رئيسي في الـ Sidebar له مجموعة صلاحيات هنا
        | هتستخدم مثلاً:
        |   @can('customers.view')   → عرض منيو العملاء
        |   @can('suppliers.view')  → عرض منيو الموردين
        |   @can('finance.dashboard.view') → عرض "الخزائن" وهكذا
        |
        */

        $permissionsByModule = [

            // 🔐 أمان النظام العام
            'security' => [
                'security.manage',
                'security.roles.view',
                'security.roles.manage',
                'security.permissions.view',
                'security.permissions.manage',
                'security.users.view',
                'security.users.manage',
            ],

            // 👤 المستخدمون (لو عندك شاشة مستقلة للمستخدمين)
            'users' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
            ],

            // 👥 العملاء
            'customers' => [
                'customers.view',
                'customers.create',
                'customers.edit',
                'customers.manage', // لتغيير حالة العميل (تفعيل/تعطيل)
                'customers.delete',
            ],

            // 🚚 الموردون
            'suppliers' => [
                'suppliers.view',
                'suppliers.create',
                'suppliers.edit',
                'suppliers.delete',
            ],

            // 📦 إدارة المنتجات
            'products' => [
                'products.view',
                'products.create',
                'products.manage',
                'products.edit',
                'products.delete',
            ],
            // 🏷️ التصنيفات
            'categories' => [
                'categories.view',
                'categories.create',
                'categories.edit',
                'categories.delete',
            ],  

            // 🧾 POS & مبيعات (إدارة المبيعات)
            'pos' => [
                'pos.reports.dashboard',
                'pos.sales.view',
                'pos.sales.create',
                'pos.sales.edit',
                'pos.sales.manage',
                'pos.sales.cancel',
                
            ],

            // 🧾 إدارة المشتريات
            'purchases' => [
                'purchases.view',
                'purchases.create',
                'purchases.edit',
                'purchases.cancel',
                'purchases.delete',
            ],

            // 🎟 عروض وكوبونات
            'offers' => [
                'offers.offers.view',
                'offers.offers.manage',
                'offers.coupons.view',
                'offers.coupons.manage',
            ],

            // 📦 مخزون
            'inventory' => [
                'inventory.warehouses.view',
                'inventory.warehouses.manage',
                'inventory.transactions.view',
                'inventory.transactions.manage',
                'inventory.balances.view',
                'inventory.alerts.view',
                
            ],

            // 💰 مالية / خزائن (الخزائن)
            'finance' => [
                // Dashboard الخزائن
                'finance.dashboard.view',

                // إعدادات الخزائن
                'finance.settings.view',
                'finance.settings.manage',

                // الحركات
                'finance.movements.view',
                'finance.movements.manage',

                // الأرصدة
                'finance.balances.view',
                'finance.balances.manage',

                // استلام/تسليم الخزائن
                'finance.handovers.view',
                'finance.handovers.manage',

                // إيصالات الخزائن
                'finance.receipts.view',
                'finance.receipts.manage',
            ],

            // 📊 التقارير العامة
            'reports' => [
                'reports.view',              // صلاحية عامة لعرض منيو التقارير
                'reports.sales.view',        // تقارير المبيعات
                'reports.purchases.view',    // تقارير المشتريات
                'reports.inventory.view',    // تقارير المخزون
                'reports.finance.view',      // تقارير الخزائن / البنوك
            ],

            // ⚙️ الإعدادات العامة للنظام
            'settings' => [
                'settings.view',
                'settings.manage',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | إنشاء الصلاحيات في الجدول
        |--------------------------------------------------------------------------
        */
        foreach ($permissionsByModule as $group => $perms) {
            foreach ($perms as $permName) {
                Permission::firstOrCreate(
                    ['name' => $permName, 'guard_name' => 'web']
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | تعريف الأدوار (Roles)
        |--------------------------------------------------------------------------
        */

        $adminRole = Role::firstOrCreate([
            'name'       => 'admin',
            'guard_name' => 'web',
        ]);

        $cashierRole = Role::firstOrCreate([
            'name'       => 'cashier',
            'guard_name' => 'web',
        ]);

        $inventoryManagerRole = Role::firstOrCreate([
            'name'       => 'inventory_manager',
            'guard_name' => 'web',
        ]);

        $financeManagerRole = Role::firstOrCreate([
            'name'       => 'finance_manager',
            'guard_name' => 'web',
        ]);

        $managerRole = Role::firstOrCreate([
            'name'       => 'manager',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ربط الصلاحيات بالأدوار
        |--------------------------------------------------------------------------
        */

        // 🛡 admin → كل الصلاحيات
        $adminRole->syncPermissions(Permission::all());

        // 💳 cashier → شغل الـ POS (مبيعات) + عملاء/موردين بسيط
        $cashierRole->syncPermissions([
            // POS
            'pos.sales.view',
            'pos.sales.create',
            'pos.sales.edit',
            'pos.sales.cancel',

            // عملاء (فرونت ديسك)
            'customers.view',
            'customers.create',
            'customers.edit',

            // موردون لو محتاج يستعملهم في الفواتير
            'suppliers.view',
        ]);

        // 📦 inventory_manager → صلاحيات المخزون / المنتجات
        $inventoryManagerRole->syncPermissions([
            // المنتجات
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',

            // مخزون
            'inventory.warehouses.view',
            'inventory.warehouses.manage',
            'inventory.transactions.view',
            'inventory.transactions.manage',
            'inventory.balances.view',
            'inventory.alerts.view',

            // تقارير المخزون
            'reports.inventory.view',
        ]);

        // 💰 finance_manager → صلاحيات المالية (الخزائن + تقاريرها)
        $financeManagerRole->syncPermissions([
            // Dashboard الخزائن
            'finance.dashboard.view',

            // إعدادات الخزائن
            'finance.settings.view',
            'finance.settings.manage',

            // الحركات
            'finance.movements.view',
            'finance.movements.manage',

            // الأرصدة
            'finance.balances.view',
            'finance.balances.manage',

            // استلام/تسليم الخزائن
            'finance.handovers.view',
            'finance.handovers.manage',

            // إيصالات الخزائن
            'finance.receipts.view',
            'finance.receipts.manage',

            // تقارير مالية
            'reports.finance.view',
        ]);

        // 👔 manager → صلاحيات مشاهدة أغلب الموديولات (قراءة فقط في معظمها)
        $managerRole->syncPermissions([
            // Dashboard POS & مبيعات
            'pos.reports.dashboard',
            'pos.sales.view',

            // عملاء/موردون
            'customers.view',
            'suppliers.view',

            // منتجات
            'products.view',

            // مشتريات
            'purchases.view',

            // مخزون (عرض فقط)
            'inventory.warehouses.view',
            'inventory.balances.view',
            'inventory.alerts.view',

            // خزائن (عرض)
            'finance.dashboard.view',
            'finance.settings.view',
            'finance.receipts.view',
            'finance.movements.view',
            'finance.balances.view',
            'finance.handovers.view',

            // عروض وكوبونات
            'offers.offers.view',
            'offers.coupons.view',

            // تقارير عامة
            'reports.view',
            'reports.sales.view',
            'reports.purchases.view',
            'reports.inventory.view',
            'reports.finance.view',

            // إدارة المستخدمين (قراءة فقط)
            'security.users.view',
            'security.roles.view',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ربط مستخدم بدور admin
        |--------------------------------------------------------------------------
        */

        // أول مستخدم في الجدول
        $firstUser = User::first();
        if ($firstUser && ! $firstUser->hasRole('admin')) {
            $firstUser->assignRole('admin');
        }

        // مثال لو عندك مستخدم admin@admin.com
        $adminUser = User::where('email', 'admin@admin.com')->first();
        if ($adminUser && ! $adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }
    }
}
