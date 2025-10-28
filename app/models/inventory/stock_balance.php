<?php

namespace App\models\inventory;

use Illuminate\Database\Eloquent\Model;

class stock_balance extends Model
{
    protected $table = 'stock_balances';

    protected $fillable = [
        'product_id','warehouse_id','unit_id',
        'quantity','batch_no','expire_date','quantity_in_basic_unit',
    ];

    protected $casts = [
        'expire_date' => 'date',
        'quantity' => 'decimal:8',
        'quantity_in_basic_unit' => 'decimal:8',
    ];

    // علاقات
    public function product()   { return $this->belongsTo(\App\models\product\product::class, 'product_id'); }
    public function warehouse() { return $this->belongsTo(\App\models\inventory\warehouse::class, 'warehouse_id'); }
    public function unit()      { return $this->belongsTo(\App\models\unit\unit::class, 'unit_id'); }
}
