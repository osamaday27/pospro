<?php

namespace App\Queries;

use App\models\inventory\productstorebalance as StockBalance;
use Illuminate\Database\Eloquent\Builder;

/**
 * استعلام أرصدة المخزون مع الفلاتر المشتركة بين شاشة الطباعة وتصدير Excel.
 * الأرصدة مخزّنة بالوحدة الصغرى (base_unit_id).
 */
class StockBalanceQuery
{
    public static function make(array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $like = $search !== '' ? '%' . addcslashes($search, '%_\\') . '%' : null;

        return StockBalance::query()
            ->with([
                'warehouse:id,name',
                'unit:id,name',
                'product:id,code,name_ar,name_en',
            ])
            ->when($filters['warehouse_id'] ?? null, fn ($q, $v) => $q->where('store_id', $v))
            ->when($filters['product_id'] ?? null, fn ($q, $v) => $q->where('product_id', $v))
            ->when($filters['unit_id'] ?? null, fn ($q, $v) => $q->where('base_unit_id', $v))
            ->when($filters['batch_no'] ?? null, fn ($q, $v) => $q->where('batch_no', 'like', '%' . addcslashes($v, '%_\\') . '%'))
            ->when(($filters['has_expiry'] ?? '') === 'yes', fn ($q) => $q->whereNotNull('expiry_date'))
            ->when(($filters['has_expiry'] ?? '') === 'no', fn ($q) => $q->whereNull('expiry_date'))
            ->when($like, fn ($q) => $q->where(fn ($w) => $w
                ->whereHas('product', fn ($p) => $p->where('name_ar', 'like', $like)
                    ->orWhere('name_en', 'like', $like)
                    ->orWhere('code', 'like', $like))
                ->orWhereHas('warehouse', fn ($wh) => $wh->where('name', 'like', $like))
                ->orWhere('batch_no', 'like', $like)))
            ->orderBy('store_id')
            ->orderBy('product_id')
            ->orderBy('expiry_date');
    }
}
