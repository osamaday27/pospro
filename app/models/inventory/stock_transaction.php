<?php

namespace App\models\inventory;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations; // عندك الملف ضمن app/models/User.php

class stock_transaction extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    protected $table = 'stock_transactions';

    public $translatable = ['notes', 'type_label'];

    protected $appends = ['type_name'];

    protected $fillable = [
        'trx_no', 'trx_date', 'type', 'warehouse_from_id', 'warehouse_to_id',
        'user_id', 'ref_type', 'ref_id', 'notes', 'status',
    ];

    protected $casts = [
        'trx_date' => 'date',
    ];

    /** الأسماء الأصلية اللي كنتَ كاتبها */
    public function fromWarehouse()
    {
        return $this->belongsTo(warehouse::class, 'warehouse_from_id');
    }

    /** ✅ Aliases مطلوبة من الكومبوننت: */
    public function warehouseFrom()
    {
        return $this->belongsTo(warehouse::class, 'warehouse_from_id');
    }

    public function warehouseTo()
    {
        return $this->belongsTo(warehouse::class, 'warehouse_to_id');
    }

    /** المستخدم الذي أنشأ الحركة */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** السطور */
    public function lines()
    {
        return $this->hasMany(stock_transaction_line::class, 'stock_transaction_id');
    }

    public function getTypeNameAttribute(): string
    {
        return __('pos.stock_trx_type.'.$this->type);
    }

    public function toWarehouse()
    {
        return $this->belongsTo(warehouse::class, 'warehouse_to_id');
    }

    /* ================= سكوبات مفيدة ================ */

    public function scopeType($q, $type)
    {
        return $q->where('type', $type);
    }

    public function scopeStatus($q, $status)
    {
        return $q->where('status', $status);
    }

    /* اختياري: مجاميع سريعة */
    public function getTotalQtyAttribute(): float
    {
        return (float) $this->lines()->sum('qty');
    }
}
