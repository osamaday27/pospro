<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\View\ViewException;

class Handler extends ExceptionHandler
{
    /** @var array<int, class-string<\Throwable>> */
    protected $dontReport = [
        InsufficientStockException::class,
    ];

    /** @var array<int, string> */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        // مكوّنات Livewire تبحث عن السجل داخل mount() أثناء رسم الصفحة، فيُغلَّف "غير موجود"
        // داخل ViewException ويظهر للمستخدم كخطأ 500. نعيده لأصله ليظهر صفحة 404 الصحيحة.
        $this->map(ViewException::class, function (ViewException $e) {
            $previous = $e->getPrevious();

            while ($previous instanceof ViewException) {
                $previous = $previous->getPrevious();
            }

            return $previous instanceof ModelNotFoundException ? $previous : $e;
        });
    }
}
