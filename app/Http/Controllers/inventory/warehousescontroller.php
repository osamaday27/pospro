<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;
use App\models\inventory\warehouse as Warehouse; // ✅ استيراد صحيح للموديل

class warehousescontroller extends Controller
{
    public function index()
    {
        return view('inventory.warehouses.index');
    }

    public function create()
    {
        return view('inventory.warehouses.create');
    }
public function edit($id)
{
    return view('inventory.warehouses.edit', ['id' => (int)$id]);
}

public function show(Warehouse $warehouse) // Route Model Binding
{
    return view('inventory.warehouses.show', compact('warehouse'));
}
}
