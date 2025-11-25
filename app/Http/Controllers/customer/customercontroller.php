<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\models\customer\customer;

class customercontroller extends Controller
{
    /**
     * عرض الصفحة الرئيسية لقائمة العملاء
     */
    public function index()
    {
        return view('customers.index');
    }

    /**
     * صفحة إنشاء عميل جديد
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * صفحة تعديل عميل
     */
    public function edit($id)
    {
        return view('customers.edit', compact('id'));
    }

    /**
     * صفحة عرض تفاصيل عميل
     */
    public function show($id)
    {
        return view('customers.show', compact('id'));
    }

       public function visits($id)
    {
        
        $customer = customer::with(['visits' => function ($q) {
                $q->latest('visit_at');   // عدّل اسم العمود لو مختلف عندك
            }])
            ->findOrFail($id);

        $visits = $customer->visits;

        return view('customers.visits_index', [
            'customer' => $customer,
            'visits'   => $visits,
        ]);
    }
}
