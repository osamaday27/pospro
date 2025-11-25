<?php

namespace App\Http\Controllers\supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ssupplier_statement_reportcontroller extends Controller
{
    public function index(Request $request)
    {
        $supplierId = $request->query('supplier_id');

        return view('supplier.reports.ssupplier_statement_report', [
            'supplierId' => $supplierId,
        ]);
    }
}

