<?php

namespace App\Services\Inventory;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StockLookup
{
    /* -------- قواعد مساعدة -------- */

    public function balanceColumn(): ?string
    {
        $s = DB::getSchemaBuilder();
        if ($s->hasColumn('stock_balances','quantity')) return 'quantity';
        if ($s->hasColumn('stock_balances','onhand'))   return 'onhand';
        if ($s->hasColumn('stock_balances','quantity_in_basic_unit')) return 'quantity_in_basic_unit'; // last resort
        return null;
    }

    public function effectiveWarehouse(string $type, $fromId, $toId): ?int
    {
        return match ($type) {
            'in','direct_add' => (int)($toId   ?: 0),
            'out','transfer'  => (int)($fromId ?: 0),
            default           => null,
        } ?: null;
    }

    /* -------- قراءة الرصيد -------- */

    /**
     * يرُدّ رصيد منتج داخل مخزن، مع أخذ UOM و batch_no (اختياري) في الاعتبار.
     * - يحاول بـ UOM أولًا
     * - إن لم توجد نتيجة > 0، يرجع الإجمالي بدون UOM
     */
    public function getOnhand(?int $warehouseId, int $productId, string $uom = '', ?string $batchNo = null): float
    {
        if (!$warehouseId || !$productId) return 0.0;
        if (!Schema::hasTable('stock_balances')) return 0.0;

        $col = $this->balanceColumn();
        if (!$col) return 0.0;

        $base = DB::table('stock_balances')
            ->where('warehouse_id', $warehouseId)
            ->where('product_id',  $productId);

        if ($batchNo && Schema::hasColumn('stock_balances','batch_no')) {
            $base->where('batch_no', $batchNo);
        }

        if ($uom !== '' && Schema::hasColumn('stock_balances','uom')) {
            $withUom = (clone $base)->where('uom', $uom);
            $v = (float) $withUom->sum($col);
            if ($v > 0) return $v;
        }

        return (float) $base->sum($col);
    }

    /* -------- تحويل للوحدة الأساسية -------- */

    /**
     * يحاول إيجاد معامل التحويل للوحدة الأساسية.
     * مصادر محتملة: جدول unit (أعمدة مثل factor/to_basic) أو مصفوفة product.units_matrix (JSON)
     */
    public function factorToBasic(int $productId = 0, ?int $unitId = null): float
    {
        if (!$unitId) return 1.0;

        // 1) جدول unit
        if (Schema::hasTable('unit')) {
            $row = DB::table('unit')->where('id', $unitId)->first();
            if ($row) {
                foreach (['to_basic','factor','factor_to_basic','multiplier'] as $col) {
                    if (isset($row->$col) && is_numeric($row->$col)) {
                        $f = (float) $row->$col;
                        if ($f > 0) return $f;
                    }
                }
            }
        }

        // 2) products.units_matrix JSON: [{"unit_id":X,"to_basic":Y}, ...]
        if ($productId && Schema::hasTable('products') && Schema::hasColumn('products','units_matrix')) {
            $raw = DB::table('products')->where('id',$productId)->value('units_matrix');
            if ($raw) {
                $arr = json_decode($raw, true);
                if (is_array($arr)) {
                    foreach ($arr as $e) {
                        $uid = $e['unit_id'] ?? $e['id'] ?? null;
                        $fac = $e['to_basic'] ?? $e['factor'] ?? null;
                        if ($uid && (int)$uid === (int)$unitId && is_numeric($fac) && $fac > 0) {
                            return (float)$fac;
                        }
                    }
                }
            }
        }

        return 1.0; // fallback
    }

    public function toBasic(int $productId = 0, ?int $unitId = null, float $qty = 0.0): float
    {
        $f = $this->factorToBasic($productId, $unitId);
        return $qty * $f;
    }

    /* -------- تعديل الرصيد (Upsert) -------- */

    /**
     * يطبّق دلتا على الرصيد (موجب/سالب) ويحدّث كلا العمودين:
     *  - quantity
     *  - quantity_in_basic_unit
     * كما يُسجّل batch_no و expire_date و unit_id و uom.
     *
     * ملاحظة: يستخدم "find-then-update/insert" لضمان العمل حتى بدون UNIQUE INDEX.
     */
    public function applyDelta(
        string $type,                 // in|out|transfer|direct_add
        ?int $fromWarehouseId,
        ?int $toWarehouseId,
        int $productId,
        ?int $unitId,
        string $uom,
        float $qty,
        ?string $batchNo = null,
        ?string $expireDate = null
    ): void
    {
        if (!Schema::hasTable('stock_balances')) return;

        // جهّز اتجاهات الحركة
        $ops = [];
        if (in_array($type, ['in','direct_add'])) {
            if ($toWarehouseId) $ops[] = [$toWarehouseId, +$qty];
        } elseif ($type === 'out') {
            if ($fromWarehouseId) $ops[] = [$fromWarehouseId, -$qty];
        } elseif ($type === 'transfer') {
            if ($fromWarehouseId) $ops[] = [$fromWarehouseId, -$qty];
            if ($toWarehouseId)   $ops[] = [$toWarehouseId,   +$qty];
        }

        $colQty  = $this->balanceColumn() ?? 'quantity';
        $now     = now();

        foreach ($ops as [$wid, $delta]) {
            // احسب الأساسية
            $deltaBU = $this->toBasic($productId, $unitId, $delta);

            // ابحث عن صف مطابق
            $q = DB::table('stock_balances')
                ->where('warehouse_id', $wid)
                ->where('product_id',  $productId);

            // لو عندك أعمدة دي: unit_id/uom/batch_no/expire_date هنستخدمها في التطابق
            if (Schema::hasColumn('stock_balances','unit_id'))   $q->where(function($qq) use($unitId){ $qq->whereNull('unit_id')->orWhere('unit_id', $unitId); });
            if (Schema::hasColumn('stock_balances','uom'))       $q->where('uom', $uom);
            if (Schema::hasColumn('stock_balances','batch_no'))  $q->where('batch_no', $batchNo);
            if (Schema::hasColumn('stock_balances','expire_date')) $q->where('expire_date', $expireDate);

            $row = $q->first();

            if ($row) {
                // Update (increment safely)
                $upd = ['updated_at' => $now];
                // زوّد الأعمدة إن موجودة
                if (Schema::hasColumn('stock_balances', $colQty)) {
                    $upd[$colQty] = DB::raw('COALESCE('.$colQty.',0) + ('.($delta).')');
                }
                if (Schema::hasColumn('stock_balances','quantity_in_basic_unit')) {
                    $upd['quantity_in_basic_unit'] = DB::raw('COALESCE(quantity_in_basic_unit,0) + ('.($deltaBU).')');
                }
                // لو الأعمدة NULL قبل كده، واحنا عندنا قيمة، اعمل fill مرة واحدة
                if (Schema::hasColumn('stock_balances','unit_id') && $row->unit_id === null && $unitId)   $upd['unit_id'] = $unitId;
                if (Schema::hasColumn('stock_balances','uom')     && empty($row->uom))                    $upd['uom']     = $uom;
                if (Schema::hasColumn('stock_balances','batch_no') && empty($row->batch_no) && $batchNo)  $upd['batch_no']= $batchNo;
                if (Schema::hasColumn('stock_balances','expire_date') && empty($row->expire_date) && $expireDate) $upd['expire_date'] = $expireDate;

                DB::table('stock_balances')->where('id', $row->id)->update($upd);
            } else {
                // Insert
                $ins = [
                    'warehouse_id' => $wid,
                    'product_id'   => $productId,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
                if (Schema::hasColumn('stock_balances','unit_id'))                 $ins['unit_id']   = $unitId;
                if (Schema::hasColumn('stock_balances','uom'))                     $ins['uom']       = $uom ?: 'UNIT';
                if (Schema::hasColumn('stock_balances','batch_no'))                $ins['batch_no']  = $batchNo;
                if (Schema::hasColumn('stock_balances','expire_date'))             $ins['expire_date'] = $expireDate;
                if (Schema::hasColumn('stock_balances', $colQty))                  $ins[$colQty]     = $delta;
                if (Schema::hasColumn('stock_balances','quantity_in_basic_unit'))  $ins['quantity_in_basic_unit'] = $deltaBU;

                DB::table('stock_balances')->insert($ins);
            }
        }
    }

    /* -------- منتجات ووحدات/باتشات للمخزن (كما كانت) -------- */

    public function productsWithBalanceForWarehouse(int $warehouseId)
    {
        $schema = DB::getSchemaBuilder();
        $col = $this->balanceColumn() ?? 'quantity';

        $q = DB::table('products as p');

        if ($schema->hasTable('stock_balances')) {
            $q->join('stock_balances as sb', function($j) use ($warehouseId, $col){
                $j->on('sb.product_id','=','p.id')
                  ->where('sb.warehouse_id','=',$warehouseId)
                  ->where("sb.$col",'>',0);
            });
        }

        if ($schema->hasTable('warehouse_product')) {
            $q->join('warehouse_product as wp', function($j) use ($warehouseId){
                $j->on('wp.product_id','=','p.id')
                  ->where('wp.warehouse_id','=',$warehouseId)
                  ->where('wp.status','=','active');
            });
        }

        if ($schema->hasTable('warehouse_category') && $schema->hasColumn('products','category_id')) {
            $allowed = DB::table('warehouse_category')
                ->where('warehouse_id',$warehouseId)->where('status','active')->pluck('category_id')->all();
            if ($allowed) $q->whereIn('p.category_id',$allowed);
        }

        if ($schema->hasColumn('products','status')) $q->where('p.status','active');

        $cols = ['p.id','p.name'];
        if ($schema->hasColumn('products','sku'))     $cols[] = 'p.sku';
        if ($schema->hasColumn('products','barcode')) $cols[] = 'p.barcode';

        return $q->groupBy('p.id','p.name', ...(array)array_diff($cols,['p.id','p.name']))
                 ->orderBy('p.name')
                 ->get($cols);
    }

    public function unitsMapForProducts(array $productIds): array
    {
        if (empty($productIds)) return [];
        $schema = DB::getSchemaBuilder();

        $pcols  = ['id'];
        if ($schema->hasColumn('products','units_matrix')) $pcols[] = 'units_matrix';
        if ($schema->hasColumn('products','unit_id'))      $pcols[] = 'unit_id';

        $products = DB::table('products')->whereIn('id',$productIds)->get($pcols);
        $allUnitIds = [];
        $byProduct  = [];

        foreach ($products as $p) {
            $list = [];
            if (isset($p->units_matrix) && $p->units_matrix) {
                $raw = json_decode($p->units_matrix, true);
                if (is_array($raw)) {
                    foreach ($raw as $e) {
                        $uid = $e['unit_id'] ?? $e['id'] ?? null;
                        if ($uid) $list[] = (int)$uid;
                    }
                }
            }
            if (empty($list) && isset($p->unit_id) && $p->unit_id) {
                $list[] = (int)$p->unit_id;
            }
            $list = array_values(array_unique($list));
            $byProduct[(int)$p->id] = $list;
            $allUnitIds = array_merge($allUnitIds, $list);
        }

        $allUnitIds = array_values(array_unique($allUnitIds));
        if (empty($allUnitIds)) return [];

        $ucols = ['id','name'];
        if ($schema->hasColumn('unit','code')) $ucols[] = 'code';
        $units = DB::table('unit')->whereIn('id',$allUnitIds)->get($ucols)->keyBy('id');

        $result = [];
        foreach ($byProduct as $pid => $uIds) {
            $arr = [];
            foreach ($uIds as $uid) {
                if (isset($units[$uid])) {
                    $u = $units[$uid];
                    $arr[] = [
                        'id'   => (int)$u->id,
                        'name' => $this->t($u->name),
                        'code' => isset($u->code) ? $this->t($u->code) : null,
                    ];
                }
            }
            $result[$pid] = array_values($arr);
        }
        return $result;
    }

    public function batchesForWarehouseProduct(int $warehouseId, int $productId): array
    {
        if (!Schema::hasTable('stock_balances')) return [];

        $col = $this->balanceColumn() ?? 'quantity';
        $rows = DB::table('stock_balances')
            ->where('warehouse_id',$warehouseId)
            ->where('product_id',$productId)
            ->where($col,'>',0)
            ->select('batch_no','expire_date', DB::raw("SUM($col) as qty"), 'uom')
            ->groupBy('batch_no','expire_date','uom')
            ->orderBy('expire_date')
            ->get();

        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'batch_no'    => $r->batch_no,
                'expire_date' => $r->expire_date,
                'qty'         => (float)$r->qty,
                'uom'         => $r->uom,
            ];
        }
        return $out;
    }

    private function t($value): string
    {
        $loc = app()->getLocale() ?: 'ar';
        if (is_array($value)) return (string)($value[$loc] ?? $value['ar'] ?? $value['en'] ?? reset($value) ?? '');
        if (is_string($value)) {
            $j = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($j)) {
                return (string)($j[$loc] ?? $j['ar'] ?? $j['en'] ?? reset($j) ?? '');
            }
            return $value;
        }
        return (string)($value ?? '');
    }
}
