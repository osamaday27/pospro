<?php

namespace App\models\inventory;

use Illuminate\Database\Eloquent\Model;

class stock_balance extends Model
{
    /** اسم الجدول */
    protected $table = 'stock_balances';

    /** الحقول المسموح تعبئتها */
    protected $fillable = [
        'warehouse_id',
        'product_id',
        'unit_id',                  // nullable
        'uom',                      // نصّ الوحدة (مثلاً KG / PCS) — افتراضيًا "UNIT"
        'onhand',                   // إن وُجد عندك عمود onhand (اختياري)
        'quantity',                 // الرصيد بالوحدة الحالية
        'quantity_in_basic_unit',   // الرصيد بوحدة الأساس (unit * factor)
        'batch_no',                 // رقم التشغيلـة/الدفعة (nullable)
        'expire_date',              // تاريخ الصلاحية (nullable)
    ];

    /** التحويلات */
    protected $casts = [
        'onhand'                 => 'float',
        'quantity'               => 'float',
        'quantity_in_basic_unit' => 'float',
        'expire_date'            => 'date',
    ];

    /* ================= علاقات ================ */

    public function warehouse()
    {
        return $this->belongsTo(warehouse::class, 'warehouse_id');
    }

    public function product()
    {
        return $this->belongsTo(\App\models\product\product::class, 'product_id');
    }

    public function unit()
    {
        return $this->belongsTo(\App\models\unit\unit::class, 'unit_id');
    }

    /* ================= سكوبات مفيدة ================ */

    /** فلترة سريعة بمفاتيح الرصيد */
    public function scopeKey($q, int $warehouseId, int $productId, ?string $uom = null, ?string $batchNo = null, ?string $expireDate = null, ?int $unitId = null)
    {
        return $q->where('warehouse_id', $warehouseId)
                 ->where('product_id',   $productId)
                 ->when($unitId,    fn($x) => $x->where('unit_id', $unitId))
                 ->when($uom,       fn($x) => $x->where('uom', $uom))
                 ->when($batchNo,   fn($x) => $x->where('batch_no', $batchNo))
                 ->when($expireDate,fn($x) => $x->whereDate('expire_date', $expireDate));
    }

    public function scopePositive($q)
    {
        return $q->where(function ($x) {
            $x->where('quantity', '>', 0)
              ->orWhere('quantity_in_basic_unit', '>', 0)
              ->orWhere('onhand', '>', 0);
        });
    }

    public function scopeSearch($q, ?string $term)
    {
        if (!$term) return $q;
        $like = "%{$term}%";
        return $q->where(function ($x) use ($like) {
            $x->where('batch_no','like',$like)
              ->orWhereHas('product',   fn($p) => $p->where('name','like',$like)->orWhere('sku','like',$like))
              ->orWhereHas('warehouse', fn($w) => $w->where('name','like',$like))
              ->orWhereHas('unit',      fn($u) => $u->where('name','like',$like));
        });
    }

    /* ================= خصائص مساعدة ================ */

    /** إرجاع أفضل قيمة للعرض (تعتمد على الموجود عندك) */
    public function getDisplayQtyAttribute(): float
    {
        return (float)($this->quantity ?? $this->onhand ?? 0);
    }
    // داخل الموديل StockBalance
public function getQuantityInBasicUnitCalcAttribute(): int
{
    /** @var \App\Services\Inventory\UnitConversion $conv */
    $conv = app(\App\Services\Inventory\UnitConversion::class);
    return $conv->toSmallestForProduct(
        (int)$this->product_id,
        (int)($this->unit_id ?: 0),
        (float)($this->quantity ?? 0)
    );
}

}
