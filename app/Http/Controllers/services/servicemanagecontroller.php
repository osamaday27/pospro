<?php

namespace App\Http\Controllers\services;

use App\Http\Controllers\Controller;

class servicemanagecontroller extends Controller
{
    public function __construct()
    {
        // لو عندك ميدل وير auth أو صلاحيات
        $this->middleware('auth');

        // مثال لو هتستخدم صلاحيات Spatie:
        // $this->middleware('can(services.view)')->only('index');
    }

    /**
     * عرض صفحة إدارة الخدمات (Livewire)
     */
    public function index()
    {
        // بيرجع صفحة فيها استدعاء كمبوننت Livewire
        return view('services.servicemanage.index');
    }
}
