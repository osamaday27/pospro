<?php

return [

    // =========================
    // Page Titles (Customers)
    // =========================
    'title_customers_index' => 'Customers',
    'title_customers_create' => 'Create Customer',
    'title_customers_edit' => 'Edit Customer',
    'title_customers_show' => 'Customer Details',

    // Cards/Sections in Show
    'card_profile' => 'Profile Information',
    'card_summary' => 'Transactions & Balances',
    'card_transactions' => 'Recent Transactions',
    'desc_profile' => 'General customer details and contact/location info.',
    'desc_summary' => 'Quick summary of balance, credit limit, and recent transactions.',

    // =========================
    // Table Headers (Index/Show)
    // =========================
    'th_code' => 'Code',
    'th_name' => 'Name',
    'th_type' => 'Type',
    'th_channel' => 'Channel',
    'th_phone' => 'Phone',
    'th_city' => 'City',
    'th_area' => 'Area',
    'th_price_category' => 'Price Category',
    'th_credit_limit' => 'Credit Limit',
    'th_balance' => 'Balance',
    'th_available' => 'Available',
    'th_open_invoices' => 'Open Invoices',
    'th_status' => 'Status',
    'th_actions' => 'Actions',
    'th_reference' => 'Reference',
    'th_date' => 'Date',
    'th_value' => 'Amount',

    // =========================
    // Form Fields (Create/Edit)
    // =========================
    'f_code' => 'Customer Code',
    'f_legal_name_ar' => 'Legal Name (Arabic)',
    'f_legal_name_en' => 'Legal Name (English)',
    'f_trade_name_ar' => 'Trade Name (Arabic)',
    'f_trade_name_en' => 'Trade Name (English)',
    'f_type' => 'Customer Type',
    'f_channel' => 'Channel',
    'f_country' => 'Country',
    'f_governorate' => 'Governorate',
    'f_city_select' => 'City (List)',
    'f_area' => 'Area',
    'f_city_text' => 'City (Text)',
    'f_phone' => 'Phone',
    'f_tax' => 'Tax Number',
    'f_price_category' => 'Price Category',
    'f_credit_limit' => 'Credit Limit',
    'f_account_status' => 'Account Status',
    'f_sales_rep' => 'Sales Rep',

    // =========================
    // Placeholders & Helpers
    // =========================
    'ph_search_name' => 'Search by name',
    'ph_code' => 'Enter unique code',
    'ph_phone' => 'Enter phone number',
    'ph_tax' => 'Enter tax number',
    'ph_country' => 'Select country',
    'ph_governorate' => 'Select governorate',
    'ph_city_select' => 'Select city',
    'ph_area' => 'Select area',
    'ph_price_category' => 'Select price category',
    'ph_city_text' => 'Type city manually (optional)',

    'h_code' => 'Used for quick identification.',
    'h_legal_ar' => 'Shown on Arabic reports.',
    'h_legal_en' => 'Shown on English reports.',
    'h_type' => 'Choose customer type.',
    'h_channel' => 'Primary sales channel.',
    'h_country' => 'Used for country-wise reports.',
    'h_governorate' => 'Filters dependent cities.',
    'h_city_select' => 'Depends on governorate.',
    'h_area' => 'Depends on city.',
    'h_city_text' => 'If you prefer free text city.',
    'h_phone' => 'For contact and notifications.',
    'h_tax' => 'Required for tax invoices.',
    'h_price_category' => 'Affects product pricing.',
    'h_credit_limit' => 'Maximum allowed A/R.',
    'h_account_status' => 'Activate/Deactivate/Suspend.',
    'preview' => 'Preview',

    // =========================
    // Buttons
    // =========================
    'btn_new_customer' => '+ New Customer',
    'btn_save' => 'Save',
    'btn_update' => 'Update',
    'btn_cancel' => 'Cancel',
    'btn_edit' => 'Edit',
    'btn_view' => 'View',
    'btn_delete' => 'Delete',
    'btn_toggle' => 'Toggle Status',
    'btn_import' => 'Import',
    'btn_export' => 'Export',
    'btn_merge' => 'Merge',
    'btn_columns' => 'Columns',
    'btn_invoice' => 'New Invoice',
    'btn_statement' => 'Statement',
    'btn_activate' => 'Activate',
    'btn_deactivate' => 'Deactivate',
    'btn_back' => 'Back',

    // =========================
    // Status / Lists
    // =========================
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'status_suspended' => 'Suspended',
    'any_status' => 'Any status',
    'none' => 'None',
    'no_data' => 'No records found',
    'no_transactions' => 'No transactions found.',

    // =========================
    // Messages
    // =========================
    'msg_created' => '✅ Customer created successfully.',
    'msg_updated' => '✅ Customer updated successfully.',
    'msg_deleted' => '🗑️ Customer deleted successfully.',
    'msg_status_updated' => '🔁 Account status updated.',
    'msg_cannot_delete_has_tx' => '⚠️ Customer with transactions cannot be deleted — use deactivate.',
    'msg_error' => '❌ An error occurred. Please try again.',

    // =========================
    // Validation
    // =========================
    'val_code_required' => 'Customer code is required.',
    'val_code_unique' => 'Code already in use.',
    'val_legal_ar_required' => 'Arabic legal name is required.',
    'val_legal_en_required' => 'English legal name is required.',
    'val_credit_limit_min' => 'Credit limit must be at least 0.',
    'val_area_exists' => 'Selected area is invalid.',
    'val_country_exists' => 'Selected country is invalid.',
    'val_governorate_exists' => 'Selected governorate is invalid.',
    'val_city_exists' => 'Selected city is invalid.',
    'val_price_category_exists' => 'Selected price category is invalid.',

    // =========================
    // SweetAlert (Delete)
    // =========================
    'alert_delete_title' => 'Warning',
    'alert_delete_text' => '⚠️ Are you sure you want to delete? This action cannot be undone!',
    'alert_confirm' => 'Yes, delete',
    'alert_cancel' => 'Cancel',
    'alert_deleted_title' => 'Deleted!',
    'alert_deleted_text' => '✅ Deleted successfully.',

    // =========================
    // Filters & Saved Views
    // =========================
    'filters' => 'Filters',
    'apply_filters' => 'Apply Filters',
    'reset_filters' => 'Reset',
    'save_filter_view' => 'Save Filter View',
    'saved_views' => 'Saved Views',
    'view_name' => 'View Name',

    // =========================
    // Approvals (Optional)
    // =========================
    'approvals' => 'Approvals',
    'approve' => 'Approve',
    'reject' => 'Reject',
    'hold' => 'Hold',
    'reason_required' => 'Decision reason (required)',
    'approval_sent' => 'Approval request sent.',
    'approval_updated' => 'Approval updated.',

    // Titles & Buttons
    'title_customers_create' => 'Create Customer',
    'btn_save' => 'Save',
    'btn_cancel' => 'Cancel',
    'btn_back' => 'Back',

    // Sections
    'section_basic' => 'Basic Information',
    'section_location' => 'Location',
    'section_contact_finance' => 'Contact & Finance',

    // Fields / Helpers / Placeholders
    'f_code' => 'Code',
    'ph_code' => 'Auto or custom code',
    'h_code' => 'Unique reference for the customer (auto allowed).',

    'f_legal_name_ar' => 'Legal Name (Arabic)',
    'ph_legal_name_ar' => 'Enter Arabic legal name',
    'h_legal_ar' => 'Official Arabic name that appears on invoices.',

    'f_legal_name_en' => 'Legal Name (English)',
    'ph_legal_name_en' => 'Enter English legal name',
    'h_legal_en' => 'Official English name that appears on invoices.',

    'f_type' => 'Customer Type',
    'h_type' => 'Select the relation type.',
    'opt_individual' => 'Individual',
    'opt_company' => 'Company',

    'f_channel' => 'Sales Channel',
    'h_channel' => 'Where the customer is served.',
    'opt_retail' => 'Retail',
    'opt_wholesale' => 'Wholesale',
    'opt_online' => 'Online',
    'opt_pharmacy' => 'Pharmacy',

    'f_country' => 'Country',
    'ph_country' => 'Choose country',
    'h_country' => 'Used to determine address and taxation rules.',

    'f_governorate' => 'Governorate',
    'ph_governorate' => 'Choose governorate',
    'h_governorate' => 'Administrative region within the country.',

    'f_city_select' => 'City (List)',
    'ph_city_select' => 'Choose city',
    'h_city_select' => 'Pick an existing city from the list.',

    'f_area' => 'Area',
    'ph_area' => 'Choose area',
    'h_area' => 'Neighborhood / district.',

    'f_city_text' => 'City (Text)',
    'ph_city_text' => 'Type city name if not in list',
    'h_city_text' => 'Used when the city does not exist in the predefined list.',

    'f_phone' => 'Phone',
    'ph_phone' => 'Enter phone number',
    'h_phone' => 'Primary contact number.',

    'f_tax' => 'Tax Number',
    'ph_tax' => 'Enter VAT/Tax ID',
    'h_tax' => 'Registered taxpayer number if applicable.',

    'f_price_category' => 'Price Category',
    'ph_price_category' => 'Choose price list',
    'h_price_category' => 'Defines default prices / discounts.',

    'f_credit_limit' => 'Credit Limit',
    'h_credit_limit' => 'Maximum allowed outstanding balance.',

    'f_account_status' => 'Account Status',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'status_suspended' => 'Suspended',
    'h_account_status' => 'Controls whether the customer can transact.',

    // Misc
    'loading' => 'Saving…',

    // Common Buttons/Titles
    'btn_save' => 'Save',
    'btn_cancel' => 'Cancel',
    'btn_close' => 'Close',
    'btn_back' => 'Back',
    'btn_edit' => 'Edit',
    'btn_update' => 'Update',
    'btn_print' => 'Print',
    'btn_new_invoice' => 'New Invoice',

    // Sections / Fields
    'section_basic' => 'Basic Information',
    'section_location' => 'Location',
    'section_contact_finance' => 'Contact & Finance',

    'f_code' => 'Code',
    'ph_code' => 'Auto or custom code',
    'h_code' => 'Unique reference for the customer (auto allowed).',

    'f_legal_name_ar' => 'Legal Name (Arabic)',
    'ph_legal_name_ar' => 'Enter Arabic legal name',
    'h_legal_ar' => 'Official Arabic name that appears on invoices.',

    'f_legal_name_en' => 'Legal Name (English)',
    'ph_legal_name_en' => 'Enter English legal name',
    'h_legal_en' => 'Official English name that appears on invoices.',

    'f_type' => 'Customer Type',
    'opt_individual' => 'Individual',
    'opt_company' => 'Company',
    'h_type' => 'Select the relation type.',

    'f_channel' => 'Sales Channel',
    'opt_retail' => 'Retail',
    'opt_wholesale' => 'Wholesale',
    'opt_online' => 'Online',
    'opt_pharmacy' => 'Pharmacy',
    'h_channel' => 'Where the customer is served.',

    'f_country' => 'Country',
    'ph_country' => 'Choose country',
    'h_country' => 'Used to determine address and taxation rules.',

    'f_governorate' => 'Governorate',
    'ph_governorate' => 'Choose governorate',
    'h_governorate' => 'Administrative region within the country.',

    'f_city_select' => 'City (List)',
    'ph_city_select' => 'Choose city',
    'h_city_select' => 'Pick an existing city from the list.',

    'f_area' => 'Area',
    'ph_area' => 'Choose area',
    'h_area' => 'Neighborhood / district.',

    'f_city_text' => 'City (Text)',
    'ph_city_text' => 'Type city name if not in list',
    'h_city_text' => 'Used when the city does not exist in the predefined list.',

    'f_phone' => 'Phone',
    'ph_phone' => 'Enter phone number',
    'h_phone' => 'Primary contact number.',

    'f_tax' => 'Tax Number',
    'ph_tax' => 'Enter VAT/Tax ID',
    'h_tax' => 'Registered taxpayer number if applicable.',

    'f_price_category' => 'Price Category',
    'ph_price_category' => 'Choose price list',
    'h_price_category' => 'Defines default prices / discounts.',

    'f_credit_limit' => 'Credit Limit',
    'h_credit_limit' => 'Maximum allowed outstanding balance.',

    'f_account_status' => 'Account Status',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'status_suspended' => 'Suspended',
    'h_account_status' => 'Controls whether the customer can transact.',

    // Show Page
    'title_customers_show' => 'Customer Profile',

    // Profile & Cards
    'card_profile' => 'Profile',
    'desc_profile' => 'General information and address.',
    'card_summary' => 'Financial Summary',
    'desc_summary' => 'Credit overview and latest activity.',
    'card_activity' => 'Activity',
    'card_contacts' => 'Contacts',
    'desc_contacts' => 'People responsible for communication.',
    'card_notes' => 'Internal Notes',
    'desc_notes' => 'Private notes visible to staff.',
    'no_notes' => 'No notes recorded.',

    // Table / labels
    'th_code' => 'Code',
    'th_name' => 'Name',
    'th_phone' => 'Phone',
    'th_status' => 'Status',
    'th_country' => 'Country',
    'th_governorate' => 'Governorate',
    'th_city' => 'City',
    'th_area' => 'Area',
    'th_price_category' => 'Price Category',
    'th_balance' => 'Balance',
    'th_credit_limit' => 'Credit Limit',
    'th_available' => 'Available',
    'th_open_invoices' => 'Open Invoices',
    'th_type' => 'Type',
    'th_reference' => 'Reference',
    'th_date' => 'Date',
    'th_value' => 'Amount',
    'th_person' => 'Person',
    'th_role' => 'Role',
    'th_email' => 'Email',

    // Tabs & Empty states
    'tab_invoices' => 'Invoices',
    'tab_receipts' => 'Receipts',
    'tab_returns' => 'Returns',
    'tab_latest' => 'Latest',
    'no_transactions' => 'No transactions found.',
    'no_invoices' => 'No invoices found.',
    'no_receipts' => 'No receipts found.',
    'no_returns' => 'No returns found.',
    'no_contacts' => 'No contacts defined.',

    // Misc
    'credit_used' => 'Credit used',
    'tt_copy' => 'Copy to clipboard',

    // Pages
    'supplier_title' => 'Suppliers',
    'supplier_list' => 'Suppliers List',
    'supplier_create' => 'Create Supplier',
    'supplier_edit' => 'Edit Supplier',
    'supplier_show' => 'Supplier Details',

    // Fields
    'supplier_code' => 'Supplier Code',
    'supplier_name' => 'Supplier Name',
    'name_ar' => 'Arabic Name',
    'name_en' => 'English Name',
    'commercial_register' => 'Commercial Register',
    'tax_number' => 'Tax Number',
    'category' => 'Category',
    'payment_term' => 'Payment Term',

    // Geography
    'country' => 'Country',
    'governorate' => 'Governorate',
    'city' => 'City',
    'area' => 'Area',

    // Status & actions
    'status' => 'Status',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'actions' => 'Actions',

    // Buttons
    'btn_save' => 'Save',
    'btn_update' => 'Update',
    'btn_back' => 'Back',
    'btn_create' => 'Add Supplier',
    'btn_show' => 'Show',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_toggle' => 'Toggle Status',

    // Common
    'no_data' => 'No data found',
    'search_supplier' => 'Search by name/code',

    // Success/Warnings
    'created_success' => '✅ Supplier created successfully.',
    'updated_success' => '✅ Supplier updated successfully.',
    'deleted_success' => '✅ Record deleted successfully.',
    'status_changed' => 'Status updated successfully.',
    'warn_inactive_supplier' => 'Warning: Supplier is inactive — purchasing is not allowed until activated.',

    // Placeholders + Descriptions
    'ph_code' => 'Enter a unique supplier code',
    'desc_code' => 'Used to link with other modules.',
    'ph_name_ar' => 'Enter Arabic name',
    'desc_name_ar' => 'Official Arabic name.',
    'ph_name_en' => 'Enter English name',
    'desc_name_en' => 'Official English name.',
    'ph_cr' => 'Commercial register (optional)',
    'desc_cr' => 'For legal verification.',
    'ph_tax' => 'Tax number (optional)',
    'desc_tax' => 'Required for fiscal invoices.',
    'ph_category' => 'Select category',
    'desc_category' => 'For reports and filters.',
    'ph_payment_term' => 'Select payment term',
    'desc_payment_term' => 'Due days & partial payments.',
    'desc_status' => 'Temporarily disable without deleting.',

    'ph_country' => 'Select country',
    'desc_country' => 'Supplier\'s country.',
    'ph_governorate' => 'Select governorate',
    'desc_governorate' => 'Within the selected country.',
    'ph_city' => 'Select city',
    'desc_city' => 'Within the governorate.',
    'ph_area' => 'Select area',
    'desc_area' => 'Within the city.',

    // Filters
    'filter_category' => 'Filter by category',
    'filter_governorate' => 'Filter by governorate',
    'filter_city' => 'Filter by city',
    'filter_status' => 'Filter by status',

    // SweetAlert2
    'alert_delete_title' => 'Warning',
    'alert_delete_text' => '⚠️ Are you sure you want to delete? This cannot be undone!',
    'alert_delete_confirm' => 'Yes, delete',
    'alert_delete_cancel' => 'Cancel',
    'alert_deleted' => 'Deleted!',
    'alert_deleted_text' => '✅ Deleted successfully.',

    'products_index_title' => 'Products Management',
    'product_create_title' => 'Create Product',
    'price_lists_title' => 'Price Lists',

    'search' => 'Search', 'all' => 'All', 'choose' => 'Choose', 'actions' => 'Actions', 'no_data' => 'No data.',
    'status' => 'Status', 'status_active' => 'Active', 'status_inactive' => 'Inactive',

    'code' => 'code', 'barcode' => 'Barcode', 'name' => 'Name',
    'name_ar' => 'Name (AR)', 'name_en' => 'Name (EN)',
    'description_ar' => 'Description (AR)', 'description_en' => 'Description (EN)',
    'unit' => 'Unit', 'category' => 'Category', 'tax_rate' => 'Tax Rate %', 'opening_stock' => 'Opening Stock',

    'ph_search_code_barcode_name' => 'Search by code/Barcode/Name…',
    'ph_code' => 'Enter internal code',
    'ph_barcode' => 'Enter barcode (optional)',
    'ph_name_ar' => 'Enter Arabic name',
    'ph_name_en' => 'Enter English name',
    'ph_desc_ar' => 'Arabic short description',
    'ph_desc_en' => 'English short description',
    'hint_search_products' => 'Use keywords for quick access.',
    'hint_code' => 'Unique code to avoid duplicates.',
    'hint_barcode' => 'Barcode must be unique.',
    'hint_name_ar' => 'Shown in Arabic UIs.',
    'hint_name_en' => 'Shown in English UIs.',
    'hint_unit' => 'Select a suitable unit.',
    'hint_category' => 'Choosing a category improves reports.',
    'hint_tax_rate' => 'Range 0 – 100.',
    'hint_opening_stock' => 'Beginning inventory.',
    'hint_status' => 'You can toggle it later from actions.',

    'filter_category' => 'Filter by Category',
    'filter_unit' => 'Filter by Unit',
    'filter_status' => 'Filter by Status',

    'btn_new_product' => 'New Product',
    'btn_save' => 'Save',
    'btn_back' => 'Back',

    'alert_title' => 'Warning',
    'alert_text' => 'Are you sure to delete? This cannot be undone!',
    'alert_confirm' => 'Yes, delete',
    'alert_cancel' => 'Cancel',
    'deleted' => 'Deleted',
    'msg_deleted_ok' => 'Deleted successfully.',
    'msg_saved_ok' => 'Saved successfully.',
    'msg_status_changed' => 'Status changed.',

    'err_price_conflict' => 'Price conflict — please adjust period or priority.',
    'err_price_conflict_banner' => 'Conflicting price for the same product within the same list and period.',
    'err_price_negative' => 'Price cannot be below 0.',
    // ... your previous translations

    'valid' => 'Valid',
    'invalid' => 'Invalid',
    'valid_from' => 'Valid From',
    'valid_to' => 'Valid To',
    'valid_date' => 'Valid Date',
    'valid_input' => 'Valid Input',
    'please_enter_valid_value' => 'Please enter a valid value',

    // 🧱 Headings
    'category_title' => 'Categories',
    'categories_management' => 'Categories Management',
    'category_create_title' => 'Create New Category',
    'category_edit_title' => 'Edit Category',
    'category_details' => 'Category Details',

    // 🔤 Fields
    'name' => 'Name',
    'name_ar' => 'Name (Arabic)',
    'name_en' => 'Name (English)',
    'description' => 'Description',
    'description_ar' => 'Description (Arabic)',
    'description_en' => 'Description (English)',
    'status' => 'Status',

    // ⚙️ Values
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'all' => 'All',

    // 🔎 Filters & Search
    'search' => 'Search',
    'filter_status' => 'Filter by Status',
    'ph_search_category' => 'Type category name in Arabic or English...',
    'hint_search_category' => 'You can search by full or partial category name.',
    'hint_status' => 'Select status to filter categories.',

    // 📝 Field hints
    'hint_name_ar' => 'Enter the category name in Arabic as it appears in the system.',
    'hint_name_en' => 'Enter the category name in English.',
    'hint_description_ar' => 'Write a short description of the category in Arabic.',
    'hint_description_en' => 'Write a short description of the category in English.',

    // 🧭 Buttons
    'btn_save' => 'Save',
    'btn_back' => 'Back',
    'btn_new_category' => 'New Category',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_update' => 'Update',
    'btn_cancel' => 'Cancel',

    // ⚡ Messages & Notifications
    'msg_saved_ok' => '✅ Data saved successfully.',
    'msg_deleted_ok' => '🗑️ Category deleted successfully.',
    'msg_status_changed' => '🔄 Category status changed successfully.',
    'no_data' => 'No data available.',
    'confirm_delete' => 'Are you sure you want to delete this category? This action cannot be undone.',

    // ⚠️ SweetAlert Messages
    'alert_title' => 'Warning',
    'alert_text' => '⚠️ Are you sure you want to delete this category?',
    'alert_confirm' => 'Yes, delete it',
    'alert_cancel' => 'Cancel',
    'deleted' => 'Deleted!',
    'updated' => 'Updated!',

    'products_title' => 'Products',
    'products_management_sub' => 'Manage product data and basic configurations.',

    // Headings
    'price_lists_title' => 'Price Lists',
    'price_lists_create_title' => 'Create Price List',
    'price_lists_edit_title' => 'Edit Price List',
    'basic_info' => 'Basic Information',

    // Fields
    'name' => 'Name',
    'name_ar' => 'Name (Arabic)',
    'name_en' => 'Name (English)',

    // Placeholders & Hints
    'ph_name_ar' => 'Enter the Arabic name',
    'ph_name_en' => 'Enter the English name',
    'hint_name_ar' => 'This name will be shown to Arabic users.',
    'hint_name_en' => 'This name will be shown to English users.',
    'show' => 'show',
    // Dates
    'valid_from' => 'Valid From',
    'valid_to' => 'Valid To',
    'hint_valid_from' => 'Start date of the list validity.',
    'hint_valid_to' => 'Leave empty for open-ended.',
    'validity' => 'Validity',

    // Status
    'status' => 'Status',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'hint_status' => 'Enable or disable this list.',

    // Price products
    'price_products' => 'Price products',
    'add_row' => 'Add Item',
    'product' => 'Product',
    'price' => 'Price',
    'min_qty' => 'Min Qty',
    'max_qty' => 'Max Qty',

    // Actions & Buttons
    'actions' => 'Actions',
    'btn_new' => 'New',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_save' => 'Save',
    'btn_back' => 'Back',
    'choose' => 'Choose',

    // Filters & Search
    'search' => 'Search',
    'ph_search' => 'Search by name...',
    'all' => 'All',
    'per_page' => 'Rows per page',
    'products_count' => 'products Count',

    // System messages
    'no_data' => 'No data found',
    'showing' => 'Showing',
    'of' => 'of',
    'msg_saved_ok' => 'Saved successfully.',
    'msg_updated_ok' => 'Updated successfully.',
    'msg_deleted_ok' => 'Deleted successfully.',
    // ===== Common / Global =====
    'inventory_title' => 'Inventory',
    'inventory_dashboard_title' => 'Inventory Dashboard',

    'search' => 'Search',
    'status' => 'Status',
    'all' => 'All',
    'active' => 'Active',
    'inactive' => 'Inactive',
    'yes' => 'Yes',
    'no' => 'No',
    'none' => 'None',
    'choose' => 'Choose',
    'actions' => 'Actions',
    'no_data' => 'No data',
    'notes' => 'Notes',
    'hint_notes' => 'You can write a general note or reason here',
    'date_from' => 'Date from',
    'date_to' => 'Date to',

    // Buttons
    'btn_save' => 'Save',
    'btn_cancel' => 'Cancel',
    'btn_back' => 'Back',
    'btn_new' => 'Add',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_refresh' => 'Reload',
    'btn_export' => 'Export',
    'btn_print' => 'Print',

    // Alerts / Flash
    'saved_success' => 'Saved successfully',
    'deleted' => 'Deleted',
    'deleted_success' => 'Deleted successfully.',
    'alert_title' => 'Warning',
    'alert_delete_text' => 'Are you sure? This action cannot be undone!',
    'alert_confirm_yes' => 'Yes, delete',
    'alert_confirm_cancel' => 'Cancel',

    // Statuses / Workflow
    'draft' => 'Draft',
    'posted' => 'Posted',
    'cancelled' => 'Cancelled',

    // ===== products =====
    'inventory_products_title' => 'Inventory products',
    'btn_new_item' => 'New Item',
    'add_new_item' => 'Add New Item',

    'item_name' => 'Item Name',
    'item_name_ar' => 'Item Name (AR)',
    'item_name_en' => 'Item Name (EN)',
    'code' => 'code',
    'uom' => 'UoM',
    'track_batch' => 'Track Batches',
    'track_serial' => 'Track Serials',

    'ph_search_code_name' => 'Search by name or code',
    'ph_item_name_ar' => 'مثال: بنادول',
    'ph_item_name_en' => 'e.g., Panadol',
    'ph_code' => 'e.g., PND-001',
    'ph_uom' => 'e.g., box',

    'hint_item_name' => 'Provide a clear name for the item',
    'hint_uom' => 'Enter the unit of measure',
    'hint_code' => 'Provide a unique code code',
    'hint_filter_status' => 'Filter by status',

    'inventory_deleted_success' => 'Item deleted successfully',
    'inventory_item_status_changed' => 'Item status changed',

    // Validations (products)
    'val_item_name_ar_required' => 'Arabic name is required',
    'val_item_name_en_required' => 'English name is required',
    'val_item_code_required' => 'code is required',
    'val_item_code_unique' => 'code has already been taken',
    'val_item_uom_required' => 'Unit of measure is required',

    // ===== Warehouses =====
    'inventory_warehouses_title' => 'Warehouses',
    'btn_new_warehouse' => 'New Warehouse',
    'warehouse' => 'Warehouse',
    'warehouse_code' => 'Warehouse Code',
    'warehouse_branch' => 'Branch',

    'warehouse_deleted_success' => 'Warehouse deleted successfully',
    'warehouse_status_changed' => 'Warehouse status changed',

    // Validations (Warehouses)
    'val_wh_name_ar_required' => 'Warehouse Arabic name is required',
    'val_wh_name_en_required' => 'Warehouse English name is required',
    'val_wh_code_required' => 'Warehouse code is required',
    'val_wh_code_unique' => 'Warehouse code has already been taken',

    // ===== Transactions =====
    'inventory_transactions_title' => 'Stock Transactions',
    'inventory_transactions_create' => 'Create Stock Transaction',
    'btn_new_transaction' => 'New Transaction',
    'add_new_transaction' => 'Add New Transaction',

    'trx_no' => 'Trx No.',
    'type' => 'Type',
    'trx_date' => 'Trx Date',
    'from' => 'From',
    'to' => 'To',
    'from_warehouse' => 'From Warehouse',
    'to_warehouse' => 'To Warehouse',

    'ph_search_trx_no' => 'Search by transaction no.',

    'lines' => 'Lines',
    'add_line' => 'Add Line',
    'item' => 'Item',
    'qty' => 'Qty',
    'reason' => 'Reason',

    'hint_trx_type' => 'Choose the transaction type',
    'hint_trx_date' => 'Transaction date & time',
    'hint_from_wh' => 'Choose the source warehouse (optional)',
    'hint_to_wh' => 'Choose the destination warehouse (optional)',
    'hint_item' => 'Choose the item',
    'hint_qty' => 'Enter the required quantity',

    // Transaction Types
    'trx_sales_issue' => 'Sales Issue',
    'trx_sales_return' => 'Sales Return',
    'trx_adjustment' => 'Adjustment',
    'trx_transfer' => 'Transfer',
    'trx_purchase_receive' => 'Purchase Receive',

    // Transaction messages
    'cannot_post_non_draft' => 'Cannot post a non-draft transaction',
    'posted_success' => 'Transaction posted successfully',
    'cannot_cancel_posted' => 'Cannot cancel a posted transaction',
    'cancelled_success' => 'Transaction cancelled successfully',
    'cannot_delete_posted' => 'Cannot delete a posted transaction',

    // Validations (Transactions)
    'val_trx_type_required' => 'Transaction type is required',
    'val_trx_date_required' => 'Transaction date is required',
    'val_trx_item_required' => 'Item is required',
    'val_trx_qty_min' => 'Quantity must be greater than zero',
    'val_trx_uom_required' => 'Line unit of measure is required',

    // ===== Counts (Stock Count) =====
    'inventory_counts_title' => 'Stock Counts',
    'count_start' => 'Start Count',
    'count_policy' => 'Count Policy',
    'count_policy_periodic' => 'Periodic Count',
    'count_policy_spot' => 'Spot Check',
    'count_started' => 'Stock count started successfully',
    'count_open' => 'Open',
    'count_review' => 'In Review',
    'count_approved' => 'Approved',
    'count_rejected' => 'Rejected',
    'count_system_qty' => 'System Qty',
    'count_counted_qty' => 'Counted Qty',
    'count_difference_qty' => 'Difference Qty',
    'count_approve' => 'Approve Count',
    'count_approved_success' => 'Count approved and balances updated successfully',
    'count_reject' => 'Reject Count',
    'count_rejected_success' => 'Count rejected',

    // Count validations/messages
    'val_count_warehouse_required' => 'Please choose the warehouse for counting',
    'val_count_policy_required' => 'Count policy is required',
    'val_count_policy_invalid' => 'Invalid count policy',

    // ===== Alerts =====
    'inventory_alerts_title' => 'Inventory Alerts',
    'reorder_alerts' => 'Reorder Alerts',
    'expiry_alerts' => 'Expiry Alerts',
    'expired_stock' => 'Expired Stock',
    'reorder_suggest' => 'Suggest creating a purchase order or an inter-warehouse transfer',
    'expiry_days_left' => 'Days left to expire',
    'alert_generated' => 'Alert generated',

    // ===== Reports =====
    'inventory_reports_title' => 'Inventory Reports',
    'report_stock_movements' => 'Stock Movements Report',
    'report_counts_diff' => 'Stock Count & Differences Report',
    'report_batches' => 'Batches Report',
    'report_alerts' => 'Alerts Report',
    'report_transfers' => 'Inter-branch Transfers Report',
    'report_negative' => 'Negative Stock Report',

    // ===== Settings =====
    'inventory_settings_title' => 'Inventory Settings',
    'negative_stock_policy' => 'Negative Stock Policy',
    'negative_stock_block' => 'Block negatives',
    'negative_stock_warn' => 'Allow with warning',
    'expiry_alert_days' => 'Expiry Alert Days',
    'transaction_sequences' => 'Transaction Sequences',
    'sequence_pattern' => 'Sequence Pattern (e.g., INV-TRX-{YYYY}-{####})',

    // Negative stock system messages
    'neg_blocked' => 'Negative stock blocked – requested qty exceeds available.',
    'neg_allowed_warn' => 'Negative stock allowed with warning and logged to discrepancies.',

    // ===== Filters / Headings helpers =====
    'warehouse_filter' => 'Warehouse Filter',
    'from_warehouse_filter' => 'From Warehouse',
    'to_warehouse_filter' => 'To Warehouse',
    // General Titles
    'inventory_products_title' => 'products',
    'inventory_warehouses_title' => 'Warehouses',
    'inventory_transactions_title' => 'Transactions',
    'inventory_counts_title' => 'Stock Counts',
    'inventory_alerts_title' => 'Alerts',
    'inventory_settings_title' => 'Settings',
    'inventory_reports_title' => 'Reports',

    // Buttons
    'btn_new_item' => 'Add New Item',
    'btn_save' => 'Save',
    'btn_cancel' => 'Cancel',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',

    // Messages
    'no_data' => 'No data available.',
    'saved_success' => 'Saved successfully ✅',
    'deleted_success' => 'Deleted successfully ✅',
    'status_changed' => 'Status changed successfully',
    'export_in_progress' => 'Preparing export file...',
    'alert_title' => 'Warning',
    'alert_delete_text' => '⚠️ Are you sure you want to delete this record? This action cannot be undone!',
    'alert_confirm_yes' => 'Yes, Delete it',
    'alert_confirm_cancel' => 'Cancel',
    'deleted' => 'Deleted!',

    // Fields
    'item_name' => 'Item Name',
    'code' => 'code',
    'uom' => 'Unit',
    'track_batch' => 'Track Batch',
    'track_serial' => 'Track Serial',
    'status' => 'Status',
    'actions' => 'Actions',

    // Status
    'active' => 'Active',
    'inactive' => 'Inactive',
    'yes' => 'Yes',
    'no' => 'No',
    'all' => 'All',

    // Search / Filters
    'search' => 'Search',
    'ph_search_code_name' => 'Search by name or code...',
    'hint_search_products' => 'You can search by Arabic/English name or code.',

    // Filters for Reports
    'filter_warehouse' => 'Warehouse',
    'filter_item' => 'Item',
    'filter_type' => 'Transaction Type',
    'date_from' => 'Date From',
    'date_to' => 'Date To',

    // Transaction Types
    'type_sales_issue' => 'Sales Issue',
    'type_sales_return' => 'Sales Return',
    'type_adjustment' => 'Adjustment',
    'type_transfer' => 'Transfer',
    'type_purchase_receive' => 'Purchase Receive',
    'status_draft' => 'Draft',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',

    // Extra fields in report
    'trx_no' => 'Transaction No.',
    'trx_date' => 'Transaction Date',
    'warehouse_from' => 'From Warehouse',
    'warehouse_to' => 'To Warehouse',
    'type' => 'Type',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',
    'status_draft' => 'Draft',
    'no_batches' => 'No batches available',
    'no_patches' => 'No batches available', // fallback for the typo
    'hint_expiry_date' => "Select this product's expiry date.",

    // Reports
    'inventory_reports' => 'Inventory Reports',
    'export_excel' => 'Export Excel',
    'product_image' => 'Product Image',
    'hint_image' => 'Upload a clear product photo (JPG/PNG, up to 2MB). Drag & drop or choose a file.',
    'choose_batch' => ' choose batch',
    'small' => 'small',
    'medium' => 'medium',
    'large' => 'large',
    'hint_track_batch' => 'Enable if the item is managed by batch/expiry (Batch/Expiry).',
    'hint_track_serial' => 'Enable if each unit has a unique serial number to track.',
    'hint_desc_ar' => 'Enter the Arabic description to show in POS and reports.',
    'hint_desc_en' => 'Enter the English description (if available) for multilingual display.',
    'hint_reorder' => 'Reorder level: minimum stock before triggering alerts and replenishment.',
    'reorder_level' => 'Reorder Level',

    'clear_filters' => 'Clear Filters',
    'image' => 'Image',
    'confirm_delete_title' => 'Warning',
    'confirm_delete_text' => 'Are you sure you want to delete this record? This action cannot be undone.',
    'btn_yes_delete' => 'Yes, delete',
    'btn_cancel' => 'Cancel',
    'remove_image' => 'Remove Image',
    'units_settings' => 'Units Settings',
    'Go_to_settings_now' => 'Go to settings now',
    'view_image' => 'View Image',
    'close' => 'Close',
    // ===== Inventory Count (Stocktaking) =====
    'start_new_count' => 'Start New Count',
    'warehouse' => 'Warehouse',
    'choose' => 'Choose',
    'policy' => 'Counting Policy',
    'count_periodic' => 'Periodic Count',
    'count_spot' => 'Spot Count',
    'notes' => 'Notes',
    'hint_notes' => 'Optional notes…',
    'btn_start' => 'Start',
    'previous_counts' => 'Previous Counts',
    'status' => 'Status',
    'started_at' => 'Started At',
    'no_data' => 'No data available',

    // statuses (used with __('pos.' . $c->status))
    'open' => 'Open',
    'closed' => 'Closed',
    // ===== Inventory Alerts =====
    'inventory_alerts_title' => 'Inventory Alerts',
    'alert_type' => 'Alert Type',
    'alert_reorder' => 'Reorder',
    'alert_expiry' => 'Near Expiry',
    'alert_expired' => 'Expired',

    'item' => 'Item',
    'warehouse' => 'Warehouse',
    'qty' => 'Qty',
    'alert_message' => 'Alert Message',
    'created_at' => 'Created At',
    'no_alerts' => 'No alerts found',

    // Dynamic messages
    'reorder_alert_msg' => 'Available quantity of :item is below the reorder level.',
    'expiry_alert_msg' => ':item is approaching its expiry date — sell/rotate first.',
    'expired_alert_msg' => ':item has expired — stop selling and take proper action.',

    'units_title' => 'Units Management',
    'units_index' => 'Units List',
    'units_create' => 'Create Unit',
    'units_edit' => 'Edit Unit',

    'name_ar' => 'Name (Arabic)',
    'name_en' => 'Name (English)',
    'description_ar' => 'Description (Arabic)',
    'description_en' => 'Description (English)',
    'level' => 'Level',
    'status' => 'Status',
    'minor' => 'Minor Unit',
    'middle' => 'Middle Unit',
    'major' => 'Major Unit',
    'active' => 'Active',
    'inactive' => 'Inactive',

    'btn_save' => 'Save',
    'btn_update' => 'Update',
    'btn_cancel' => 'Cancel',
    'btn_new' => 'New Unit',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_toggle_status' => 'Toggle Status',
    'btn_search' => 'Search',
    'btn_reset' => 'Reset',

    'th_id' => '#',
    'th_name' => 'Name',
    'th_level' => 'Level',
    'th_status' => 'Status',
    'th_actions' => 'Actions',

    'hint_name_ar' => 'Enter the unit name in Arabic.',
    'hint_name_en' => 'Enter the unit name in English.',
    'hint_description_ar' => 'Short Arabic description (optional).',
    'hint_description_en' => 'Short English description (optional).',
    'hint_level' => 'Choose the unit level (minor/middle/major).',
    'hint_status' => 'Choose the activation status.',

    'filter_search' => 'Search by name',
    'filter_level' => 'Filter by level',
    'filter_status' => 'Filter by status',

    'msg_created' => '✅ Unit created successfully.',
    'msg_updated' => '✅ Unit updated successfully.',
    'msg_deleted' => '✅ Unit deleted successfully.',
    'msg_status_toggled' => '✅ Unit status updated.',
    // Manage page
    'page_manage_products_title' => 'Products Management',
    'page_manage_products_sub' => 'Quick shortcuts to Units, Categories, Items Data, and Settings',

    // Cards
    'nav_units' => 'Units',
    'nav_units_sub' => 'Manage measurement units (Minor/Middle/Major)',
    'nav_categories' => 'Categories',
    'nav_categories_sub' => 'Manage product categories',
    'nav_products_data' => 'Items Data',
    'nav_products_data_sub' => 'Manage products, barcodes, and pricing',
    'nav_general_settings' => 'General Settings',
    'nav_general_settings_sub' => 'System options & preferences',
    'categories_index_sub' => 'Browse, search, and manage product categories.',
    // ===== Create Product Page =====
    'product_create_title' => 'Create Product',
    'product_create_sub' => 'Enter basic information, units & settings, then save.',

    // Image
    'product_image' => 'Product Image',
    'hint_product_image' => 'Supported: PNG / JPG / WEBP — Max size 2MB',
    'remove' => 'Remove',

    // Basic fields (4-in-a-row)
    'code' => 'code',
    'hint_code' => 'Manual code used in reports/integrations',
    'barcode' => 'Barcode',
    'hint_barcode' => 'Optional — CODE128 compatible',
    'name_ar' => 'Name (Arabic)',
    'name_en' => 'Name (English)',

    // Description
    'description_ar' => 'Description (Arabic)',
    'description_en' => 'Description (English)',

    // Dropdowns
    'category' => 'Category',
    'supplier' => 'Supplier',
    'choose' => 'Choose',

    // Status
    'status' => 'Status',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',

    // Units matrix
    'units_matrix' => 'Units Matrix',
    'field' => 'Field',
    'minor' => 'Minor Unit',
    'middle' => 'Middle Unit',
    'major' => 'Major Unit',
    'cost_price' => 'Cost Price',
    'sale_price' => 'Sale Price',
    'conv_factor' => 'Conversion Factor',
    'sale_unit' => 'Sale Unit',
    'purchase_unit' => 'Purchase Unit',

    // Expiry
    'expiry_settings' => 'Item Expiry',
    'has_expiry' => 'Has expiry?',
    'expiry_unit' => 'Expiry Unit',
    'expiry_value' => 'Value',
    'expiry_weekdays' => 'Weekdays',
    'day' => 'Day',
    'month' => 'Month',
    'year' => 'Year',

    // Weekdays (if you want to use from translations)
    'wd_sat' => 'Saturday',
    'wd_sun' => 'Sunday',
    'wd_mon' => 'Monday',
    'wd_tue' => 'Tuesday',
    'wd_wed' => 'Wednesday',
    'wd_thu' => 'Thursday',
    'wd_fri' => 'Friday',

    // Buttons
    'btn_save' => 'Save',
    'btn_cancel' => 'Cancel',
    'btn_back' => 'Back',

    // Generic/success
    'saved_success' => 'Saved successfully',

    // (Optional) common validation messages for create
    'val_code_required' => 'code is required.',
    'val_code_unique' => 'This code is already taken.',
    'val_name_ar_required' => 'Arabic name is required.',
    'val_name_en_required' => 'English name is required.',
    'val_factor_min' => 'Conversion factor must be at least 1.',
    'val_expiry_unit_req' => 'Please choose an expiry unit.',
    'view' => 'View',

    'print_selected' => 'Print Selected',
    'print_page_title' => 'Barcode Print',
    'print_page_hint' => 'Review the preview then click Print',
    'btn_print' => 'Print',

    // === Common / Buttons ===
    'btn_back' => 'Back',
    'btn_cancel' => 'Cancel',
    'btn_save' => 'Save',
    'btn_update' => 'Update',
    'yes' => 'Yes',
    'no' => 'No',
    'choose' => 'Choose',

    // === Products: headers ===
    'product_create_title' => 'Create Product',
    'product_create_sub' => 'Enter basic data, unit matrix, and expiry settings',
    'product_edit_title' => 'Edit Product',
    'product_edit_sub' => 'Update basic data, unit matrix, and expiry settings',
    'saved_success' => 'Saved/updated successfully',

    // === Image ===
    'product_image' => 'Product Image',
    'hint_product_image' => 'Supported: PNG / JPG / WEBP up to 2MB',
    'remove' => 'Remove',
    'preview_selected_file' => 'An image is selected',
    'preview_existing_image' => 'An image already exists',
    'preview_no_image' => 'No image',

    // === Basics (4 fields) ===
    'code' => 'code',
    'ph_code' => 'e.g., PRD-0001',
    'hint_code' => 'Unique internal identifier; appears in reports',

    'barcode' => 'Barcode',
    'ph_barcode' => 'e.g., 6221234567890',
    'hint_barcode' => 'Optional — enter item barcode if available (CODE128/EAN-13…)',

    'name_ar' => 'Name (Arabic)',
    'ph_name_ar' => 'Enter Arabic name',
    'hint_name_ar' => 'Shown in Arabic UI and Arabic invoices',

    'name_en' => 'Name (English)',
    'ph_name_en' => 'Enter English name',
    'hint_name_en' => 'Shown in English UI and English invoices',

    'description_ar' => 'Description (Arabic)',
    'ph_description_ar' => 'Short Arabic description',
    'description_en' => 'Description (English)',
    'ph_description_en' => 'Short English description',
    'hint_description' => 'Optional — helps clarify item details to users',

    'category' => 'Category',
    'hint_category' => 'Choose the category that the item belongs to for easier search/reporting',

    'supplier' => 'Supplier',
    'hint_supplier' => 'Pick the primary supplier used for purchase orders',

    'status' => 'Status',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'hint_status' => 'Control enabling/disabling the item for listing and sales',

    // === Units matrix ===
    'units_matrix' => 'Units Matrix',
    'field' => 'Field',
    'minor' => 'Minor Unit',
    'middle' => 'Middle Unit',
    'major' => 'Major Unit',

    'unit' => 'Unit',
    'hint_pick_unit' => 'Choose a unit for this level from the system units',

    'cost_price' => 'Cost Price',
    'hint_cost' => 'Enter purchase/manufacturing cost per unit',

    'sale_price' => 'Sale Price',
    'hint_price' => 'Enter suggested sale price per unit',

    'conv_factor' => 'Conversion Factor',
    'hint_factor' => 'Number of smaller units composing this unit (default 1)',

    'sale_unit' => 'Sale Unit',
    'hint_sale_unit' => 'Must be one of the three units selected above',

    'purchase_unit' => 'Purchase Unit',
    'hint_purchase_unit' => 'Must be one of the three units selected above',

    // === Expiry ===
    'expiry_settings' => 'Expiry Settings',
    'has_expiry' => 'Has expiry?',
    'expiry_unit' => 'Expiry Unit',
    'hint_expiry_unit' => 'Choose whether expiry is in days, months, or years',
    'expiry_value' => 'Value',
    'hint_expiry_value' => 'Enter number of days/months/years according to chosen unit',
    'expiry_weekdays' => 'Weekdays',
    'hint_expiry_days' => 'Pick allowed weekdays when the unit is day',

    'day' => 'Day',
    'month' => 'Month',
    'year' => 'Year',

    'sat' => 'Saturday',
    'sun' => 'Sunday',
    'mon' => 'Monday',
    'tue' => 'Tuesday',
    'wed' => 'Wednesday',
    'thu' => 'Thursday',
    'fri' => 'Friday',

    // === Print page (optional) ===
    'print_page_title' => 'Barcode Printing',
    'print_page_hint' => 'Review the preview then click Print',
    'btn_print' => 'Print',
    'basic_info_title' => ' Basic Information',
    'inventory_transactions_sub' => 'Inventory Transactions',

    'clear_selection' => 'Clear selection',
    'select_all' => 'Select all',
    'deselect_all' => 'Deselect all',
    'invert_selection' => 'Invert selection',
    'bulk_actions' => 'Bulk actions',
    'delete_selected' => 'Delete selected',
    'restore_selected' => 'Restore selected',
    'export_selected' => 'Export selected',
    'print_selected' => 'Print selected',
    'change_status' => 'Change status',
    'mark_active' => 'Mark as active',
    'mark_inactive' => 'Mark as inactive',
    'selected_rows' => '{0} No rows selected|{1} 1 row selected|[2,*] :count rows selected',
    // Buttons
    'btn_save' => 'Save',
    'btn_cancel' => 'Cancel',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_back' => 'Back',
    'btn_save_changes' => 'Save Changes',
    'btn_apply_filters' => 'Apply',
    'btn_reset' => 'Reset',

    // Messages
    'msg_created' => 'Warehouse created successfully',
    'msg_updated' => 'Changes saved successfully',
    'msg_deleted' => 'Warehouse deleted',
    'please_check_errors' => 'Please check the errors below',
    'confirm_delete_warehouse' => 'Delete this warehouse?',
    'no_data' => 'No data',

    // Titles
    'warehouses_title' => 'Warehouses',
    'btn_new_warehouse' => 'New Warehouse',
    'edit_warehouse' => 'Edit Warehouse',

    // Fields
    'warehouse_name_ar' => 'Warehouse Name (AR)',
    'warehouse_name_en' => 'Warehouse Name (EN)',
    'ph_warehouse_name_ar' => 'Write warehouse name in Arabic',
    'ph_warehouse_name_en' => 'Warehouse name in English',
    'hint_warehouse_name' => 'Enter the warehouse name in Arabic.',
    'hint_warehouse_name_en' => 'Enter the warehouse name in English.',

    'code' => 'Code',
    'ph_code' => 'WH-001',
    'hint_unique_warehouse_code' => 'Unique warehouse code.',

    'branch' => 'Branch',
    'select_branch' => '— Select Branch —',
    'hint_select_branch' => 'Choose the branch associated with this warehouse.',
    'all_branches' => 'All branches',

    'status' => 'Status',
    'active' => 'Active',
    'inactive' => 'Inactive',

    'warehouse_type' => 'Warehouse Type',
    'warehouse_type_short' => 'Type',
    'main' => 'Main',
    'sub' => 'Sub',
    'hint_warehouse_type' => 'Choose whether the warehouse is main or sub.',

    'warehouse_managers' => 'Warehouse Managers',
    'hint_select_multiple_managers' => 'You can select multiple managers.',
    'managers_count' => 'Managers',
    'none' => 'None',

    'warehouse_address' => 'Warehouse Address',
    'ph_warehouse_address' => 'e.g., 12 El-Nasr St., Warehouse #3',
    'hint_address' => 'Provide a clear warehouse location.',

    'category' => 'Category',
    'select_category' => '— Select Category —',
    'hint_select_category' => 'Pick a category first to load its products.',

    'products' => 'Products',
    'products_all_category' => 'Entire Category (All products)',
    'products_all_chip' => 'Entire Category',
    'hint_products_all' => 'If you choose Entire Category, individual product selections will be ignored.',
    'err_load_products' => 'Failed to load products for this category',
    'no_products_in_category' => 'No products found in this category',
    // Filters/Search
    'search' => 'Search',
    'ph_search_wh' => 'Search by code or name',
    'all' => 'All',
    'name' => 'Name',
    'actions' => 'Actions',
    'select_category_first' => '— Select a category first —',

    // ===== General Titles =====
    'warehouses_title' => 'Warehouses',
    'warehouse_details' => 'Warehouse Details',

    // ===== Common Buttons =====
    'btn_back' => 'Back',
    'btn_edit' => 'Edit',
    'btn_save' => 'Save',
    'btn_save_changes' => 'Save Changes',
    'btn_cancel' => 'Cancel',
    'btn_new_warehouse' => 'New Warehouse',
    'btn_show' => 'Show',
    'btn_delete' => 'Delete',
    'btn_reset' => 'Reset',
    'actions' => 'Actions',

    // ===== Core Fields =====
    'warehouse_name' => 'Warehouse Name',
    'warehouse_name_ar' => 'Warehouse Name (AR)',
    'warehouse_name_en' => 'Warehouse Name (EN)',
    'code' => 'Code',
    'branch' => 'Branch',
    'status' => 'Status',
    'active' => 'Active',
    'inactive' => 'Inactive',
    'warehouse_type' => 'Warehouse Type',
    'warehouse_type_short' => 'Type',
    'main' => 'Main',
    'sub' => 'Sub',
    'warehouse_address' => 'Warehouse Address',
    'warehouse_managers' => 'Warehouse Managers',
    'category' => 'Category',
    'products' => 'Products',

    // ===== Show View Bits =====
    'lang_current' => 'Current Language',
    'products_all_chip' => 'Entire Category',

    // ===== Filters & Index =====
    'search' => 'Search',
    'ph_search_wh' => 'Search by name or code',
    'all' => 'All',
    'all_branches' => 'All Branches',
    'per_page' => 'Per Page',
    'name' => 'Name',
    'managers_count' => 'Managers Count',
    'none' => 'None',
    'no_data' => 'No data found',

    // ===== Flash Messages =====
    'msg_created' => 'Warehouse created successfully.',
    'msg_updated' => 'Warehouse updated successfully.',
    'msg_deleted' => 'Warehouse deleted successfully.',

    // ===== Optional Hints/Placeholders =====
    'ph_code' => 'e.g., WH-001',
    'hint_unique_warehouse_code' => 'Warehouse code must be unique.',
    'hint_warehouse_name' => 'Enter the warehouse name in Arabic.',
    'hint_warehouse_name_en' => 'Enter the warehouse name in English.',
    'hint_select_branch' => 'Choose the branch of this warehouse.',
    'hint_warehouse_type' => 'Select whether the warehouse is main or sub.',
    'hint_address' => 'Provide a clear location description.',
    'select_branch' => 'Select branch',
    'select_category' => 'Select category',
    'products_all_category' => 'Entire category (all products)',
    'hint_products_all' => 'If “Entire category” is selected, specific product choices are ignored.',
    'select_category_first' => 'Select a category to show products.',
    'no_products_in_category' => 'No products in this category.',

    // ======== Common ========
    'all' => 'All',
    'yes' => 'Yes',
    'no' => 'No',
    'no_value' => 'N/A',
    'actions' => 'Actions',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'save' => 'Save',
    'back' => 'Back',
    'no_data' => 'No data available',
    'search' => 'Search',
    'code' => 'Code',
    'name' => 'Name',
    'description' => 'Description',
    'type' => 'Type',
    'period' => 'Period',
    'priority' => 'Priority',
    'stackable' => 'Stackable',
    'date_from' => 'From',
    'date_to' => 'To',
    'hours_from' => 'From Hour',
    'hours_to' => 'To Hour',
    'status' => 'Status',
    'status_active' => 'Active',
    'status_paused' => 'Paused',
    'status_expired' => 'Expired',
    'status_draft' => 'Draft',
    'toggle_status' => 'Toggle Status',

    // ======== Offers ========
    'offers_title' => 'Promotional Offers',
    'btn_new_offer' => 'New Offer',
    'create_offer' => 'Create Offer',
    'edit_offer' => 'Edit Offer',
    'type_percentage' => 'Percentage',
    'type_fixed' => 'Fixed Amount',
    'type_bxgy' => 'Buy X Get Y',
    'type_bundle' => 'Bundle',
    'discount_value' => 'Discount Value',
    'x_qty' => 'X Quantity',
    'y_qty' => 'Y Quantity',
    'bundle_price' => 'Bundle Price',
    'max_discount_per_order' => 'Max Discount / Order',

    // ======== Coupons ========
    'coupons_title' => 'Coupons',
    'btn_new_coupon' => 'New Coupon',
    'create_coupon' => 'Create Coupon',
    'edit_coupon' => 'Edit Coupon',
    'usage' => 'Usage',
    'max_uses_per_customer' => 'Max Uses / Customer',
    'max_total_uses' => 'Max Total Uses',
    'branches' => 'Applicable Branches',
    'customers' => 'Applicable Customers',
    // ======== Placeholders & Hints ========
    'ph_search_offer' => 'Search by code/name',
    'ph_search_coupon' => 'Search coupon by code/name',
    'ph_name_ar' => 'Arabic name',
    'ph_name_en' => 'English name',
    'ph_description' => 'Short description',
    'hint_search_offer' => 'Enter code or part of the name.',
    'hint_search_coupon' => 'Search by coupon code or name.',
    'hint_status' => 'Filter by status.',
    'hint_type' => 'Filter by type.',
    'hint_type_offer' => 'Pick the offer type to reveal relevant fields.',
    'hint_discount_value' => 'Percentage: 0-100. Fixed: positive number.',
    'hint_bxgy_x' => 'Units to buy.',
    'hint_bxgy_y' => 'Units free.',
    'hint_bundle_price' => 'Final price for the bundle.',
    'hint_priority' => 'Higher number = higher priority.',
    'hint_stackable' => 'Can be combined with other offers?',
    'hint_date_range' => 'Filter by validity range.',
    'hint_period' => 'Leave empty for open period.',
    'hint_hours' => 'Optional daily hours.',
    'hint_name' => 'Clear label for reports and POS.',
    'hint_max_discount' => 'Maximum discount per one invoice.',
    'hint_max_uses_per_customer' => 'Maximum times a single customer can use.',
    'hint_max_total_uses' => 'Leave empty to allow unlimited.',

    // ======== Alerts & Messages ========
    'alert_title' => 'Warning',
    'alert_text' => 'Are you sure to delete? This cannot be undone.',
    'alert_yes_delete' => 'Yes, delete',
    'alert_cancel' => 'Cancel',
    'deleted' => 'Deleted',
    'msg_deleted_ok' => 'Deleted successfully.',
    'msg_saved_ok' => 'Saved successfully.',
    'msg_status_changed' => 'Status updated.',
    'validation_required' => 'This field is required',

    // ======== Engine/System messages ========
    'engine_applied_higher_priority' => 'A higher-priority offer was applied.',
    'engine_coupon_limit_reached' => 'Customer has exceeded the coupon usage limit.',
    'engine_offer_expired' => 'Offer has expired and was not applied.',
    'engine_bulk_import_ok' => ':count coupon codes were imported successfully.',
    'engine_not_eligible' => 'Offer is not eligible for this branch or date.',
    'balance_title' => 'Stock Balance',
    'rebuild_btn' => 'Rebuild Balance',
    'rebuild_confirm' => 'Are you sure you want to rebuild balance?',
    'balance_missing_table' => 'Table stock_balances does not exist. Run migrations first.',
    'balance_rebuilt_ok' => 'Stock balance rebuilt successfully.',
    'balance_rebuilt_fail' => 'Failed to rebuild balance',

    'warehouse' => 'Warehouse',
    'product' => 'Product',
    'uom' => 'Unit',
    'onhand' => 'On-hand',
    'last_update' => 'Last update',

    'search' => 'Search',
    'search_ph' => 'Search by name/unit',
    'search_btn' => 'Search',
    'clear' => 'Clear',
    'all' => '— All —',
    'no_data' => 'No data yet — run migrations or add transactions.',

    // Common
    'choose' => '— Choose —',
    'save' => 'Save',
    'refresh' => 'Refresh',
    'back' => 'Back',
    'search' => 'Search',
    'all' => 'All',
    'user' => 'User',
    'actions' => 'Actions',
    'no_data' => 'No data',
    'per_page' => 'Per Page',

    // Confirm / Alerts
    'confirm_delete_title' => 'Warning',
    'confirm_delete_text' => '⚠️ Are you sure you want to delete this record? This cannot be undone.',
    'confirm_delete_row_text' => '⚠️ Are you sure you want to delete this row?',
    'confirm' => 'Yes, Confirm',
    'cancel' => 'Cancel',
    'deleted' => 'Deleted',
    'deleted_ok' => '✅ Deleted successfully.',
    'row_deleted_ok' => '✅ Row deleted successfully.',

    // Status
    'status' => 'Status',
    'status_draft' => 'Draft',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',

    // Types
    'type' => 'Type',
    'trx_type' => 'Movement Type',
    'trx_type_in' => 'In',
    'trx_type_out' => 'Out',
    'trx_type_transfer' => 'Transfer',
    'trx_type_direct_add' => 'Direct Add',

    // Date filters
    'date_from' => 'Date From',
    'date_to' => 'Date To',

    // General fields
    'notes' => 'Notes',
    'hint_notes_json' => 'You may type plain text or multi-language JSON like {"ar":"ملاحظة","en":"Note"}.',

    // Warehouses
    'warehouse_any' => 'Warehouse (Any)',
    'from_warehouse' => 'From Warehouse',
    'to_warehouse' => 'To Warehouse',
    'hint_from_warehouse' => 'Used for Out/Transfer types.',
    'hint_to_warehouse' => 'Used for In/Transfer/Direct Add types.',

    // Products / Units
    'product' => 'Product',
    'choose_product' => '— Choose product —',
    'hint_product' => 'Pick the product to move.',

    'unit' => 'Unit',
    'choose_unit' => '— Choose unit —',
    'hint_unit' => 'Select package/measure unit (large/medium/small) if applicable.',

    'uom_text' => 'UOM (Text)',
    'hint_uom_text' => 'Type a short label like PCS / BOX if needed.',

    // Quantities & balance
    'qty' => 'Qty',
    'hint_qty' => 'Enter quantity with 4 decimal places.',
    'onhand' => 'On hand',

    // Batch / Expiry / Reason
    'expiry_date' => 'Expiry Date',
    'hint_expiry' => 'Optional, for perishable items.',
    'batch_no' => 'Batch No.',
    'hint_batch' => 'Optional: batch/lot number.',
    'reason' => 'Reason',
    'reason_ph' => 'Movement reason (optional)',
    'hint_reason' => 'Add a short reason for future reference.',

    // Lines table
    'trx_items_title' => 'Movement Details',
    'add_row' => 'Add row',
    'remove_row' => 'Remove row',

    // Movement form
    'trx_form_title' => 'Add Stock Movement',
    'trx_edit_title' => 'Edit Stock Movement',
    'trx_date' => 'Movement Date',
    'hint_trx_date' => 'Select the movement day.',
    'hint_trx_type' => 'Choose the movement type.',

    // Movements index
    'trx_index_title' => 'Stock Movements',
    'trx_index_subtitle' => 'Browse, filter and report movements',
    'trx_new' => 'New Movement',
    'search_ph_trx' => 'Search by number/notes/type',
    'trx_no' => 'Movement No.',
    'warehouse' => 'Warehouse',
    'from' => 'From',
    'to' => 'To',

    // ===== Purchases - Menu/List =====
    'purchases_title' => 'Purchases',
    'purchases_index_title' => 'Purchases List',
    'purchases_index_subtitle' => 'Manage purchase invoices with filters and actions.',
    'purchases_new' => 'New Purchase',

    // List toolbar
    'search' => 'Search',
    'purchases_search_ph' => 'Search by invoice no. or notes…',
    'status' => 'Status',
    'all' => 'All',
    'date_from' => 'Date From',
    'date_to' => 'Date To',
    'per_page' => 'Per page',

    // Table headers
    'purchase_no' => 'Invoice No.',
    'purchase_date' => 'Purchase Date',
    'delivery_date' => 'Delivery Date',
    'supplier' => 'Supplier',
    'warehouse' => 'Warehouse',
    'items_count' => 'Items',
    'grand_total' => 'Grand Total',
    'actions' => 'Actions',

    // Statuses
    'status_draft' => 'Draft',
    'status_approved' => 'Approved',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',

    // Generic messages
    'no_data' => 'No data.',
    'not_found' => 'Item not found.',
    'deleted_ok' => 'Deleted successfully.',
    'saved_ok' => 'Saved successfully.',
    'na' => 'N/A',

    // Common buttons
    'save' => 'Save',
    'back' => 'Back',
    'refresh' => 'Refresh',
    'choose' => '— Choose —',

    // ===== Purchases - Form (Create/Edit) =====
    'purchase_title' => 'Purchase Invoice',
    'hint_purchase_date' => 'Select the invoice date.',
    'hint_delivery_date' => 'Date the goods are received (optional).',
    'hint_warehouse' => 'Select the destination warehouse.',
    'hint_supplier' => 'Select the supplier for this invoice.',
    'notes_ar' => 'Notes (Arabic)',
    'notes_en' => 'Notes (English)',
    'notes_ph' => 'Write any notes about this invoice…',

    // Line items
    'items_details' => 'Items Details',
    'add_row' => 'Add Row',
    'remove_row' => 'Remove Row',
    'product' => 'Product',

    'code' => 'Code',
    'category' => 'Category',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit Price',
    'onhand' => 'On Hand',
    'expiry_date' => 'Expiry Date',
    'batch_no' => 'Batch No.',
    'choose_product' => '— Choose product —',
    'choose_unit' => '— Choose unit —',

    // Validation / errors
    'input_errors' => 'There were input errors',
    // ... other keys

    'trx_type_in' => 'In',
    'trx_type_out' => 'Out',
    'trx_type_transfer' => 'Transfer',
    'trx_type_direct_add' => 'Direct Add',

    // Optional: fallback for unknown type
    'trx_type_unknown' => 'Unknown',
    // Delete confirmations (row/invoice)
    'confirm_delete_title' => 'Warning',
    'confirm_delete_text' => 'Delete this invoice? This action cannot be undone.',
    'confirm_delete_row_text' => 'Delete this row? This action cannot be undone.',
    'confirm' => 'Confirm',
    'cancel' => 'Cancel',
    'deleted' => 'Deleted',
    'row_deleted_ok' => 'Row deleted successfully.',
    'select_category' => '— Select category —',
    'has_expiry' => 'Has expiry?',
    'required_expiry_for_checked' => 'Row is marked as “has expiry”, please enter expiry date.',
    'at_least_one_row' => 'Please add at least one row.',
    'purchase_invoice' => 'Purchase Invoice',
    'purchase_no' => 'Invoice No.',
    'purchase_date' => 'Purchase Date',
    'delivery_date' => 'Delivery Date',
    'supplier' => 'Supplier',
    'warehouse' => 'Warehouse',
    'created_by' => 'Created By',
    'product' => 'Product',
    'code' => 'Code',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit Price',
    'row_total' => 'Line Total',
    'expiry_date' => 'Expiry Date',
    'batch_no' => 'Batch No.',
    'subtotal' => 'Subtotal',
    'discount' => 'Discount',
    'tax' => 'Tax',
    'grand_total' => 'Grand Total',
    'notes' => 'Notes',
    'print' => 'Print',
    'print_now' => 'Print Now',
    'back' => 'Back',
    'status' => 'Status',
    'status_draft' => 'Draft',
    'status_approved' => 'Approved',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',
    'purchase_show_title' => 'Purchase Invoice',
    'purchase_invoice' => 'Purchase Invoice',
    'purchase_no' => 'Invoice No.',
    'purchase_date' => 'Purchase Date',
    'delivery_date' => 'Supply Date',
    'warehouse' => 'Warehouse',
    'supplier' => 'Supplier',
    'status' => 'Status',
    'status_draft' => 'Draft',
    'status_approved' => 'Approved',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',
    'product' => 'Product',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit Price',
    'expiry_date' => 'Expiry Date',
    'batch_no' => 'Batch No.',
    'total' => 'Total',
    'subtotal' => 'Subtotal',
    'discount' => 'Discount',
    'tax' => 'Tax',
    'grand_total' => 'Grand Total',
    'notes' => 'Notes',
    'print' => 'Print',
    'edit' => 'Edit',
    'back' => 'Back',
    // ... your existing keys

    'change_status' => 'Change status',
    'confirm_status_change' => 'Are you sure you want to change the status?',
    'yes_change' => 'Yes, change',
    'status_changed' => 'Status changed',
    'status_changed_ok' => '✅ Status changed successfully.',
    // ...

    'stock_trx_type' => [
        'sales_issue' => 'Sales Issue',
        'sales_return' => 'Sales Return',
        'adjustment' => 'Adjustment / Count',
        'transfer' => 'Warehouse Transfer',
        'purchase_receive' => 'Purchase Receive',
    ],

    'pos_index_title' => 'Sales Invoices',
    'pos_index_subtitle' => 'Quick search & manage sales',
    'pos_new' => 'New Invoice',

    'purchase_title' => 'Create Sales Invoice',
    'purchase_title_edit' => 'Edit Sales Invoice',
    'invoice_view' => 'Invoice View',
    'print' => 'Print',

    'sale_no' => 'Invoice No.',
    'sale_date' => 'Sale Date',
    'delivery_date' => 'Delivery Date',
    'warehouse' => 'Warehouse',
    'customer' => 'Customer',
    'notes_ar' => 'Notes (AR)',
    'notes_en' => 'Notes (EN)',
    'notes_ph' => 'Write short notes...',

    'category' => 'Category',
    'product' => 'Product',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit Price',
    'line_total' => 'Line Total',
    'onhand' => 'On Hand',
    'expiry_date' => 'Expiry Date',
    'batch_no' => 'Batch No.',
    'has_expiry' => 'Has expiry?',

    'items_count' => 'Items',
    'subtotal' => 'Subtotal',
    'discount' => 'Discount',
    'tax' => 'Tax',
    'grand_total' => 'Grand Total',

    'search' => 'Search',
    'search_ph' => 'Search by invoice no. or notes',
    'status' => 'Status',
    'status_draft' => 'Draft',
    'status_approved' => 'Approved',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',
    'actions' => 'Actions',
    'per_page' => 'Per page',
    'all' => 'All',

    'date_from' => 'From',
    'date_to' => 'To',

    'choose' => '— Choose —',
    'select_category' => '— Select Category —',
    'choose_product' => '— Select Product —',
    'choose_unit' => '— Select Unit —',

    'add_row' => 'Add Row',
    'remove_row' => 'Remove Row',

    'save' => 'Save',
    'update' => 'Update',
    'back' => 'Back',
    'refresh' => 'Refresh',

    'no_data' => 'No data',
    'not_found' => 'Item not found',
    'saved_ok' => 'Saved successfully',
    'deleted_ok' => 'Deleted successfully',
    'status_changed_ok' => 'Status changed successfully',

    'confirm_delete_title' => 'Warning',
    'confirm_delete_text' => 'Are you sure you want to delete? This action cannot be undone!',
    'confirm' => 'Confirm',
    'cancel' => 'Cancel',
    'deleted' => 'Deleted!',
    'sales_title' => 'Sales Invoices',

    // ========= Generic =========
    'input_errors' => 'There are validation errors, please review your input.',
    'back' => 'Back',
    'refresh' => 'Refresh',
    'save' => 'Save',
    'update' => 'Update',
    'created_at' => 'Created at',
    'updated_at' => 'Last update',
    'actions' => 'Actions',
    'show' => 'Show',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'change_status' => 'Change status',
    'per_page' => 'Per page',
    'search' => 'Search',
    'all' => 'All',
    'date_from' => 'Date from',
    'date_to' => 'Date to',
    'no_data' => 'No data',
    'records_showing' => 'Showing',
    'records_total' => 'Total records',

    // System messages
    'confirm_delete_title' => 'Delete confirmation',
    'confirm_delete_text' => 'Are you sure you want to delete? This action cannot be undone.',
    'confirm_delete_row_text' => 'Delete this row?',
    'confirm' => 'Confirm',
    'cancel' => 'Cancel',
    'deleted' => 'Deleted',
    'deleted_ok' => 'Record deleted successfully.',
    'row_deleted_ok' => 'Row deleted successfully.',
    'not_found' => 'Item not found.',
    'saved_ok' => 'Saved successfully.',
    'updated_ok' => 'Updated successfully.',
    'status_changed' => 'Status changed successfully.',

    // ========= Statuses =========
    'status' => 'Status',
    'status_all' => 'All statuses',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',

    // (for purchases)
    'status_draft' => 'Draft',
    'status_approved' => 'Approved',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',

    // ========= Menu =========
    'purchases_title' => 'Purchases',
    'inventory_title' => 'Inventory',
    'products_index_title' => 'Products',
    'supplier_title' => 'Suppliers',
    'offers_title' => 'Offers',
    'coupons_title' => 'Coupons',
    'title_customers_index' => 'Customers',

    // ========= Customers (Index) =========
    'customers_index_title' => 'Customers Management',
    'customers_index_subtitle' => 'Browse and manage customers with filters & search.',
    'customers_new' => 'New customer',
    'customers_search_ph' => 'Search by name / code / phone / email',

    // ========= Customers (Manage/Create/Edit) =========
    'customer_title_create' => 'Add customer',
    'customer_title_edit' => 'Edit customer',

    'code' => 'Code',
    'hint_code' => 'Example: CUS-0001 (optional & unique).',

    'type' => 'Type',
    'person' => 'Person',
    'company' => 'Company',
    'hint_type' => 'Select whether the customer is a person or a company.',

    'status_active_label' => 'Active',
    'status_inactive_label' => 'Inactive',
    'hint_status' => 'Controls whether the customer is enabled/visible.',

    'country' => 'Country',
    'hint_country' => 'Write country code or name (optional).',

    'name' => 'Name',
    'name_ar' => 'Name (Arabic)',
    'name_en' => 'Name (English)',
    'hint_name_ar' => 'Arabic name is required.',
    'hint_name_en' => 'English name is optional.',

    'phone' => 'Phone',
    'hint_phone' => 'Phone number (optional).',
    'mobile' => 'Mobile',
    'hint_mobile' => 'Mobile number (optional).',
    'email' => 'Email',
    'hint_email' => 'Valid email address (optional).',

    'city_ar' => 'City (Arabic)',
    'city_en' => 'City (English)',
    'hint_city_ar' => 'Arabic city (optional).',
    'hint_city_en' => 'English city (optional).',

    'address_ar' => 'Address (Arabic)',
    'address_en' => 'Address (English)',
    'hint_address_ar' => 'Arabic address (optional).',
    'hint_address_en' => 'English address (optional).',

    'tax_no' => 'Tax number',
    'hint_tax_no' => 'Enter tax number if available.',
    'commercial_no' => 'Commercial register',
    'hint_commercial_no' => 'Enter CR number if available.',

    'notes_ar' => 'Notes (Arabic)',
    'notes_en' => 'Notes (English)',
    'notes_ph' => 'Write any additional notes...',

    // ========= Purchases (legacy keys used before) =========
    'purchase_title' => 'Create Purchase Invoice',
    'purchase_title_edit' => 'Edit Purchase Invoice',
    'purchases_index_title' => 'Purchase Invoices',
    'purchases_index_subtitle' => 'Manage and search purchase invoices.',
    'purchases_new' => 'New invoice',
    'purchases_search_ph' => 'Search by number / supplier / warehouse',

    'purchase_no' => 'Invoice No.',
    'purchase_date' => 'Purchase date',
    'delivery_date' => 'Delivery date',
    'supplier' => 'Supplier',
    'warehouse' => 'Warehouse',
    'items_count' => 'Items count',
    'grand_total' => 'Grand total',

    'category' => 'Category',
    'product' => 'Product',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit price',
    'onhand' => 'On hand',
    'expiry_date' => 'Expiry date',
    'batch_no' => 'Batch No.',

    'choose' => 'Choose',
    'choose_product' => '— Select product —',
    'choose_unit' => '— Select unit —',
    'select_category' => '— Select category —',
    'has_expiry' => 'Has expiry date?',
    'items_details' => 'Items details',
    'add_row' => 'Add row',
    'remove_row' => 'Remove row',
    'hint_purchase_date' => 'Select purchase invoice date.',
    'hint_delivery_date' => 'Select delivery date to warehouse.',
    'hint_supplier' => 'Choose supplier related to invoice.',
    'hint_warehouse' => 'Choose receiving warehouse.',

    // ========= Inventory cards =========
    'module_stock_balance' => 'Stock balance',
    'module_direct_store' => 'Direct store-in',
    'route_missing' => 'Route missing',
    'open' => 'Open',
    'soon' => 'Coming soon',

    // Common
    'all' => 'All',
    'yes' => 'Yes',
    'no' => 'No',
    'search' => 'Search',
    'status' => 'Status',
    'branch' => 'Branch',
    'date_from' => 'Date From',
    'date_to' => 'Date To',
    'per_page' => '/page',
    'btn_new' => 'New',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_show' => 'Show',
    'btn_save' => 'Save',
    'btn_back' => 'Back',
    'btn_toggle_status' => 'Toggle Status',
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'no_data' => 'No data found',
    'pagination_info' => 'Showing :from to :to of :total rows',

    // Delete Alerts (SweetAlert2)
    'alert_title' => 'Warning',
    'alert_text' => '⚠️ Are you sure? This action cannot be undone!',
    'alert_confirm' => 'Yes, delete',
    'alert_cancel' => 'Cancel',
    'alert_deleted_title' => 'Deleted!',
    'alert_deleted_text' => '✅ Deleted successfully.',

    // Flash messages
    'msg_created_success' => 'Created successfully.',
    'msg_updated_success' => 'Updated successfully.',
    'msg_deleted_success' => 'Deleted successfully.',
    'msg_status_toggled' => 'Status toggled successfully.',

    // Finance page titles
    'finance_title_index' => 'Cashboxes',
    'finance_title_create' => 'Create Cashbox',
    'finance_title_edit' => 'Edit Cashbox',
    'finance_title_show' => 'Show Cashbox',

    // Index filters
    'ph_search_finance' => 'Search by name (AR/EN) or prefix',
    'hint_search_finance' => 'Enter part of a name or the prefix',

    // Table columns
    'col_name' => 'Name',
    'col_branch' => 'Branch',
    'col_currency' => 'Currency',
    'col_prefix' => 'Prefix',
    'col_next_no' => 'Next No.',
    'col_status' => 'Status',
    'col_actions' => 'Actions',

    // Form fields
    'f_name_ar' => 'Name (Arabic)',
    'f_name_en' => 'Name (English)',
    'f_branch' => 'Branch',
    'f_currency' => 'Currency',
    'f_prefix' => 'Receipt Prefix',
    'f_next_no' => 'First Sequence Number',
    'f_allow_negative' => 'Allow Negative',
    'lbl_switch' => 'Enable/Disable',
    'f_status' => 'Status',
    'f_notes_ar' => 'Notes (Arabic)',
    'f_notes_en' => 'Notes (English)',

    // Placeholders + Help
    'ph_name_ar' => 'e.g., خزينة رئيسية',
    'ph_name_en' => 'e.g., Main Cashbox',
    'ph_branch_id' => 'Branch ID (optional)',
    'ph_currency_id' => 'Currency ID (optional)',
    'ph_prefix' => 'e.g., CBX',
    'ph_notes_ar' => 'Write notes in Arabic...',
    'ph_notes_en' => 'Write notes in English...',

    'help_name_ar' => 'Enter the cashbox name in Arabic.',
    'help_name_en' => 'Enter the cashbox name in English.',
    'help_branch' => 'Optional: link the cashbox to a specific branch.',
    'help_currency' => 'Optional: choose the cashbox currency.',
    'help_prefix' => 'Used as a prefix to build the receipt number.',
    'help_next_no' => 'The first sequence number to be used next.',
    'help_notes' => 'Internal notes for records.',
    'cashboxes_hub_title' => 'Cashboxes Management',
    'cashboxes_hub_subtitle' => 'Quick tools to manage cashboxes',
    'open' => 'Open',
    'cashboxes_settings' => 'Cashbox Settings',
    'cashboxes_movements' => 'Cash Movements',
    'cashboxes_shifts' => 'Cashbox Handover',
    'cashboxes_receipts' => 'Receipts',

    // ===== Titles =====
    'pos_title_new' => 'New Sales Invoice',
    'pos_title_edit' => 'Edit Sales Invoice',
    'pos_index_title' => 'Sales Invoices',
    'pos_index_subtitle' => 'Manage and filter your sales invoices',

    // ===== Header Fields =====
    'sale_date' => 'Sale Date',
    'delivery_date' => 'Delivery Date',
    'warehouse' => 'Warehouse',
    'customer' => 'Customer',

    // ===== Missing Hints (the ones that appeared as keys) =====
    'hint_sale_date' => 'Select the sale date',
    'hint_delivery_date' => 'Choose the warehouse delivery date',
    'hint_warehouse' => 'Select receiving warehouse',
    'hint_customer' => 'Select customer',

    // ===== Notes =====
    'notes_ar' => 'Notes (AR)',
    'notes_en' => 'Notes (EN)',
    'notes_ph' => 'Write any extra notes...',

    // ===== Lines =====
    'items_details' => 'Items Details',
    'category' => 'Category',
    'product' => 'Product',
    'unit' => 'Unit',
    'qty' => 'Quantity',
    'unit_price' => 'Unit Price',
    'onhand' => 'On Hand',
    'expiry_date' => 'Expiry Date',
    'batch_no' => 'Batch/Lot No.',
    'has_expiry' => 'Has expiry date?',

    // ===== Placeholders/Choices =====
    'choose' => 'Choose',
    'select_category' => 'Select category',
    'choose_product' => 'Select product',
    'choose_unit' => 'Select unit',

    // ===== Buttons =====
    'add_row' => 'Add Row',
    'remove_row' => 'Remove Row',
    'save' => 'Save',
    'update' => 'Update',
    'back' => 'Back',
    'refresh' => 'Refresh',
    'saved_ok' => 'Saved successfully',

    // ===== Totals =====
    'subtotal' => 'Subtotal',
    'discount' => 'Discount',
    'tax' => 'Tax',
    'grand_total' => 'Grand Total',

    // ===== Confirms & Alerts =====
    'confirm_delete_title' => 'Delete Confirmation',
    'confirm_delete_row_text' => 'Are you sure you want to remove this row?',
    'confirm_delete_text' => 'Are you sure? This action cannot be undone.',
    'confirm' => 'Confirm',
    'cancel' => 'Cancel',
    'deleted' => 'Deleted',
    'deleted_ok' => 'Deleted successfully',
    'row_deleted_ok' => 'Row deleted successfully',

    // ===== List / Filters =====
    'per_page' => 'Per page',
    'search' => 'Search',
    'search_ph' => 'Search by invoice no. or customer...',
    'status' => 'Status',
    'status_draft' => 'Draft',
    'status_approved' => 'Approved',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',
    'sale_no' => 'Invoice No.',
    'items_count' => 'Items',
    'actions' => 'Actions',
    'no_data' => 'No data',

    // ===== Common =====
    'all' => 'All',
    'yes' => 'Yes',
    'no' => 'No',
    'enabled' => 'Enabled',
    'disabled' => 'Disabled',
    'open' => 'Open',

    // Buttons
    'btn_new' => 'New',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'btn_show' => 'Show',
    'btn_save' => 'Save',
    'btn_back' => 'Back',
    'btn_toggle_status' => 'Toggle Status',
    'btn_add_row' => 'Add Row',
    'btn_remove_row' => 'Remove Row',

    // Table / misc
    'col_actions' => 'Actions',
    'no_data' => 'No data found',
    'pagination_info' => 'Showing :from to :to of :total rows',

    // Alerts (SweetAlert2)
    'alert_title' => 'Warning',
    'alert_text' => '⚠️ Are you sure? This action cannot be undone!',
    'alert_confirm' => 'Yes, continue',
    'alert_cancel' => 'Cancel',
    'alert_deleted_title' => 'Deleted!',
    'alert_deleted_text' => '✅ Deleted successfully.',

    // Flash messages
    'msg_created_success' => 'Created successfully.',
    'msg_updated_success' => 'Updated successfully.',
    'msg_deleted_success' => 'Deleted successfully.',
    'msg_status_toggled' => 'Status toggled successfully.',
    'msg_saved_finset' => 'Warehouse settings saved successfully.',

    // ===== Cashboxes Hub (four tiles) =====
    'cashboxes_hub_title' => 'Cashboxes Management',
    'cashboxes_hub_subtitle' => 'Quick modules for managing cashboxes',
    'cashboxes_settings' => 'Cashbox Settings',
    'cashboxes_movements' => 'Cash Movements',
    'cashboxes_shifts' => 'Cashbox Handover',
    'cashboxes_receipts' => 'Receipts',
    'cashboxes_settings_desc' => 'Define cashboxes, numbering, permissions & GL mapping.',
    'cashboxes_movements_desc' => 'Browse movements with filters, print & export.',
    'cashboxes_shifts_desc' => 'Open/close shifts, counting & variances.',
    'cashboxes_receipts_desc' => 'In/Out receipts with accounting & attachments.',

    // (Legacy titles if used)
    'finance_title_index' => 'Cashboxes',
    'finance_title_create' => 'Create Cashbox',
    'finance_title_edit' => 'Edit Cashbox',
    'finance_title_show' => 'Show Cashbox',

    // ===== Finance Settings (finance_settings) =====
    'finset_title' => 'Warehouse Settings',
    'creating' => 'Creating',
    'editing' => 'Editing',

    // Name
    'finset_name_ar' => 'Name (Arabic)',
    'finset_ph_name_ar' => 'e.g., إعدادات مخزن رئيسي',
    'finset_help_name_ar' => 'Enter the settings name in Arabic.',
    'finset_name_en' => 'Name (English)',
    'finset_ph_name_en' => 'e.g., Main Warehouse Settings',
    'finset_help_name_en' => 'Enter the settings name in English.',

    // Links
    'finset_branch' => 'Branch',
    'finset_ph_branch' => 'Branch ID (optional)',
    'finset_help_branch' => 'Optional: link to a specific branch.',
    'finset_warehouse' => 'Warehouse',
    'finset_ph_warehouse' => 'Warehouse ID (optional)',
    'finset_help_warehouse' => 'Optional: choose a default warehouse.',
    'finset_currency' => 'Currency',
    'finset_ph_currency' => 'Currency ID (optional)',
    'finset_help_currency' => 'Optional: default currency for operations.',

    // Switches
    'finset_is_available' => 'Is Available',
    'finset_allow_negative_stock' => 'Allow Negative Stock',
    'finset_return_window_days' => 'Return Window (days)',
    'finset_help_return_window_days' => 'Number of days allowed for returns.',
    'finset_require_return_approval' => 'Require Return Approval',
    'finset_approval_over_amount' => 'Approval Over Amount',
    'finset_help_approval_over_amount' => 'Leave empty to disable the condition.',

    // Return numbering
    'finset_receipt_prefix' => 'Return Number Prefix',
    'finset_help_receipt_prefix' => 'Used to build the next return number.',
    'finset_next_return_number' => 'First Return Sequence Number',
    'finset_help_next_return_number' => 'The starting number for the next return.',

    // Notes
    'finset_notes_ar' => 'Notes (Arabic)',
    'finset_ph_notes_ar' => 'Write notes in Arabic...',
    'finset_notes_en' => 'Notes (English)',
    'finset_ph_notes_en' => 'Write notes in English...',
    'finset_help_notes' => 'Internal notes for reference only.',

    // User Limits
    'finset_user_limits_section' => 'User Limits (Return caps)',
    'finset_ul_user' => 'User',
    'finset_ul_ph_user' => 'User ID',
    'finset_ul_help_user' => 'Enter the user ID or select later from a list.',
    'finset_ul_daily_count' => 'Daily Count Limit',
    'finset_ul_help_daily_count' => 'Maximum number of return operations per day.',
    'finset_ul_daily_amount' => 'Daily Amount Limit',
    'finset_ul_help_daily_amount' => 'Maximum total return amounts per day.',
    'finset_ul_require_supervisor' => 'Require Supervisor',
    'finset_ul_active' => 'Active',
    'finset_ul_no_rows' => 'No limits added yet.',

    'finset_cashbox_type' => 'Cashbox Type',
    'trashed' => 'Trashed',
    'active_only' => 'Active Only',
    'with_trashed' => 'With Trashed',
    'only_trashed' => 'Only Trashed',
    'finset_cashbox_type_main' => 'Main Cashbox',
    'finset_cashbox_type_sub' => 'Sub Cashbox',
    'finset_help_cashbox_type' => 'Select whether this is a main or sub cashbox.',

    // Movements
    'mov_title_index' => 'Cashbox Movements',
    'mov_title_manage' => 'Manage Cashbox Movement',
    'mov_in' => 'In',
    'mov_out' => 'Out',
    'date' => 'Date',
    'amount' => 'Amount',
    'currency' => 'Currency',
    'method' => 'Method',
    'method_cash' => 'Cash',
    'method_bank' => 'Bank',
    'method_pos' => 'POS',
    'method_transfer' => 'Transfer',
    'doc_no' => 'Document No.',
    'reference' => 'Reference',
    'status' => 'Status',
    'cashbox' => 'Cashbox',
    'search' => 'Search',
    'date_range' => 'Date Range',
    'amount_range' => 'Amount Range',
    'active_only' => 'Active Only',
    'with_trashed' => 'With Trashed',
    'only_trashed' => 'Only Trashed',
    'per_page' => 'Per Page',
    'choose' => 'Choose...',
    // helps
    'mov_help_cashbox' => 'Select the cashbox for this movement.',
    'mov_help_date' => 'Pick the movement date.',
    'mov_help_direction' => 'Choose whether it is In or Out.',
    'mov_help_amount' => 'Enter a valid amount.',
    'mov_help_method' => 'Choose the payment method.',
    'mov_help_docno' => 'Optional document number.',
    'mov_help_reference' => 'Optional external reference.',
    'mov_help_status' => 'The current movement status.',
    'void' => 'Voided',
    'direction' => 'Direction',

    'handover_title_index' => 'Cashbox Handover',
    'handover_title_manage' => 'Manage Cashbox Handover',
    'amount_expected' => 'Expected Amount',
    'amount_counted' => 'Counted Amount',
    'difference' => 'Difference',
    'submitted' => 'Submitted',
    'received' => 'Received',
    'rejected' => 'Rejected',
    'handover_help_cashbox' => 'Select the cashbox.',
    'handover_help_date' => 'Handover date & time.',
    'handover_help_docno' => 'Optional document number.',
    'handover_help_expected' => 'Expected amount from system.',
    'handover_help_counted' => 'Actual counted amount.',
    'handover_help_status' => 'Current handover status.',
    'handover_help_delivered_by' => 'User who delivered.',
    'handover_help_received_by' => 'User who received.',

    'delivered_by' => 'delivered by ',
    'received_by' => 'received by ',
    'receipts_title_index' => 'Receipts',
    'receipts_title_manage' => 'Manage Receipt',
    'total_cash' => 'Total Cash',
    'total_return' => 'Total Return',
    'total_net' => 'Total Net',
    'active' => 'Active',
    'canceled' => 'Canceled',
    'return_amount' => 'Return Amount',
    'btn_canceled_report' => 'Canceled Report',
    'cancel_title' => 'Cancel Receipt',
    'cancel_reason' => 'Cancel Reason',
    'cancel_reason_ph' => 'Enter reason...',
    'cancel_confirm' => 'Confirm Cancel',
    'receipt_canceled' => 'Receipt has been canceled.',
    // helps
    'rec_help_cashbox' => 'Select the cashbox for this receipt.',
    'rec_help_date' => 'Receipt date & time.',
    'rec_help_docno' => 'Optional receipt number.',
    'rec_help_method' => 'Payment method.',
    'rec_help_amount' => 'Total amount of the receipt.',
    'rec_help_return' => 'Returned value (if any).',
    'rec_help_reference' => 'Optional external reference.',
    'rec_help_status' => 'Receipt status.',

    'handover_title_manage' => 'Cashbox Handover / Receipt',
    'editing' => 'Editing',
    'creating' => 'Creating',

    'from_cashbox' => 'From Cashbox',
    'to_cashbox' => 'To Cashbox',
    'choose' => 'Select...',
    'help_from_cashbox' => 'Select the source cashbox.',
    'help_to_cashbox' => 'Select the target cashbox.',

    'swap' => 'Swap',

    'handover_date' => 'Handover Date',
    'help_handover_date' => 'Date only (defaults to today).',

    // balance
    'cashbox_balance' => 'Current Cashbox Balance (From)',
    'handover_help_balance' => 'Calculated from non-canceled receipts and in/out handovers.',

    'amount_counted' => 'Counted Amount',
    'handover_help_counted' => 'Actual amount handed over.',

    'difference' => 'Difference',

    'status' => 'Status',
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'received' => 'Received',
    'rejected' => 'Rejected',
    'handover_help_status' => 'Choose the current status.',

    'delivered_by' => 'Delivered By',
    'handover_help_delivered_by' => 'User who delivered.',
    'received_by' => 'Received By',
    'handover_help_received_by' => 'User who received.',

    'doc_no' => 'Document No.',
    'handover_help_docno' => 'Optional; can be generated later.',

    'notes_ar' => 'Notes (AR)',
    'notes_en' => 'Notes (EN)',
    'finset_ph_notes_ar' => 'Write Arabic notes...',
    'finset_ph_notes_en' => 'Write notes in English...',

    'btn_back' => 'Back',
    'btn_save' => 'Save',

    'msg_saved' => 'Saved successfully.',

    // Alerts / Errors
    'input_errors' => 'There are input errors',

    // Header
    'sales_management' => 'Sales Management',
    'modern_fast_interface' => 'Modern fast UI with smart search & instant invoice',
    'today' => 'Today',
    'sales_list' => 'Sales List',
    'preview_order' => 'Preview Order',
    'print' => 'Print',

    // Toolbar / Search
    'barcode_search_ph' => 'Search by barcode (Enter to add to cart)',
    'hint_barcode_enter' => 'Type barcode then press Enter to add directly to cart',
    'product_search_ph' => 'Search product name / code',
    'search_customer_ph' => 'Search by customer',
    'search_warehouse_ph' => 'Search by warehouse',
    'search_category_ph' => 'Search by category',
    'all' => 'All',
    'add_to_cart' => 'Add to cart',
    'available' => 'Available',
    'no_products' => 'No products found',

    // Cart side
    'warehouse' => 'Warehouse',
    'customer_optional' => 'Customer (optional)',
    'note' => 'Note',
    'cart_empty' => 'Cart is empty — pick a product',

    // Table / Totals
    'subtotal' => 'Subtotal',
    'discount' => 'Discount',
    'tax' => 'Tax',
    'grand_total' => 'Grand Total',
    'save_finish' => 'Save / Finish',
    'update_btn' => 'Update',
    'clear_cart' => 'Clear Cart',
    'delete' => 'Delete',

    // Modal / Invoice
    'order_preview' => 'Order Preview',
    'invoice_sale' => 'Sales Invoice',
    'date' => 'Date',
    'customer' => 'Customer',
    'product' => 'Product',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit Price',
    'total' => 'Total',
    'close' => 'Close',
    'unsaved' => '(Unsaved)',

    // ==== Page titles ====
    'title_pos_index' => 'Sales Invoices',
    'title_pos_show' => 'View Sales Invoice',

    // ==== Buttons ====
    'btn_new_sale' => 'New Invoice',
    'btn_show' => 'Show',
    'btn_edit' => 'Edit',
    'btn_delete' => 'Delete',
    'back_to_list' => 'Back to list',
    'clear_filters' => 'Clear Filters',
    'print' => 'Print',

    // ==== Filters & search ====
    'search' => 'Search',
    'ph_search_sale' => 'Search by invoice no./status/notes',
    'hint_search_sale' => 'Type part of invoice number, status, or notes',
    'date_from' => 'Date From',
    'date_to' => 'Date To',
    'status' => 'Status',
    'per_page' => 'Per Page',
    'hint_click_to_sort' => 'Click a column header to sort asc/desc',
    'all' => 'All',

    // ==== Table columns ====
    'sale_no' => 'Invoice No.',     // rendered from pos_no
    'sale_date' => 'Invoice Date',    // rendered from pos_date
    'delivery_date' => 'Delivery Date',
    'customer' => 'Customer',
    'warehouse' => 'Warehouse',
    'subtotal' => 'Subtotal',
    'grand_total' => 'Grand Total',
    'actions' => 'Actions',

    // ==== Statuses ====
    'status_draft' => 'Draft',
    'status_approved' => 'Approved',
    'status_posted' => 'Posted',
    'status_cancelled' => 'Cancelled',

    // ==== Show ====
    'invoice_info' => 'Invoice Info',
    'parties_info' => 'Parties Info',
    'created_by' => 'Created By',
    'product' => 'Product',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit Price',
    'total' => 'Total',
    'no_items' => 'No items',
    'print_hint' => 'You can print the invoice using the button above.',

    // ==== Messages ====
    'deleted_ok' => 'Invoice deleted successfully',
    'confirm_delete' => 'Are you sure you want to delete this invoice?',
    'no_data' => 'No data available',

    // ==== Pagination info ====
    'pagination_info' => 'Showing :from–:to of :total',

    // ===== Toolbar / Filters =====
    'search' => 'Search',
    'ph_search_code_or_name' => 'Search by code or name…',
    'hint_search_currencies' => 'Type part of the code or name to filter.',
    'status' => 'Status',
    'all' => 'All',
    'active' => 'Active',
    'inactive' => 'Inactive',
    'per_page' => 'Per page',
    'reload' => 'Reload',

    // ===== Form Titles =====
    'edit_currency' => 'Edit Currency',
    'add_currency' => 'Add Currency',
    'editing_id' => 'Editing ID',

    // ===== Fields =====
    'code' => 'Code',
    'h_code' => 'Enter ISO-4217 currency code, e.g., EGP / USD.',
    'name_ar' => 'Name (Arabic)',
    'ph_ar' => 'e.g., الجنيه المصري',
    'h_name_ar' => 'Arabic display name.',
    'name_en' => 'Name (English)',
    'ph_en' => 'e.g., Egyptian Pound',
    'h_name_en' => 'English display name.',
    'symbol' => 'Symbol',
    'h_symbol' => 'Short symbol like: E£ / $ / SAR.',
    'minor_unit' => 'Decimal Places',
    'h_minor_unit' => 'Number of digits after decimal (0–6).',
    'exchange_rate' => 'Exchange Rate',
    'h_exchange_rate' => 'Rate relative to the system default currency.',
    'h_status' => 'Whether the currency is active for use.',
    'is_default' => 'Default Currency',
    'h_is_default' => 'Default currency is used as base for conversions.',
    'notes' => 'Notes',
    'notes_ar' => 'Notes (Arabic)',
    'notes_en' => 'Notes (English)',
    'h_notes' => 'Administrative notes about the currency.',

    // ===== Buttons / Actions =====
    'save' => 'Save',
    'reset' => 'Reset',
    'actions' => 'Actions',
    'change_status' => 'Toggle Status',
    'delete' => 'Delete',
    'edit' => 'Edit',

    // ===== Table / Listing =====
    'currencies_list' => 'Currencies List',
    'name' => 'Name',
    'default' => 'Default',
    'no_data' => 'No data available.',
    'showing' => 'Showing',
    'of' => 'of',
    'yes' => 'Yes',
    'no' => 'No',

    // ===== Alerts / Validation =====
    'input_errors' => 'There are validation errors. Please review.',
    'hint_filter_status' => 'Filter by status.',

    // ===== SweetAlert2 (delete confirm) =====
    'swal_title' => 'Warning',
    'swal_text' => '⚠️ Are you sure you want to delete this? This cannot be undone!',
    'swal_confirm' => 'Yes, delete',
    'swal_cancel' => 'Cancel',
    'swal_deleted_title' => 'Deleted!',
    'swal_deleted_text' => '✅ Deleted successfully.',
    'currencies_manage' => 'Manage Currencies',
    'saved_successfully' => ' ✅ saved successfully ',

    // --- Payments / Currency / Treasury ---
    'payment_method' => 'Payment Method',
    'pm_cash' => 'Cash',
    'pm_card' => 'Card (Visa/Master)',
    'pm_instapay' => 'InstaPay',
    'pm_wallet' => 'e-Wallet',

    'currency' => 'Currency',
    'treasury' => 'Treasury',
    'branch' => 'Branch',

    // --- Coupon ---
    'coupon_code' => 'Coupon Code',
    'apply' => 'Apply',
    'coupon_applied' => 'Coupon applied successfully',
    'coupon_error' => 'Failed to apply coupon',
    'coupon_discount' => 'Coupon Discount',

    // --- Payment amounts ---
    'amount_paid' => 'Amount Paid',
    'categories' => 'categories',
    'products_all_selected_categories' => '  selected all products in categories',

    'change_due' => 'Change Due',

    // ... your current keys

    'active' => 'Active',
    'inactive' => 'Inactive',
    'main' => 'Main',
    'sub' => 'Sub',

    'wh' => [
        'title_details' => 'Warehouse Details',
        'no_branch' => 'No branch',

        'sections' => 'section(s)',
        'products' => 'product(s)',

        'btn_back' => 'Back',
        'btn_edit' => 'Edit',
        'btn_print' => 'Print',
        'last_update' => 'Last updated',

        'block_info' => 'Warehouse Information',
        'name_ar' => 'Name (AR)',
        'name_en' => 'Name (EN)',
        'code' => 'Code',
        'branch' => 'Branch',
        'address' => 'Address',

        'block_managers' => 'Managers',
        'no_managers' => 'No managers assigned',
        'wh.msg_deleted' => 'Deleted Done ',

        'block_categories' => 'Categories',
        'no_categories' => 'No categories linked to this warehouse',

        'block_products' => 'Products in Warehouse',
        'no_products' => 'No products to display. Please configure categories/products for this warehouse.',
    ],
    'wh.total' => 'Total ',
    // ...
    'address' => 'Address',
    'select' => 'Select',
    'report' => 'Inventory Reports',
    'adjust' => 'Stock Adjustment',
    'receive' => 'Stock Receipt',
    'issue' => 'Stock Issue',
    'primary_keeper' => 'Primary Storekeeper',
    'assign' => 'Assign',
    'all_categories' => 'All categories',
    'hint_optional_if_columns_exist' => 'Hint: This section is optional and will only run if the specified columns are present in the database table.',
    'deleted_successfully' => '✅ deleted successfully',
    'form_errors_title' => 'Form errors',

    'choose_warehouse_first' => 'Choose a warehouse first',
    'no_units_for_product' => 'No units registered for this product',
    // ...
    'swal_delete_title' => 'Warning',
    'swal_delete_text' => '⚠️ Are you sure you want to delete this record? This action cannot be undone!',
    'swal_confirm' => 'Yes, delete it',
    'swal_cancel' => 'Cancel',

    'swal_deleted' => 'Deleted!',
    'swal_deleted_text' => '✅ Deleted successfully.',
    // ...

    'stock_movements_title' => 'Stock Movements',
    'open' => 'Open',

    'stock_movement_types' => [
        'direct_addition' => 'Direct Addition',
        'normal_addition' => 'Normal Addition',
        'withdrawal' => 'Withdrawal',
        'transfer' => 'Transfer',
        'return' => 'Return',
        'adjustment_plus' => 'Adjustment (Surplus)',
        'adjustment_minus' => 'Adjustment (Shortage)',
        'writeoff' => 'Write-off',
    ],

    'stock_movement_desc' => [
        'direct_addition' => 'Instantly add stock without a purchase document',
        'normal_addition' => 'Add via the usual procedures',
        'withdrawal' => 'Issue items from warehouse',
        'transfer' => 'Move items between warehouses',
        'return' => 'Return items back to stock',
        'adjustment_plus' => 'Increase stock to correct balances',
        'adjustment_minus' => 'Decrease stock to correct balances',
        'writeoff' => 'Remove damaged/expired items',
    ],

    'common' => [
        'save' => 'Save',
        'reset' => 'Reset',
        'close' => 'Close',
        'form_errors_title' => 'Please review the inputs:',
    ],

    'direct_add' => [
        'title' => 'Direct Stock Addition',
        'subtitle' => 'Search then select from dropdowns (warehouse / product).',

        'movement_date' => 'Movement Date',
        'warehouse' => 'Warehouse',
        'supplier' => 'Supplier',
        'no_supplier' => '— No Supplier —',
        'manual_ref' => 'Manual Reference',
        'manual_ref_placeholder' => 'REF-001',
        'notes' => 'Notes',
        'notes_placeholder' => 'Additional notes',

        'search_warehouse_placeholder' => 'Search by warehouse name/code...',
        'select_warehouse' => '— Select Warehouse —',
        'select_warehouse_first' => 'Select warehouse first',

        'lines_title' => 'Line Items',
        'add_line' => 'Add Item',
        'remove_line' => 'Remove row',

        'col_product' => 'Product (search then select)',
        'col_unit' => 'Unit',
        'col_onhand' => 'On hand',
        'col_qty' => 'Quantity',
        'col_expiry' => 'Expiry Date',
        'col_batch' => 'Batch No.',
        'col_reason' => 'Reason / Note',

        'search_product_placeholder' => 'Search by product name/code...',
        'select_product' => '— Select Product —',
        'select_product_first' => 'Select product first',
        'select_unit' => 'Select unit',
        'qty_placeholder' => '0.0000',

        'units_hint' => 'Only units defined for this product appear here.',
        'expiry_locked_from_batch' => 'Auto-filled from the selected batch.',
        'new_batch' => '— New Batch —',
        'batch_hint' => 'Choose an existing batch or leave empty to create a new one.',
        'clear_selection' => 'Clear selection',
        'reason_placeholder' => 'Reason (optional)',
    ],
    // ... your previous keys

    'direct_add' => [

        // ... previous direct_add keys

        'enter_new_batch_placeholder' => 'Enter a new batch number',
        'new_batch_hint' => 'You can type a new batch number and the expiry date will remain editable.',
    ],

    'common' => [
        'save' => 'Save',
        'reset' => 'Reset',
        'close' => 'Close',
        'form_errors_title' => 'Please review the inputs:',
    ],

    // ... direct_add already exists

    'direct_withdraw' => [
        'title' => 'Stock Withdrawal',
        'subtitle' => 'Search then choose from dropdowns (warehouse / product / batch).',

        'movement_date' => 'Movement Date',
        'warehouse' => 'Warehouse',
        'supplier' => 'Supplier',
        'no_supplier' => '— No Supplier —',
        'manual_ref' => 'Manual Reference',
        'manual_ref_placeholder' => 'REF-001',
        'notes' => 'Notes',
        'notes_placeholder' => 'Additional notes',
        'max_amount' => 'Max amount',
        'min_amount' => 'Min amount',
        'active_only' => 'Active only',
        'with_deleted' => 'With deleted',
        'deleted_only' => 'Deleted only',
        'trash' => 'Trash',
        'search_warehouse_placeholder' => 'Search by warehouse name/code...',
        'select_warehouse' => '— Select Warehouse —',
        'select_warehouse_first' => 'Select warehouse first',

        'lines_title' => 'Line Items',
        'add_line' => 'Add Item',
        'remove_line' => 'Remove row',
        'net_amount' => 'Net Amount',
        'amount_total' => 'Total Amount',
        'auto_if_empty' => 'Auto-filled if left empty upon saving',
        'return_hint' => 'The returned amount must be less than or equal to the total amount',
        'required' => 'This field is required.',
        'returned' => 'Returned',
        'col_product' => 'Product (search then select)',
        'col_unit' => 'Unit',
        'col_onhand' => 'On hand',
        'col_qty' => 'Quantity',
        'col_expiry' => 'Expiry Date',
        'col_batch' => 'Batch No.',
        'col_reason' => 'Reason / Note',
        'pos.amount_total' => 'Total Amount',
        'pos.net_amount' => 'Net Amount',
        'pos.return_hint' => 'The returned amount must be less than or equal to the total amount.',
        'pos.auto_if_empty' => 'Auto-filled if left empty upon saving',
        'search_product_placeholder' => 'Search by product name/code...',
        'select_product' => '— Select Product —',
        'select_product_first' => 'Select product first',
        'select_unit' => 'Select unit',
        'qty_placeholder' => '0.0000',

        'units_hint' => 'Only units defined for this product appear here.',
        'expiry_locked_from_batch' => 'Auto-filled from the selected batch.',
        'select_batch' => '— Select Batch —',
        'batch_hint' => 'You can’t create a new batch when withdrawing; choose an existing one.',
        'clear_selection' => 'Clear selection',
        'reason_placeholder' => 'Reason (optional)',

        'err_exceeds_onhand' => 'Cannot withdraw more than available on-hand.',
        'saved' => 'Withdrawal completed successfully.',
    ],
    'new_customer_now' => 'New customer name (on the fly)',
    'new_customer_hint' => 'If no customer is selected, type a name here and a quick customer will be created and linked to the invoice automatically.',
    'hint_product_enter' => 'Enter the product name or code of product',
    // ...
    'listing' => 'Settings Listing',
    'finset_subtitle' => 'Cashbox & Financial Policies Settings',

    // ===== Hub =====
    'cashboxes_hub_title' => 'Cashboxes Hub',
    'cashboxes_hub_subtitle' => 'Access everything related to cashboxes from one place',
    'cashboxes_settings' => 'Cashboxes Settings',
    'cashboxes_movements' => 'Cashbox Movements',
    'cashboxes_shifts' => 'Cashbox Handovers',
    'cashboxes_receipts' => 'Receipts',
    'cashboxes_balances' => 'Cashbox Balances',
    'open' => 'Open',
    'cashboxes_balances' => 'Cashbox Balances',
    // ===== Balances (Manage) =====
    'cashbox_balance_manage' => 'Cashbox Balances – Manage',
    'details' => 'Details',
    'opening_balance' => 'Opening Balance',
    'total_in' => 'Total In',
    'total_out' => 'Total Out',
    'closing_balance' => 'Closing Balance',
    'by_currency' => 'By Currency',
    'filtered_results' => 'Filtered Results',

    // ===== Shared Filters & Columns =====
    'search' => 'Search',
    'cashbox' => 'Cashbox',
    'date_range' => 'Date Range',
    'amount_range' => 'Amount Range',
    'direction' => 'Direction',
    'mov_in' => 'In',
    'mov_out' => 'Out',
    'status' => 'Status',
    'draft' => 'Draft',
    'posted' => 'Posted',
    'void' => 'Void',
    'currency' => 'Currency',
    'date' => 'Date',
    'doc_no' => 'Document No.',
    'per_page' => 'Per Page',
    'col_actions' => 'Actions',
    'no_data' => 'No data',
    'pagination_info' => 'Showing :from to :to of :total rows',
    'trashed' => 'Trashed',
    'active_only' => 'Active only',
    'with_trashed' => 'With trashed',
    'only_trashed' => 'Only trashed',
    'choose' => 'Choose...',

    // ===== Movements Titles (referenced from balances table) =====
    'mov_title_index' => 'Cashbox Movements',
    'mov_title_manage' => 'Manage Cashbox Movement',

    // ===== Buttons =====
    'btn_new' => 'New',
    'btn_back' => 'Back',
    'btn_save' => 'Save',
    'btn_add_row' => 'Add Row',
    'btn_remove_row' => 'Remove Row',

    // ===== Alerts & Messages =====
    'alert_title' => 'Are you sure?',
    'alert_text' => 'This action cannot be undone.',
    'alert_confirm' => 'Yes, confirm',
    'alert_cancel' => 'Cancel',
    'alert_deleted_title' => 'Deleted',
    'alert_deleted_text' => 'Record deleted successfully',
    'msg_status_toggled' => 'Status toggled successfully.',
    'msg_deleted_success' => 'Record deleted successfully.',
    'msg_updated_success' => 'Saved successfully.',

    // ===== Payment methods (may appear in balance table details) =====
    'method' => 'Payment Method',
    'method_cash' => 'Cash',
    'method_bank' => 'Bank',
    'method_pos' => 'POS',
    'method_transfer' => 'Transfer',

    // ===== Notes (if textareas exist) =====
    'notes_ar' => 'Notes (AR)',
    'notes_en' => 'Notes (EN)',

    'cashboxes_hub_modules' => ' Cashboxes Modules',
    'cashboxes_hub_secure' => 'secure management',
    'cashbox_ledger' => 'Cashbox Ledger',
    'cashbox_ledger_desc' => 'Detailed ledger of cashbox transactions with filters, print & export.',
    // ... existing pos keys ...

    // 🔔 Inventory alerts
    'inventory_alerts_title' => 'Inventory Alerts',
    'inventory_alerts_sub' => 'Monitor reorder level and expiry alerts before stock runs out.',

    'alert_type' => 'Alert type',
    'alert_reorder' => 'Reorder alerts',
    'alert_expiry' => 'Near expiry alerts',
    'alert_expired' => 'Expired items',

    'item' => 'Item',
    'warehouse' => 'Warehouse',
    'qty' => 'Quantity',
    'alert_message' => 'Alert message',
    'created_at' => 'Created at',

    'total_alerts' => 'Total alerts',
    'current_filter' => 'Current alert type',

    // 📨 Alert messages (note :item placeholder)
    'reorder_alert_msg' => 'Item ":item" has reached or fallen below its reorder level.',
    'expiry_alert_msg' => 'Item ":item" is approaching its expiry date within the alert period.',
    'expired_alert_msg' => 'Item ":item" is expired and requires immediate action.',

    'no_alerts' => 'No alerts are currently available for this type.',
    // ... existing pos keys ...

    // 🧾 Stock count - start new count
    'start_new_count' => 'Start new stock count',
    'start_new_count_sub' => 'Start a new stock count for a selected warehouse with a chosen policy.',

    'warehouse' => 'Warehouse',
    'choose' => 'Select from list',

    'hint_choose_warehouse' => 'Select the warehouse on which the stock count will be performed.',

    'policy' => 'Count policy',
    'count_periodic' => 'Periodic (full) count',
    'count_spot' => 'Spot (partial) count',
    'hint_count_policy' => 'Periodic count covers all items, while spot count targets a specific subset.',

    'notes' => 'Notes',
    'hint_notes' => 'You can write a short description or purpose of this stock count.',
    'hint_notes_optional' => 'Add notes to help you later when reviewing the result (optional).',

    'count_start_hint' => 'A new count will be opened in "open" status and can be completed later.',

    'btn_start' => 'Start count',

    // 📊 Previous counts
    'previous_counts' => 'Previous stock counts',
    'previous_counts_sub' => 'History of previous stock count sessions with their status and timing.',

    'total_counts' => 'Total counts',
    'open_counts' => 'Open counts',
    'wh_name' => 'Warehouse Name',
    'status' => 'Status',
    'started_at' => 'Started at',

    'open' => 'Open',
    'closed' => 'Closed',

    'no_data' => 'No data available.',

    // ...

    'locker_receipts_title' => 'Locker Receipts / Vouchers',
    'locker_receipt_create_title' => 'Create Locker Voucher',
    'locker_receipt_edit_title' => 'Edit Locker Voucher',
    'locker_receipt_list_title' => 'Locker Vouchers List',

    'locker_doc_type' => 'Document Type',
    'locker_doc_type_in' => 'Cash Receipt',
    'locker_doc_type_out' => 'Payment Voucher',

    'locker_finance_settings' => 'Locker / Finance Account',
    'locker_finance_settings_required' => 'Please select a locker.',
    'locker_finance_settings_invalid' => 'Selected locker is invalid.',

    'locker_receipt_date' => 'Receipt Date',
    'locker_handover_date' => 'Handover Date',
    'locker_receipt_date_required' => 'Receipt date is required.',

    'locker_delivered_by' => 'Delivered By',
    'locker_received_by' => 'Received By',
    'locker_none' => 'None',

    'locker_doc_no' => 'Document No.',
    'locker_reference' => 'Reference',

    'locker_payment_method' => 'Payment Method',
    'locker_method_cash' => 'Cash',
    'locker_method_bank' => 'Bank',
    'locker_method_pos' => 'POS',
    'locker_method_transfer' => 'Bank Transfer',
    'locker_payment_method_required' => 'Payment method is required.',

    'locker_currency' => 'Currency',
    'locker_currency_required' => 'Currency is required.',
    'locker_currency_invalid' => 'Selected currency is invalid.',

    'locker_amount' => 'Amount',
    'locker_amount_required' => 'Amount is required.',
    'locker_amount_numeric' => 'Amount must be numeric.',
    'locker_amount_min' => 'Amount must be greater than zero.',

    'locker_status' => 'Status',
    'locker_status_required' => 'Status is required.',
    'locker_status_draft' => 'Draft',
    'locker_status_posted' => 'Posted',
    'locker_status_returned' => 'Returned',
    'locker_status_canceled' => 'Canceled',

    'locker_customer' => 'Customer',
    'locker_notes' => 'Notes',

    'locker_btn_save' => 'Save Voucher',
    'locker_btn_reset' => 'Reset Form',

    'locker_filter_doc_type_all' => 'All types',
    'locker_filter_status_all' => 'All statuses',

    'locker_tbl_date' => 'Date',
    'locker_tbl_doc_type' => 'Type',
    'locker_tbl_cashbox' => 'Locker',
    'locker_tbl_amount' => 'Amount',
    'locker_tbl_currency' => 'Currency',
    'locker_tbl_status' => 'Status',
    'locker_tbl_actions' => 'Actions',

    'locker_kpi_total_receipts' => 'Total vouchers',
    'locker_select_placeholder' => 'Select...',

    'locker_receipt_saved' => 'Locker voucher saved and locker movement updated.',
    'locker_receipt_posted' => 'Locker voucher posted successfully.',
    'locker_receipt_back_to_draft' => 'Voucher returned to draft and movement removed.',
    'locker_receipt_deleted' => 'Voucher and related movements deleted.',
    'locker_only_posted_can_print' => 'Only posted vouchers can be printed.',
    'locker_confirm_delete' => 'Are you sure you want to delete this voucher?',
    'locker_no_receipts' => 'No locker vouchers found.',

    'locker_print_title' => 'Print Locker Voucher',
    'locker_print_title_in_ar' => 'Locker Cash Receipt',
    'locker_print_title_out_ar' => 'Locker Payment Voucher',
    'locker_print_title_in_en' => 'Locker Cash Receipt',
    'locker_print_title_out_en' => 'Locker Payment Voucher',

    'locker_print_receipt_no' => 'Receipt No.',
    'locker_print_date' => 'Date',
    'locker_print_amount' => 'Amount',
    'locker_print_sign_cashier' => 'Cashier Signature',
    'locker_print_sign_receiver' => 'Receiver Signature',
    'locker_print_btn' => 'Print',
    'cashbox_ledger_filters_title' => 'Ledger Filters',
    'cashbox_ledger_kpi_total_in' => 'Total In',
    'cashbox_ledger_kpi_total_out' => 'Total Out',
    'cashbox_ledger_kpi_balance' => 'Closing Balance',
    'cashbox_ledger_filter_cashbox' => 'Cashbox / Locker',
    'cashbox_ledger_filter_currency' => 'Currency',
    'cashbox_ledger_filter_from' => 'From Date',
    'cashbox_ledger_filter_to' => 'To Date',
    'cashbox_ledger_filter_direction' => 'Movement Type',
    'cashbox_ledger_filter_method' => 'Payment Method',
    'cashbox_ledger_filter_status' => 'Movement Status',
    'cashbox_ledger_all' => 'All',
    'cashbox_ledger_btn_apply' => 'Apply Filters',
    'cashbox_ledger_btn_reset' => 'Reset',
    'cashbox_ledger_table_title' => 'Cashbox Movements',
    'cashbox_ledger_rows_count' => 'Rows Count',
    'cashbox_ledger_col_date' => 'Date',
    'cashbox_ledger_col_direction' => 'Type',
    'cashbox_ledger_col_doc_no' => 'Document No.',
    'cashbox_ledger_col_reference' => 'Reference',
    'cashbox_ledger_col_in' => 'In',
    'cashbox_ledger_col_out' => 'Out',
    'cashbox_ledger_col_balance' => 'Balance',
    'cashbox_ledger_col_method' => 'Method',
    'cashbox_ledger_col_status' => 'Status',
    'cashbox_ledger_status_void' => 'Voided',
    'cashbox_ledger_no_rows' => 'No movements match the selected filters.',

    'locker_btn_new' => 'New Cashbox Receipt',
    'locker_btn_refresh' => 'Refresh',
    'locker_quick_summary' => 'Quick Summary',
    'settings' => 'Settings',
    'financial_settings' => 'Financial Settings',
    'cashbox_settings' => 'Cashbox Settings',
    'contact' => 'Contacts',
    'offer_show_title' => ' Offer Details',
    // ===== Supplier show / manage extra =====
    'supplier_show_title' => 'Supplier Profile',
    'supplier_show_subtitle' => 'Full supplier card: code, category, payment terms, location, contracts and evaluations.',
    'supplier_ready_to_buy' => 'Ready to buy ✅',
    'supplier_not_ready_to_buy' => 'Not ready to buy yet',

    'supplier_basic_info' => 'Basic information',
    'supplier_location_title' => 'Country / Governorate / City / Area',

    'supplier_addresses_title' => 'Supplier addresses',
    'supplier_addresses_hint' => 'You can add multiple addresses (main, warehouse, office, etc.). They will be used in the supplier profile.',
    'supplier_address_item_title' => 'Address #:number',
    'supplier_addresses_add_button' => 'Add address',

    'supplier_address_label_ar' => 'Address label (AR)',
    'supplier_address_label_en' => 'Address label (EN)',
    'supplier_address_address_ar' => 'Full address (AR)',
    'supplier_address_address_en' => 'Full address (EN)',
    'supplier_address_postal_code' => 'Postal code',
    'supplier_address_default_checkbox' => 'Set as default address',
    'supplier_address_default_badge' => 'Default',

    'supplier_contacts_title' => 'Contacts',
    'supplier_contacts_hint' => 'Add responsible persons (sales rep, accountant, etc.).',
    'supplier_contact_item_title' => 'Contact #:number',
    'supplier_contact_name_ar' => 'Name (AR)',
    'supplier_contact_name_en' => 'Name (EN)',
    'supplier_contact_role_ar' => 'Role / Position (AR)',
    'supplier_contact_role_en' => 'Role / Position (EN)',
    'supplier_contact_phone' => 'Phone',
    'supplier_contact_email' => 'Email',
    'supplier_contact_is_primary' => 'Primary contact',
    'supplier_contact_add_button' => 'Add contact',
    'supplier_contact_primary_badge' => 'Primary',

    'supplier_quality_docs_title' => 'Quality documents',
    'supplier_quality_type' => 'Type',
    'supplier_quality_number' => 'Number',
    'supplier_quality_issue_date' => 'Issue date',
    'supplier_quality_expiry_date' => 'Expiry date',
    'supplier_quality_status' => 'Status',
    'supplier_quality_status_valid' => 'Valid',
    'supplier_quality_status_expired' => 'Expired',

    'supplier_contracts_title' => 'Contracts',
    'from_date' => 'From',
    'to_date' => 'To',
    'product_code' => 'Code',
    'product_name' => 'Product',
    'contract_price' => 'Contract price',
    'min_qty' => 'Min qty',
    'max_qty' => 'Max qty',

    'supplier_discounts_title' => 'Discounts',
    'supplier_blacklist_title' => 'Black list',
    'open_ended' => 'Open',

    'supplier_evaluation_title' => 'Evaluation',
    'supplier_total_score' => 'Total score:',
    'btn_edit_supplier' => 'Edit supplier',
    'back_to_list' => 'Back to list',
    'footer_invoice_hint' => 'This invoice was generated electronically and is valid without a signature or stamp.',
    'printed_at' => 'Printed at',

    'confirm' => 'confirm',

    'confirm_pay' => 'confirm payment',
    'pay_now' => 'pay now',
    'pay_invoice' => 'pay invoice',
    'payment_date' => 'payment date',
    'finance_settings' => 'finance settings',
    'finance_setting' => 'finance setting',
    'invoice_summary' => 'invoice summary',
    'pay_invoice' => 'pay invoice',
    'pay_no' => 'pay no',
    'invoice_paid' => 'invoice paid',
    'invoice_paid_ok' => 'payment done successfully',
    'invoice_already_paid' => 'invoice already paid',
    'payment_methods' => 'payment methods',
    'select_payment_method' => 'select payment method',
    'payment_completed' => 'payment completed successfully',

    'available_qty' => 'Available Qty',
    'choose_offer' => 'Choose Offer',

    'offer' => 'Offers',
    'offer_details' => 'Offer Details',
    'offer_price' => 'Offer Price',
    'offer_validity' => 'Offer Validity',
    'offer_validity_from' => 'Valid From',
    'offer_validity_to' => 'Valid To',
    'offer_terms' => 'Offer Terms',
    'apply_offer' => 'Apply Offer',
    'offer_applied' => 'Offer applied successfully',
    'offer_not_applicable' => 'Offer not applicable to this invoice',

    // ... your existing keys

    // ===== Global Reports Dashboard =====
    'reports_dashboard_title' => 'Global Reports Dashboard',
    'reports_dashboard_subtitle' => 'A consolidated view of key system metrics (customers, suppliers, sales, inventory, offers & coupons…)',

    'reports_dashboard_today_label' => 'Today',
    'reports_dashboard_month_range_label' => 'Report month',
    'reports_dashboard_go_to_pos' => 'Go to Sales Management',

    // ===== Top Analytics Cards =====
    'reports_dashboard_sales_ytd_title' => 'Sales YTD',
    'reports_dashboard_sales_ytd_sub' => 'Compared to same period last year',
    'reports_dashboard_sales_ytd_month' => 'Sales this month',

    'reports_dashboard_volume_vs_target_title' => 'Volume Sales versus Target',
    'reports_dashboard_volume_vs_target_sub' => 'Total sales versus target',
    'reports_dashboard_volume_vs_target_var' => 'Variance from target',

    'reports_dashboard_snapshot_title' => 'System Snapshot',
    'reports_dashboard_snapshot_sub' => 'Total registered entities',
    'reports_dashboard_snapshot_customers' => 'Customers',
    'reports_dashboard_snapshot_suppliers' => 'Suppliers',
    'reports_dashboard_snapshot_products' => 'Products',

    'reports_dashboard_variance_up' => 'Above target',
    'reports_dashboard_variance_down' => 'Below target',

    // ===== Gauge KPIs =====
    'reports_dashboard_gauge_sales_today_title' => 'Sales Today',
    'reports_dashboard_gauge_sales_today_suffix' => 'Total today',
    'reports_dashboard_gauge_sales_today_target' => 'Monthly target',

    'reports_dashboard_gauge_invoices_today_title' => 'Invoices Today',
    'reports_dashboard_gauge_invoices_today_suffix' => 'Invoice(s)',
    'reports_dashboard_gauge_invoices_today_target' => 'Approximate target',

    'reports_dashboard_gauge_active_customers_title' => 'Active Customers',
    'reports_dashboard_gauge_active_customers_suffix' => 'Active customer(s)',
    'reports_dashboard_gauge_active_customers_target' => 'Total customers',

    'reports_dashboard_gauge_promos_title' => 'Active Offers & Coupons',
    'reports_dashboard_gauge_promos_suffix' => 'Promotional item(s)',
    'reports_dashboard_gauge_promos_target' => 'Currently active',

    'reports_dashboard_gauge_target_label' => 'Target',

    // ===== Table Titles & Sections =====
    'reports_dashboard_latest_sales_title' => 'Latest Sales Invoices',
    'reports_dashboard_latest_sales_sub' => 'Last :count invoice(s)',
    'reports_dashboard_latest_sales_empty' => 'No sales data found',

    'reports_dashboard_low_stock_title' => 'Low Stock Products',
    'reports_dashboard_low_stock_sub' => 'From inventory balances table',
    'reports_dashboard_low_stock_empty' => 'No low stock data',

    'reports_dashboard_latest_customers_title' => 'Latest Registered Customers',
    'reports_dashboard_latest_customers_sub' => ':count customer(s)',
    'reports_dashboard_latest_customers_empty' => 'No customers found',

    'reports_dashboard_coupons_title' => 'Coupons',
    'reports_dashboard_coupons_sub' => 'Last :count coupon(s)',
    'reports_dashboard_coupons_empty' => 'No coupons found',

    'reports_dashboard_offers_title' => 'Offers',
    'reports_dashboard_offers_sub' => 'Last :count offer(s)',
    'reports_dashboard_offers_empty' => 'No offers found',

    // ===== Column Headers =====
    'reports_dashboard_col_number' => '#',
    'reports_dashboard_col_date' => 'Date',
    'reports_dashboard_col_customer' => 'Customer',
    'reports_dashboard_col_store' => 'Warehouse',
    'reports_dashboard_col_total' => 'Total',

    'reports_dashboard_col_product' => 'Product',
    'reports_dashboard_col_batch' => 'Batch',
    'reports_dashboard_col_expiry' => 'Expiry date',
    'reports_dashboard_col_qty' => 'Quantity',

    'reports_dashboard_col_name' => 'Name',
    'reports_dashboard_col_phone' => 'Phone',
    'reports_dashboard_col_status' => 'Status',

    'reports_dashboard_col_code' => 'Code',
    'reports_dashboard_col_type' => 'Type',
    'reports_dashboard_col_value' => 'Value',

    // ===== Status labels =====
    'reports_dashboard_status_active' => 'Active',
    'reports_dashboard_status_inactive' => 'Inactive',
    'reports_dashboard_status_paused' => 'Paused',
    'reports_dashboard_status_expired' => 'Expired',
    'pm_discount_percentage' => 'Discount Percentage',

    'mode_create' => 'Create',
    'mode_edit' => 'Edit',
    'total_paid' => 'Total Paid',
    'remaining' => 'Remaining',

    'supplier_statement_btn' => 'Supplier Statement',
    'services_title' => 'services Management',
    'barcode_title' => 'barcode',
    'view_barcode' => 'barcode',
    // ----

    'services_manage_title' => 'Services Data – Clinic Services Management',
    'services_manage_subtitle' => 'A complete definition card for each service: code, barcode, name, description and status.',
    'services_total' => 'Total services',
    'services_active' => 'Active',
    'services_inactive' => 'Inactive',
    'services_btn_new' => 'New Service',

    'services_form_edit' => 'Edit Service',
    'services_form_create' => 'Create New Service',

    'service_code' => 'Service Code',
    'service_code_hint' => 'Unique internal code for each service.',
    'service_barcode' => 'Barcode',
    'service_barcode_hint' => 'Used for printing and scanning with barcode readers.',
    'service_name_ar' => 'Name (Arabic)',
    'service_name_ar_hint' => 'Name displayed in Arabic interfaces and invoices.',
    'service_name_en' => 'Name (English)',
    'service_name_en_hint' => 'Name displayed in English interfaces and reports.',
    'service_description_ar' => 'Description (Arabic)',
    'service_description_ar_hint' => 'Short description in Arabic (optional).',
    'service_description_en' => 'Description (English)',
    'service_description_en_hint' => 'Short description in English (optional).',
    'service_status' => 'Service Status',
    'service_status_hint' => 'Choose whether this service is available or inactive.',

    'services_btn_reset_form' => 'Reset form',
    'services_btn_save' => 'Save service',

    'services_search_ph' => 'Search by name, code or barcode',
    'btn_reset_filters' => 'Reset filters',

    'services_confirm_delete' => 'Are you sure you want to delete this service? This action cannot be undone.',
    'services_confirm_delete_short' => 'Delete this service?',

    'service_name' => 'Service Name',

    'pagination_showing' => 'Showing',
    'pagination_of' => 'of',

    // ...

    // Product details
    'product_details_title' => 'Product Details',
    'product_details_subtitle' => 'A full product profile including code, barcode, classification, units, expiry settings, and status.',

    // Status & generic labels
    'status_active' => 'Active',
    'status_inactive' => 'Inactive',
    'yes' => 'Yes',
    'no' => 'No',

    // Common fields
    'code' => 'Code',
    'barcode' => 'Barcode',
    'department' => 'Department',
    'category' => 'Category',
    'supplier' => 'Supplier',
    'created_by' => 'Created by',
    'created_at' => 'Created at',
    'updated_at' => 'Last updated',

    // Basic info
    'product_basic_info' => 'Basic Product Information',
    'product_name_ar' => 'Name (Arabic)',
    'product_name_en' => 'Name (English)',
    'product_description_ar' => 'Description (Arabic)',
    'product_description_en' => 'Description (English)',
    'no_value' => 'No data',

    // Expiry info
    'product_expiry_info' => 'Expiry Information',
    'has_expiry' => 'Has expiry date?',
    'expiry_date' => 'Expiry date',
    'image_path' => 'Product image',
    'view_image' => 'View image',

    // Classification & parties
    'product_classification' => 'Classification & Related Parties',

    // Units
    'product_units_info' => 'Default Units',
    'default_unit' => 'Display unit',
    'purchase_unit' => 'Purchase unit',
    'sale_unit' => 'Sale unit',

    // Barcode
    'barcode_title' => 'Barcode',
    'view_barcode' => 'View / Print barcode',
    'no_barcode' => 'No barcode is registered for this product.',
    'close' => 'Close',

    // Stock balances
    'product_stock_balances' => 'Stock balances by stores and batches',

    'total_quantity' => 'Total base quantity',
    'total_reserved' => 'Total reserved quantity',
    'total_available_qty' => 'Total available quantity',

    'store' => 'Store',
    'base_unit' => 'Base unit',
    'quantity_base' => 'Quantity (base unit)',
    'reserved_quantity' => 'Reserved quantity',
    'available_quantity' => 'Available quantity',
    'average_cost' => 'Average cost',
    'batch_no' => 'Batch / Lot number',
    'expiry_date' => 'Expiry date',
    'last_movement_at' => 'Last movement at',

    // Units table
    'unit_level' => 'Unit level',
    'unit_name' => 'Unit name',
    'conversion_factor' => 'Conversion factor',

    'stores_count' => 'stores count ',

    'barcode_not_found' => ' barcode not found ',
    'offer_discount' => 'offer discount',

    'cart_tab_products' => 'products',
    'cart_tab_services' => 'services',
    'customer_search_by_name_or_phone' => 'customer search by name or phone',
    'msg_service_updated' => 'service updated',
    'show_details' => ' show details',
    'no_stock_for_product' => 'لا يوجد رصيد لهذا المنتج',

    // ===== POS Invoice Show Screen =====
    'invoice_not_found' => 'Invoice not found.',
    'invoice_show_title' => 'Sales Invoice Details',

    'invoice_no' => 'Invoice No.',
    'invoice_date' => 'Invoice Date',
    'invoice_time' => 'Invoice Time',

    'status' => 'Status',
    'created_by' => 'Created by',
    'note' => 'Note',

    'customer_and_store' => 'Customer & Store',
    'customer' => 'Customer',
    'walk_in_customer' => 'Walk-in customer',
    'warehouse' => 'Warehouse',

    'invoice_basic_info' => 'Basic Information',

    'invoice_items' => 'Invoice Items',
    'items_count' => 'Items count',
    'item_name' => 'Item / Service',
    'code' => 'Code',
    'unit' => 'Unit',
    'qty' => 'Qty',
    'unit_price' => 'Unit price',
    'total' => 'Total',
    'service_serial' => 'Service serial',
    'no_items' => 'There are no items in this invoice.',

    'financial_summary' => 'Financial summary',
    'subtotal' => 'Subtotal',
    'discount' => 'Discount',
    'tax' => 'Tax',
    'grand_total' => 'Grand total',

    'payment_info' => 'Payment information',
    'payment_method' => 'Payment method',
    'pm_cash' => 'Cash',
    'currency' => 'Currency',
    'default_currency' => 'Egyptian Pound',
    'treasury' => 'Treasury',
    'treasury_default' => 'Main treasury',

    'print' => 'Print',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'back_to_list' => 'Back to list',
    'confirm_delete' => 'Are you sure you want to delete this invoice?',

    'service' => 'Service',
    'service_serial' => 'Service serial',
    'choose_service_first' => 'Select the service first',
    'add_service_to_cart' => 'Add service to cart',
    'cart_title' => 'Shopping cart',
    'customer_search_hint' => 'Search by customer name or phone number',
    'service_uom' => 'Serial',
    'you_thank' => 'Thank you',
    'service_cost_price' => 'Cost price',
    'service_sale_price' => 'Selling price',
    'service_cost_price_hint' => 'Enter the service cost price here.',
    'service_sale_price_hint' => 'Enter the service selling price here.',
    'service_search_quick_ph' => 'Quick search by service name or code',
    'service_search_quick_hint' => 'Type part of the service name or code, then select from the list to add it automatically.',

    /* ===== ترجمات مكمّلة (كانت مستخدمة في الواجهات وغير معرّفة) ===== */
    'all_products' => 'All products',
    'amount_gt_remaining' => 'The paid amount is greater than the remaining invoice balance.',
    'amount_total' => 'Total amount',
    'cashbox_ledger_title' => 'Cashbox ledger',
    'dashboard' => 'Dashboard',
    'deleted_only' => 'Deleted only',
    'items' => 'Invoice items',
    'main_warehouse' => 'Main',
    'sub_warehouse' => 'Sub',
    'max_amount' => 'Maximum amount',
    'min_amount' => 'Minimum amount',
    'msg_service_created' => 'Service created successfully.',
    'msg_service_deleted' => 'Service deleted successfully.',
    'msg_service_status_toggled' => 'Service status changed successfully.',
    'net_amount' => 'Net amount',
    'no_image' => 'No image has been uploaded for this product.',
    'no_permission_masterdata' => 'You do not have permission to view the products screen.',
    'no_permission_products_view' => 'You do not have permission to view product management.',
    'no_permission_purchases_view' => 'You do not have permission to view this purchase order.',
    'no_permission_sales' => 'You do not have permission to view sales invoices.',
    'no_permission_sales_manage' => 'You do not have permission to perform sales.',
    'no_services_found' => 'No services available.',
    'no_stock_balances' => 'No stock balances recorded for this product.',
    'no_units_found' => 'No units defined for this product.',
    'payments_list' => 'Payments recorded on this invoice',
    'pm_discount_fixed' => 'Fixed amount',
    'print_qty' => 'Print quantity',
    'product_not_found_by_barcode' => 'No product found with this barcode.',
    'reports_dashboard_active_coupons' => 'Active coupons',
    'reports_dashboard_active_offers' => 'Active offers',
    'reports_dashboard_entities_donut_sub' => 'Customers, suppliers, products and warehouses',
    'reports_dashboard_entities_donut_title' => 'Core system data',
    'reports_dashboard_entities_total_label' => 'Total records',
    'reports_dashboard_promos_donut_center' => 'Promotions',
    'reports_dashboard_promos_donut_sub' => 'Currently active offers and coupons',
    'reports_dashboard_promos_donut_title' => 'Promotions',
    'reports_dashboard_promos_other' => 'Other',
    'reports_dashboard_sales_month_label' => 'This month',
    'reports_dashboard_sales_period_sub' => 'Today\'s sales compared to the month',
    'reports_dashboard_sales_period_title' => 'Sales by period',
    'reports_dashboard_sales_today_label' => 'Today',
    'reports_dashboard_warehouses_label' => 'Warehouses',
    'returned' => 'Returned',
    'rows_category_required' => 'Select a category for every line in the items table.',
    'rows_product_required' => 'Select a product for every line in the items table.',
    'rows_qty_required' => 'Enter a quantity for every line in the items table.',
    'rows_unit_required' => 'Select a unit for every line in the items table.',
    'service_search_hint' => 'Type the service name or code, or use a barcode scanner.',
    'service_search_ph' => 'Search services by name or code',
    'services_hub_sub' => 'Repair, installation and warranty services',
    'services_only_invoice' => 'Services-only invoice (no warehouse)',
    'stock_movements_secure' => 'Secure and fully audited',
    'stock_movements_subtitle' => 'Full control over all stock movement types',
    'stock_movements_types_count' => 'Available movement types',
    'thank_you' => 'Thank you for your business',
    'time' => 'Time',
    'toggle' => 'Toggle',
    'trash' => 'Recycle bin',
    'unit_create_subtitle' => 'Define a unit of measure with Arabic and English names.',
    'unit_create_title' => 'Create a new unit',
    'v_gt_zero' => 'Must be greater than zero',
    'v_invalid' => 'Invalid value',
    'v_number' => 'Must be a valid number',
    'v_required' => 'This field is required',
    'with_deleted' => 'Including deleted',
    'direct_add' => [
        'enter_new_batch_placeholder' => 'Enter a new batch number',
        'new_batch_hint' => 'You can type a new batch number and the expiry date will remain editable.',
        'add_line' => 'Add item',
        'batch_hint' => 'Pick an existing batch or leave empty to add a new one.',
        'clear_selection' => 'Clear selection',
        'col_batch' => 'Batch no.',
        'col_expiry' => 'Expiry date',
        'col_onhand' => 'On hand',
        'col_product' => 'Product (search then select)',
        'col_qty' => 'Quantity',
        'col_reason' => 'Reason / note',
        'col_unit' => 'Unit',
        'expiry_locked_from_batch' => 'Set automatically from the batch.',
        'lines_title' => 'Item details',
        'manual_ref' => 'Manual reference',
        'manual_ref_placeholder' => 'REF-001',
        'movement_date' => 'Movement date',
        'new_batch' => '— New batch —',
        'no_supplier' => '— No supplier —',
        'notes' => 'Notes',
        'notes_placeholder' => 'Additional notes',
        'qty_placeholder' => '0.0000',
        'reason_placeholder' => 'Reason (optional)',
        'remove_line' => 'Remove line',
        'search_product_placeholder' => 'Search by product name / code...',
        'search_warehouse_placeholder' => 'Search by warehouse name / code...',
        'select_product' => '— Select product —',
        'select_product_first' => 'Select a product first',
        'select_unit' => 'Select unit',
        'select_warehouse' => '— Select warehouse —',
        'select_warehouse_first' => 'Select a warehouse first',
        'subtitle' => 'Search, then pick from the dropdown (warehouse / product).',
        'supplier' => 'Supplier',
        'title' => 'Direct stock addition',
        'units_hint' => 'Only the units defined for this product are listed.',
        'warehouse' => 'Warehouse',
    ],
];
