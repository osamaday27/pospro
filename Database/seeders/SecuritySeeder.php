<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
        | 1. تعريف الصلاحيات حسب الموديول
        |--------------------------------------------------------------------------
        */
        $permissionsByModule = $this->getPermissionsByModule();

        /*
        |--------------------------------------------------------------------------
        | 2. إنشاء الصلاحيات في الجدول
        |--------------------------------------------------------------------------
        */
        $this->createPermissions($permissionsByModule);

        /*
        |--------------------------------------------------------------------------
        | 3. تعريف الأدوار (Roles)
        |--------------------------------------------------------------------------
        */
        $roles = $this->createRoles();

        /*
        |--------------------------------------------------------------------------
        | 4. ربط الصلاحيات بالأدوار
        |--------------------------------------------------------------------------
        */
        $this->assignPermissionsToRoles($roles);

        /*
        |--------------------------------------------------------------------------
        | 5. إنشاء مستخدمين افتراضيين
        |--------------------------------------------------------------------------
        */
        $this->createDefaultUsers($roles);
    }

    /**
     * تعريف الصلاحيات حسب الموديول
     */
    private function getPermissionsByModule(): array
    {
        return [
            'security' => [
                'security.manage',
                'security.roles.view',
                'security.roles.manage',
                'security.permissions.view',
                'security.permissions.manage',
                'security.users.view',
                'security.users.manage',
            ],
            'users' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.delete',
            ],
            'customers' => [
                'customers.view',
                'customers.create',
                'customers.edit',
                'customers.manage',
                'customers.delete',
            ],
            'suppliers' => [
                'suppliers.view',
                'suppliers.create',
                'suppliers.edit',
                'suppliers.delete',
            ],
            'products' => [
                'products.view',
                'products.create',
                'products.manage',
                'products.edit',
                'products.delete',
            ],
            'categories' => [
                'categories.view',
                'categories.create',
                'categories.edit',
                'categories.delete',
            ],
            'pos' => [
                'pos.reports.dashboard',
                'pos.sales.view',
                'pos.sales.create',
                'pos.sales.edit',
                'pos.sales.manage',
                'pos.sales.cancel',
            ],
            'purchases' => [
                'purchases.view',
                'purchases.create',
                'purchases.edit',
                'purchases.cancel',
                'purchases.delete',
            ],
            'offers' => [
                'offers.offers.view',
                'offers.offers.manage',
                'offers.coupons.view',
                'offers.coupons.manage',
            ],
            'inventory' => [
                'inventory.warehouses.view',
                'inventory.warehouses.manage',
                'inventory.transactions.view',
                'inventory.transactions.manage',
                'inventory.balances.view',
                'inventory.alerts.view',
            ],
            'finance' => [
                'finance.dashboard.view',
                'finance.settings.view',
                'finance.settings.manage',
                'finance.movements.view',
                'finance.movements.manage',
                'finance.balances.view',
                'finance.balances.manage',
                'finance.handovers.view',
                'finance.handovers.manage',
                'finance.receipts.view',
                'finance.receipts.manage',
            ],
            'reports' => [
                'reports.view',
                'reports.sales.view',
                'reports.purchases.view',
                'reports.inventory.view',
                'reports.finance.view',
            ],
            'settings' => [
                'settings.view',
                'settings.manage',
            ],
        ];
    }

    /**
     * إنشاء الصلاحيات
     */
    private function createPermissions(array $permissionsByModule): void
    {
        foreach ($permissionsByModule as $module => $permissions) {
            foreach ($permissions as $permissionName) {
                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]);
            }
        }

        $this->command->info('✅ تم إنشاء ' . Permission::count() . ' صلاحية.');
    }

    /**
     * تعريف الأدوار
     */
    private function createRoles(): array
    {
        $roles = [];

        $roleDefinitions = [
            'super_admin' => 'مدير النظام - لديه جميع الصلاحيات',
            'admin' => 'مدير - لديه معظم الصلاحيات',
            'manager' => 'مدير عام - صلاحيات قراءة فقط',
            'cashier' => 'كاشير - صلاحيات POS والمبيعات',
            'inventory_manager' => 'مدير مخزون - صلاحيات المخزون والمنتجات',
            'finance_manager' => 'مدير مالي - صلاحيات الخزائن والمالية',
            'accountant' => 'محاسب - صلاحيات مالية محدودة',
            'sales_representative' => 'مندوب مبيعات - صلاحيات المبيعات والعملاء',
            'purchasing_officer' => 'مسؤول مشتريات - صلاحيات المشتريات والموردين',
            'warehouse_keeper' => 'أمين مخزن - صلاحيات المخزون الأساسية',
        ];

        foreach ($roleDefinitions as $roleName => $description) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $roles[$roleName] = $role;
        }

        $this->command->info('✅ تم إنشاء ' . count($roles) . ' دور.');
        return $roles;
    }

    /**
     * ربط الصلاحيات بالأدوار
     */
    private function assignPermissionsToRoles(array $roles): void
    {
        $roles['super_admin']->syncPermissions(Permission::all());
        $roles['admin']->syncPermissions(Permission::all());

        $roles['manager']->syncPermissions([
            'pos.reports.dashboard',
            'pos.sales.view',
            'customers.view',
            'suppliers.view',
            'products.view',
            'purchases.view',
            'inventory.warehouses.view',
            'inventory.balances.view',
            'inventory.alerts.view',
            'finance.dashboard.view',
            'finance.settings.view',
            'finance.receipts.view',
            'finance.movements.view',
            'finance.balances.view',
            'finance.handovers.view',
            'offers.offers.view',
            'offers.coupons.view',
            'reports.view',
            'reports.sales.view',
            'reports.purchases.view',
            'reports.inventory.view',
            'reports.finance.view',
            'security.users.view',
            'security.roles.view',
        ]);

        $roles['cashier']->syncPermissions([
            'pos.sales.view',
            'pos.sales.create',
            'pos.sales.edit',
            'pos.sales.cancel',
            'customers.view',
            'customers.create',
            'customers.edit',
            'suppliers.view',
        ]);

        $roles['inventory_manager']->syncPermissions([
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
            'inventory.warehouses.view',
            'inventory.warehouses.manage',
            'inventory.transactions.view',
            'inventory.transactions.manage',
            'inventory.balances.view',
            'inventory.alerts.view',
            'reports.inventory.view',
        ]);

        $roles['finance_manager']->syncPermissions([
            'finance.dashboard.view',
            'finance.settings.view',
            'finance.settings.manage',
            'finance.movements.view',
            'finance.movements.manage',
            'finance.balances.view',
            'finance.balances.manage',
            'finance.handovers.view',
            'finance.handovers.manage',
            'finance.receipts.view',
            'finance.receipts.manage',
            'reports.finance.view',
        ]);

        $roles['accountant']->syncPermissions([
            'finance.dashboard.view',
            'finance.movements.view',
            'finance.balances.view',
            'finance.handovers.view',
            'finance.receipts.view',
            'reports.finance.view',
            'reports.view',
        ]);

        $roles['sales_representative']->syncPermissions([
            'pos.sales.view',
            'pos.sales.create',
            'customers.view',
            'customers.create',
            'customers.edit',
            'offers.offers.view',
            'offers.coupons.view',
            'reports.sales.view',
        ]);

        $roles['purchasing_officer']->syncPermissions([
            'purchases.view',
            'purchases.create',
            'purchases.edit',
            'suppliers.view',
            'suppliers.create',
            'suppliers.edit',
            'products.view',
            'reports.purchases.view',
        ]);

        $roles['warehouse_keeper']->syncPermissions([
            'products.view',
            'inventory.warehouses.view',
            'inventory.transactions.view',
            'inventory.transactions.manage',
            'inventory.balances.view',
            'inventory.alerts.view',
        ]);

        $this->command->info('✅ تم ربط الصلاحيات بالأدوار.');
    }

    /**
     * إنشاء مستخدمين افتراضيين
     */
    private function createDefaultUsers(array $roles): void
    {
        // تعريف المستخدمين مع roles_name
        $usersData = [
            [
                'email' => 'superadmin@admin.com',
                'name' => 'Super Admin',
                'role' => 'super_admin',
                'roles_name' => 'super_admin',
                'Status' => 'active',
            ],
            [
                'email' => 'admin@admin.com',
                'name' => 'Admin User',
                'role' => 'admin',
                'roles_name' => 'admin',
                'Status' => 'active',
            ],
            [
                'email' => 'manager@admin.com',
                'name' => 'Manager User',
                'role' => 'manager',
                'roles_name' => 'manager',
                'Status' => 'active',
            ],
            [
                'email' => 'cashier@admin.com',
                'name' => 'Cashier User',
                'role' => 'cashier',
                'roles_name' => 'cashier',
                'Status' => 'active',
            ],
            [
                'email' => 'inventory@admin.com',
                'name' => 'Inventory Manager',
                'role' => 'inventory_manager',
                'roles_name' => 'inventory_manager',
                'Status' => 'active',
            ],
            [
                'email' => 'finance@admin.com',
                'name' => 'Finance Manager',
                'role' => 'finance_manager',
                'roles_name' => 'finance_manager',
                'Status' => 'active',
            ],
        ];

        foreach ($usersData as $userData) {
            // البحث عن المستخدم
            $user = User::where('email', $userData['email'])->first();

            if (!$user) {
                // إنشاء مستخدم جديد
                $user = User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'remember_token' => Str::random(10),
                    'roles_name' => $userData['roles_name'],
                    'Status' => $userData['Status'],
                ]);
                
                $this->command->info("✅ تم إنشاء المستخدم: {$userData['email']}");
            } else {
                $this->command->info("ℹ️ المستخدم موجود بالفعل: {$userData['email']}");
            }

            // تعيين الدور للمستخدم
            if (!$user->hasRole($userData['role'])) {
                $user->assignRole($userData['role']);
                $this->command->info("✅ تم تعيين دور '{$userData['role']}' للمستخدم: {$userData['email']}");
            }
        }

        $this->command->info('✅ تم إنشاء ' . User::count() . ' مستخدم.');
        $this->command->info('📝 كلمة المرور الافتراضية لجميع المستخدمين: password');
        $this->command->info('📧 البريد الإلكتروني: [role]@admin.com');
        $this->command->info('📋 مثال: admin@admin.com');
    }
}