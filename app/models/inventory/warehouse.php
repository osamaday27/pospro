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

    protected $table = 'warehouses';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'code',
        'branch_id',
        'status',
        'warehouse_type',
        'manager_ids',
        'address',
        'category_id',   // للتوافق الخلفي (قسم واحد)
        'category_ids',  // ✅ الجديد (أكثر من قسم أو "__ALL__")
        'product_ids',
    ];

    protected array $translatable = ['name'];

    protected $casts = [
        'name' => 'array',
        'manager_ids' => 'array',
        'category_ids' => 'array',
        'product_ids' => 'array',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\models\general\branch::class, 'branch_id');
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeForBranch($q, ?int $branchId)
    {
        return $branchId ? $q->where('branch_id', $branchId) : $q;
    }

    public function setCodeAttribute($value): void
    {
        $this->attributes['code'] = strtoupper(trim((string) $value));
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\models\product\product::class, // عدّل للمسار الصحيح عندك
            'warehouse_product',
            'warehouse_id',
            'product_id'
        )->withPivot('status')->withTimestamps();
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\models\product\category::class, // عدّل للمسار الصحيح عندك
            'warehouse_category',
            'warehouse_id',
            'category_id'
        )->withPivot('status')->withTimestamps();
    }

    public function managerRows(): HasMany
    {
        return $this->hasMany(\App\Models\inventory\WarehouseManager::class, 'warehouse_id');
    }

    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\User::class,
            'warehouse_managers',
            'warehouse_id',
            'user_id'
        )->withPivot('is_primary', 'can_issue', 'can_receive', 'can_adjust', 'can_report', 'status', 'notes')
            ->withTimestamps();
    }
}
