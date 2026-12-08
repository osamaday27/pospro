<?php

namespace App\Services\Pos;

use App\models\customer\customer as Customer;
use App\models\finance\finance_movement as FinanceMovement;
use App\models\offers\coupons as Coupon;
use App\models\offers\couponusages as CouponUsage;
use App\models\pos\Pos;
use App\models\pos\PosLine;
use App\models\pos\PosPayment;
use App\Services\Inventory\StoreBalanceService;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * دورة فاتورة البيع كاملة في مكان واحد:
 *
 *   مسودة (draft) ──تأكيد──▶ مؤكدة (posted) ──إلغاء──▶ ملغاة (cancelled)
 *        └──────────────────────إلغاء────────────────────────┘
 *
 * - المسودة: تُحفظ السلة فقط؛ لا مخزون ولا مال.
 * - التأكيد: يُخصم المخزون (FIFO) ويُستهلك الكوبون؛ ويمكن تسجيل دفعة في نفس اللحظة.
 * - الدفعات: كل دفعة سجل مستقل + حركة خزينة خاصة؛ الفاتورة تحمل المدفوع والمتبقي وحالة السداد
 *   (غير مدفوعة / مدفوعة جزئياً / مدفوعة). يمكن إضافة دفعات لاحقاً أو إبطال دفعة.
 * - البيع الآجل (متبقٍ > 0) يتطلب عميلاً حتى تُعرف الجهة المدينة.
 * - الإلغاء: يعيد المخزون ويبطل كل الدفعات وحركاتها.
 *
 * كل عملية داخل Transaction واحدة مع قفل صف الفاتورة.
 */
class PosSaleService
{
    public const MODE_DRAFT = 'draft';

    public const MODE_POST = 'post';

    private const EPSILON = 0.004;

    public function __construct(private StoreBalanceService $stock) {}

    /**
     * إنشاء أو تعديل فاتورة.
     *
     * @param  array  $header  pos_date, warehouse_id, customer_id, new_customer_name, notes,
     *                         subtotal, discount, tax, grand_total,
     *                         finance_settings_id, currency_id, payment_method, coupon_id?, coupon_value?
     * @param  array<int,array>  $lines  type(product|service), product_id, unit_id, qty, unit_price, uom_text, code, notes
     * @param  float  $payNow  المبلغ الذي دفعه العميل الآن (يُسجَّل منه حتى قيمة المتبقي فقط)
     *
     * @throws \App\Exceptions\InsufficientStockException
     * @throws DomainException
     */
    public function save(array $header, array $lines, ?int $posId = null, string $mode = self::MODE_POST, float $payNow = 0): Pos
    {
        if (empty($lines)) {
            throw new DomainException(__('السلة فارغة'));
        }

        return DB::transaction(function () use ($header, $lines, $posId, $mode, $payNow) {
            $customerId = $header['customer_id'] ?: $this->quickCreateCustomer($header['new_customer_name'] ?? null);
            $grand = round((float) $header['grand_total'], 4);

            $pos = $posId ? Pos::lockForUpdate()->findOrFail($posId) : null;
            $wasPosted = $pos?->isPosted() ?? false;

            if ($pos?->isCancelled()) {
                throw new DomainException(__('لا يمكن تعديل فاتورة ملغاة.'));
            }
            if ($wasPosted && $mode === self::MODE_DRAFT) {
                throw new DomainException(__('الفاتورة مؤكدة بالفعل ولا يمكن إرجاعها لمسودة. يمكنك تعديلها أو إلغاؤها.'));
            }

            $alreadyPaid = (float) ($pos?->paid_total ?? 0);
            if ($grand + self::EPSILON < $alreadyPaid) {
                throw new DomainException(__('الإجمالي الجديد أقل من المبلغ المدفوع بالفعل (:paid). أبطل دفعة أولاً.', ['paid' => number_format($alreadyPaid, 2)]));
            }

            $attributes = [
                'pos_date' => $header['pos_date'],
                'warehouse_id' => $header['warehouse_id'] ?: null,
                'customer_id' => $customerId,
                'notes' => $header['notes'] ?? null,
                'subtotal' => $header['subtotal'],
                'discount' => $header['discount'],
                'tax' => $header['tax'],
                'grand_total' => $grand,
                'status' => $mode === self::MODE_POST ? Pos::STATUS_POSTED : Pos::STATUS_DRAFT,
            ];

            if ($pos) {
                // أعد ما خصمته الحفظة السابقة قبل تطبيق السطور الجديدة (المسودة لم تخصم شيئاً)
                $this->stock->reverseReference(Pos::class, (int) $pos->id);
                $pos->update($attributes);
                $pos->lines()->delete();
            } else {
                $pos = Pos::create($attributes + ['pos_no' => 'TMP-'.uniqid(), 'user_id' => Auth::id()]);
                $pos->update(['pos_no' => sprintf('POS-%s-%05d', now()->format('Ymd'), $pos->id)]);
            }

            $withStock = $mode === self::MODE_POST;
            foreach ($lines as $line) {
                $this->storeLine($pos, $line, $withStock);
            }

            if ($mode === self::MODE_POST) {
                if (! $wasPosted) {
                    $this->consumeCoupon($header, $pos, $customerId);
                }

                $this->guardCreditSale($pos, $alreadyPaid + max(0, $payNow));

                $toRecord = min(max(0, $payNow), $grand - $alreadyPaid);
                if ($toRecord > self::EPSILON) {
                    $this->recordPayment($pos, $toRecord, $header['payment_method'] ?? 'cash',
                        (int) $header['finance_settings_id'], $header['currency_id'] ?? null);
                }
            }

            $this->refreshTotals($pos);

            return $pos->fresh(['lines', 'payments']);
        });
    }

    /** تأكيد مسودة موجودة (من شاشة العرض) مع دفعة اختيارية */
    public function post(int $posId, float $payNow = 0, string $method = 'cash', ?int $cashboxId = null, ?int $currencyId = null): Pos
    {
        return DB::transaction(function () use ($posId, $payNow, $method, $cashboxId, $currencyId) {
            $pos = Pos::lockForUpdate()->with('lines')->findOrFail($posId);

            if (! $pos->isDraft()) {
                throw new DomainException(__('يمكن تأكيد المسودات فقط.'));
            }

            foreach ($pos->lines as $line) {
                if ($line->product_id) {
                    if (! $pos->warehouse_id) {
                        throw new DomainException(__('اختر المخزن قبل تأكيد فاتورة بها أصناف.'));
                    }
                    $this->withdrawLine($pos, (int) $line->product_id, $line->unit_id, (float) $line->qty);
                }
            }

            $pos->update(['status' => Pos::STATUS_POSTED]);
            $this->guardCreditSale($pos, max(0, $payNow));

            $toRecord = min(max(0, $payNow), (float) $pos->grand_total);
            if ($toRecord > self::EPSILON) {
                $this->recordPayment($pos, $toRecord, $method, $this->requireCashbox($cashboxId), $currencyId);
            }

            $this->refreshTotals($pos);

            return $pos->fresh(['lines', 'payments']);
        });
    }

    /** تسجيل دفعة جديدة (سداد جزئي أو كامل للمتبقي) */
    public function addPayment(int $posId, float $amount, string $method, ?int $cashboxId, ?int $currencyId = null, ?string $notes = null): PosPayment
    {
        return DB::transaction(function () use ($posId, $amount, $method, $cashboxId, $currencyId, $notes) {
            $pos = Pos::lockForUpdate()->findOrFail($posId);

            if (! $pos->isPosted()) {
                throw new DomainException(__('تُسجَّل الدفعات على الفواتير المؤكدة فقط.'));
            }
            if ($amount <= self::EPSILON) {
                throw new DomainException(__('أدخل مبلغاً أكبر من صفر.'));
            }

            $due = (float) $pos->grand_total - (float) $pos->paid_total;
            if ($amount > $due + self::EPSILON) {
                throw new DomainException(__('المبلغ أكبر من المتبقي على الفاتورة (:due).', ['due' => number_format(max(0, $due), 2)]));
            }

            $payment = $this->recordPayment($pos, $amount, $method, $this->requireCashbox($cashboxId), $currencyId, $notes);
            $this->refreshTotals($pos);

            return $payment;
        });
    }

    /** إبطال دفعة: تُبطل حركة الخزينة ويعود المبلغ للمتبقي */
    public function voidPayment(int $paymentId): Pos
    {
        return DB::transaction(function () use ($paymentId) {
            $payment = PosPayment::lockForUpdate()->findOrFail($paymentId);
            $pos = Pos::lockForUpdate()->findOrFail($payment->pos_id);

            if ($payment->status === PosPayment::STATUS_VOID) {
                return $pos;
            }

            $this->voidPaymentRow($payment);
            $this->refreshTotals($pos);

            return $pos->fresh('payments');
        });
    }

    /** إلغاء فاتورة: إرجاع المخزون + إبطال كل الدفعات وحركاتها */
    public function cancel(int $posId): Pos
    {
        return DB::transaction(function () use ($posId) {
            $pos = Pos::lockForUpdate()->findOrFail($posId);

            if ($pos->isCancelled()) {
                return $pos;
            }

            $this->stock->reverseReference(Pos::class, (int) $pos->id);

            PosPayment::where('pos_id', $pos->id)->posted()->lockForUpdate()->get()
                ->each(fn (PosPayment $p) => $this->voidPaymentRow($p));

            $pos->update(['status' => Pos::STATUS_CANCELLED]);
            $this->refreshTotals($pos);

            return $pos;
        });
    }

    /* ===================================================================== */

    private function storeLine(Pos $pos, array $line, bool $withStock): void
    {
        $qty = (float) $line['qty'];
        $price = (float) $line['unit_price'];
        $isProduct = ($line['type'] ?? 'product') === 'product' && ! empty($line['product_id']);

        PosLine::create([
            'pos_id' => $pos->id,
            'product_id' => $isProduct ? (int) $line['product_id'] : null,
            'unit_id' => $isProduct ? ($line['unit_id'] ?: null) : null,
            'warehouse_id' => $isProduct ? $pos->warehouse_id : null,
            'code' => $line['code'] ?? null,
            'uom_text' => $line['uom_text'] ?? null,
            'qty' => $qty,
            'unit_price' => $price,
            'line_total' => round($qty * $price, 4),
            'notes' => $line['notes'] ?? null,
        ]);

        if ($isProduct && $withStock) {
            $this->withdrawLine($pos, (int) $line['product_id'], $line['unit_id'] ?: null, $qty);
        }
    }

    private function withdrawLine(Pos $pos, int $productId, $unitId, float $qty): void
    {
        $this->stock->withdrawStock([
            'product_id' => $productId,
            'store_id' => (int) $pos->warehouse_id,
            'unit_id' => $unitId ?: null,
            'quantity' => $qty,
            'movement_type' => 'withdrawal',
            'notes' => 'POS sale',
            'reference_type' => Pos::class,
            'reference_id' => (int) $pos->id,
            'reference_no' => $pos->pos_no,
        ]);
    }

    private function recordPayment(Pos $pos, float $amount, string $method, int $cashboxId, ?int $currencyId, ?string $notes = null): PosPayment
    {
        $method = in_array($method, PosPayment::METHODS, true) ? $method : 'cash';

        $payment = PosPayment::create([
            'pos_id' => $pos->id,
            'amount' => round($amount, 4),
            'method' => $method,
            'finance_settings_id' => $cashboxId,
            'currency_id' => $currencyId ?: null,
            'paid_at' => now(),
            'status' => PosPayment::STATUS_POSTED,
            'notes' => $notes,
            'user_id' => Auth::id(),
        ]);

        $movement = FinanceMovement::create([
            'finance_settings_id' => $cashboxId,
            'movement_date' => now()->toDateString(),
            'direction' => 'in',
            'amount' => round($amount, 2),
            'currency_id' => $currencyId ?: null,
            'method' => match ($method) {
                'cash' => 'cash', 'card' => 'bank', default => 'pos'
            },
            'doc_no' => $pos->pos_no,
            'reference' => 'POS#'.$pos->id.'/PAY#'.$payment->id,
            'status' => 'posted',
            'notes' => 'POS payment',
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        $payment->update(['finance_movement_id' => $movement->id]);

        return $payment;
    }

    private function voidPaymentRow(PosPayment $payment): void
    {
        if ($payment->finance_movement_id) {
            FinanceMovement::whereKey($payment->finance_movement_id)->update(['status' => 'void', 'updated_by' => Auth::id()]);
        }
        $payment->update(['status' => PosPayment::STATUS_VOID]);
    }

    /** يعيد حساب المدفوع / المتبقي / حالة السداد من الدفعات المرحّلة */
    public function refreshTotals(Pos $pos): void
    {
        $paid = (float) PosPayment::where('pos_id', $pos->id)->posted()->sum('amount');
        $grand = (float) $pos->grand_total;
        $due = $pos->isCancelled() ? 0 : max(0, round($grand - $paid, 4));

        $pos->update([
            'paid_total' => $paid,
            'due_total' => $due,
            'payment_status' => $paid <= self::EPSILON
                ? Pos::PAYMENT_UNPAID
                : ($due <= self::EPSILON ? Pos::PAYMENT_PAID : Pos::PAYMENT_PARTIAL),
        ]);
    }

    /** البيع الآجل يحتاج عميلاً معروفاً */
    private function guardCreditSale(Pos $pos, float $totalPaid): void
    {
        if (! $pos->customer_id && $totalPaid + self::EPSILON < (float) $pos->grand_total) {
            throw new DomainException(__('الفاتورة لم تُسدَّد بالكامل: اختر العميل (أو أضف عميلاً جديداً) لتسجيل المتبقي عليه.'));
        }
    }

    private function requireCashbox(?int $cashboxId): int
    {
        if (! $cashboxId) {
            throw new DomainException(__('اختر الخزينة التي سيُسجَّل بها المبلغ.'));
        }

        return $cashboxId;
    }

    /** يتحقق من حد الاستخدام تحت قفل ثم يسجّل الاستخدام (يمنع تجاوز الحد بالبيع المتزامن) */
    private function consumeCoupon(array $header, Pos $pos, ?int $customerId): void
    {
        if (empty($header['coupon_id']) || (float) ($header['coupon_value'] ?? 0) <= 0) {
            return;
        }

        $coupon = Coupon::lockForUpdate()->find($header['coupon_id']);
        if (! $coupon) {
            throw new DomainException(__('الكوبون غير صالح'));
        }

        if ($coupon->max_total_uses && $coupon->used_count >= $coupon->max_total_uses) {
            throw new DomainException(__('تم الوصول للحد الأقصى لاستخدام هذا الكوبون'));
        }

        if ($customerId && $coupon->max_uses_per_customer) {
            $usedByCustomer = CouponUsage::where('coupon_id', $coupon->id)->where('customer_id', $customerId)->count();
            if ($usedByCustomer >= $coupon->max_uses_per_customer) {
                throw new DomainException(__('تم الوصول للحد الأقصى لاستخدام هذا الكوبون لهذا العميل'));
            }
        }

        $coupon->increment('used_count');

        CouponUsage::create([
            'coupon_id' => $coupon->id,
            'customer_id' => $customerId,
            'order_id' => $pos->id,
            'amount_discounted' => $header['coupon_value'],
            'used_at' => now(),
        ]);
    }

    private function quickCreateCustomer(?string $name): ?int
    {
        $name = trim((string) $name);
        if ($name === '') {
            return null;
        }

        $customer = Customer::create([
            'code' => 'TMP-'.uniqid(),
            'name' => $name,
            'type' => 'person',
            'status' => 'active',
            'user_id' => Auth::id(),
        ]);
        $customer->update(['code' => sprintf('CUST-%06d', $customer->id)]);

        return (int) $customer->id;
    }
}
