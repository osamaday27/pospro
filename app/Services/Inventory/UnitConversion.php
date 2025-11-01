<?php

namespace App\Services\Inventory;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UnitConversion
{
    /** @var string '' | 'unit' | 'units' */
    protected string $unitTable = '';

    /** Cache لعوامل التحويل بالـ unit_id */
    protected array $cacheFactorByUnitId = [];

    public function __construct()
    {
        // دعم كلا الاسمين (unit / units)
        if (Schema::hasTable('unit'))  $this->unitTable = 'unit';
        if (Schema::hasTable('units')) $this->unitTable = 'units';
    }

    /** إرجاع اسم جدول الوحدات المستخدم فعليًا (لو غير موجود يرجّع '') */
    public function table(): string
    {
        return $this->unitTable;
    }

    /**
     * إحضار معامل التحويل إلى أصغر وحدة لعُرّف الوحدة (factor_to_smallest).
     * مثال: طن = 1000 (كيلو أصغر وحدة) => يعيد 1000
     * إن لم يوجد جدول أو العمود/المعرّف => يعيد 1
     */
    public function factorToSmallest(?int $unitId): int
    {
        if (!$unitId || $this->unitTable === '') return 1;

        if (isset($this->cacheFactorByUnitId[$unitId])) {
            return $this->cacheFactorByUnitId[$unitId];
        }

        $factor = (int) DB::table($this->unitTable)
            ->where('id', $unitId)
            ->value('factor_to_smallest');

        if ($factor <= 0) $factor = 1;

        return $this->cacheFactorByUnitId[$unitId] = $factor;
    }

    /**
     * تحويل كمية من وحدة ما إلى أصغر وحدة (قيمة صحيحة).
     * مثال: 8 طن × 1000 = 8000 (كيلو)
     */
    public function toSmallest(?int $unitId, int|float $qty): int
    {
        $factor = $this->factorToSmallest($unitId);
        return (int) round(((float) $qty) * $factor, 0);
    }

    /**
     * تحويل كمية بالأصغر إلى وحدة معيّنة.
     * مثال: 8000 (كيلو) ÷ 1000 (طن) = 8
     */
    public function fromSmallest(?int $unitId, int|float $qtyInSmallest): float
    {
        $factor = max(1, $this->factorToSmallest($unitId));
        return ((float) $qtyInSmallest) / $factor;
    }

    /**
     * تحويل بين أي وحدتين عبر الأصغر:
     * qty (من fromUnit) ←(toSmallest)→ بالأصغر ←(fromSmallest)→ إلى toUnit
     */
    public function convert(?int $fromUnitId, ?int $toUnitId, int|float $qty): float
    {
        if (!$fromUnitId || !$toUnitId || $fromUnitId === $toUnitId) {
            // لا تحويل فعلي
            return (float) $qty;
        }

        $asSmallest = $this->toSmallest($fromUnitId, $qty);
        return $this->fromSmallest($toUnitId, $asSmallest);
    }

    /**
     * Prefetch: جلب عوامل التحويل لعدة وحدات وتخزينها في الكاش الداخلي
     * لتقليل الاستعلامات المتكررة داخل حلقات كبيرة.
     */
    public function ensureFactors(array $unitIds): void
    {
        if ($this->unitTable === '') return;

        $need = array_values(array_diff(
            array_unique(array_map('intval', array_filter($unitIds))),
            array_keys($this->cacheFactorByUnitId)
        ));

        if (empty($need)) return;

        $rows = DB::table($this->unitTable)
            ->whereIn('id', $need)
            ->get(['id', 'factor_to_smallest']);

        foreach ($rows as $r) {
            $id = (int) $r->id;
            $f  = (int) ($r->factor_to_smallest ?? 1);
            $this->cacheFactorByUnitId[$id] = $f > 0 ? $f : 1;
        }
    }
}
