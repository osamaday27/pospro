<?php

namespace App\models\inventory;

use App\models\product\product;
use App\models\unit\unit;
use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class storemovement extends Model
{
    use HasFactory, SoftDeletes;

    /** اسم الجدول المتوافق مع الميجريشن */
    protected $table = 'store_movements';

    /** عندك أسلوب guarded=[] بالمشروع */
    protected $guarded = [];

    /** تحويلات الحقول */
    protected $casts = [
        'quantity' => 'decimal:4',
        'unit_cost' => 'decimal:4',
        'total_cost' => 'decimal:4',
        'balance_before' => 'decimal:4',
        'balance_after' => 'decimal:4',
        'expiry_date' => 'date',
        'movement_at' => 'datetime',
    ];

    /** ثوابت لأنواع الحركة */
    public const TYPE_DIRECT_ADDITION = 'direct_addition';

    public const TYPE_NORMAL_ADDITION = 'normal_addition';

    public const TYPE_WITHDRAWAL = 'withdrawal';

    public const TYPE_TRANSFER = 'transfer';

    public const TYPE_RETURN = 'return';

    public const TYPE_ADJUSTMENT_PLUS = 'adjustment_plus';

    public const TYPE_ADJUSTMENT_MINUS = 'adjustment_minus';

    public const TYPE_WRITEOFF = 'writeoff';

    public const TYPE_INVENTORY = 'inventory';

    /** ثوابت الحالة */
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REVERSED = 'reversed';

    /* ================= العلاقات ================= */
    public function supplier()
    {
        return $this->belongsTo(\App\models\supplier\supplier::class, 'supplier_id');
    }

    public function product()
    {
        return $this->belongsTo(product::class, 'product_id');
    }

    // لو موديل/جدول المخازن مختلف عندك، عدّل النوع فقط
    public function store()
    {
        return $this->belongsTo(warehouse::class, 'store_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* ================= سكوبات مفيدة ================= */

    public function scopeApproved($q)
    {
        return $q->where('status', self::STATUS_APPROVED);
    }

    public function scopeBetween($q, $from, $to)
    {
        return $q->whereBetween('movement_at', [$from, $to]);
    }

    public function scopeForReference($q, ?string $type, ?int $id)
    {
        if (! is_null($type)) {
            $q->where('reference_type', $type);
        }
        if (! is_null($id)) {
            $q->where('reference_id', $id);
        }

        return $q;
    }

    /* ================= ميثودز مساعدة ================= */

    /** هل تُعد الحركة إضافة للرصيد؟ */
    public function isAddition(): bool
    {
        return in_array($this->movement_type, [
            self::TYPE_DIRECT_ADDITION,
            self::TYPE_NORMAL_ADDITION,
            self::TYPE_RETURN,
            self::TYPE_ADJUSTMENT_PLUS,
            self::TYPE_INVENTORY, // حسب منطقك أثناء الجرد
        ], true);
    }

    /** هل تُعد الحركة خصمًا من الرصيد؟ */
    public function isDeduction(): bool
    {
        return in_array($this->movement_type, [
            self::TYPE_WITHDRAWAL,
            self::TYPE_TRANSFER,       // من المخزن المصدِّر
            self::TYPE_ADJUSTMENT_MINUS,
            self::TYPE_WRITEOFF,
        ], true);
    }
}
