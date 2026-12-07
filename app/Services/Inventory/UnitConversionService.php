<?php

namespace App\Services\Inventory;

use App\models\product\productunit;
use Illuminate\Support\Collection;

/**
 * تحويل الكميات بين وحدات الصنف (صغرى / وسطى / كبرى).
 *
 * معنى conversion_factor (كما في شاشة الصنف): "عدد الوحدات الأصغر التي تكوّن هذه الوحدة"،
 * أي بالنسبة لأقرب مستوى أصغر موجود:
 *   - الصغرى: 1
 *   - الوسطى: عدد الصغرى داخلها              (علبة = 12 قطعة)
 *   - الكبرى: عدد الوسطى داخلها، أو عدد الصغرى لو لا توجد وسطى  (كرتونة = 10 علب)
 *
 * ⇒ عدد الصغرى في الكبرى = factor(الكبرى) × factor(الوسطى).
 */
class UnitConversionService
{
    /** @var array<int, Collection> كاش وحدات كل صنف داخل نفس الطلب */
    private array $cache = [];

    /** عدد الوحدات الصغرى في وحدة معيّنة من الصنف */
    public function factorToSmallest(int $productId, ?int $unitId): float
    {
        $units = $this->units($productId);
        if ($units->isEmpty() || ! $unitId) {
            return 1.0;
        }

        $levels = ['small', 'medium', 'large'];
        $target = $units->firstWhere('unit_id', $unitId);
        if (! $target) {
            return 1.0;
        }

        $factor = 1.0;
        // اضرب معاملات كل المستويات من مستوى الوحدة نزولاً حتى (غير شامل) الصغرى
        foreach (array_reverse($levels) as $level) {
            if (array_search($level, $levels, true) > array_search($target->level, $levels, true)) {
                continue;
            }
            if ($level === 'small') {
                break;
            }
            $row = $units->firstWhere('level', $level);
            if ($row) {
                $factor *= max(1.0, (float) $row->conversion_factor);
            }
        }

        return $factor;
    }

    /** تحويل أي كمية من أي وحدة إلى الوحدة الصغرى (بدون وحدة ⇒ تعتبر الكمية بالصغرى) */
    public function toSmallestUnit(int $productId, float|int $quantity, ?int $unitId = null): float
    {
        return (float) $quantity * $this->factorToSmallest($productId, $unitId);
    }

    /** التحويل من الوحدة الصغرى إلى وحدة أخرى */
    public function fromSmallestUnit(int $productId, float|int $smallestQty, ?int $targetUnitId = null): float
    {
        return (float) $smallestQty / $this->factorToSmallest($productId, $targetUnitId);
    }

    /** تحويل مباشر من وحدة إلى وحدة */
    public function convertBetweenUnits(int $productId, float|int $quantity, int $fromUnitId, int $toUnitId): float
    {
        if ($fromUnitId === $toUnitId) {
            return (float) $quantity;
        }

        return $this->fromSmallestUnit($productId, $this->toSmallestUnit($productId, $quantity, $fromUnitId), $toUnitId);
    }

    /** رقم الوحدة الصغرى للصنف */
    public function getSmallestUnitId(int $productId): ?int
    {
        $units = $this->units($productId);

        // الصغرى إن وُجدت، وإلا أصغر مستوى معرّف
        foreach (['small', 'medium', 'large'] as $level) {
            if ($row = $units->firstWhere('level', $level)) {
                return (int) $row->unit_id;
            }
        }

        return null;
    }

    private function units(int $productId): Collection
    {
        return $this->cache[$productId] ??= productunit::query()
            ->where('product_id', $productId)
            ->get(['level', 'unit_id', 'conversion_factor']);
    }
}
