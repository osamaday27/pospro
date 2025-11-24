<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class systemdashboardcontroller extends Controller
{
    public function index()
    {
        // التاريخ اليومي والفترة الشهرية
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        // إحصائيات أساسية
        $stats = [
            'sales_today'        => DB::table('pos')->whereDate('pos_date', $today)->sum('grand_total'),
            'sales_month'        => DB::table('pos')->whereBetween('pos_date', [$monthStart, $monthEnd])->sum('grand_total'),
            'sales_count_today'  => DB::table('pos')->whereDate('pos_date', $today)->count(),
            'sales_ytd'          => DB::table('pos')->whereYear('pos_date', $today->year)->sum('grand_total'),
            'sales_target_ytd'   => 50000, // هدف افتراضي أو من جدول targets

            'customers_total'    => DB::table('customers')->count(),
            'customers_active'   => DB::table('customers')->where('status', 'active')->count(),
            'suppliers_total'    => DB::table('suppliers_data')->count(),
            'products_total'     => DB::table('products')->count(),
            'warehouses_total'   => DB::table('warehouse')->count(),

            'active_offers'      => DB::table('offers')->where('status', 'active')->count(),
            'active_coupons'     => DB::table('coupons')->where('status', 'active')->count(),
        ];

        // آخر فواتير المبيعات
        $latestSales = DB::table('pos')
            ->select('id', 'pos_no', 'pos_date', 'grand_total', 'customer_id', 'warehouse_id')
            ->orderByDesc('pos_date')
            ->limit(10)
            ->get()
            ->map(function ($sale) {
                $sale->customer = DB::table('customers')->find($sale->customer_id);
                $sale->warehouse = DB::table('warehouse')->find($sale->warehouse_id);
                return $sale;
            });

        // المنتجات قليلة المخزون
        $lowStock = DB::table('product_stock')
            ->join('products', 'products.id', '=', 'product_stock.product_id')
            ->select('products.name', 'product_stock.warehouse_name', 'product_stock.quantity', 'product_stock.expiry_date', 'product_stock.batch_no')
            ->where('product_stock.quantity', '<', 10)
            ->orderBy('product_stock.quantity', 'asc')
            ->limit(10)
            ->get();

        // آخر العملاء
        $latestCustomers = DB::table('customers')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        // آخر الكوبونات
        $latestCoupons = DB::table('coupons')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        // آخر العروض
        $latestOffers = DB::table('offers')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('reports.system_dashboard', compact(
            'stats',
            'today',
            'monthStart',
            'monthEnd',
            'latestSales',
            'lowStock',
            'latestCustomers',
            'latestCoupons',
            'latestOffers'
        ));
    }
}
