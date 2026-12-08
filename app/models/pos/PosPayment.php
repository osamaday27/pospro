<?php

namespace App\models\pos;

use Illuminate\Database\Eloquent\Model;

/** دفعة على فاتورة بيع (لكل دفعة حركة خزينة خاصة بها) */
class PosPayment extends Model
{
    public const STATUS_POSTED = 'posted';

    public const STATUS_VOID = 'void';

    public const METHODS = ['cash', 'card', 'instapay', 'wallet'];

    protected $table = 'pos_payments';

    protected $fillable = [
        'pos_id', 'amount', 'method', 'finance_settings_id', 'currency_id',
        'finance_movement_id', 'paid_at', 'status', 'notes', 'user_id',
    ];

    protected $casts = [
        'amount' => 'decimal:4',
        'paid_at' => 'datetime',
    ];

    public function pos()
    {
        return $this->belongsTo(Pos::class, 'pos_id');
    }

    public function cashbox()
    {
        return $this->belongsTo(\App\models\finance\finance_settings::class, 'finance_settings_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\User::class, 'user_id');
    }

    public function scopePosted($query)
    {
        return $query->where('status', self::STATUS_POSTED);
    }
}
