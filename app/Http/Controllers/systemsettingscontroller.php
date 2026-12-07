<?php

namespace App\Http\Controllers;

class systemsettingscontroller extends Controller
{
    /** لوحة الإعدادات العامة */
    public function index()
    {
        return view('settings.settings');
    }

    /** لوحة إعدادات الأماكن (دول / محافظات / مدن / مناطق) */
    public function places()
    {
        return view('settings.places_settings');
    }
}
