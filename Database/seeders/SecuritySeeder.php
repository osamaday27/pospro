<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\User; // لو موديل المستخدم عندك في App\Models\User عدّل السطر ده

class SecuritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // مسح الكاش الخاص بالصلاحيات
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | تعريف الصلاحيات حسب الموديول
        |--------------------------------------------------------------------------
        */

        $permissionsByModule = [

            // 🔐 أمان النظام
            'security' => [
                'security.manage',
                'security.roles.view',
                'security.roles.manage',
                'security.permissions.view',
                'security.permissions.manage',
                'security.users.view',
                'security.users.manage',
            ],

            // 👤 المستخدمون
            'users' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
            ],

            // 🧾 POS & مبيعات
            'pos' => [
                'pos.reports.dashboard',
                'pos.sales.view',
                'pos.sales.create',
                'pos.sales.edit',
                'pos.sales.cancel',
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

            // 💰 مالية / خزائن
            'finance' => [
                'finance.dashboard.view',
                'finance.receipts.view',
                'finance.receipts.manage',
                'finance.movements.view',
                'finance.movements.manage',
                'finance.handovers.view',
                'finance.handovers.manage',
                'finance.settings.manage',
            ],

            // 🎟 عروض وكوبونات
            'offers' => [
                'offers.offers.view',
                'offers.offers.manage',
                'offers.coupons.view',
                'offers.coupons.manage',
            ],
        ];

        // إنشاء الصلاحيات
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

        // admin → كل الصلاحيات
        $adminRole->syncPermissions(Permission::all());

        // cashier → صلاحيات الـ POS فقط
        $cashierRole->syncPermissions([
            'pos.sales.view',
            'pos.sales.create',
            'pos.sales.edit',
            'pos.sales.cancel',
        ]);

        // inventory_manager → صلاحيات المخزون
        $inventoryManagerRole->syncPermissions([
            'inventory.warehouses.view',
            'inventory.warehouses.manage',
            'inventory.transactions.view',
            'inventory.transactions.manage',
            'inventory.balances.view',
            'inventory.alerts.view',
        ]);

        // finance_manager → صلاحيات المالية
        $financeManagerRole->syncPermissions([
            'finance.dashboard.view',
            'finance.receipts.view',
            'finance.receipts.manage',
            'finance.movements.view',
            'finance.movements.manage',
            'finance.handovers.view',
            'finance.handovers.manage',
            'finance.settings.manage',
        ]);

        // manager → صلاحيات مشاهدة في أغلب الموديولات
        $managerRole->syncPermissions([
            'pos.reports.dashboard',
            'pos.sales.view',
            'inventory.warehouses.view',
            'inventory.balances.view',
            'inventory.alerts.view',
            'finance.dashboard.view',
            'finance.receipts.view',
            'finance.movements.view',
            'offers.offers.view',
            'offers.coupons.view',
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
        if ($firstUser && !$firstUser->hasRole('admin')) {
            $firstUser->assignRole('admin');
        }

        // مثال لو عندك مستخدم admin@admin.com
        $adminUser = User::where('email', 'admin@admin.com')->first();
        if ($adminUser && !$adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }
    }
}
