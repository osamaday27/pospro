<?php

use Illuminate\Support\Facades\Lang;

if (! function_exists('trans_or')) {
    /**
     * ترجمة مع نص احتياطي حقيقي.
     *
     * `__('key') ?? 'نص'` لا يعمل أبداً لأن __() تعيد اسم المفتاح نفسه عند غياب الترجمة
     * (فيظهر للمستخدم "pos.some_key"). هذه الدالة تعيد النص الاحتياطي في هذه الحالة.
     */
    function trans_or(string $key, string $fallback, array $replace = []): string
    {
        return Lang::has($key) ? (string) __($key, $replace) : $fallback;
    }
}

if (! function_exists('permission_label')) {
    /**
     * الاسم المعروض لصلاحية (أسماء الصلاحيات تحتوي نقاطاً فلا تصلح كمفاتيح ترجمة متداخلة).
     * لصلاحية جديدة بلا ترجمة يُعاد اسمها التقني.
     */
    function permission_label(string $name): string
    {
        $labels = Lang::get('permissions.permissions');

        return (string) (is_array($labels) ? ($labels[$name] ?? $name) : $name);
    }
}

if (! function_exists('enum_label')) {
    /** الاسم المعروض لقيمة مخزّنة (حالة / نوع / طريقة دفع ...)؛ القيم غير المعروفة تظهر كما هي */
    function enum_label(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        return Lang::has("enums.$value") ? (string) __("enums.$value") : $value;
    }
}

if (! function_exists('role_label')) {
    /** الاسم المعروض لدور؛ الأدوار التي ينشئها المستخدم تظهر باسمها كما كُتب */
    function role_label(string $name): string
    {
        $labels = Lang::get('permissions.roles');

        return (string) (is_array($labels) ? ($labels[$name] ?? $name) : $name);
    }
}
