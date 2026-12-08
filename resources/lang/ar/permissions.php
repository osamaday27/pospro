<?php

/*
| أسماء الصلاحيات والأدوار المعروضة للمستخدم.
| المفتاح هو الاسم التقني كما هو في قاعدة البيانات (Spatie)، ويُقرأ عبر permission_label() و role_label().
*/
return [
    'permissions' => [
        'security.manage' => 'إدارة الأمان',
        'security.roles.view' => 'عرض الأدوار',
        'security.roles.manage' => 'إدارة الأدوار',
        'security.permissions.view' => 'عرض الصلاحيات',
        'security.permissions.manage' => 'إدارة الصلاحيات',
        'security.users.view' => 'عرض المستخدمين',
        'security.users.manage' => 'إدارة المستخدمين',

        'users.view' => 'عرض المستخدمين',
        'users.create' => 'إضافة مستخدم',
        'users.edit' => 'تعديل مستخدم',
        'users.delete' => 'حذف مستخدم',

        'customers.view' => 'عرض العملاء',
        'customers.create' => 'إضافة عميل',
        'customers.edit' => 'تعديل عميل',
        'customers.manage' => 'إدارة العملاء',
        'customers.delete' => 'حذف عميل',

        'suppliers.view' => 'عرض الموردين',
        'suppliers.create' => 'إضافة مورد',
        'suppliers.edit' => 'تعديل مورد',
        'suppliers.delete' => 'حذف مورد',

        'products.view' => 'عرض الأصناف',
        'products.create' => 'إضافة صنف',
        'products.manage' => 'إدارة الأصناف والخدمات',
        'products.edit' => 'تعديل صنف',
        'products.delete' => 'حذف صنف',

        'categories.view' => 'عرض التصنيفات',
        'categories.create' => 'إضافة تصنيف',
        'categories.edit' => 'تعديل تصنيف',
        'categories.delete' => 'حذف تصنيف',

        'pos.reports.dashboard' => 'لوحة التحكم',
        'pos.sales.view' => 'عرض فواتير البيع',
        'pos.sales.create' => 'إنشاء فاتورة بيع',
        'pos.sales.edit' => 'تعديل فاتورة بيع',
        'pos.sales.manage' => 'إدارة المبيعات',
        'pos.sales.cancel' => 'إلغاء فاتورة بيع',

        'purchases.view' => 'عرض المشتريات',
        'purchases.create' => 'إنشاء فاتورة شراء',
        'purchases.edit' => 'تعديل فاتورة شراء',
        'purchases.cancel' => 'إلغاء فاتورة شراء',
        'purchases.delete' => 'حذف فاتورة شراء',

        'offers.offers.view' => 'عرض العروض',
        'offers.offers.manage' => 'إدارة العروض',
        'offers.coupons.view' => 'عرض الكوبونات',
        'offers.coupons.manage' => 'إدارة الكوبونات',

        'inventory.warehouses.view' => 'عرض المخازن',
        'inventory.warehouses.manage' => 'إدارة المخازن',
        'inventory.transactions.view' => 'عرض الحركات المخزنية',
        'inventory.transactions.manage' => 'تسجيل الحركات المخزنية',
        'inventory.balances.view' => 'عرض أرصدة المخزون',
        'inventory.alerts.view' => 'عرض تنبيهات المخزون',

        'finance.dashboard.view' => 'لوحة الخزائن',
        'finance.settings.view' => 'عرض إعدادات الخزائن',
        'finance.settings.manage' => 'إدارة إعدادات الخزائن',
        'finance.movements.view' => 'عرض حركات الخزائن',
        'finance.movements.manage' => 'إدارة حركات الخزائن',
        'finance.balances.view' => 'عرض أرصدة الخزائن',
        'finance.balances.manage' => 'إدارة أرصدة الخزائن',
        'finance.handovers.view' => 'عرض تسليم العُهد',
        'finance.handovers.manage' => 'إدارة تسليم العُهد',
        'finance.receipts.view' => 'عرض سندات القبض والصرف',
        'finance.receipts.manage' => 'إدارة سندات القبض والصرف',

        'reports.view' => 'عرض التقارير',
        'reports.sales.view' => 'تقارير المبيعات',
        'reports.purchases.view' => 'تقارير المشتريات',
        'reports.inventory.view' => 'تقارير المخزون',
        'reports.finance.view' => 'التقارير المالية',

        'settings.view' => 'عرض الإعدادات',
        'settings.manage' => 'إدارة الإعدادات',
    ],

    'roles' => [
        'super_admin' => 'مدير النظام',
        'admin' => 'مدير',
        'manager' => 'مدير عام',
        'cashier' => 'كاشير',
        'inventory_manager' => 'مدير مخزون',
        'finance_manager' => 'مدير مالي',
        'accountant' => 'محاسب',
        'sales_representative' => 'مندوب مبيعات',
        'purchasing_officer' => 'مسؤول مشتريات',
        'warehouse_keeper' => 'أمين مخزن',
    ],

    // عناوين مجموعات الصلاحيات (الجزء الأول من اسم الصلاحية)
    'modules' => [
        'security' => 'الأمان',
        'users' => 'المستخدمون',
        'customers' => 'العملاء',
        'suppliers' => 'الموردون',
        'products' => 'الأصناف',
        'categories' => 'التصنيفات',
        'pos' => 'المبيعات',
        'purchases' => 'المشتريات',
        'offers' => 'العروض والكوبونات',
        'inventory' => 'المخزون',
        'finance' => 'الخزائن',
        'reports' => 'التقارير',
        'settings' => 'الإعدادات',
    ],
];
