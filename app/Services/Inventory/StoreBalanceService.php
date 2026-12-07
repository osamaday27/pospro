<?php

namespace App\Services\Inventory;

use App\models\inventory\productstorebalance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StoreBalanceService
{
    protected UnitConversionService $converter;

    public function __construct(UnitConversionService $converter)
    {
        $this->converter = $converter;
    }

    /**
     * 🔹 إضافة كمية إلى رصيد المنتج داخل المخزن
     */
    public function addStock(array $data): ProductStoreBalance
    {
        return $this->updateBalance($data, 'addition');
    }

    /**
     * 🔹 سحب كمية من رصيد المنتج داخل المخزن
     */
    public function withdrawStock(array $data): ProductStoreBalance
    {
        return $this->updateBalance($data, 'withdrawal');
    }

    /**
     * 🔹 تنفيذ التحديث على الرصيد وتسجيل الحركة
     */
    protected function updateBalance(array $data, string $type): \App\models\inventory\productstorebalance
    {
        return DB::transaction(function () use ($data, $type) {

            $productId = $data['product_id'];
            $supplierId = $data['supplier_id'] ?? null;
            $storeId = $data['store_id'];
            $unitId = $data['unit_id'] ?? null;
            $qtyInput = (float) ($data['quantity'] ?? 0);
            $batchNo = $data['batch_no'] ?? null;
            $expiry = $data['expiry_date'] ?? null;
            $cost = $data['unit_cost'] ?? 0;
            $movementType = $data['movement_type'] ?? ($type === 'addition' ? 'direct_addition' : 'withdrawal');
            $notes = $data['notes'] ?? null;

            $qtyInSmallest = $this->converter->toSmallestUnit($productId, $qtyInput, $unitId);
            $baseUnitId = $this->converter->getSmallestUnitId($productId);

            // ✅ حالة الإضافة (سهلة)
            if ($type === 'addition') {
                $balance = \App\models\inventory\productstorebalance::firstOrCreate(
                    [
                        'store_id' => $storeId,
                        'product_id' => $productId,
                        'batch_no' => $batchNo,
                        'expiry_date' => $expiry,
                        'base_unit_id' => $baseUnitId,
                    ],
                    [
                        'quantity' => 0,
                        'average_cost' => $cost,
                        'user_id' => Auth::id(),
                        'input_unit_id' => $unitId,
                    ]
                );

                $before = $balance->quantity;
                $balance->quantity += $qtyInSmallest;
                $balance->quantity_input = $qtyInput;
                $balance->average_cost = $cost ?: $balance->average_cost;
                $balance->last_movement_at = now();
                $balance->user_id = Auth::id();
                $balance->save();

                $after = $balance->quantity;

                \App\models\inventory\storemovement::create([
                    'product_id' => $productId,
                    'supplier_id' => $supplierId,
                    'store_id' => $storeId,
                    'unit_id' => $unitId,
                    'user_id' => Auth::id(),
                    'quantity' => $qtyInput,
                    'unit_cost' => $cost,
                    'total_cost' => $cost * $qtyInput,
                    'balance_before' => $before,
                    'balance_after' => $after,
                    'batch_no' => $batchNo,
                    'expiry_date' => $expiry,
                    'movement_type' => $movementType,
                    'notes' => $notes,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'url' => request()->fullUrl(),
                    'status' => 'approved',
                    'movement_at' => now(),
                ]);

                return $balance;
            }

            // ✅ حالة السحب (الأصعب)
            if ($type === 'withdrawal') {

                $remainingToWithdraw = $qtyInSmallest;
                $baseUnitId = $this->converter->getSmallestUnitId($productId);

                // لو المستخدم محدد Batch معين → اسحب منه فقط
                if ($batchNo) {
                    $batches = \App\models\inventory\productstorebalance::where('store_id', $storeId)
                        ->where('product_id', $productId)
                        ->where('batch_no', $batchNo)
                        ->orderBy('expiry_date')
                        ->get();
                } else {
                    // 🧩 اسحب من جميع الدُفعات حسب الأقدم (FIFO)
                    $batches = \App\models\inventory\productstorebalance::where('store_id', $storeId)
                        ->where('product_id', $productId)
                        ->where('quantity', '>', 0)
                        ->orderBy('expiry_date')
                        ->get();
                }

                $totalAvailable = $batches->sum('quantity');
                if ($totalAvailable < $remainingToWithdraw) {
                    throw new \Exception('⚠️ الرصيد غير كافٍ في المخزن.');
                }

                foreach ($batches as $balance) {
                    if ($remainingToWithdraw <= 0) {
                        break;
                    }

                    $before = $balance->quantity;

                    // الكمية الممكن سحبها من هذا الـ batch
                    $canWithdraw = min($remainingToWithdraw, $balance->quantity);

                    // خصم الكمية
                    $balance->quantity -= $canWithdraw;
                    $balance->last_movement_at = now();
                    $balance->user_id = Auth::id();
                    $balance->save();

                    $after = $balance->quantity;

                    // تسجيل حركة السحب
                    \App\models\inventory\storemovement::create([
                        'product_id' => $productId,
                        'store_id' => $storeId,
                        'supplier_id' => $supplierId,

                        'unit_id' => $unitId,
                        'user_id' => Auth::id(),
                        'quantity' => $canWithdraw,
                        'unit_cost' => $balance->average_cost,
                        'total_cost' => $balance->average_cost * $canWithdraw,
                        'balance_before' => $before,
                        'balance_after' => $after,
                        'batch_no' => $balance->batch_no,
                        'expiry_date' => $balance->expiry_date,
                        'movement_type' => $movementType,
                        'notes' => $notes,
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'url' => request()->fullUrl(),
                        'status' => 'approved',
                        'movement_at' => now(),
                    ]);

                    // ناقص نسحب قد إيه
                    $remainingToWithdraw -= $canWithdraw;
                }

                return $batches->first();
            }

            throw new \Exception('نوع الحركة غير معروف');
        });
    }

    /**
     * 🔹 جلب رصيد المنتج الحالي في مخزن معيّن (مع باتش محدد)
     */
    public function getCurrentBalance(int $productId, int $storeId, $batchNo = null): float
    {
        $balance = ProductStoreBalance::where('product_id', $productId)
            ->where('store_id', $storeId)
            ->where('batch_no', $batchNo)   // ✅ تصفية بالباتش
            ->sum('quantity');

        return (float) $balance;
    }
}


