<?php

namespace App\Http\Controllers\dashbord;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class dashbordController extends Controller
{
    public function index()
    {
        $today      = Carbon::now('Africa/Cairo');
        $monthStart = (clone $today)->startOfMonth();
        $monthEnd   = (clone $today)->endOfMonth();

        // ================== COUNTS ==================
        // عدّل أسماء الجداول لو مختلفة عندك
        $customersTotal  = DB::table('customer')->count();                 // جدول العملاء
        $customersActive = DB::table('customer')->where('status', 'active')->count();

        $suppliersTotal  = DB::table('suppliers')->count();            // جدول الموردين
        $productsTotal   = DB::table('products')->count();                  // جدول المنتجات
        $warehousesTotal = DB::table('warehouses')->count();                // جدول المخازن

        $usersTotal      = DB::table('users')->count();                     // جدول المستخدمين
        $rolesTotal      = DB::table('roles')->count();                     // جدول الأدوار (Spatie)

        $activeOffers    = DB::table('offers')->where('status', 'active')->count();   // جدول العروض
        $activeCoupons   = DB::table('coupons')->where('status', 'active')->count();  // جدول الكوبونات

        // ================== SALES & FINANCE ==================
        // عدّل اسم جدول المبيعات وحقول التاريخ/الإجمالي حسب تصميمك
        $salesToday = DB::table('pos')    // مثلاً: pos_sales أو pos_headers
            ->whereDate('pos_date', $today->toDateString())
            ->sum('grand_total');

        $salesMonth = DB::table('pos')
            ->whereBetween('pos_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->sum('grand_total');

        $salesCountToday = DB::table('pos')
            ->whereDate('pos_date', $today->toDateString())
            ->count();

        // إجمالي مبيعات السنة حتى الآن (تعديل حسب جدولك)
        $salesYtd = DB::table('pos')
            ->whereYear('pos_date', $today->year)
            ->sum('grand_total');

        // هدف افتراضي (تقدر تربطه بجدول أهداف لاحقًا)
        $salesTargetYtd = $salesYtd ?: 1;

        $salesVsTarget = $salesTargetYtd > 0
            ? round((($salesYtd - $salesTargetYtd) / $salesTargetYtd) * 100, 1)
            : 0;

        // إجمالي إيصالات اليوم (مالية) – عدّل اسم الجدول/الحقول
        $receiptsToday = DB::table('finance_receipts')
            ->whereDate('receipt_date', $today->toDateString())
            ->sum('amount');

        // ================== STATS ARRAY ==================
        $stats = [
            'customers_total'   => $customersTotal,
            'customers_active'  => $customersActive,
            'suppliers_total'   => $suppliersTotal,
            'products_total'    => $productsTotal,
            'warehouses_total'  => $warehousesTotal,
            'users_total'       => $usersTotal,
            'roles_total'       => $rolesTotal,
            'active_offers'     => $activeOffers,
            'active_coupons'    => $activeCoupons,
            'sales_today'       => $salesToday,
            'sales_month'       => $salesMonth,
            'sales_ytd'         => $salesYtd,
            'sales_target_ytd'  => $salesTargetYtd,
            'sales_vs_target'   => $salesVsTarget,
            'sales_count_today' => $salesCountToday,
            'receipts_today'    => $receiptsToday,
        ];

        // ================== MODULE CARDS ==================
        // كروت سريعة لكل موديول في النظام (للضغط والدخول مباشرة)
        $modules = [
            [
                'icon'  => 'mdi mdi-account-group-outline',
                'title' => 'العملاء',
                'sub'   => 'إدارة بيانات العملاء وحساباتهم',
                'count' => $customersTotal,
                'route' => route('customers.index'),
            ],
            [
                'icon'  => 'mdi mdi-truck-fast-outline',
                'title' => 'الموردون',
                'sub'   => 'إدارة الموردين وفواتير الشراء',
                'count' => $suppliersTotal,
                'route' => route('suppliers.index'),
            ],
            [
                'icon'  => 'mdi mdi-cube-outline',
                'title' => 'المخزون',
                'sub'   => 'المخازن وأرصدة الباتشات والتحركات',
                'count' => $productsTotal,
                'route' => route('inventory.manage'),
            ],
            [
                'icon'  => 'mdi mdi-cash-register',
                'title' => 'نقطة البيع (POS)',
                'sub'   => 'فواتير البيع السريعة والعروض والكوبونات',
                'count' => $salesCountToday,
                'route' => route('pos.index'),
            ],
            [
                'icon'  => 'mdi mdi-cash-multiple',
                'title' => 'الخزائن والمالية',
                'sub'   => 'إيصالات، حركات خزائن، تسويات',
                'count' => $receiptsToday,
                'route' => route('finance.index'),
            ],
            [
                'icon'  => 'mdi mdi-shield-lock-outline',
                'title' => 'الأمان والصلاحيات',
                'sub'   => 'مستخدمون، أدوار، صلاحيات',
                'count' => $usersTotal,
                'route' => route('security.dashboard'),
            ],
            [
                'icon'  => 'mdi mdi-ticket-percent-outline',
                'title' => 'العروض والكوبونات',
                'sub'   => 'برامج الولاء والتخفيضات الترويجية',
                'count' => $activeOffers + $activeCoupons,
                'route' => route('offers.index'),
            ],
            [
                'icon'  => 'mdi mdi-store-outline',
                'title' => 'الفروع والمواقع',
                'sub'   => 'فروع العمل وربطها بالمخازن والخزائن',
                'count' => $warehousesTotal,
                'route' => route('branches.index'),
            ],
        ];

        return view('dashbord.index', [
            'today'      => $today,
            'monthStart' => $monthStart,
            'monthEnd'   => $monthEnd,
            'stats'      => $stats,
            'modules'    => $modules,
        ] + \App\Queries\DashboardLists::make());
    }
}
