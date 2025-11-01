<?php

namespace App\Services\Inventory;

use App\Models\Product\product;

class UnitConversionService
{
    /**
     * 🔹 تحويل أي كمية من أي وحدة إلى الوحدة الأصغر المسجلة للمنتج.
     *
     * @param int $productId   رقم المنتج
     * @param int|float $quantity الكمية المُدخلة
     * @param int|null $unitId   رقم الوحدة المُدخلة (قد تكون الكبرى أو الوسطى أو الصغرى)
     * @return float             الكمية المكافئة بالوحدة الصغرى
     */
    public function toSmallestUnit(int $productId, int|float $quantity, ?int $unitId = null): float
    {
        $product = \App\Models\Product\product::find($productId);
        if (!$product) {
            return (float) $quantity;
        }

        $matrix = $product->units_matrix;

        $minorUnit = data_get($matrix, 'minor.unit_id');
        $middleUnit = data_get($matrix, 'middle.unit_id');
        $majorUnit = data_get($matrix, 'major.unit_id');

        $minorFactor = (float) data_get($matrix, 'minor.factor', 1); // كم في كل وسطى
        $middleFactor = (float) data_get($matrix, 'middle.factor', 1); // كم في كل كبرى
        $majorFactor = (float) data_get($matrix, 'major.factor', 1); // عادة = 1

        // fallback لو المستخدم ما اختارش وحدة
        if (!$unitId) {
            $unitId = $majorUnit ?? ($middleUnit ?? $minorUnit);
        }

        // 🧩 التحويل الصحيح حسب نوع الوحدة
        if ($unitId == $majorUnit) {
            // الكبرى → الوسطى → الصغرى
            return $quantity * $middleFactor * $minorFactor;
        } elseif ($unitId == $middleUnit) {
            // الوسطى → الصغرى
            return $quantity * $minorFactor;
        } elseif ($unitId == $minorUnit) {
            // الصغرى → نفسها
            return $quantity;
        }

        return $quantity;
    }

    /**
     * 🔹 تحويل من الوحدة الصغرى إلى أي وحدة أخرى (العكس)
     */
    public function fromSmallestUnit(int $productId, int|float $smallestQty, ?int $targetUnitId = null): float
    {
        $product = product::find($productId);
        if (!$product) {
            return (float) $smallestQty;
        }

        $matrix = $product->units_matrix;

        $minorUnit = data_get($matrix, 'minor.unit_id');
        $middleUnit = data_get($matrix, 'middle.unit_id');
        $majorUnit = data_get($matrix, 'major.unit_id');

        $middleFactor = (int) data_get($matrix, 'middle.factor', 1);
        $majorFactor = (int) data_get($matrix, 'major.factor', 1);

        if (!$targetUnitId || $targetUnitId == $minorUnit) {
            return (float) $smallestQty;
        } elseif ($targetUnitId == $middleUnit) {
            return (float) $smallestQty / $middleFactor;
        } elseif ($targetUnitId == $majorUnit) {
            return (float) $smallestQty / ($middleFactor * $majorFactor);
        }

        return (float) $smallestQty;
    }
}