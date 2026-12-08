<?php

namespace App\Queries;

use App\models\customer\customer as Customer;
use App\models\offers\coupons as Coupon;
use App\models\offers\offers as Offer;
use App\models\pos\Pos;
use Illuminate\Support\Facades\DB;

/** القوائم المختصرة المعروضة في لوحة التحكم وشاشة التقارير (مصدر واحد للاثنين) */
class DashboardLists
{
    public static function make(int $limit = 6): array
    {
        return [
            // آخر فواتير بيع غير ملغاة (مع تحميل العميل والمخزن مسبقاً ⇒ بدون N+1)
            'latestSales' => Pos::with(['customer:id,name', 'warehouse:id,name'])
                ->where('status', '!=', Pos::STATUS_CANCELLED)
                ->latest('pos_date')->latest('id')
                ->limit($limit)->get(),

            // أقل الأرصدة الموجبة (أقرب للنفاد)
            'lowStock' => DB::table('product_store_balances AS psb')
                ->join('products AS p', 'p.id', '=', 'psb.product_id')
                ->join('warehouses AS w', 'w.id', '=', 'psb.store_id')
                ->where('psb.status', 'active')
                ->where('psb.quantity', '>', 0)
                ->whereNull('psb.deleted_at')
                ->orderBy('psb.quantity')
                ->limit($limit)
                ->get([
                    'psb.id', 'psb.quantity', 'psb.batch_no', 'psb.expiry_date',
                    'p.code AS product_code', 'p.name_ar', 'p.name_en', 'w.name AS warehouse_name',
                ]),

            'latestCustomers' => Customer::latest('id')->limit($limit)->get(),
            'latestCoupons' => Coupon::latest('id')->limit($limit)->get(),
            'latestOffers' => Offer::latest('id')->limit($limit)->get(),
        ];
    }
}
