<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\inventory\productstorebalance as StockBalance;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockBalancesExport;

class balancescontroller extends Controller
{
    public function index()
    {
        return view('inventory.balances.index');
    }

    /**
     * تطبيق الفلاتر المشتركة على الـ query
     */
    private function applyFilters($q, Request $r)
    {
        $s = $r->filled('search') ? '%' . $r->get('search') . '%' : null;

        return $q
            // ✅ store_id بدل warehouse_id
            ->when($r->filled('warehouse_id'), fn ($x) => $x->where('store_id', $r->warehouse_id))
            ->when($r->filled('product_id'),   fn ($x) => $x->where('product_id',   $r->product_id))
            // ✅ base_unit_id بدل unit_id
            ->when($r->filled('unit_id'),      fn ($x) => $x->where('base_unit_id', $r->unit_id))
            ->when($r->filled('batch_no'),     fn ($x) => $x->where('batch_no', 'like', '%' . $r->batch_no . '%'))
            // ✅ expiry_date بدل expire_date
            ->when($r->get('has_expiry') === 'yes', fn ($x) => $x->whereNotNull('expiry_date'))
            ->when($r->get('has_expiry') === 'no',  fn ($x) => $x->whereNull('expiry_date'))
            ->when($s, function ($x) use ($s) {
                $x->where(function ($w) use ($s) {
                    $w->whereHas('product', function ($p) use ($s) {
                            // ✅ name_ar بدل name
                            $p->where('name_ar', 'like', $s)
                              ->orWhere('code', 'like', $s);
                        })
                        ->orWhereHas('warehouse', fn ($wh) => $wh->where('name', 'like', $s))
                        ->orWhereHas('unit',      fn ($u)  => $u->where('name', 'like', $s))
                        ->orWhere('batch_no', 'like', $s);
                });
            });
    }

    public function export(Request $r)
    {
        return Excel::download(new StockBalancesExport($r->all()), 'stock_balances.xlsx');
    }

    public function print(Request $r)
    {
        // ✅ نحمّل العلاقات بالأعمدة الصحيحة (name_ar مع alias)
        $q = StockBalance::with([
                'warehouse:id,name',
                'unit:id,name',
                'product' => function ($p) {
                    $p->select('id', 'code', 'name_ar as name');
                },
            ])
            // ✅ ترتيب حسب الأعمدة الموجودة فعلياً
            ->orderBy('store_id')
            ->orderBy('product_id')
            ->orderBy('base_unit_id')
            ->orderBy('expiry_date');

        // تطبيق الفلاتر
        $this->applyFilters($q, $r);

        // حد الطباعة 5000 صف
        $rows = $q->limit(5000)->get();

        return view('inventory.balances.print', [
            'rows'    => $rows,
            'filters' => $r->all(),
        ]);
    }
}
