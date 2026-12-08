<?php

namespace App\models\pos;

use App\models\inventory\productstorebalance as ProductStoreBalance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Pos extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    protected $table = 'pos';

    // ✅ أعمدة مطابقة للجدول (حسب الميجريشن/الإنسيرت الفعلي)
    protected $fillable = [
        'pos_no',        // كان عندك sale_no
        'pos_date',      // كان عندك sale_date
        'warehouse_id',
        'customer_id',
        'status',        // enum: draft/approved/posted/cancelled
        'notes',
        'subtotal',
        'discount',
        'tax',
        'grand_total',
        'paid_total',     // مجموع الدفعات المرحّلة
        'due_total',      // المتبقي على العميل
        'payment_status', // unpaid / partial / paid
        'user_id',
    ];

    public $translatable = ['notes'];

    protected $casts = [
        'pos_date' => 'date',
        'subtotal' => 'decimal:4',
        'discount' => 'decimal:4',
        'tax' => 'decimal:4',
        'grand_total' => 'decimal:4',
        'paid_total' => 'decimal:4',
        'due_total' => 'decimal:4',
    ];

    // حالة السداد (منفصلة عن حالة الفاتورة)
    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PARTIAL = 'partial';

    public const PAYMENT_PAID = 'paid';

    public function payments()
    {
        return $this->hasMany(PosPayment::class, 'pos_id');
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isPosted(): bool
    {
        return $this->status === self::STATUS_POSTED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    // ✅ Normalize IDs لمنع كسر FK (0/"" => null)
    public function setCustomerIdAttribute($val)
    {
        $this->attributes['customer_id'] =
            (is_null($val) || $val === '' || (int) $val === 0) ? null : (int) $val;
    }

    public function setWarehouseIdAttribute($val)
    {
        $this->attributes['warehouse_id'] =
            (is_null($val) || $val === '' || (int) $val === 0) ? null : (int) $val;
    }

    // ===== العلاقات =====
    public function lines()
    {
        return $this->hasMany(PosLine::class, 'pos_id');
    }

    public function currency()
    {
        return $this->belongsTo(\App\models\currencies\currencies::class, 'currency_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\models\inventory\warehouse::class, 'warehouse_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\models\customer\customer::class, 'customer_id');
    }

    public function financeSettings()
    {
        return $this->belongsTo(\App\models\finance\finance_settings::class, 'finance_settings_id');
    }

    public function user()
    {
        // لو مشروعك قديم وما زال App\User استخدمه بدلاً من السطر التالي
        return $this->belongsTo(\App\User::class, 'user_id');
        // return $this->belongsTo(\App\User::class, 'user_id');
    }

    // (اختياري) Helper لتقييد القيم المسموحة في status
    public const STATUS_DRAFT = 'draft';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_POSTED = 'posted';

    public const STATUS_CANCELLED = 'cancelled'; // لاحظ LL

    public static function allowedStatuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_APPROVED,
            self::STATUS_POSTED,
            self::STATUS_CANCELLED,
        ];
    }

    public function setStatusAttribute($val)
    {
        $val = strtolower((string) $val);
        // طَبّق شكل enum الموجود في الجدول بالضبط
        if ($val === 'canceled') {
            $val = 'cancelled';
        }
        $this->attributes['status'] = in_array($val, self::allowedStatuses(), true)
            ? $val
            : self::STATUS_DRAFT;
    }

    public function storeBalances()
    {
        return $this->hasMany(
            ProductStoreBalance::class,   // الموديل الهدف
            'store_id',                   // FK في جدول الرصيد
            'warehouse_id'                // المفتاح المحلي في pos
        );
    }

    /**
     * فلتر سريع لإرجاع رصيد منتج/باتش لهذه الفاتورة (أي لنفس المخزن).
     */
    public function balanceFor(int $productId, ?string $batchNo = null)
    {
        return $this->storeBalances()
            ->where('product_id', $productId)
            ->when($batchNo, fn ($q) => $q->where('batch_no', $batchNo));
    }
}
