<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;

class transactionscontroller extends Controller
{
    public function index()
    {
        return view('inventory.transactions.index');
    }

    public function create()
    {
        return view('inventory.transactions.create');
    }
   /** GET /inventory/transactions/{id}/edit */
    public function edit(int $id)
    {
        // يعرض Blade فيه @livewire('inventory.transactions.edit', ['id'=>$id])
        return view('inventory.transactions.edit', compact('id'));
    }

  
}
