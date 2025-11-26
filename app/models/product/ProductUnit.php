<?php

namespace App\models\product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class productunit extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'product_units';

    protected $fillable = [
        'product_id',
        'unit_id',
        'level',             // enum: small | medium | large
        'cost_price',        // decimal(15,4)
        'sale_price',        // decimal(15,4)
        'conversion_factor', // decimal(15,4)
        'is_default',        // tinyint(1)
    ];

    protected $casts = [
        'product_id'        => 'integer',
        'unit_id'           => 'integer',
        'level'             => 'string',
        'cost_price'        => 'decimal:4',
        'sale_price'        => 'decimal:4',
        'conversion_factor' => 'decimal:4',
        'is_default'        => 'boolean',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'deleted_at'        => 'datetime',
    ];

    public const LEVEL_SMALL  = 'small';
    public const LEVEL_MEDIUM = 'medium';
    public const LEVEL_LARGE  = 'large';

    /** علاقات */
    public function unit()
    {
        return $this->belongsTo(\App\models\unit\unit::class, 'unit_id');
    }
  
    public function product()
    {
        // عدّل المسار إذا كان موديل المنتج بمسار آخر لديك
        return $this->belongsTo(\App\models\product\product::class, 'product_id');
    }

    /** سكوبات */
    public function scopeDefault($q)
    {
        return $q->where('is_default', true);
    }

    public function scopeLevel($q, string $level)
    {
        return $q->where('level', $level);
    }
}
