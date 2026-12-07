<?php

namespace App\models\unit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class unit extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $table = 'unit';

    protected $fillable = [
        'name',
        'description',
        'status', // enum: active | inactive
    ];

    /** حقول متعددة اللغات (تخزين JSON) */
    public $translatable = ['name', 'description'];

    protected $casts = [
        'name'        => 'array',
        'description' => 'array',
        'status'      => 'string',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'deleted_at'  => 'datetime',
    ];

    public const STATUS_ACTIVE   = 'active';
    public const STATUS_INACTIVE = 'inactive';

    /** علاقات */
    public function productUnits()
    {
        return $this->hasMany(\App\models\product\productunit::class, 'unit_id');
    }

    /** سكوبات */
    public function scopeActive($q)
    {
        return $q->where('status', self::STATUS_ACTIVE);
    }

    /** مساعدات */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
   
}
