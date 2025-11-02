<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;

class movmentscontroller extends Controller
{
    /** إضافة مباشرة */
    public function directaddition()
    {
        // صفحة بسيطة لنداء مكون لايف وير لاحقًا
        return view('inventory.directaddition.manage');
    }

    /** إضافة عادية */
    public function normaladdition()
    {
        return view('inventory.normaladdition.manage');
    }

    /** صرف */
    public function withdrawal()
    {
        return view('inventory.withdrawal.manage');
    }

    /** تحويل */
    public function transfer()
    {
        return view('inventory.transfer.manage');
    }

    /** مرتجع (اسم الدالة returns لأن return محجوزة) */
    public function returns()
    {
        return view('inventory.return.manage');
    }

    /** تسوية زيادة */
    public function adjustmentplus()
    {
        return view('inventory.adjustmentplus.manage');
    }

    /** تسوية عجز */
    public function adjustmentminus()
    {
        return view('inventory.adjustmentminus.manage');
    }

    /** إتلاف */
    public function writeoff()
    {
        return view('inventory.writeoff.manage');
    }
}
