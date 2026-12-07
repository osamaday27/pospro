<?php

return [

    // Security Dashboard
    'dashboard_title'        => 'Security & Access Control Dashboard',
    'dashboard_subtitle'     => 'A unified view of users, roles, and sensitive permissions across the system.',
    'dashboard_chip_roles'   => 'Roles',
    'dashboard_chip_permissions' => 'Permissions',
    'dashboard_last_login'   => 'Last login in the system',

    // KPIs on dashboard
    'kpi_users_total_label'   => 'Total Users',
    'kpi_users_active_sub'    => 'Active users',
    'kpi_users_locked'        => 'Locked / restricted users',

    'kpi_roles_permissions_label' => 'Roles & Permissions',
    'kpi_roles_permissions_sub'   => 'Total permissions',
    'kpi_admins_label'            => 'Admin users count',

    'kpi_sensitive_label'      => 'Sensitive Permissions',
    'kpi_sensitive_sub'        => 'Permissions related to settings, finance, and security.',
    'kpi_sensitive_link'       => 'Manage roles & permissions',

    // Roles table on dashboard
    'roles_section_title'   => 'Roles and user distribution',
    'roles_section_sub'     => 'How users are distributed across roles.',
    'roles_section_empty'   => 'No roles defined yet.',

    'col_role_name'         => 'Role',
    'col_users_count'       => 'Users',
    'col_perms_count'       => 'Permissions',
    'col_actions'           => 'Actions',

    // Sensitive permissions
    'sensitive_section_title' => 'Sensitive Permissions',
    'sensitive_section_sub'   => 'Be cautious when assigning these permissions.',
    'sensitive_section_empty' => 'No sensitive permissions have been defined yet.',
    'sensitive_hint'          => 'It is recommended to attach these permissions to a limited set of roles and users.',

    // Login logs
    'logins_section_title' => 'Recent Login Attempts',
    'logins_section_sub'   => 'Showing latest login activities in the system.',
    'logins_section_empty' => 'No login logs available.',

    'col_login_user'   => 'User',
    'col_login_ip'     => 'IP address',
    'col_login_agent'  => 'Browser / Device',
    'col_login_status' => 'Status',
    'col_login_time'   => 'Time',

    'login_status_success' => 'Success',
    'login_status_failed'  => 'Failed',

    // Generic user status strings
    'status_active'    => 'Active',
    'status_inactive'  => 'Inactive',
    'status_blocked'   => 'Blocked',
    'status_locked'    => 'Locked (temporary)',
    'status_unknown'   => 'Unknown',

    // Users management - index
    'users_index_title'    => 'Users Management',
    'users_index_subtitle' => 'Create, edit, and delete users, and attach roles and permissions.',
    'users_count_label'    => 'Total users',
    'users_active_label'   => 'Active users',

    'btn_add_user'         => 'Add new user',

    // Users filters
    'filter_search'        => 'Search by name or email',
    'filter_search_ph'     => 'Type part of name or email...',
    'filter_role'          => 'User role',
    'filter_role_any'      => 'All roles',
    'filter_status'        => 'Account status',
    'filter_status_any'    => 'All statuses',

    'btn_filter_apply'     => 'Apply',
    'btn_filter_reset'     => 'Reset',

    // Users table columns
    'col_user_name'        => 'Name',
    'col_user_email'       => 'Email',
    'col_user_roles'       => 'Roles',
    'col_user_status'      => 'Status',

    'no_roles'             => 'No role assigned',
    'confirm_delete_user'  => 'Are you sure you want to delete this user?',
    'users_index_empty'    => 'No users available yet.',

    // Generic form messages
    'form_errors_title'    => 'There are errors in the submitted data. Please review and try again.',

    // Create user
    'user_create_title'    => 'Create New User',
    'user_create_subtitle' => 'Enter user details and attach the appropriate roles.',
    'btn_back_to_users'    => 'Back to users list',

    'col_user_password'                => 'Password',
    'col_user_password_confirmation'   => 'Confirm password',
    'user_roles_label'                 => 'Roles assigned to this user',
    'user_roles_empty'                 => 'No roles defined yet. Please create roles from the Roles screen.',
    'btn_save_user'                    => 'Save user',

    // Edit user
    'user_edit_title'         => 'Edit User',
    'user_edit_subtitle'      => 'Update user details and adjust their roles.',
    'user_edit_password_hint' => 'Leave empty if you do not want to change the password.',
    'btn_update_user'         => 'Update user',

    // Show user
    'user_show_title'          => 'User Details',
    'btn_edit_user'            => 'Edit',
    'user_show_roles'          => 'Roles assigned to this user',
    'user_show_permissions'    => 'Direct permissions assigned to the user',
    'no_direct_permissions'    => 'No direct permissions. User inherits permissions from roles only.',

    // Roles management - index
    'roles_index_title'     => 'Roles & Permissions Setup',
    'roles_index_subtitle'  => 'Define roles and attach permissions to control user access.',
    'roles_count_label'     => 'Number of roles',
    'btn_add_role'          => 'Add new role',

    'col_guard_name'        => 'Guard name',
    'confirm_delete_role'   => 'Are you sure you want to delete this role?',
    'roles_index_empty'     => 'No roles defined yet.',

    // Create role
    'role_create_title'     => 'Create New Role',
    'role_create_subtitle'  => 'Define a role name and attach the appropriate permissions.',
    'btn_back_to_roles'     => 'Back to roles list',

    'guard_hint'            => 'In most cases the guard is "web". Change it only if you know what you are doing.',
    'role_permissions_label'=> 'Permissions attached to this role',
    'role_permissions_empty'=> 'No permissions available yet.',
    'btn_save_role'         => 'Save role',

    // Edit role
    'role_edit_title'       => 'Edit Role',
    'role_edit_subtitle'    => 'Update role name and attached permissions.',
    'guard_edit_hint'       => 'It is not recommended to change the guard after the role has been created.',
    'btn_update_role'       => 'Update role',

    // Show role
    'role_show_title'          => 'Role Details',
    'btn_edit_role'            => 'Edit role',
    'role_show_users'          => 'Users assigned to this role',
    'role_show_users_empty'    => 'No users are assigned to this role.',
    'role_show_permissions'    => 'Permissions attached to this role',

    'msg_user_created' => 'User created successfully.',
    'msg_user_updated' => 'User updated successfully.',
    'msg_user_deleted' => 'User deleted successfully.',
    'msg_cannot_delete_self' => 'You cannot delete your own account.',
];
