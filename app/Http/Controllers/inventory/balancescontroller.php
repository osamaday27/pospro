<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\models\inventory\stock_balance as StockBalance;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockBalancesExport;

class balancescontroller extends Controller
{
    public function index() { return view('inventory.balances.index'); }

    private function applyFilters($q, Request $r)
    {
        $s = $r->filled('search') ? '%'.$r->get('search').'%' : null;

        return $q
            ->when($r->filled('warehouse_id'), fn($x)=>$x->where('warehouse_id', $r->warehouse_id))
            ->when($r->filled('product_id'),   fn($x)=>$x->where('product_id',   $r->product_id))
            ->when($r->filled('unit_id'),      fn($x)=>$x->where('unit_id',      $r->unit_id))
            ->when($r->filled('batch_no'),     fn($x)=>$x->where('batch_no','like','%'.$r->batch_no.'%'))
            ->when($r->get('has_expiry')==='yes', fn($x)=>$x->whereNotNull('expire_date'))
            ->when($r->get('has_expiry')==='no',  fn($x)=>$x->whereNull('expire_date'))
            ->when($s, function($x) use ($s){
                $x->where(function($w) use ($s){
                    $w->whereHas('product', fn($p)=>$p->where('name','like',$s)->orWhere('code','like',$s))
                      ->orWhereHas('warehouse', fn($wh)=>$wh->where('name','like',$s))
                      ->orWhereHas('unit', fn($u)=>$u->where('name','like',$s))
                      ->orWhere('batch_no','like',$s);
                });
            });
    }

    public function export(Request $r)
    {
        return Excel::download(new StockBalancesExport($r->all()), 'stock_balances.xlsx');
    }

    public function print(Request $r)
    {
        $q = StockBalance::with(['warehouse:id,name','product:id,name,code','unit:id,name'])
              ->orderBy('warehouse_id')->orderBy('product_id')->orderBy('unit_id')->orderBy('expire_date');

        $this->applyFilters($q, $r);
        $rows = $q->limit(5000)->get(); // حد الطباعة

        return view('inventory.balances.print', [
            'rows'    => $rows,
            'filters' => $r->all(),
        ]);
    }
}
