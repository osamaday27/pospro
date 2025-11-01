<?php

namespace App\Services\Inventory;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class StockService
{
    /* ====================== استعلامات مساعدة عامة ====================== */

    public function effectiveWarehouse(string $type, $fromId, $toId): ?int
    {
        return match ($type) {
            'out','transfer'  => $fromId ? (int)$fromId : null,
            'in','direct_add' => $toId   ? (int)$toId   : null,
            default           => null,
        };
    }

    /** أي عمود يُستعمل كرصيد أساسي داخل stock_balances */
    public function balanceColumn(): ?string
    {
        $s = DB::getSchemaBuilder();
        if ($s->hasColumn('stock_balances','quantity')) return 'quantity';
        if ($s->hasColumn('stock_balances','onhand'))   return 'onhand';
        return null;
    }

    /** تحويل كمية إلى وحدة الأساس بناءً على units_matrix أو unit_id الأساسي */
    public function toBasicQty(int $productId, float $qty, ?int $unitId = null, ?string $uom = null): float
    {
        $factor = 1.0;

        $prod = DB::table('products')->where('id',$productId)->first(['id','units_matrix','unit_id']);
        if ($prod) {
            // حاول استخراج factor من units_matrix إذا متاح
            if (!empty($prod->units_jmatrix) && is_string($prod->units_matrix)) {
                $arr = json_decode($prod->units_matrix, true);
                if (is_array($arr) && $unitId) {
                    foreach ($arr as $row) {
                        $uid = $row['unit_id'] ?? $row['id'] ?? null;
                        if ($uid && (int)$uid === (int)$unitId) {
                            $factor = (float)($row['factor'] ?? 1);
                            break;
                        }
                    }
                }
            }
            // لو مفيش مصفوفة وحدات، اعتبر وحدة الأساس factor=1
        }
        return round($qty * $factor, 6);
    }

    /** مجموع الرصيد (بالعمود الأساسي) لمخزن/صنف/وحدة نصية (اختياري) وباتش اختياري */
    public function getOnhand(?int $warehouseId, int $productId, string $uom = '', ?string $batchNo = null): float
    {
        if (!$warehouseId || !$productId) return 0.0;

        $col = $this->balanceColumn();
        if (!$col) return 0.0;

        $q = DB::table('stock_balances')
            ->where('warehouse_id', $warehouseId)
            ->where('product_id',   $productId);

        if ($uom !== '' && Schema::hasColumn('stock_balances','uom')) {
            $q->where('uom', $uom);
        }
        if ($batchNo !== null && Schema::hasColumn('stock_balances','batch_no')) {
            $q->where('batch_no', $batchNo);
        }

        return (float) $q->sum($col);
    }

    /** تُعيد منتجات لها رصيد بالمخزن (اختياريًا مصفّى بربط warehouse_product/warehouse_category إن وجدت) */
    public function productsWithBalanceForWarehouse(int $warehouseId): Collection
    {
        $schema = DB::getSchemaBuilder();
        $col    = $this->balanceColumn();
        if (!$col) return collect();

        $q = DB::table('products as p')
            ->join('stock_balances as sb', function($j) use ($warehouseId, $col){
                $j->on('sb.product_id','=','p.id')
                  ->where('sb.warehouse_id','=',$warehouseId)
                  ->where("sb.$col",'>',0);
            });

        if ($schema->hasTable('warehouse_product')) {
            $q->join('warehouse_product as wp', function ($j) use ($warehouseId) {
                $j->on('wp.product_id','=','p.id')
                  ->where('wp.warehouse_id','=',$warehouseId)
                  ->where('wp.status','=','active');
            });
        }

        if ($schema->hasTable('warehouse_category') && $schema->hasColumn('products','category_id')) {
            $allowed = DB::table('warehouse_category')
                ->where('warehouse_id',$warehouseId)->where('status','active')
                ->pluck('category_id')->all();
            if ($allowed) $q->whereIn('p.category_id',$allowed);
        }

        if ($schema->hasColumn('products','status')) {
            $q->where('p.status','active');
        }

        $cols = ['p.id','p.name'];
        if ($schema->hasColumn('products','sku'))     $cols[] = 'p.sku';
        if ($schema->hasColumn('products','barcode')) $cols[] = 'p.barcode';

        return $q->groupBy('p.id','p.name', ...(array)array_diff($cols,['p.id','p.name']))
                 ->orderBy('p.name')
                 ->get($cols);
    }

    /** خريطة وحدات المنتجات من units_matrix أو unit_id */
    public function unitsMapForProducts(array $productIds): array
    {
        if (empty($productIds)) return [];

        $schema = DB::getSchemaBuilder();
        $pcols  = ['id'];
        if ($schema->hasColumn('products','units_matrix')) $pcols[] = 'units_matrix';
        if ($schema->hasColumn('products','unit_id'))      $pcols[] = 'unit_id';

        $products   = DB::table('products')->whereIn('id',$productIds)->get($pcols);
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

        $out = [];
        foreach ($byProduct as $pid => $uIds) {
            $arr = [];
            foreach ($uIds as $uid) {
                if (isset($units[$uid])) {
                    $u = $units[$uid];
                    $arr[] = [
                        'id'   => (int)$u->id,
                        'name' => is_string($u->name) ? $u->name : json_encode($u->name),
                        'code' => $u->code ?? null,
                    ];
                }
            }
            $out[$pid] = array_values($arr);
        }
        return $out;
    }

    /** قراءة باتشات هذا المنتج من جدول الرصيد في مخزن معيّن (موجبة فقط) */
    public function batchesFromBalance(int $warehouseId, int $productId, string $uom = ''): array
    {
        $col = $this->balanceColumn() ?? 'quantity';

        $q = DB::table('stock_balances')
            ->where('warehouse_id',$warehouseId)
            ->where('product_id',$productId)
            ->where($col,'>',0);

        if ($uom !== '' && Schema::hasColumn('stock_balances','uom')) {
            $q->where('uom',$uom);
        }

        $rows = $q->orderBy('expire_date')->orderBy('id')->get([
            'batch_no','expire_date','uom','unit_id',"$col as qty"
        ]);

        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'batch_no'    => $r->batch_no,
                'expire_date' => $r->expire_date,
                'uom'         => $r->uom,
                'unit_id'     => $r->unit_id,
                'qty'         => (float)$r->qty,
            ];
        }
        return $out;
    }

    /** اختيار أول باتش موجب (FEFO مبدئيًا) */
    public function pickDefaultBatch(int $warehouseId, int $productId, string $uom = ''): ?array
    {
        $b = $this->batchesFromBalance($warehouseId,$productId,$uom);
        return $b[0] ?? null;
    }

    /* ====================== تسويات الرصيد ====================== */

    /** جلب/إنشاء صف رصيد محدّد بالـ key (للاستخدام عند الإضافة في وجهة التحويل/التوريد) */
    public function ensureBalanceRow(
        int $warehouseId, int $productId, ?int $unitId, string $uom,
        ?string $batchNo, ?string $expireDate
    ): int {
        $col = $this->balanceColumn() ?? 'quantity';

        $existing = DB::table('stock_balances')
            ->where('warehouse_id',$warehouseId)
            ->where('product_id',$productId)
            ->where(function($q) use($unitId){ $unitId ? $q->where('unit_id',$unitId) : $q->whereNull('unit_id'); })
            ->where('uom',$uom)
            ->where(function($q) use($batchNo){ $batchNo!==null ? $q->where('batch_no',$batchNo) : $q->whereNull('batch_no'); })
            ->where(function($q) use($expireDate){ $expireDate!==null ? $q->whereDate('expire_date',$expireDate) : $q->whereNull('expire_date'); })
            ->first();

        if ($existing) {
            return (int)$existing->id;
        }

        return (int) DB::table('stock_balances')->insertGetId([
            'warehouse_id'           => $warehouseId,
            'product_id'             => $productId,
            'unit_id'                => $unitId,
            'uom'                    => $uom ?: 'UNIT',
            'batch_no'               => $batchNo,
            'expire_date'            => $expireDate,
            'quantity'               => 0,
            'quantity_in_basic_unit' => 0,
            'created_at'             => now(),
            'updated_at'             => now(),
        ]);
    }

    /** + زيادة رصيد مخزن/باتش محدد */
    public function incrementBalance(
        int $warehouseId, int $productId, ?int $unitId, string $uom,
        ?string $batchNo, ?string $expireDate, float $qty
    ): void {
        $col = $this->balanceColumn() ?? 'quantity';
        $id  = $this->ensureBalanceRow($warehouseId,$productId,$unitId,$uom,$batchNo,$expireDate);

        $deltaBasic = $this->toBasicQty($productId, $qty, $unitId, $uom);

        DB::table('stock_balances')->where('id',$id)->update([
            $col                      => DB::raw("$col + ".($qty+0)),
            'quantity_in_basic_unit'  => DB::raw("COALESCE(quantity_in_basic_unit,0) + ".($deltaBasic+0)),
            'updated_at'              => now(),
        ]);
    }

    /** - خصم رصيد من باتش محدد (يرمي ValidationException عند عدم كفاية الرصيد) */
    public function decrementBalance(
        int $warehouseId, int $productId, ?int $unitId, string $uom,
        ?string $batchNo, ?string $expireDate, float $qty
    ): void {
        $col = $this->balanceColumn() ?? 'quantity';

        $row = DB::table('stock_balances')
            ->where('warehouse_id',$warehouseId)
            ->where('product_id',$productId)
            ->where(function($q) use($unitId){ $unitId ? $q->where('unit_id',$unitId) : $q->whereNull('unit_id'); })
            ->where('uom',$uom)
            ->where(function($q) use($batchNo){ $batchNo!==null ? $q->where('batch_no',$batchNo) : $q->whereNull('batch_no'); })
            ->where(function($q) use($expireDate){ $expireDate!==null ? $q->whereDate('expire_date',$expireDate) : $q->whereNull('expire_date'); })
            ->lockForUpdate()
            ->first();

        if (!$row || (float)$row->$col < $qty) {
            throw ValidationException::withMessages([
                'rows.*.qty' => 'الكمية المُدخلة تتجاوز الرصيد المتاح في هذا الباتش/المخزن.',
            ]);
        }

        $deltaBasic = $this->toBasicQty($productId, $qty, $unitId, $uom);

        DB::table('stock_balances')->where('id',$row->id)->update([
            $col                      => DB::raw("$col - ".($qty+0)),
            'quantity_in_basic_unit'  => DB::raw("GREATEST(COALESCE(quantity_in_basic_unit,0) - ".($deltaBasic+0).", 0)"),
            'updated_at'              => now(),
        ]);
    }

    /** نقل فعلي بين مخزنين مع احترام نفس رقم الباتش */
    public function moveBetweenWarehouses(
        int $fromId, int $toId, int $productId, ?int $unitId, string $uom,
        float $qty, ?string $batchNo, ?string $expireDate
    ): void {
        // خصم من المصدر
        $this->decrementBalance($fromId,$productId,$unitId,$uom,$batchNo,$expireDate,$qty);
        // إضافة في الوجهة (إن وُجد نفس الباتش يتراكم، وإلا ينشئ صف جديد)
        $this->incrementBalance($toId,$productId,$unitId,$uom,$batchNo,$expireDate,$qty);
    }
}
