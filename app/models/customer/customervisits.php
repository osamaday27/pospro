<?php

namespace App\models\customer;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class customervisits extends Model
{
    use HasFactory;

    protected $table = 'customer_visits';

    protected $fillable = [
        'customer_id',
        'customer_name',   // اسم الطبيب / مقدم الخدمة
        'visit_at',
        'description',
    ];

    protected $casts = [
        'visit_at' => 'datetime',
    ];

    /**
     * 🔁 كل زيارة تابعة لعميل واحد
     */
    public function customer()
    {
        return $this->belongsTo(
            customer::class,
            'customer_id'
        );
    }
}
