<?php

namespace App\models\inventory;

use App\models\product\product;
use App\models\unit\unit;
use App\User; // عدِّل للمسار الصحيح لو مختلف عندك
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class productstorebalance extends Model
{
    use HasFactory, SoftDeletes;

    /** يطابق اسم الجدول في الميجريشن */
    protected $table = 'product_store_balances';

    /** نمط الحماية المفضل بمشروعك */
    protected $guarded = [];

    /** تحويلات الحقول */
    protected $casts = [
        'quantity' => 'decimal:4',
        'quantity_input' => 'decimal:4',
        'reserved_quantity' => 'decimal:4',
        'average_cost' => 'decimal:4',
        'expiry_date' => 'date',
        'last_movement_at' => 'datetime',
    ];

    /* ================= العلاقات ================= */

    public function warehouse()
    {
        // store_id → warehouses.id
        return $this->belongsTo(Warehouse::class, 'store_id');
    }

    /**
     * الوحدة الأساسية للرصيد
     */
    public function unit()
    {
        // base_unit_id → units.id
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    // المنتج
    public function product()
    {
        return $this->belongsTo(product::class, 'product_id');
    }

    // الوحدة الأساسية (التي نخزّن بها الرصيد الفعلي)
    public function baseUnit()
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    // الوحدة التي أدخل بها المستخدم الكمية (قد تكون null)
    public function inputUnit()
    {
        return $this->belongsTo(Unit::class, 'input_unit_id');
    }


  public function store()
    {
        // لو الـ PK في جدول المخازن اسمه id
        return $this->belongsTo(warehouse::class, 'store_id', 'id');
    }
    /**
     * علاقة وحدة الأساس (base_unit_id -> product_units.id)
     */

    // المستخدم الذي عدّل/أنشأ الرصيد (قد يكون null)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* ================= سكوبات مساعدة ================= */

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeForStore($q, int $storeId)
    {
        return $q->where('store_id', $storeId);
    }

    public function scopeForProduct($q, int $productId)
    {
        return $q->where('product_id', $productId);
    }

    public function posesForSameStore()
    {
        return $this->hasMany(\App\models\pos\Pos::class, 'warehouse_id', 'store_id');
    }

    public function scopeForBatch($q, ?string $batchNo)
    {
        return $batchNo === null ? $q->whereNull('batch_no') : $q->where('batch_no', $batchNo);
    }

    public function scopeNotExpired($q)
    {
        return $q->where(function ($qq) {
            $qq->whereNull('expiry_date')->orWhere('expiry_date', '>=', now()->toDateString());
        });
    }

    /* ================= دوال مساعدة اختيارية ================= */

    /** كمية متاحة للبيع = الرصيد الفعلي - المحجوز */
    public function getAvailableQuantityAttribute(): string
    {
        $q = ($this->quantity ?? 0) - ($this->reserved_quantity ?? 0);

        // نحافظ على 4 منازل عشرية بسلسلة متناسقة
        return number_format((float) $q, 4, '.', '');
    }

    /** زيادة الرصيد (بالوحدة الأساسية) مع تحديث آخر حركة */
    public function addQuantity(float $qty, ?float $avgCost = null): void
    {
        $this->quantity = ($this->quantity ?? 0) + $qty;
        if ($avgCost !== null) {
            $this->average_cost = $avgCost;
        }
        $this->last_movement_at = now();
        $this->save();
    }

    /** خصم من الرصيد (بالوحدة الأساسية) مع تحديث آخر حركة */
    public function subtractQuantity(float $qty): void
    {
        $this->quantity = ($this->quantity ?? 0) - $qty;
        $this->last_movement_at = now();
        $this->save();
    }
}
