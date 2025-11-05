<?php

namespace App\models\finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class finance_handover extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    protected $table = 'finance_handovers';

    /** الحقول المترجمة */
    public $translatable = ['notes'];

    /**
     * ✅ اعمل توافق كامل:
     * - الأعمدة الجديدة الموصى بها: source_finance_settings_id, target_finance_settings_id
     * - أعمدة المستخدمين: delivered_by_user_id, received_by_user_id
     * - نُبقي finance_settings_id (قديم) للتوافق الخلفي لو كان موجود عندك في الجدول.
     */
    protected $fillable = [
        // التوافق القديم
        'finance_settings_id',

        // الجديدة (مستحسنة)
        'source_finance_settings_id',
        'target_finance_settings_id',

        // التواريخ
        'handover_date',
        'received_at',

        // المستندات والحالة
        'doc_no',
        'status',
        'notes',

        // المبالغ
        'amount_expected',
        'amount_counted',
        'difference',

        // المستخدمون
        'delivered_by_user_id',
        'received_by_user_id',

        // تتبّع
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'handover_date'   => 'datetime',
        'received_at'     => 'datetime',
        'amount_expected' => 'decimal:2',
        'amount_counted'  => 'decimal:2',
        'difference'      => 'decimal:2',
        'notes'           => 'array',
    ];

    /* ------------------------- علاقات الخزائن ------------------------- */

    /** (قديم) لو ما زلت بتتعامل مع finance_settings_id فقط */
    public function cashbox()
    {
        return $this->belongsTo(finance_settings::class, 'finance_settings_id');
    }

    /** الخزينة المرسلة (من) */
    public function sourceCashbox()
    {
        return $this->belongsTo(finance_settings::class, 'source_finance_settings_id');
    }

    /** الخزينة المستلمة (إلى) */
    public function targetCashbox()
    {
        return $this->belongsTo(finance_settings::class, 'target_finance_settings_id');
    }

    /* ------------------------- علاقات المستخدمين ------------------------- */

    public function deliveredBy()
    {
        // استخدم App\User أو App\Models\User وفق مشروعك
        return $this->belongsTo(\App\User::class, 'delivered_by_user_id');
    }

    public function receivedBy()
    {
        return $this->belongsTo(\App\User::class, 'received_by_user_id');
    }

    /* ------------------------- منطق حفظ تلقائي ------------------------- */

    /**
     * نحافظ على أن المبالغ أرقام دقيقة،
     * ونحسب الفرق تلقائيًا عند الحفظ لو لم يُمرّر من الشاشة.
     */
    protected static function booted()
    {
        static::saving(function (self $model) {
            // تنظيف وضبط الأرقام
            $model->amount_expected = self::toDecimal($model->amount_expected);
            $model->amount_counted  = self::toDecimal($model->amount_counted);

            // احسب الفرق تلقائيًا إن لم يُرسل
            if (is_null($model->difference)) {
                $model->difference = round(
                    (float)($model->amount_counted ?? 0) - (float)($model->amount_expected ?? 0), 2
                );
            }

            // توافق قديم: لو عندك فقط finance_settings_id ولم تُرسل from/to
            if (!$model->source_finance_settings_id && $model->finance_settings_id && !$model->target_finance_settings_id) {
                $model->target_finance_settings_id = $model->finance_settings_id;
            }
        });
    }

    /** Helper لتحويل أي قيمة لعدد عشري بدقة خانتين */
    protected static function toDecimal($val): float
    {
        if ($val === null || $val === '') return 0.00;
        $clean = str_replace([',', ' '], ['', ''], (string)$val);
        return is_numeric($clean) ? round((float)$clean, 2) : 0.00;
    }

    /* ------------------------- Accessors مفيدة ------------------------- */

    /**
     * في حال أردت دائمًا إرجاع الفرق المحسوب (حتى لو المخزن غير مزامن)
     * يمكنك الاعتماد على هذا الـ accessor عند القراءة.
     */
    public function getComputedDifferenceAttribute(): float
    {
        return round((float)($this->amount_counted ?? 0) - (float)($this->amount_expected ?? 0), 2);
    }
}
