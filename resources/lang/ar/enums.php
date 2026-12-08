<?php

/*
| ترجمة القيم المخزّنة في قاعدة البيانات (حالات / أنواع / طرق دفع ...) عند عرضها للمستخدم.
| تُقرأ عبر enum_label($value).
*/
return [
    // حالات عامة
    'active' => 'نشط',
    'inactive' => 'غير نشط',
    'paused' => 'متوقف مؤقتاً',
    'expired' => 'منتهي',
    'draft' => 'مسودة',
    'approved' => 'معتمد',
    'posted' => 'مُرحّل',
    'cancelled' => 'ملغي',
    'canceled' => 'ملغي',
    'void' => 'ملغاة',
    'pending' => 'قيد الانتظار',
    'paid' => 'مدفوع',
    'overdue' => 'متأخر',
    'returned' => 'مرتجع',
    'submitted' => 'مُسلّم',
    'received' => 'مُستلم',
    'rejected' => 'مرفوض',
    'reversed' => 'معكوس',
    'blocked' => 'محظور',
    'locked' => 'مقفل',

    // طرق الدفع
    'cash' => 'نقدي',
    'card' => 'بطاقة',
    'bank' => 'بنك',
    'pos' => 'شبكة / POS',
    'transfer' => 'تحويل',
    'instapay' => 'إنستاباي',
    'wallet' => 'محفظة إلكترونية',

    // اتجاه الحركة المالية
    'in' => 'قبض',
    'out' => 'صرف',

    // أنواع الخصم / العروض
    'percentage' => 'نسبة %',
    'fixed' => 'مبلغ ثابت',
    'bxgy' => 'اشتر X واحصل على Y',
    'bundle' => 'حزمة',
    'highest_priority' => 'الأولوية الأعلى',
    'largest_discount' => 'الخصم الأكبر',

    // العملاء
    'person' => 'فرد',
    'company' => 'شركة',

    // مستويات الوحدات
    'small' => 'صغرى',
    'medium' => 'وسطى',
    'large' => 'كبرى',

    // المخازن
    'main' => 'رئيسي',
    'sub' => 'فرعي',

    // حركات المخزون
    'direct_addition' => 'إضافة مباشرة',
    'normal_addition' => 'إضافة (شراء)',
    'withdrawal' => 'صرف',
    'return' => 'مرتجع',
    'adjustment_plus' => 'تسوية زيادة',
    'adjustment_minus' => 'تسوية عجز',
    'writeoff' => 'إتلاف',
    'inventory' => 'جرد',
];
