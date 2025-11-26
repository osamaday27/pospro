<?php

namespace App\models\product;

use App\models\inventory\batch;
use App\models\inventory\reorder_level;
use App\models\inventory\serial;
use App\models\inventory\stock_transaction_line;
use App\models\product\category;
use App\models\product\productunit as ProductUnit;
use App\models\supplier\supplier;
use App\models\unit\unit as Unit;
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
        'department_id'    => 'integer',
        'supplier_id'      => 'integer',
        'default_unit_id'  => 'integer',
        'purchase_unit_id' => 'integer',
        'sale_unit_id'     => 'integer',
        'has_expiry'       => 'boolean',
        'user_id'          => 'integer',
        // لو بتخزن الاسم كـ JSON متعدد اللغات:
        // 'name' => 'array',
    ];

    /* ===== العلاقات ===== */

    /** القسم (Category) عبر department_id */
    public function category(): BelongsTo
    {
        return $this->belongsTo(category::class, 'department_id');
    }

    /** اسم بديل لنفس علاقة القسم */
    public function department(): BelongsTo
    {
        return $this->belongsTo(category::class, 'department_id');
    }

    /** المورِّد */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(supplier::class, 'supplier_id');
    }

    /** الوحدة الأساسية (لازمها عشان with('unit') يشتغل) */
    public function unit(): BelongsTo
    {
        // نعتمدها على عمود default_unit_id
        return $this->belongsTo(Unit::class, 'default_unit_id');
    }

    /** علاقات الوحدات الثلاثة لو محتاجها منفصلة */
    public function defaultUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'default_unit_id');
    }

    public function purchaseUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'purchase_unit_id');
    }

    public function saleUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'sale_unit_id');
    }

    /** صفوف product_units (small/medium/large) */
    public function productUnits(): HasMany
    {
        return $this->hasMany(ProductUnit::class, 'product_id');
    }

    /** حركات المخزون */
    public function transactions(): HasMany
    {
        return $this->hasMany(stock_transaction_line::class, 'product_id');
    }

    /** الباتشات */
    public function batches(): HasMany
    {
        return $this->hasMany(batch::class, 'product_id');
    }

    /** السيريالات */
    public function serials(): HasMany
    {
        return $this->hasMany(serial::class, 'product_id');
    }

    /** حد إعادة الطلب */
    public function reorderLevel(): HasOne
    {
        return $this->hasOne(reorder_level::class, 'product_id');
    }

    /* ===== سكوب اختياري ===== */
    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }
    public function user()
{
    return $this->belongsTo(\App\User::class, 'user_id');
}






}
