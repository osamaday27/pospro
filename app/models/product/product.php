<?php

namespace App\models\product;

use App\models\inventory\batch;
use App\models\inventory\reorder_level;
use App\models\inventory\serial;
use App\models\inventory\stock_transaction_line;
use App\models\supplier\supplier;
use App\models\unit\unit as UnitModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class product extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'products';
    protected $guarded = [];

    protected $casts = [
        'department_id'   => 'integer',
        'supplier_id'     => 'integer',
        'default_unit_id' => 'integer',
        'purchase_unit_id'=> 'integer',
        'sale_unit_id'    => 'integer',
        'has_expiry'      => 'boolean',
        'user_id'         => 'integer',
    ];

    /* ========= العلاقات الأساسية ========= */

    // القسم (categories) عبر department_id
    public function category(): BelongsTo
    {
        return $this->belongsTo(category::class, 'department_id');
    }

// ...

public function department(): BelongsTo
{
    // alias لعلاقة القسم، نفس الـ FK department_id
    return $this->belongsTo(category::class, 'department_id');
}
    // المورّد
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(supplier::class, 'supplier_id');
    }

    // وحدات الربط الثلاث على المنتج نفسه
    public function defaultUnit(): BelongsTo
    {
        return $this->belongsTo(UnitModel::class, 'default_unit_id');
    }

    public function purchaseUnit(): BelongsTo
    {
        return $this->belongsTo(UnitModel::class, 'purchase_unit_id');
    }

    public function saleUnit(): BelongsTo
    {
        return $this->belongsTo(UnitModel::class, 'sale_unit_id');
    }

    // صفوف جدول product_units (small/medium/large)
    public function productUnits(): HasMany
    {
        return $this->hasMany(ProductUnit::class, 'product_id');
    }

    // حركات المخزون
    public function transactions(): HasMany
    {
        return $this->hasMany(stock_transaction_line::class, 'product_id');
    }

    // الباتشات
    public function batches(): HasMany
    {
        return $this->hasMany(batch::class, 'product_id');
    }

    // السيريالات
    public function serials(): HasMany
    {
        return $this->hasMany(serial::class, 'product_id');
    }

    // حد إعادة الطلب
    public function reorderLevel(): HasOne
    {
        return $this->hasOne(reorder_level::class, 'product_id');
    }

    /* ========= سكوبات مساعدة (اختياري) ========= */
    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }
}
