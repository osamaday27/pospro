<?php

namespace App\Services\Inventory;

use App\Models\Product\product;
use App\Models\Product\productunit;

class UnitConversionService
{
    /**
     * 🔹 تحويل أي كمية من أي وحدة إلى الوحدة الصغرى (small)
     */
    public function toSmallestUnit(int $productId, float|int $quantity, ?int $unitId = null): float
    {
        $product = product::with('productUnits')->find($productId);
        if (!$product) {
            return (float) $quantity;
        }

        $units = $product->productUnits->keyBy('level');

        $small  = $units[productunit::LEVEL_SMALL]  ?? null;
        $medium = $units[productunit::LEVEL_MEDIUM] ?? null;
        $large  = $units[productunit::LEVEL_LARGE]  ?? null;

        // لو الوحدة مش محددة
        if (!$unitId) {
            $unitId = $large->unit_id ?? $medium->unit_id ?? $small->unit_id;
        }

        // العوامل
        $factorSmall  = (float) ($small->conversion_factor ?? 1);   // كم قطعة في الوسطى
        $factorMedium = (float) ($medium->conversion_factor ?? 1);  // كم وسطى في الكبرى

        // ⚙️ المنطق الصحيح للتحويل إلى الأصغر
        if ($unitId == ($small->unit_id ?? null)) {
            // الصغرى نفسها
            return (float) $quantity;
        } elseif ($unitId == ($medium->unit_id ?? null)) {
            // الوسطى -> الصغرى
            return (float) $quantity * $factorSmall;
        } elseif ($unitId == ($large->unit_id ?? null)) {
            // الكبرى -> الوسطى -> الصغرى
            return (float) $quantity * $factorSmall * $factorMedium;
        }

        // غير معروف
        return (float) $quantity;
    }

    /**
     * 🔹 التحويل من الصغرى إلى أي وحدة أخرى (العكس)
     */
    public function fromSmallestUnit(int $productId, float|int $smallestQty, ?int $targetUnitId = null): float
    {
        $product = product::with('productUnits')->find($productId);
        if (!$product) {
            return (float) $smallestQty;
        }

        $units = $product->productUnits->keyBy('level');

        $small  = $units[productunit::LEVEL_SMALL]  ?? null;
        $medium = $units[productunit::LEVEL_MEDIUM] ?? null;
        $large  = $units[productunit::LEVEL_LARGE]  ?? null;

        $factorSmall  = (float) ($small->conversion_factor ?? 1);
        $factorMedium = (float) ($medium->conversion_factor ?? 1);

        if (!$targetUnitId) {
            $targetUnitId = $small->unit_id ?? null;
        }

        if ($targetUnitId == ($small->unit_id ?? null)) {
            return (float) $smallestQty;
        } elseif ($targetUnitId == ($medium->unit_id ?? null)) {
            return (float) $smallestQty / $factorSmall;
        } elseif ($targetUnitId == ($large->unit_id ?? null)) {
            return (float) $smallestQty / ($factorSmall * $factorMedium);
        }

        return (float) $smallestQty;
    }

    /**
     * 🔹 تحويل مباشر من وحدة إلى وحدة (بدون ما تمر بالصغرى يدويًا)
     */
    public function convertBetweenUnits(int $productId, float|int $quantity, int $fromUnitId, int $toUnitId): float
    {
        if ($fromUnitId === $toUnitId) {
            return (float) $quantity;
        }

        $toSmall = $this->toSmallestUnit($productId, $quantity, $fromUnitId);
        return $this->fromSmallestUnit($productId, $toSmall, $toUnitId);
    }

    /**
     * 🔹 إرجاع رقم الوحدة الصغرى للمنتج
     */
    public function getSmallestUnitId(int $productId): ?int
    {
        $unit = productunit::where('product_id', $productId)
            ->where('level', productunit::LEVEL_SMALL)
            ->first();

        return $unit?->unit_id;
    }
}