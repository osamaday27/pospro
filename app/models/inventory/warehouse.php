<?php

namespace App\models\inventory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class warehouse extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    /** 🔹 اسم الجدول */
    protected $table = 'warehouses';

    /** 🔹 المفتاح الأساسي */
    protected $primaryKey = 'id';

    /** 🔹 نوع المفتاح */
    protected $keyType = 'int';

    /** 🔹 تمكين auto increment */
    public $incrementing = true;

    /** 🔹 الحقول القابلة للتعبئة */
    protected $fillable = [
        'name',
        'code',
        'branch_id',
        'status',
        'warehouse_type',
        'address',
        'country_id',
        'governorate_id',
        'city_id',
        'area_id',
    ];

    /** 🔹 الحقول القابلة للترجمة */
    public array $translatable = ['name'];

    /** 🔹 التحويل التلقائي للأنواع */
    protected $casts = [
        'name' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /* -----------------------------------------------------------------
     | العلاقات الأساسية
     -----------------------------------------------------------------*/

    // 🏢 الفرع التابع له المخزن
    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\models\general\branch::class, 'branch_id');
    }

    // 🌍 الدولة
    public function country(): BelongsTo
    {
        return $this->belongsTo(\App\models\customer\country::class, 'country_id');
    }

    // 🏙️ المحافظة
    public function governorate(): BelongsTo
    {
        return $this->belongsTo(\App\models\customer\governorate::class, 'governorate_id');
    }

    // 🏘️ المدينة
    public function city(): BelongsTo
    {
        return $this->belongsTo(\App\models\customer\city::class, 'city_id');
    }

    // 📍 المنطقة
    public function area(): BelongsTo
    {
        return $this->belongsTo(\App\models\customer\area::class, 'area_id');
    }

    /* -----------------------------------------------------------------
     | علاقات الربط (Pivot Tables)
     -----------------------------------------------------------------*/

    // 📦 المنتجات المرتبطة بالمخزن
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\models\product\product::class,
            'warehouse_product',
            'warehouse_id',
            'product_id'
        )->withPivot('status')->withTimestamps();
    }

    // 🧩 الفئات المرتبطة بالمخزن
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\models\product\category::class,
            'warehouse_category',
            'warehouse_id',
            'category_id'
        )->withPivot('status')->withTimestamps();
    }

    // 👥 المديرين (الصفوف من الجدول الفرعي)
    public function managerRows(): HasMany
    {
        return $this->hasMany(\App\models\inventory\warehouse_manager::class, 'warehouse_id');
    }

    // 👥 المديرين (علاقة BelongsToMany للمستخدمين)
    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\User::class,
            'warehouse_managers',
            'warehouse_id',
            'user_id'
        )->withPivot(
            'is_primary',
            'can_issue',
            'can_receive',
            'can_adjust',
            'can_report',
            'status',
            'notes'
        )->withTimestamps();
    }

    /* -----------------------------------------------------------------
     | سكوبات (Scopes)
     -----------------------------------------------------------------*/

    /** 🔹 المخازن النشطة فقط */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /** 🔹 المخازن الخاصة بفرع معين */
    public function scopeForBranch($query, ?int $branchId)
    {
        return $branchId ? $query->where('branch_id', $branchId) : $query;
    }

    /** 🔹 المخازن الرئيسية فقط */
    public function scopeMain($query)
    {
        return $query->where('warehouse_type', 'main');
    }

    /** 🔹 المخازن الفرعية فقط */
    public function scopeSub($query)
    {
        return $query->where('warehouse_type', 'sub');
    }

    /* -----------------------------------------------------------------
     | Accessors & Mutators
     -----------------------------------------------------------------*/

    /** 🔹 حفظ الكود بأحرف كبيرة */
    public function setCodeAttribute($value): void
    {
        $this->attributes['code'] = strtoupper(trim((string) $value));
    }

    /** 🔹 اسم المخزن حسب اللغة الحالية */
    public function getTranslatedNameAttribute(): string
    {
        return $this->getTranslation('name', app()->getLocale() ?? 'ar');
    }

    /** 🔹 نص نوع المخزن */
    public function getTypeLabelAttribute(): string
    {
        return $this->warehouse_type === 'main'
            ? __('pos.main_warehouse') ?? 'رئيسي'
            : trans_or('pos.sub_warehouse', 'فرعي');
    }

    /** 🔹 نص حالة المخزن */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'active'
            ? __('pos.active') ?? 'نشط'
            : trans_or('pos.inactive', 'غير نشط');
    }
}
