<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use App\models\customer\customer as Customer;
use App\models\supplier\supplier as SuppliersData;
use App\models\product\product as Product;
use App\models\inventory\warehouse as Warehouse;
use App\models\pos\Pos;
use App\models\offers\coupons as Coupon;
use App\models\offers\offers as Offer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class system_reportscontroller extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd   = $today->copy()->endOfMonth();

        // === KPIs أساسية ===
        $stats = [
            'customers_total'   => Customer::count(),
            'customers_active'  => Customer::where('status', 'active')->count(),

            'suppliers_total'   => SuppliersData::count(),

            'products_total'    => Product::count(),
            'warehouses_total'  => Warehouse::count(),

            'sales_today'       => Pos::whereDate('pos_date', $today)->sum('grand_total'),
            'sales_month'       => Pos::whereBetween('pos_date', [$monthStart, $monthEnd])->sum('grand_total'),
            'sales_count_today' => Pos::whereDate('pos_date', $today)->count(),

            'active_coupons'    => Coupon::where('status', 'active')->count(),
            'active_offers'     => Offer::where('status', 'active')->count(),
        ];

        // === جداول مختصرة ===

        // آخر فواتير مبيعات
        $latestSales = Pos::with(['customer', 'warehouse'])
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        // منتجات قريبة من النفاد (من product_store_balances)
        // عدّل اسم الحقول لو مختلف
        $lowStock = DB::table('product_store_balances AS psb')
            ->join('products AS p', 'p.id', '=', 'psb.product_id')
            ->join('warehouses AS w', 'w.id', '=', 'psb.store_id')
            ->select([
                'psb.id',
                'psb.store_id',
                'psb.product_id',
                'psb.quantity',
                'psb.batch_no',
                'psb.expiry_date',
                'p.code AS product_code',
                'p.name_ar',
                'p.name_en',
                'w.name AS warehouse_name',
            ])
            ->where('psb.status', 'active')
            ->orderBy('psb.quantity')
            ->limit(6)
            ->get();

        // آخر الكوبونات
        $latestCoupons = Coupon::orderByDesc('id')->limit(6)->get();

        // آخر العروض
        $latestOffers = Offer::orderByDesc('id')->limit(6)->get();

        // آخر عملاء
        $latestCustomers = Customer::orderByDesc('id')->limit(6)->get();

        return view('reports.system_reports.index', [
            'stats'           => $stats,
            'latestSales'     => $latestSales,
            'lowStock'        => $lowStock,
            'latestCoupons'   => $latestCoupons,
            'latestOffers'    => $latestOffers,
            'latestCustomers' => $latestCustomers,
            'today'           => $today,
            'monthStart'      => $monthStart,
            'monthEnd'        => $monthEnd,
        ]);
    }
}
