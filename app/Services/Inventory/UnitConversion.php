<?php

namespace App\Services\Inventory;

use Illuminate\Support\Facades\DB;

class UnitConversion
{
    /** Cache: productId => normalized units_matrix rows: [ ['unit_id'=>..,'factor'=>..], ... ] */
    protected array $cacheUnitsMatrix = [];

    /** Cache factor: key "p:{productId}:u:{unitId}" => factor(int) */
    protected array $cacheFactor = [];

    /**
     * Public alias (توافق مع كود سابق): يحول إلى "الأصغر" بناءً على (product, unit).
     */
    public function toSmallestByProduct(?int $productId, ?int $unitId, int|float $qty): int
    {
        return $this->toSmallestForProduct($productId, $unitId, $qty);
    }

    /**
     * (اختياري/توافقي) Prefetch – لا يحتاج عادةً لأننا نقرأ من كاش داخلي.
     * هنا نوفّر دالتين للتوافق مع أي استدعاءات قديمة.
     */
    public function ensureFactors(array $unitIds): void { /* no-op */ }

    public function ensureFactorsForProduct(int $productId, array $unitIds): void
    {
        // حمل وحدات المنتج للكاش مرة واحدة
        $this->loadUnitsMatrix($productId);
    }

    /** 
     * العامل الخاص بالتحويل إلى أصغر وحدة لوحدة معيّنة داخل منتج معيّن.
     * يرجّع 1 لو لم يُعثر على تعريف.
     */
    public function factorForProductUnit(?int $productId, ?int $unitId): int
    {
        $productId = (int) ($productId ?? 0);
        $unitId    = (int) ($unitId ?? 0);
        if ($productId <= 0 || $unitId <= 0) return 1;

        $key = "p:{$productId}:u:{$unitId}";
        if (isset($this->cacheFactor[$key])) return $this->cacheFactor[$key];

        foreach ($this->loadUnitsMatrix($productId) as $row) {
            if ((int)$row['unit_id'] === $unitId) {
                $factor = max(1, (int)$row['factor']);
                return $this->cacheFactor[$key] = $factor;
            }
        }

        return $this->cacheFactor[$key] = 1;
    }

    /**
     * qty → الأصغر حسب (product, unit).
     */
    public function toSmallestForProduct(?int $productId, ?int $unitId, int|float $qty): int
    {
        $factor = $this->factorForProductUnit($productId, $unitId);
        return (int) round(((float)$qty) * $factor, 0);
    }

    /**
     * من الأصغر → لأي وحدة للمنتج نفسه.
     */
    public function fromSmallestForProduct(?int $productId, ?int $unitId, int|float $qtyInSmallest): float
    {
        $factor = max(1, $this->factorForProductUnit($productId, $unitId));
        return ((float)$qtyInSmallest) / $factor;
    }

    /**
     * تحويل بين وحدتين لنفس المنتج عبر الأصغر.
     */
    public function convertForProduct(?int $productId, ?int $fromUnitId, ?int $toUnitId, int|float $qty): float
    {
        if (!$fromUnitId || !$toUnitId || $fromUnitId === $toUnitId) {
            return (float) $qty;
        }
        $asSmallest = $this->toSmallestForProduct($productId, $fromUnitId, $qty);
        return $this->fromSmallestForProduct($productId, $toUnitId, $asSmallest);
    }

    /* ===================== Internals ===================== */

    /**
     * حمِّل وطبِّع/سطّح units_matrix من جدول المنتجات إلى شكل موحد:
     * [ ['unit_id'=>int, 'factor'=>int], ... ]
     */
    protected function loadUnitsMatrix(int $productId): array
    {
        if (isset($this->cacheUnitsMatrix[$productId])) {
            return $this->cacheUnitsMatrix[$productId];
        }

        $raw = DB::table('products')->where('id', $productId)->value('units_matrix');
        if (!$raw) {
            return $this->cacheUnitsMatrix[$productId] = [];
        }

        $decoded = is_array($raw) ? $raw : (json_decode($raw, true) ?: []);

        $flat = [];
        $collectNode = function ($node) use (&$flat, &$collectNode) {
            if (!is_array($node)) return;

            // إذا كان العنصر نفسه يحمل unit_id
            if (isset($node['unit_id'])) {
                $uId    = (int)($node['unit_id'] ?? 0);
                $factor = $this->extractFactor($node);
                if ($uId > 0) $flat[] = ['unit_id' => $uId, 'factor' => $factor];
                // احتمال وجود nested داخل نفس العقدة
                foreach ($node as $v) if (is_array($v)) $collectNode($v);
                return;
            }

            // خلاف ذلك.. امشِ على الأطفال
            foreach ($node as $k => $v) {
                if (is_array($v)) $collectNode($v);
            }
        };

        // إصلاح أولوية && و ||: لا بد من الأقواس
        $looksLikeNamedLevels =
            is_array($decoded)
            && $this->isAssoc($decoded)
            && (isset($decoded['minor']) || isset($decoded['middle']) || isset($decoded['major']));

        if ($looksLikeNamedLevels || is_array($decoded)) {
            $collectNode($decoded);
        }

        return $this->cacheUnitsMatrix[$productId] = $flat;
    }

    /**
     * محاولات متعددة لالتقاط الحقل الذي يمثل معامل التحويل للأصغر.
     */
    protected function extractFactor(array $node): int
    {
        $candidates = [
            'factor_to_smallest', 'factor_to_basic',
            'to_basic', 'multiplier', 'factor', 'value',
        ];
        foreach ($candidates as $k) {
            if (isset($node[$k]) && is_numeric($node[$k])) {
                $v = (int) $node[$k];
                return $v > 0 ? $v : 1;
            }
        }
        return 1;
    }

    /** هل المصفوفة ترابطية؟ */
    protected function isAssoc(array $arr): bool
    {
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}
