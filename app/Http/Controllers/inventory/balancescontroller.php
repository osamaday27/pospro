<?php

namespace App\Http\Controllers\inventory;

use App\Exports\StockBalancesExport;
use App\Http\Controllers\Controller;
use App\Queries\StockBalanceQuery;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class balancescontroller extends Controller
{
    /** حد أقصى لصفوف صفحة الطباعة */
    private const PRINT_LIMIT = 5000;

    public function index()
    {
        return view('inventory.balances.index');
    }

    public function export(Request $request)
    {
        return Excel::download(new StockBalancesExport($this->filters($request)), 'stock_balances.xlsx');
    }

    public function print(Request $request)
    {
        $filters = $this->filters($request);

        return view('inventory.balances.print', [
            'rows' => StockBalanceQuery::make($filters)->limit(self::PRINT_LIMIT)->get(),
            'filters' => $filters,
        ]);
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'warehouse_id' => ['nullable', 'integer'],
            'product_id' => ['nullable', 'integer'],
            'unit_id' => ['nullable', 'integer'],
            'batch_no' => ['nullable', 'string', 'max:100'],
            'has_expiry' => ['nullable', 'in:yes,no'],
        ]);
    }
}
