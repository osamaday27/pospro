<?php

namespace App\models\pos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosLine extends Model
{
    use HasFactory;

    protected $table = 'pos_lines';

    protected $fillable = [
        'pos_id', 'product_id', 'unit_id', 'warehouse_id', 'code', 'uom_text',
        'qty', 'unit_price', 'line_total', 'expiry_date', 'batch_no', 'notes',
    ];

    protected $casts = [
        'qty' => 'decimal:4',
        'unit_price' => 'decimal:4',
        'line_total' => 'decimal:4',
        'expiry_date' => 'date',
    ];

    public function pos()
    {
        return $this->belongsTo(Pos::class, 'pos_id');
    }

    public function product()
    {
        return $this->belongsTo(\App\models\product\product::class, 'product_id');
    }

    public function unit()
    {
        return $this->belongsTo(\App\models\unit\unit::class, 'unit_id');
    }

    /** سطر خدمة؟ (الخدمات تُحفظ بدون product_id ومعرّفها في notes) */
    public function isService(): bool
    {
        return $this->product_id === null && str_starts_with((string) $this->notes, 'service_id:');
    }
}
