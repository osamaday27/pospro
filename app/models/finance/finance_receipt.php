<?php

namespace App\models\finance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class finance_receipt extends Model
{
    use SoftDeletes;

    protected $table = 'finance_receipts';

    protected $primaryKey = 'id';

    protected $fillable = [
        'finance_settings_id',
        'source_finance_settings_id',
        'target_finance_settings_id',

        'receipt_date',
        'handover_date',

        'delivered_by_user_id',
        'received_by_user_id',

        'doc_no',
        'reference',
        'method',

        'amount',
        'return_amount',
        'doc_type',          // ✅ جديد

        'status',
        'print_count',       // ✅ جديد
        'last_printed_at',   // ✅ جديد
        'cancel_reason',
        'canceled_by',
        'canceled_at',

        'notes',

        'currency_id',
        'customer_id',

        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'receipt_date' => 'datetime',
        'handover_date' => 'date',
        'canceled_at' => 'datetime',
        'last_printed_at' => 'datetime',
        'amount' => 'decimal:2',
        'return_amount' => 'decimal:2',
        'print_count' => 'integer',
        // أعمدة JSON في قاعدة البيانات: النص العادي يُحفظ كـ JSON صالح ويُقرأ نصاً كما هو
        'notes' => 'json',
        'cancel_reason' => 'json',
    ];

    // ثوابت للحالات
    public const STATUS_DRAFT = 'draft';

    public const STATUS_POSTED = 'posted';

    public const STATUS_RETURNED = 'returned';

    public const STATUS_CANCELED = 'canceled';

    // ثوابت لطريقة الدفع
    public const METHOD_CASH = 'cash';

    public const METHOD_BANK = 'bank';

    public const METHOD_POS = 'pos';

    public const METHOD_TRANSFER = 'transfer';

    // نوع السند
    public const DOC_IN = 'in';   // سند قبض

    public const DOC_OUT = 'out';  // سند صرف

    /* علاقات */

    public function cashbox()
    {
        return $this->belongsTo('App\models\finance\finance_settings', 'finance_settings_id');
    }

    public function currency()
    {
        return $this->belongsTo(\App\models\currencies\currencies::class, 'currency_id');
    }

    public function movement()
    {
        return $this->hasOne('App\models\finance\finance_movement', 'receipt_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\models\customer\customer::class, 'customer_id');
    }

    public function deliveredBy()
    {
        return $this->belongsTo(\App\User::class, 'delivered_by_user_id');
    }

    public function receivedBy()
    {
        return $this->belongsTo(\App\User::class, 'received_by_user_id');
    }
}
