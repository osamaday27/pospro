<?php

/*
| User-facing names of permissions and roles.
| Keys are the technical names stored in the database (Spatie); read via permission_label() / role_label().
*/
return [
    'permissions' => [
        'security.manage' => 'Manage security',
        'security.roles.view' => 'View roles',
        'security.roles.manage' => 'Manage roles',
        'security.permissions.view' => 'View permissions',
        'security.permissions.manage' => 'Manage permissions',
        'security.users.view' => 'View users',
        'security.users.manage' => 'Manage users',

        'users.view' => 'View users',
        'users.create' => 'Create user',
        'users.edit' => 'Edit user',
        'users.delete' => 'Delete user',

        'customers.view' => 'View customers',
        'customers.create' => 'Create customer',
        'customers.edit' => 'Edit customer',
        'customers.manage' => 'Manage customers',
        'customers.delete' => 'Delete customer',

        'suppliers.view' => 'View suppliers',
        'suppliers.create' => 'Create supplier',
        'suppliers.edit' => 'Edit supplier',
        'suppliers.delete' => 'Delete supplier',

        'products.view' => 'View products',
        'products.create' => 'Create product',
        'products.manage' => 'Manage products & services',
        'products.edit' => 'Edit product',
        'products.delete' => 'Delete product',

        'categories.view' => 'View categories',
        'categories.create' => 'Create category',
        'categories.edit' => 'Edit category',
        'categories.delete' => 'Delete category',

        'pos.reports.dashboard' => 'Dashboard',
        'pos.sales.view' => 'View sales invoices',
        'pos.sales.create' => 'Create sales invoice',
        'pos.sales.edit' => 'Edit sales invoice',
        'pos.sales.manage' => 'Manage sales',
        'pos.sales.cancel' => 'Cancel sales invoice',

        'purchases.view' => 'View purchases',
        'purchases.create' => 'Create purchase invoice',
        'purchases.edit' => 'Edit purchase invoice',
        'purchases.cancel' => 'Cancel purchase invoice',
        'purchases.delete' => 'Delete purchase invoice',

        'offers.offers.view' => 'View offers',
        'offers.offers.manage' => 'Manage offers',
        'offers.coupons.view' => 'View coupons',
        'offers.coupons.manage' => 'Manage coupons',

        'inventory.warehouses.view' => 'View warehouses',
        'inventory.warehouses.manage' => 'Manage warehouses',
        'inventory.transactions.view' => 'View stock movements',
        'inventory.transactions.manage' => 'Record stock movements',
        'inventory.balances.view' => 'View stock balances',
        'inventory.alerts.view' => 'View stock alerts',

        'finance.dashboard.view' => 'Cashboxes dashboard',
        'finance.settings.view' => 'View cashbox settings',
        'finance.settings.manage' => 'Manage cashbox settings',
        'finance.movements.view' => 'View cash movements',
        'finance.movements.manage' => 'Manage cash movements',
        'finance.balances.view' => 'View cashbox balances',
        'finance.balances.manage' => 'Manage cashbox balances',
        'finance.handovers.view' => 'View cash handovers',
        'finance.handovers.manage' => 'Manage cash handovers',
        'finance.receipts.view' => 'View receipts & payments',
        'finance.receipts.manage' => 'Manage receipts & payments',

        'reports.view' => 'View reports',
        'reports.sales.view' => 'Sales reports',
        'reports.purchases.view' => 'Purchase reports',
        'reports.inventory.view' => 'Inventory reports',
        'reports.finance.view' => 'Financial reports',

        'settings.view' => 'View settings',
        'settings.manage' => 'Manage settings',
    ],

    'roles' => [
        'super_admin' => 'Super admin',
        'admin' => 'Admin',
        'manager' => 'General manager',
        'cashier' => 'Cashier',
        'inventory_manager' => 'Inventory manager',
        'finance_manager' => 'Finance manager',
        'accountant' => 'Accountant',
        'sales_representative' => 'Sales representative',
        'purchasing_officer' => 'Purchasing officer',
        'warehouse_keeper' => 'Warehouse keeper',
    ],

    'modules' => [
        'security' => 'Security',
        'users' => 'Users',
        'customers' => 'Customers',
        'suppliers' => 'Suppliers',
        'products' => 'Products',
        'categories' => 'Categories',
        'pos' => 'Sales',
        'purchases' => 'Purchases',
        'offers' => 'Offers & coupons',
        'inventory' => 'Inventory',
        'finance' => 'Cashboxes',
        'reports' => 'Reports',
        'settings' => 'Settings',
    ],
];
