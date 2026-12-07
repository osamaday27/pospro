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
