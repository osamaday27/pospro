<?php

return [

    // ===== Manage =====
    'manage_title' => 'Inventory Management',
    'manage_subtitle' => 'Pick a module to manage your inventory.',
    'open' => 'Open',
    'soon' => 'Coming soon',
    'route_missing' => 'Route not defined',

    // Module cards
    'module_settings' => 'Inventory Settings',
    'module_counts' => 'Stock Counts',
    'module_alerts' => 'Stock Alerts',
    'module_transactions' => 'Transactions',
    'module_warehouses' => 'Warehouses',
    'module_products' => 'Products',
    'module_stocks' => 'Stocks',

    // ===== Units Index =====
    'units_management_title' => 'Units Management',
    'units_management_sub' => 'Major units with their related minor units.',
    'add_unit' => 'Add Unit',
    'search' => 'Search',
    'search_placeholder' => 'Code or name...',
    'search_hint' => 'Search by code or name (AR/EN).',
    'clear_search' => 'Clear search',
    'manage_title' => 'Inventory Management',
    'manage_subtitle' => 'Quick access to inventory modules and tools',
    'open' => 'Open',
    'soon' => 'Soon',
    'route_missing' => 'Route not available',
 // Direct Add to Warehouse page
    'ds_title'         => 'Direct Add to Warehouse',
    'ds_movement_date' => 'Movement Date',
    'ds_warehouse'     => 'Warehouse',
    'ds_supplier'      => 'Supplier',
    'ds_invoice_no'    => 'Invoice No.',
    'ds_manual_ref'    => 'Manual Reference',
    'ds_notes'         => 'Notes',

    'ds_items_title'   => 'Item Details',
    'ds_add_row'       => 'Add Row',
    'ds_product'       => 'Product',
    'ds_unit'          => 'Unit',
    'ds_qty'           => 'Quantity',
    'ds_expiry_date'   => 'Expiry Date',
    'ds_batch_no'      => 'Batch No.',
    'ds_cost_price'    => 'Cost Price',
    'ds_sale_price'    => 'Sale Price',
    'module_stock_balance' => 'Stock Balance',

    'ds_save'          => 'Save',
    'ds_reset'         => 'Reset',
    'ds_remove_row'    => 'Remove Row',
  // Inventory Manage (cards)
    'manage_title'     => 'Inventory Management',
    'manage_subtitle'  => 'Quick modules and tools for inventory',
    'route_missing'    => 'Route is not available yet',
    'open'             => 'Open',
    'soon'             => 'Coming Soon',

    // Module names
    'module_stock_balance'      => 'Stock Balance',
    'module_direct_store'       => 'Direct Store Add',
    'module_stock_transactions' => 'Stock Movements',
    // Choices
    'choose'           => '— Choose —',
    'optional'         => '— Optional —',
    'choose_product'   => '— Choose Product —',
    'choose_unit'      => '— Choose Unit —',
    'saved_ok'         => 'Saved successfully',
    // Placeholders
    'ph_invoice'       => 'INV-001',
    'ph_manual_ref'    => 'REF-001',
    'ph_notes'         => 'Optional notes',
    'ph_batch_no'      => 'BATCH-001',
    // new card
    'module_direct_store' => 'Direct Add to Warehouse',
    'module_branches' => 'Branches',
    'manage_title' => 'Inventory Management',
    'manage_subtitle' => 'Pick a module to continue',
    'open' => 'Open',
    'soon' => 'Coming soon',
    'route_missing' => 'Route not available yet',
    'major_unit' => 'Major Unit',
    'minor_unit' => 'Minor Unit',
    'active' => 'Active',
    'inactive' => 'Inactive',
    'default' => 'Default',
    'no' => 'No',
    'code' => 'Code',
    'name_ar' => 'Name (AR)',
    'name_en' => 'Name (EN)',
    'abbreviation' => 'Abbreviation',
    'ratio' => 'Ratio',
    'status' => 'Status',
    'actions' => 'Actions',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'no_minors_for_major' => 'No minor units linked to this major unit.',
    'no_units_yet' => 'No units yet.',

    // Delete confirm (SweetAlert)
    'confirm_delete_title' => 'Confirm deletion',
    'confirm_delete_text' => 'Are you sure you want to delete this unit? This action cannot be undone.',
    'confirm_delete_yes' => 'Yes, delete',
    'confirm_delete_cancel' => 'Cancel',

    // ===== Units Form =====
    'units_form_add_title' => 'Add Unit',
    'units_form_edit_title' => 'Edit Unit',
    'units_form_subtitle' => 'Manage measurement units (major/minor) with default conversion, abbreviation, and status.',
    'back' => 'Back',
    'save' => 'Save',
    'saving' => 'Saving...',
    'cancel' => 'Cancel',

    'field_code' => 'Code',
    'field_kind' => 'Type',
    'field_status' => 'Status',
    'field_name_ar' => 'Name (AR)',
    'field_name_en' => 'Name (EN)',
    'field_abbreviation' => 'Abbreviation',
    'field_parent' => 'Parent (Major)',
    'field_ratio_to_parent' => 'Ratio to Major',
    'field_is_default_minor' => 'Set as default minor for this major',

    'kind_major' => 'Major',
    'kind_minor' => 'Minor',

    'hint_code_unique' => 'Unique code for the unit.',
    'hint_abbreviation' => 'Optional; used in lists and invoices.',
    'hint_ratio' => '1 Major = :ratio Minor',
    'hint_ratio_inverse' => '1 Minor = (1 / ratio) of Major.',

    // Help/Preview card
    'tips_title' => 'Quick Tips',
    'tips_item_major' => 'A major unit does not require a parent or ratio.',
    'tips_item_minor' => 'A minor unit must be linked to a major with a defined ratio.',
    'tips_item_default' => 'Only one default minor per major is allowed — enforced automatically.',
    'preview_title' => 'Quick Preview',

    // Preview labels
    'preview_state' => 'State',
    'preview_kind' => 'Type',
    'preview_code' => 'Code',
    'preview_name' => 'Name',
    'preview_parent' => 'Major',
    'preview_ratio' => 'Ratio',
    'preview_default' => 'Default',
    'yes' => 'Yes',

    // Shortcuts
    'shortcut_save' => 'Shortcut: Ctrl + S to save',
    // Inventory Settings page
    'settings_title' => 'Inventory Settings',
    'settings_sub' => 'Configure negative policy, expiry alerts, and transaction numbering',

    // Negative stock policy
    'negative_stock_policy' => 'Negative Stock Policy',
    'policy_block' => 'Block negatives',
    'policy_warn' => 'Warn only',
    'help_negative_stock_policy_short' => 'Choose how the system behaves when an issue would make stock negative.',

    // Expiry alert
    'expiry_alert_days' => 'Expiry Alert (days)',
    'help_expiry_alert_days' => 'Show an alert when an item will expire within this number of days or less.',

    // Numbering pattern
    'transaction_pattern' => 'Transaction Number Pattern',
    'help_transaction_pattern' => 'Use tokens: {YYYY} year, {YY} two-digit year, {MM} month, {DD} day, {####} 4-digit sequence.',
    'example' => 'Example',

    // Buttons / common
    'btn_save_settings' => 'Save Settings',
    'saved_success' => 'Settings saved successfully',
    'enabled' => 'Enabled',
    'disabled' => 'Disabled',
    'none' => 'None',
     'modules_count'        => 'Inventory Count',
    'modules_ready'        => 'Ready Units',
      // 🧩 Inventory settings main title
    'settings_title' => 'Inventory Settings',
    'settings_sub'   => 'Configure negative stock policy, expiry alerts, and transaction numbering pattern.',

    // 🔐 Security block in header
    'security_focus' => 'Secure inventory policies',
    'security_sub'   => 'Apply negative stock policy and alerts accurately on all inventory transactions.',

    // 🧾 Card header help
    'settings_header_help' => 'Configure inventory policies and alerts before starting actual operation.',
    'live_effect'          => 'Changes are applied immediately to all inventory movements.',

    // 🎯 Negative stock policy
    'negative_stock_policy'            => 'Negative stock policy',
    'help_negative_stock_policy_short' => 'Define how the system behaves when issuing more than available stock.',
    'policy_block'                     => 'Block transaction (no negative stock)',
    'policy_warn'                      => 'Warning with ability to continue',
    'negative_block_hint'              => 'Completely stops the transaction if quantity becomes less than zero.',
    'negative_warn_hint'               => 'Shows a warning and allows users with permission to proceed.',

    // ⏰ Expiry alerts
    'expiry_alert_days'      => 'Expiry alert days',
    'help_expiry_alert_days' => 'Number of days before expiry date when the system starts alerting about items close to expiry.',
    'days_label'             => 'day(s)',
    'expiry_hint'            => 'Items whose expiry date is within this period will appear in expiry alert reports.',

    // 🔢 Transaction pattern
    'transaction_pattern'      => 'Inventory transaction numbering pattern',
    'help_transaction_pattern' => 'Use {YYYY}, {YY}, {MM}, {DD}, {####} placeholders to generate dynamic serial numbers.',
    'example'                  => 'Example',

    // 💾 Save button
    'btn_save_settings' => 'Save settings',
    'save_hint'         => 'Review these settings carefully before saving; they will affect all inventory operations.',

    // ℹ️ Side tips card
    'side_tips_title' => 'Quick tips',
    'side_tips_sub'   => 'These settings have a direct impact on stock-taking accuracy and inventory reports.',

    'tip_1' => 'Choose the negative stock policy according to financial and regulatory rules.',
    'tip_2' => 'Set expiry alert days according to your purchasing and replenishment cycle.',
    'tip_3' => 'Keep a consistent numbering pattern to make tracking and auditing easier.',
    'tip_4' => 'Limit changing these settings to system or inventory managers only.',

    /* ===== ترجمات مكمّلة (كانت مستخدمة في الواجهات وغير معرّفة) ===== */
    'no_permission' => 'You do not have permission to view warehouses.',
];
