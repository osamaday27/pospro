<?php

namespace App\models\supplier;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\models\supplier\supplier;
use App\models\purchases\purchases; // عدّل لو اسم موديل المشتريات مختلف

class supplierpaymentplan extends Model
{
    use HasFactory;

    protected $table = 'supplier_payment_plans';

    protected $fillable = [
        'supplier_id',
        'purchase_id',
        'installment_no',
        'due_date',
        'amount',
        'status',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_at'  => 'date',
    ];

    public function supplier()
    {
        return $this->belongsTo(supplier::class, 'supplier_id');
    }

    public function purchase()
    {
        return $this->belongsTo(purchases::class, 'purchase_id');
    }
}
