<?php

namespace App\Http\Livewire\Inventory\Transactions;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

// Models
use App\models\inventory\warehouse as Warehouse;
use App\models\inventory\stock_transaction as StockTransaction;
use App\models\inventory\stock_transaction_line as StockTransactionLine;

class Manage extends Component
{
    /* -------------------- رأس الحركة -------------------- */
    public string $trx_date;
    public string $type = 'out'; // in | out | transfer | direct_add
    public $warehouse_from_id = null;
    public $warehouse_to_id   = null;
    public $notes             = null;

    /* -------------------- تفاصيل السطور -------------------- */
    /** @var array<int,array> */
    public array $rows = []; // product_id, unit_id, uom, qty, expiry_date, batch_no, reason, onhand

    /** map[product_id] = array of units [{id,name,code?}] */
    public array $unitsByProduct = [];

    /* المنتجات (سنعيد حسابها في render) */
    public $products;

    protected $listeners = ['deleteConfirmed' => 'removeRow'];

    /* -------------------- Helpers -------------------- */
    private function locale(): string { return app()->getLocale() ?: 'ar'; }
    private function t($value): string
    {
        $loc = $this->locale();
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

    public function mount(): void
    {
        $this->trx_date = now()->toDateString();
        $this->rows = [ $this->blankRow() ];
        $this->rebuildUnitsMap();
    }

    private function blankRow(): array
    {
        return [
            'product_id'  => '',
            'unit_id'     => '',
            'uom'         => '',
            'qty'         => null,
            'expiry_date' => null,
            'batch_no'    => null,
            'reason'      => null,
            'onhand'      => 0.0,
        ];
    }

    /* -------------------- Reactivity -------------------- */
    public function updatedType()            { $this->onWarehouseChanged(); }
    public function updatedWarehouseFromId() { $this->onWarehouseChanged(); }
    public function updatedWarehouseToId()   { $this->onWarehouseChanged(); }

    public function onWarehouseChanged(): void
    {
        $this->sanitizeRowsProductsToWarehouse();
        $this->rebuildUnitsMap();
        $this->refreshAllOnhand();
        // لا حاجة لإعادة تحميل products هنا؛ سنحسبها في render كل مرّة
    }

    public function updated($name, $value): void
    {
        if (preg_match('/^rows\.(\d+)\.(product_id|unit_id|uom)$/', $name, $m)) {
            $i = (int)$m[1];

            if ($m[2] === 'product_id') {
                $pid = (int)$value;
                $this->rebuildUnitsMap([$pid]);
                $first = $pid ? ($this->unitsByProduct[$pid][0] ?? null) : null;
                $this->rows[$i]['unit_id'] = $first ? (int)$first['id'] : '';
                $this->rows[$i]['uom']     = $first ? ($first['code'] ?? $first['name'] ?? '') : '';
            }

            if ($m[2] === 'unit_id') {
                $pid = (int)($this->rows[$i]['product_id'] ?? 0);
                $u   = collect($this->unitsByProduct[$pid] ?? [])->firstWhere('id',(int)$value);
                $this->rows[$i]['uom'] = $u ? ($u['code'] ?? $u['name'] ?? '') : '';
            }

            $this->refreshOnhand($i);
        }
    }

    /* -------------------- Validation -------------------- */
    public function rules(): array
    {
        $allowed   = ['in','out','transfer','direct_add'];
        $hasUnitId = Schema::hasColumn('stock_transaction_lines', 'unit_id');

        return [
            'trx_date' => ['required','date'],
            'type'     => ['required', Rule::in($allowed)],
            'warehouse_from_id' => [
                'nullable',
                Rule::requiredIf(fn() => in_array($this->type,['out','transfer'])),
                'integer','exists:warehouses,id'
            ],
            'warehouse_to_id' => [
                'nullable',
                Rule::requiredIf(fn() => in_array($this->type,['in','transfer','direct_add'])),
                'integer','exists:warehouses,id'
            ],
            'rows'                => ['required','array','min:1'],
            'rows.*.product_id'   => ['required','integer','min:1','exists:products,id'],
            'rows.*.unit_id'      => $hasUnitId ? ['nullable','integer','min:1','exists:unit,id'] : ['nullable'],
            'rows.*.uom'          => ['nullable','string','max:30'],
            'rows.*.qty'          => ['required','numeric','not_in:0'],
            'rows.*.expiry_date'  => ['nullable','date'],
            'rows.*.batch_no'     => ['nullable','string','max:64'],
            'rows.*.reason'       => ['nullable','string','max:64'],
        ];
    }

    /* -------------------- مصادر البيانات -------------------- */

    /** المخزن الفعّال بحسب نوع الحركة */
    private function effectiveWarehouse(): ?int
    {
        return match ($this->type) {
            'in','direct_add' => (int)($this->warehouse_to_id ?? 0),
            'out','transfer'  => (int)($this->warehouse_from_id ?? 0),
            default           => null,
        };
    }

    /** اسم عمود الرصيد في stock_balances */
    private function balanceColumn(): ?string
    {
        $schema = DB::getSchemaBuilder();
        if ($schema->hasColumn('stock_balances','onhand')) return 'onhand';
        if ($schema->hasColumn('stock_balances','quantity')) return 'quantity';
        if ($schema->hasColumn('stock_balances','quantity_in_basic_unit')) return 'quantity_in_basic_unit';
        return null;
    }

    /** الأصناف التي لها رصيد فقط داخل المخزن الفعّال + مربوطة بالمخزن ومسموح بقسمها (لو الجداول موجودة) */
    private function productsWithBalanceForWarehouse(int $warehouseId)
    {
        $schema = DB::getSchemaBuilder();

        $balCol = $this->balanceColumn();
        if (!$balCol) return collect(); // مفيش عمود رصيد => رجّع فاضي

        $q = DB::table('products as p');

        // رصيد المخزن
        if ($schema->hasTable('stock_balances')) {
            $q->join('stock_balances as sb', function($j) use ($warehouseId, $balCol){
                $j->on('sb.product_id','=','p.id')
                  ->where('sb.warehouse_id','=',$warehouseId)
                  ->where("sb.$balCol",'>',0);
            });
        }

        // ربط warehouse_product (لو موجود) والحالة active
        if ($schema->hasTable('warehouse_product')) {
            $q->join('warehouse_product as wp', function($j) use ($warehouseId){
                $j->on('wp.product_id','=','p.id')
                  ->where('wp.warehouse_id','=',$warehouseId)
                  ->where('wp.status','=','active');
            });
        }

        // تقييد الأقسام لو جدول warehouse_category موجود
        if ($schema->hasTable('warehouse_category') && $schema->hasColumn('products','category_id')) {
            $allowedCats = DB::table('warehouse_category')
                ->where('warehouse_id',$warehouseId)
                ->where('status','active')
                ->pluck('category_id')
                ->all();
            if (!empty($allowedCats)) {
                $q->whereIn('p.category_id',$allowedCats);
            }
        }

        if ($schema->hasColumn('products','status')) {
            $q->where('p.status','active');
        }

        $cols = ['p.id','p.name'];
        if ($schema->hasColumn('products','sku'))     $cols[] = 'p.sku';
        if ($schema->hasColumn('products','barcode')) $cols[] = 'p.barcode';

        $rows = $q->groupBy('p.id','p.name', ...(array)array_diff($cols,['p.id','p.name']))
                  ->orderBy('p.name')
                  ->get($cols);

        // ترجمة الحقول (لو JSON)
        return $rows->map(function($p){
            $p->name = $this->t($p->name);
            if (isset($p->sku))     $p->sku     = $this->t($p->sku);
            if (isset($p->barcode)) $p->barcode = $this->t($p->barcode);
            return $p;
        });
    }

    private function sanitizeRowsProductsToWarehouse(): void
    {
        $wid = $this->effectiveWarehouse();
        if (!$wid) {
            foreach ($this->rows as $i => $r) $this->rows[$i] = $this->blankRow();
            return;
        }

        $valid = $this->productsWithBalanceForWarehouse($wid)->pluck('id')->all();
        foreach ($this->rows as $i => $r) {
            if (!empty($r['product_id']) && !in_array((int)$r['product_id'], $valid, true)) {
                $this->rows[$i] = $this->blankRow();
            }
        }
    }

    /* -------------------- وحدات المنتج -------------------- */
    private function rebuildUnitsMap(?array $onlyProductIds = null): void
    {
        $productIds = $onlyProductIds ?? array_values(array_unique(array_map(
            'intval',
            array_filter(array_column($this->rows,'product_id') ?: [])
        )));
        if (empty($productIds)) { return; }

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
                        if (is_array($e)) {
                            $uid = $e['unit_id'] ?? $e['id'] ?? null;
                            if ($uid) $list[] = (int)$uid;
                        } elseif (is_numeric($e)) {
                            $list[] = (int)$e;
                        }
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
        if (empty($allUnitIds)) return;

        $ucols = ['id','name'];
        if ($schema->hasColumn('unit','code')) $ucols[] = 'code';
        $units = DB::table('unit')->whereIn('id',$allUnitIds)->get($ucols)->keyBy('id');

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
            $this->unitsByProduct[$pid] = array_values($arr);
        }
    }

    /* -------------------- الرصيد -------------------- */
    public function refreshOnhand(int $i): void
    {
        $wid = $this->effectiveWarehouse();
        $pid = (int)($this->rows[$i]['product_id'] ?? 0);
        $uom = (string)($this->rows[$i]['uom'] ?? '');
        $this->rows[$i]['onhand'] = $this->getOnhand($wid,$pid,$uom);
    }
    public function refreshAllOnhand(): void
    {
        foreach (array_keys($this->rows) as $i) $this->refreshOnhand($i);
    }
    private function getOnhand(?int $warehouseId, int $productId, string $uom=''): float
    {
        if (!$warehouseId || !$productId) return 0.0;
        if (!DB::getSchemaBuilder()->hasTable('stock_balances')) return 0.0;

        $balCol = $this->balanceColumn();
        if (!$balCol) return 0.0;

        $q = DB::table('stock_balances')
            ->where('warehouse_id',$warehouseId)
            ->where('product_id',$productId);
        if ($uom !== '' && Schema::hasColumn('stock_balances','uom')) $q->where('uom',$uom);

        $row = $q->select($balCol.' as v')->first();
        return (float)($row->v ?? 0.0);
    }

    private function assertNotExceedingOnhand(): void
    {
        if (!in_array($this->type, ['out','transfer'])) return;
        foreach ($this->rows as $i => $r) {
            $qty = (float)($r['qty'] ?? 0);
            $onh = (float)($r['onhand'] ?? 0);
            if ($qty > $onh) $this->addError("rows.$i.qty",'الكمية المُدخلة تتجاوز الرصيد المتاح.');
        }
        if ($this->getErrorBag()->isNotEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages($this->getErrorBag()->toArray());
        }
    }

    /* -------------------- Checks ربط المنتج بالمخزن/القسم -------------------- */
    private function assertProductAllowedInWarehouse(): void
    {
        $wid = $this->effectiveWarehouse();
        if (!$wid) return;

        $schema = DB::getSchemaBuilder();
        $hasWP  = $schema->hasTable('warehouse_product');

        foreach ($this->rows as $i => $r) {
            $pid = (int)($r['product_id'] ?? 0);
            if (!$pid) continue;

            if ($hasWP) {
                $exists = DB::table('warehouse_product')
                    ->where('warehouse_id',$wid)
                    ->where('product_id',$pid)
                    ->where('status','active')
                    ->exists();
                if (!$exists) $this->addError("rows.$i.product_id",'المنتج غير مُسجّل على هذا المخزن.');
            }

            if ($schema->hasTable('warehouse_category') && Schema::hasColumn('products','category_id')) {
                $allowed = DB::table('warehouse_category')
                    ->where('warehouse_id',$wid)->where('status','active')->pluck('category_id')->all();
                if ($allowed) {
                    $pCat = (int) DB::table('products')->where('id',$pid)->value('category_id');
                    if ($pCat && !in_array($pCat,$allowed,true)) {
                        $this->addError("rows.$i.product_id",'قسم المنتج غير مسموح لهذا المخزن.');
                    }
                }
            }
        }

        if ($this->getErrorBag()->isNotEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages($this->getErrorBag()->toArray());
        }
    }

    /* -------------------- حفظ وترحيل -------------------- */
    private function nextTrxNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = 'ST-'.$date.'-';
        $last = DB::table('stock_transactions')
            ->where('trx_no','like',$prefix.'%')
            ->orderByDesc('id')->value('trx_no');
        $seq = 1;
        if ($last && preg_match('/-(\d{4})$/',$last,$m)) $seq = (int)$m[1]+1;
        return $prefix.str_pad((string)$seq,4,'0',STR_PAD_LEFT);
    }

    private function bumpBalance(int $warehouseId, int $productId, string $uom, float $delta): void
    {
        if (!DB::getSchemaBuilder()->hasTable('stock_balances')) return;

        $ins = "INSERT INTO stock_balances (warehouse_id, product_id, uom, onhand, created_at, updated_at)
                VALUES (?, ?, ?, ?, NOW(), NOW())
                ON DUPLICATE KEY UPDATE onhand = onhand + VALUES(onhand), updated_at = NOW()";

        // لو مفيش onhand هنستخدم quantity
        if (!Schema::hasColumn('stock_balances','onhand') && Schema::hasColumn('stock_balances','quantity')) {
            $ins = "INSERT INTO stock_balances (warehouse_id, product_id, uom, quantity, created_at, updated_at)
                    VALUES (?, ?, ?, ?, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity), updated_at = NOW()";
        }

        DB::statement($ins, [$warehouseId, $productId, $uom, $delta]);
    }

    private function applyToBalance(string $type, $fromId, $toId, int $productId, string $uom, float $qty): void
    {
        if (in_array($type, ['in','direct_add'])) {
            if ($toId) $this->bumpBalance((int)$toId, $productId, $uom, +$qty);
        } elseif ($type === 'out') {
            if ($fromId) $this->bumpBalance((int)$fromId, $productId, $uom, -$qty);
        } elseif ($type === 'transfer') {
            if ($fromId) $this->bumpBalance((int)$fromId, $productId, $uom, -$qty);
            if ($toId)   $this->bumpBalance((int)$toId,   $productId, $uom, +$qty);
        }
    }

    public function addRow(): void
    {
        $this->rows[] = $this->blankRow();
        $this->sanitizeRowsProductsToWarehouse();
    }

    public function removeRow($i): void
    {
        unset($this->rows[$i]);
        $this->rows = array_values($this->rows);
    }

    public function save()
    {
        $this->validate();
        if ($this->type === 'transfer' && (int)$this->warehouse_from_id === (int)$this->warehouse_to_id) {
            $this->addError('warehouse_to_id','لا يمكن أن يكون المصدر هو نفسه الوجهة.');
            return;
        }

        $this->sanitizeRowsProductsToWarehouse();
        $this->rebuildUnitsMap();
        $this->refreshAllOnhand();
        $this->assertNotExceedingOnhand();
        $this->assertProductAllowedInWarehouse();

        $hasUnitId = Schema::hasColumn('stock_transaction_lines', 'unit_id');

        DB::beginTransaction();
        try {
            $trx = StockTransaction::create([
                'trx_no'            => $this->nextTrxNumber(),
                'trx_date'          => Carbon::parse($this->trx_date),
                'type'              => $this->type,
                'warehouse_from_id' => $this->warehouse_from_id ?: null,
                'warehouse_to_id'   => $this->warehouse_to_id   ?: null,
                'user_id'           => auth()->id() ?: 1,
                'ref_type'          => null,
                'ref_id'            => null,
                'notes'             => $this->notes,
                'status'            => 'posted',
            ]);

            foreach ($this->rows as $r) {
                $line = [
                    'stock_transaction_id' => $trx->id,
                    'product_id'  => (int)$r['product_id'],
                    'uom'         => (string)($r['uom'] ?? ''),
                    'qty'         => (float)$r['qty'],
                    'reason'      => $r['reason'] ?: null,
                    'expiry_date' => $r['expiry_date'] ? Carbon::parse($r['expiry_date']) : null,
                    'batch_no'    => $r['batch_no'] ?: null,
                ];
                if ($hasUnitId) $line['unit_id'] = $r['unit_id'] ?: null;

                StockTransactionLine::create($line);

                $this->applyToBalance(
                    $this->type,
                    $this->warehouse_from_id,
                    $this->warehouse_to_id,
                    (int)$r['product_id'],
                    (string)($r['uom'] ?? ''),
                    (float)$r['qty']
                );
            }

            DB::commit();
            session()->flash('success','تم حفظ الحركة وترحيل الرصيد.');
            return redirect()->route('inv.trx.index');

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            session()->flash('error','تعذّر الحفظ: '.$e->getMessage());
        }
    }

    /* -------------------- Render -------------------- */
    public function render()
    {
        $warehouses = Warehouse::orderBy('name')->get(['id','name']);

        // حمّل المنتجات عند كل Render حسب المخزن الفعّال وعمود الرصيد المتاح
        $wid = $this->effectiveWarehouse();
        $this->products = $wid ? $this->productsWithBalanceForWarehouse($wid) : collect();

        return view('livewire.inventory.transactions.manage', [
            'warehouses'     => $warehouses,
            'products'       => $this->products,     // منتجات برصيد فقط داخل المخزن الفعّال
            'unitsByProduct' => $this->unitsByProduct,
        ]);
    }
}
