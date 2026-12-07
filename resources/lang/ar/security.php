<?php

return [

    // لوحة الأمان والصلاحيات
    'dashboard_title'        => 'لوحة الأمان والصلاحيات',
    'dashboard_subtitle'     => 'نظرة شاملة على المستخدمين، الأدوار، والصلاحيات الحساسة في النظام.',
    'dashboard_chip_roles'   => 'الأدوار',
    'dashboard_chip_permissions' => 'الصلاحيات',
    'dashboard_last_login'   => 'آخر تسجيل دخول في النظام',

    // KPIs في لوحة الأمان
    'kpi_users_total_label'   => 'إجمالي المستخدمين',
    'kpi_users_active_sub'    => 'المستخدمون الفعّالون',
    'kpi_users_locked'        => 'المستخدمون المقيدون / المغلقون',

    'kpi_roles_permissions_label' => 'الأدوار والصلاحيات',
    'kpi_roles_permissions_sub'   => 'إجمالي الصلاحيات',
    'kpi_admins_label'            => 'عدد المستخدمين الإداريين',

    'kpi_sensitive_label'      => 'صلاحيات حساسة',
    'kpi_sensitive_sub'        => 'صلاحيات تتعلق بالإعدادات والمالية والأمان',
    'kpi_sensitive_link'       => 'إدارة الأدوار والصلاحيات',

    // جدول الأدوار في لوحة الأمان
    'roles_section_title'   => 'الأدوار وعدد المستخدمين',
    'roles_section_sub'     => 'توزيع المستخدمين حسب الأدوار',
    'roles_section_empty'   => 'لا توجد أدوار بعد.',

    'col_role_name'         => 'الدور',
    'col_users_count'       => 'عدد المستخدمين',
    'col_perms_count'       => 'عدد الصلاحيات',
    'col_actions'           => 'إجراءات',

    // صلاحيات حساسة
    'sensitive_section_title' => 'الصلاحيات الحساسة',
    'sensitive_section_sub'   => 'يجب الحذر عند منح هذه الصلاحيات للمستخدمين.',
    'sensitive_section_empty' => 'لا توجد صلاحيات حساسة محدّدة بعد.',
    'sensitive_hint'          => 'يفضّل ربط هذه الصلاحيات بأدوار محددة وبعدد محدود من المستخدمين.',

    // سجل الدخول
    'logins_section_title' => 'أحدث محاولات تسجيل الدخول',
    'logins_section_sub'   => 'عرض آخر الأنشطة الخاصة بالدخول إلى النظام',
    'logins_section_empty' => 'لا توجد سجلات دخول متاحة.',

    'col_login_user'   => 'المستخدم',
    'col_login_ip'     => 'عنوان IP',
    'col_login_agent'  => 'المتصفح / الجهاز',
    'col_login_status' => 'الحالة',
    'col_login_time'   => 'وقت المحاولة',

    'login_status_success' => 'ناجح',
    'login_status_failed'  => 'فاشل',

    // الحالات العامة للمستخدم
    'status_active'    => 'فعال',
    'status_inactive'  => 'غير فعال',
    'status_blocked'   => 'محجوب',
    'status_locked'    => 'مغلق مؤقتاً',
    'status_unknown'   => 'غير معروف',

    // إدارة المستخدمين - قائمة
    'users_index_title'    => 'إدارة المستخدمين',
    'users_index_subtitle' => 'إنشاء، تعديل، وحذف المستخدمين مع ربط الأدوار والصلاحيات.',
    'users_count_label'    => 'إجمالي المستخدمين',
    'users_active_label'   => 'المستخدمون الفعّالون',

    'btn_add_user'         => 'إضافة مستخدم',

    // فلاتر المستخدمين
    'filter_search'        => 'بحث بالاسم أو البريد الإلكتروني',
    'filter_search_ph'     => 'اكتب جزءاً من الاسم أو البريد...',
    'filter_role'          => 'دور المستخدم',
    'filter_role_any'      => 'كل الأدوار',
    'filter_status'        => 'حالة الحساب',
    'filter_status_any'    => 'كل الحالات',

    'btn_filter_apply'     => 'تطبيق',
    'btn_filter_reset'     => 'إعادة ضبط',

    // أعمدة جدول المستخدمين
    'col_user_name'        => 'الاسم',
    'col_user_email'       => 'البريد الإلكتروني',
    'col_user_roles'       => 'الأدوار',
    'col_user_status'      => 'حالة الحساب',

    'no_roles'             => 'لا يوجد دور',
    'confirm_delete_user'  => 'هل أنت متأكد من حذف هذا المستخدم؟',
    'users_index_empty'    => 'لا توجد مستخدمين بعد.',

    // رسائل فورم عامة
    'form_errors_title'    => 'يوجد أخطاء في البيانات المدخلة، برجاء المراجعة.',

    // إضافة مستخدم
    'user_create_title'    => 'إضافة مستخدم جديد',
    'user_create_subtitle' => 'قم بإدخال بيانات المستخدم وربطه بالأدوار المناسبة.',
    'btn_back_to_users'    => 'الرجوع لقائمة المستخدمين',

    'col_user_password'                => 'كلمة المرور',
    'col_user_password_confirmation'   => 'تأكيد كلمة المرور',
    'user_roles_label'                 => 'الأدوار الممنوحة للمستخدم',
    'user_roles_empty'                 => 'لا توجد أدوار بعد. قم بإنشائها من شاشة إدارة الأدوار.',
    'btn_save_user'                    => 'حفظ المستخدم',

    // تعديل مستخدم
    'user_edit_title'        => 'تعديل بيانات المستخدم',
    'user_edit_subtitle'     => 'تحديث بيانات المستخدم وتعديل الأدوار المرتبطة به.',
    'user_edit_password_hint'=> 'اتركها فارغة إذا لم ترغب في تغيير كلمة المرور.',
    'btn_update_user'        => 'تحديث المستخدم',

    // عرض مستخدم
    'user_show_title'          => 'تفاصيل المستخدم',
    'btn_edit_user'            => 'تعديل',
    'user_show_roles'          => 'الأدوار المرتبطة بالمستخدم',
    'user_show_permissions'    => 'الصلاحيات المباشرة للمستخدم',
    'no_direct_permissions'    => 'لا توجد صلاحيات مباشرة، المستخدم يرث الصلاحيات من الأدوار فقط.',

    // إدارة الأدوار - قائمة
    'roles_index_title'     => 'إعداد الأدوار والصلاحيات',
    'roles_index_subtitle'  => 'قم بتعريف الأدوار وربط الصلاحيات بها لضبط وصول المستخدمين.',
    'roles_count_label'     => 'عدد الأدوار',
    'btn_add_role'          => 'إضافة دور',

    'col_guard_name'        => 'الحارس (Guard)',
    'confirm_delete_role'   => 'هل أنت متأكد من حذف هذا الدور؟',
    'roles_index_empty'     => 'لا توجد أدوار بعد.',

    // إنشاء دور جديد
    'role_create_title'     => 'إضافة دور جديد',
    'role_create_subtitle'  => 'قم بتعريف اسم الدور وربط الصلاحيات المناسبة به.',
    'btn_back_to_roles'     => 'الرجوع لقائمة الأدوار',

    'guard_hint'            => 'في أغلب الحالات يكون الحارس "web"، لا تغيره إلا للضرورة.',
    'role_permissions_label'=> 'الصلاحيات المرتبطة بالدور',
    'role_permissions_empty'=> 'لا توجد صلاحيات متاحة حتى الآن.',
    'btn_save_role'         => 'حفظ الدور',

    // تعديل دور
    'role_edit_title'       => 'تعديل دور',
    'role_edit_subtitle'    => 'تحديث اسم الدور والصلاحيات المرتبطة به.',
    'guard_edit_hint'       => 'لا يُنصح بتغيير الحارس (guard) بعد إنشاء الدور.',
    'btn_update_role'       => 'تحديث الدور',

    // عرض دور
    'role_show_title'          => 'تفاصيل الدور',
    'btn_edit_role'            => 'تعديل الدور',
    'role_show_users'          => 'المستخدمون المرتبطون بهذا الدور',
    'role_show_users_empty'    => 'لا يوجد مستخدمون مرتبطون بهذا الدور.',
    'role_show_permissions'    => 'الصلاحيات المرتبطة بالدور',

    'msg_user_created' => 'تم إنشاء المستخدم بنجاح.',
    'msg_user_updated' => 'تم تحديث بيانات المستخدم بنجاح.',
    'msg_user_deleted' => 'تم حذف المستخدم بنجاح.',
    'msg_cannot_delete_self' => 'لا يمكنك حذف حسابك الحالي.',
];
