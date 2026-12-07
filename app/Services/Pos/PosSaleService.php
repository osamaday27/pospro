<?php

namespace App\Services\Pos;

use App\models\customer\customer as Customer;
use App\models\finance\finance_movement as FinanceMovement;
use App\models\offers\coupons as Coupon;
use App\models\offers\couponusages as CouponUsage;
use App\models\pos\Pos;
use App\models\pos\PosLine;
use App\Services\Inventory\StoreBalanceService;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * منطق فاتورة البيع (POS) في مكان واحد:
 * إنشاء/تعديل الفاتورة + سطورها + خصم المخزون + الحركة المالية + استهلاك الكوبون،
 * كلها داخل Transaction واحدة (إما تنجح كلها أو تُلغى كلها).
 *
 * عند التعديل يُعكس أثر الحفظ السابق على المخزون أولاً، فلا يُخصم الصنف مرتين،
 * وتُحدَّث نفس الحركة المالية بدل إنشاء حركة جديدة.
 */
class PosSaleService
{
    public function __construct(private StoreBalanceService $stock)
    {
    }

    /**
     * @param  array  $header  pos_date, warehouse_id, customer_id, new_customer_name, notes,
     *                         subtotal, discount, tax, grand_total,
     *                         finance_settings_id, currency_id, payment_method,
     *                         coupon_id?, coupon_value?
     * @param  array<int,array>  $lines  type(product|service), product_id, unit_id, qty, unit_price, uom_text, code, notes
     *
     * @throws \App\Exceptions\InsufficientStockException
     * @throws DomainException
     */
    public function save(array $header, array $lines, ?int $posId = null): Pos
    {
        if (empty($lines)) {
            throw new DomainException(__('السلة فارغة'));
        }

        return DB::transaction(function () use ($header, $lines, $posId) {
            $customerId = $header['customer_id'] ?: $this->quickCreateCustomer($header['new_customer_name'] ?? null);

            $attributes = [
                'pos_date' => $header['pos_date'],
                'warehouse_id' => $header['warehouse_id'] ?: null,
                'customer_id' => $customerId,
                'notes' => $header['notes'] ?? null,
                'subtotal' => $header['subtotal'],
                'discount' => $header['discount'],
                'tax' => $header['tax'],
                'grand_total' => $header['grand_total'],
                'status' => Pos::STATUS_POSTED,
            ];

            if ($posId) {
                $pos = Pos::lockForUpdate()->findOrFail($posId);

                if ($pos->status === Pos::STATUS_CANCELLED) {
                    throw new DomainException(__('لا يمكن تعديل فاتورة ملغاة.'));
                }

                $this->stock->reverseReference(Pos::class, (int) $pos->id);
                $pos->update($attributes);
                $pos->lines()->delete();
            } else {
                $pos = Pos::create($attributes + [
                    'pos_no' => 'TMP-' . uniqid(),
                    'user_id' => Auth::id(),
                ]);
                // الرقم مبني على الـ id الفعلي ⇒ لا تكرار مع الحفظ المتزامن
                $pos->update(['pos_no' => sprintf('POS-%s-%05d', now()->format('Ymd'), $pos->id)]);

                $this->consumeCoupon($header, $pos, $customerId);
            }

            foreach ($lines as $line) {
                $this->storeLine($pos, $line);
            }

            $this->syncFinanceMovement($pos, $header);

            return $pos->fresh('lines');
        });
    }

    /** إلغاء فاتورة: إرجاع المخزون + إبطال الحركة المالية + تعليم الفاتورة ملغاة */
    public function cancel(int $posId): Pos
    {
        return DB::transaction(function () use ($posId) {
            $pos = Pos::lockForUpdate()->findOrFail($posId);

            if ($pos->status === Pos::STATUS_CANCELLED) {
                return $pos;
            }

            $this->stock->reverseReference(Pos::class, (int) $pos->id);

            FinanceMovement::query()
                ->where('reference', $this->financeReference($pos))
                ->update(['status' => 'void', 'updated_by' => Auth::id()]);

            $pos->update(['status' => Pos::STATUS_CANCELLED]);

            return $pos;
        });
    }

    /* ===================================================================== */

    private function storeLine(Pos $pos, array $line): void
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

        if ($isProduct) {
            $this->stock->withdrawStock([
                'product_id' => (int) $line['product_id'],
                'store_id' => (int) $pos->warehouse_id,
                'unit_id' => $line['unit_id'] ?: null,
                'quantity' => $qty,
                'movement_type' => 'withdrawal',
                'notes' => 'POS sale',
                'reference_type' => Pos::class,
                'reference_id' => (int) $pos->id,
                'reference_no' => $pos->pos_no,
            ]);
        }
    }

    private function syncFinanceMovement(Pos $pos, array $header): void
    {
        FinanceMovement::updateOrCreate(
            ['reference' => $this->financeReference($pos)],
            [
                'finance_settings_id' => (int) $header['finance_settings_id'],
                'movement_date' => $pos->pos_date,
                'direction' => 'in',
                'amount' => $pos->grand_total,
                'currency_id' => $header['currency_id'] ?: null,
                'method' => match ($header['payment_method'] ?? 'cash') {
                    'cash' => 'cash',
                    'card' => 'bank',
                    default => 'pos',
                },
                'doc_no' => $pos->pos_no,
                'status' => 'posted',
                'notes' => 'POS sale',
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]
        );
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
            'code' => 'TMP-' . uniqid(),
            'name' => $name,
            'type' => 'person',
            'status' => 'active',
            'user_id' => Auth::id(),
        ]);
        $customer->update(['code' => sprintf('CUST-%06d', $customer->id)]);

        return (int) $customer->id;
    }

    private function financeReference(Pos $pos): string
    {
        return 'POS#' . $pos->id;
    }
}
