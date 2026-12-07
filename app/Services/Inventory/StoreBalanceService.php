<?php

namespace App\Services\Inventory;

use App\Exceptions\InsufficientStockException;
use App\models\inventory\productstorebalance as ProductStoreBalance;
use App\models\inventory\storemovement as StoreMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * المصدر الوحيد لتعديل أرصدة المخزون (product_store_balances) وتسجيل الحركات (store_movements).
 *
 * - كل الكميات تُخزَّن بالوحدة الصغرى للصنف.
 * - كل عملية داخل Transaction مع قفل صفوف الرصيد (lockForUpdate) لمنع البيع المتزامن لنفس الكمية.
 * - يمكن ربط الحركة بمستند (reference_type / reference_id) لعكسها لاحقاً بدقة.
 */
class StoreBalanceService
{
    public function __construct(protected UnitConversionService $converter)
    {
    }

    /** إضافة كمية إلى رصيد صنف داخل مخزن */
    public function addStock(array $data): ProductStoreBalance
    {
        return DB::transaction(fn () => $this->applyAddition($data));
    }

    /**
     * سحب كمية من رصيد صنف (FIFO حسب تاريخ الصلاحية ثم الأقدم).
     *
     * @throws InsufficientStockException
     */
    public function withdrawStock(array $data): ProductStoreBalance
    {
        return DB::transaction(fn () => $this->applyWithdrawal($data));
    }

    /**
     * تحويل كمية بين مخزنين: كل دفعة تخرج من المصدر تدخل المستلم بنفس رقم الدفعة والصلاحية والتكلفة.
     *
     * @throws InsufficientStockException
     */
    public function transferStock(array $data, int $toStoreId): void
    {
        DB::transaction(function () use ($data, $toStoreId) {
            $slices = $this->applyWithdrawal($data + ['movement_type' => StoreMovement::TYPE_TRANSFER], true);

            foreach ($slices as $slice) {
                $this->applyAddition([
                    'product_id' => $data['product_id'],
                    'store_id' => $toStoreId,
                    'unit_id' => $slice['unit_id'],          // الوحدة الصغرى ⇒ لا تحويل إضافي
                    'quantity' => $slice['quantity'],
                    'unit_cost' => $slice['unit_cost'],
                    'batch_no' => $slice['batch_no'],
                    'expiry_date' => $slice['expiry_date'],
                    'movement_type' => StoreMovement::TYPE_NORMAL_ADDITION,
                    'notes' => $data['notes'] ?? null,
                    'reference_type' => $data['reference_type'] ?? null,
                    'reference_id' => $data['reference_id'] ?? null,
                    'reference_no' => $data['reference_no'] ?? ($data['ref'] ?? null),
                    'movement_at' => $data['movement_at'] ?? null,
                ]);
            }
        });
    }

    /**
     * عكس كل الحركات المعتمدة المرتبطة بمستند (مثلاً عند تعديل أو إلغاء فاتورة بيع).
     * كل حركة تُعاد إلى نفس الدفعة (batch) التي خرجت منها، وتُعلَّم الأصلية بأنها reversed.
     */
    public function reverseReference(string $referenceType, int $referenceId): void
    {
        DB::transaction(function () use ($referenceType, $referenceId) {
            $movements = StoreMovement::query()
                ->where('reference_type', $referenceType)
                ->where('reference_id', $referenceId)
                ->where('status', StoreMovement::STATUS_APPROVED)
                ->lockForUpdate()
                ->get();

            foreach ($movements as $movement) {
                // الفرق الفعلي بالوحدة الصغرى محفوظ في before/after
                $delta = (float) $movement->balance_after - (float) $movement->balance_before;
                if (abs($delta) < 0.0000001) {
                    $movement->update(['status' => StoreMovement::STATUS_REVERSED]);
                    continue;
                }

                $balance = ProductStoreBalance::query()
                    ->where('store_id', $movement->store_id)
                    ->where('product_id', $movement->product_id)
                    ->where(fn ($q) => $movement->batch_no === null ? $q->whereNull('batch_no') : $q->where('batch_no', $movement->batch_no))
                    ->where(fn ($q) => $movement->expiry_date === null ? $q->whereNull('expiry_date') : $q->whereDate('expiry_date', $movement->expiry_date))
                    ->lockForUpdate()
                    ->first();

                if (! $balance) {
                    $balance = ProductStoreBalance::create([
                        'store_id' => $movement->store_id,
                        'product_id' => $movement->product_id,
                        'base_unit_id' => $this->converter->getSmallestUnitId($movement->product_id) ?? $movement->unit_id,
                        'batch_no' => $movement->batch_no,
                        'expiry_date' => $movement->expiry_date,
                        'quantity' => 0,
                        'average_cost' => $movement->unit_cost ?? 0,
                        'user_id' => Auth::id(),
                    ]);
                }

                $before = (float) $balance->quantity;
                $after = $before - $delta;

                if ($after < -0.0000001) {
                    throw new InsufficientStockException((int) $movement->product_id, abs($delta), $before);
                }

                $balance->forceFill(['quantity' => $after, 'last_movement_at' => now(), 'user_id' => Auth::id()])->save();

                $this->recordMovement([
                    'product_id' => $movement->product_id,
                    'store_id' => $movement->store_id,
                    'supplier_id' => $movement->supplier_id,
                    'unit_id' => $movement->unit_id,
                    'quantity' => abs($delta),
                    'unit_cost' => $movement->unit_cost,
                    'batch_no' => $movement->batch_no,
                    'expiry_date' => $movement->expiry_date,
                    'movement_type' => $delta < 0 ? StoreMovement::TYPE_RETURN : StoreMovement::TYPE_ADJUSTMENT_MINUS,
                    'notes' => 'Reversal of movement #' . $movement->id,
                    'reference_type' => $referenceType . '_reversal',
                    'reference_id' => $referenceId,
                    'reference_no' => $movement->reference_no,
                ], $before, $after);

                $movement->update(['status' => StoreMovement::STATUS_REVERSED]);
            }
        });
    }

    /** إجمالي الرصيد الحالي (بالوحدة الصغرى) لصنف في مخزن، اختيارياً لدفعة محددة */
    public function getCurrentBalance(int $productId, int $storeId, ?string $batchNo = null): float
    {
        return (float) ProductStoreBalance::query()
            ->where('product_id', $productId)
            ->where('store_id', $storeId)
            ->when($batchNo !== null, fn ($q) => $q->where('batch_no', $batchNo))
            ->sum('quantity');
    }

    /* ===================================================================== */

    protected function applyAddition(array $data): ProductStoreBalance
    {
        $productId = (int) $data['product_id'];
        $unitId = $data['unit_id'] ?? null;
        $qtyInput = (float) ($data['quantity'] ?? 0);
        $cost = (float) ($data['unit_cost'] ?? 0);
        $qtySmallest = $this->converter->toSmallestUnit($productId, $qtyInput, $unitId);
        $baseUnitId = $this->converter->getSmallestUnitId($productId) ?? $unitId;

        $balance = ProductStoreBalance::query()
            ->where('store_id', $data['store_id'])
            ->where('product_id', $productId)
            ->where('base_unit_id', $baseUnitId)
            ->where(fn ($q) => empty($data['batch_no']) ? $q->whereNull('batch_no') : $q->where('batch_no', $data['batch_no']))
            ->where(fn ($q) => empty($data['expiry_date']) ? $q->whereNull('expiry_date') : $q->whereDate('expiry_date', $data['expiry_date']))
            ->lockForUpdate()
            ->first();

        if (! $balance) {
            $balance = ProductStoreBalance::create([
                'store_id' => $data['store_id'],
                'product_id' => $productId,
                'base_unit_id' => $baseUnitId,
                'input_unit_id' => $unitId,
                'batch_no' => $data['batch_no'] ?? null,
                'expiry_date' => $data['expiry_date'] ?? null,
                'quantity' => 0,
                'average_cost' => $cost,
                'user_id' => Auth::id(),
            ]);
        }

        $before = (float) $balance->quantity;
        $after = $before + $qtySmallest;

        // متوسط التكلفة المرجّح (لكل وحدة صغرى)
        $unitCostSmallest = $qtySmallest > 0 ? ($cost * $qtyInput) / $qtySmallest : 0;
        $avg = $after > 0
            ? (($before * (float) $balance->average_cost) + ($qtySmallest * $unitCostSmallest)) / $after
            : (float) $balance->average_cost;

        $balance->forceFill([
            'quantity' => $after,
            'quantity_input' => $qtyInput,
            'average_cost' => round($avg, 4),
            'last_movement_at' => now(),
            'user_id' => Auth::id(),
        ])->save();

        $this->recordMovement([
            'quantity' => $qtySmallest,
            'unit_id' => $baseUnitId,
            'unit_cost' => round($unitCostSmallest, 4),
            'total_cost' => $cost * $qtyInput,
            'movement_type' => $data['movement_type'] ?? StoreMovement::TYPE_DIRECT_ADDITION,
        ] + $data, $before, $after);

        return $balance;
    }

    /**
     * @return ProductStoreBalance|array<int,array> أول دفعة، أو تفاصيل الشرائح المسحوبة عند $returnSlices
     */
    protected function applyWithdrawal(array $data, bool $returnSlices = false): ProductStoreBalance|array
    {
        $productId = (int) $data['product_id'];
        $storeId = (int) $data['store_id'];
        $batchNo = $data['batch_no'] ?? null;
        $remaining = $this->converter->toSmallestUnit($productId, (float) ($data['quantity'] ?? 0), $data['unit_id'] ?? null);

        $batches = ProductStoreBalance::query()
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->where('status', 'active')
            ->where('quantity', '>', 0)
            ->when($batchNo, fn ($q) => $q->where('batch_no', $batchNo))
            // الأقرب انتهاءً أولاً، والدفعات بلا تاريخ صلاحية في الآخر
            ->orderByRaw('expiry_date IS NULL, expiry_date ASC')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $available = (float) $batches->sum('quantity');
        if ($available + 0.0000001 < $remaining) {
            throw new InsufficientStockException($productId, $remaining, $available);
        }

        $first = $batches->first();
        $slices = [];

        foreach ($batches as $balance) {
            if ($remaining <= 0.0000001) {
                break;
            }

            $before = (float) $balance->quantity;
            $take = min($remaining, $before);
            $after = $before - $take;

            $balance->forceFill(['quantity' => $after, 'last_movement_at' => now(), 'user_id' => Auth::id()])->save();

            $this->recordMovement([
                'product_id' => $productId,
                'store_id' => $storeId,
                'supplier_id' => $data['supplier_id'] ?? null,
                'unit_id' => $balance->base_unit_id,
                'quantity' => $take,
                'unit_cost' => $balance->average_cost,
                'total_cost' => (float) $balance->average_cost * $take,
                'batch_no' => $balance->batch_no,
                'expiry_date' => $balance->expiry_date,
                'movement_type' => $data['movement_type'] ?? StoreMovement::TYPE_WITHDRAWAL,
                'notes' => $data['notes'] ?? null,
                'reference_type' => $data['reference_type'] ?? null,
                'reference_id' => $data['reference_id'] ?? null,
                'reference_no' => $data['reference_no'] ?? ($data['ref'] ?? null),
                'movement_at' => $data['movement_at'] ?? null,
            ], $before, $after);

            $slices[] = [
                'unit_id' => $balance->base_unit_id,
                'quantity' => $take,
                'unit_cost' => (float) $balance->average_cost,
                'batch_no' => $balance->batch_no,
                'expiry_date' => $balance->expiry_date?->toDateString(),
            ];

            $remaining -= $take;
        }

        return $returnSlices ? $slices : $first;
    }

    protected function recordMovement(array $data, float $before, float $after): StoreMovement
    {
        $request = app()->runningInConsole() ? null : request();

        return StoreMovement::create([
            'product_id' => $data['product_id'],
            'store_id' => $data['store_id'],
            'supplier_id' => $data['supplier_id'] ?? null,
            'unit_id' => $data['unit_id'] ?? null,
            'user_id' => Auth::id(),
            'quantity' => $data['quantity'] ?? 0,
            'unit_cost' => $data['unit_cost'] ?? 0,
            'total_cost' => $data['total_cost'] ?? ((float) ($data['unit_cost'] ?? 0) * (float) ($data['quantity'] ?? 0)),
            'balance_before' => $before,
            'balance_after' => $after,
            'batch_no' => $data['batch_no'] ?? null,
            'expiry_date' => $data['expiry_date'] ?? null,
            'movement_type' => $data['movement_type'],
            'reference_type' => $data['reference_type'] ?? null,
            'reference_id' => $data['reference_id'] ?? null,
            'reference_no' => $data['reference_no'] ?? ($data['ref'] ?? null),
            'notes' => $data['notes'] ?? null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? substr((string) $request->userAgent(), 0, 255) : null,
            'url' => $request ? substr($request->fullUrl(), 0, 255) : null,
            'status' => StoreMovement::STATUS_APPROVED,
            'movement_at' => $data['movement_at'] ?? now(),
        ]);
    }
}
