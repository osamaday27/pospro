<?php

namespace App\Http\Livewire\Inventory\Transactions;

use Livewire\Component;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

use App\models\inventory\warehouse       as Warehouse;
use App\models\product\product           as Product;
use App\models\inventory\stock_transaction      as StockTransaction;
use App\models\inventory\stock_transaction_line as StockTransactionLine;

class Edit extends Component
{
    public int $trx_id;

    public $trx_no;
    public $trx_date;
    public $type = 'in'; // in | out | transfer | direct_add
    public $warehouse_from_id = null;
    public $warehouse_to_id   = null;
    public $notes = null;
    public $status = 'posted';

    /** @var array<int, array> */
    public $rows = [];
    /** @var array<int, array<int, array{id:int,name:string,code?:?string}>> */
    public array $unitsByProduct = [];

    protected $listeners = ['deleteConfirmed' => 'removeRow'];

    /* ===================== Helpers للّغة ===================== */
    private function locale(): string { return app()->getLocale() ?: 'ar'; }
    private function t($value): string
    {
        $loc = $this->locale();

        if (is_array($value)) {
            return (string)($value[$loc] ?? $value['ar'] ?? $value['en'] ?? reset($value) ?? '');
        }
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return (string)($decoded[$loc] ?? $decoded['ar'] ?? $decoded['en'] ?? reset($decoded) ?? '');
            }
            return $value;
        }
        return (string)($value ?? '');
    }

    public function mount(int $id): void
    {
        $this->trx_id = $id;

        $trx = StockTransaction::with(['lines','warehouseFrom:id,name','warehouseTo:id,name'])
            ->findOrFail($id);

        $this->trx_no            = $trx->trx_no;
        $this->trx_date          = Carbon::parse($trx->trx_date)->toDateString();
        $this->type              = $trx->type;
        $this->warehouse_from_id = $trx->warehouse_from_id;
        $this->warehouse_to_id   = $trx->warehouse_to_id;
        $this->status            = $trx->status;

        // notes قد تكون JSON/Array/String
        $this->notes = $trx->notes;

        // حمّل السطور إلى rows
        $this->rows = [];
        foreach ($trx->lines as $ln) {
            $this->rows[] = [
                'product_id'  => $ln->product_id,
                'unit_id'     => Schema::hasColumn('stock_transaction_lines','unit_id') ? ($ln->unit_id ?: '') : '',
                'uom'         => $ln->uom ?: '',
                'qty'         => (float)$ln->qty,
                'expiry_date' => $ln->expiry_date ? Carbon::parse($ln->expiry_date)->toDateString() : null,
                'batch_no'    => $ln->batch_no ?: null,
                'reason'      => $ln->reason ?: null,
                'onhand'      => 0.0, // سيُحدّث لاحقاً
            ];
        }

        $this->rebuildUnitsMap();
        $this->refreshAllOnhand();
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

    /* ===================== تغيّر النوع/المخازن ===================== */
    public function updatedType()            { $this->afterWarehouseChange(); }
    public function updatedWarehouseFromId() { $this->afterWarehouseChange(); }
    public function updatedWarehouseToId()   { $this->afterWarehouseChange(); }
    private function afterWarehouseChange(): void
    {
        $this->sanitizeRowsProductsToWarehouse();
        $this->rebuildUnitsMap();
        $this->refreshAllOnhand();
    }

    /* ===================== تحديثات صفية ===================== */
    public function updated($name, $value): void
    {
        if (preg_match('/^rows\.(\d+)\.(product_id|unit_id|uom)$/', $name, $m)) {
            $i = (int)$m[1];

            if ($m[2] === 'product_id') {
                $validProducts = $this->getProductsForCurrentWarehouse()->pluck('id')->all();
                if (!in_array((int)$value, $validProducts, true)) {
                    $this->rows[$i]['product_id'] = '';
                    $this->rows[$i]['unit_id'] = '';
                    $this->rows[$i]['uom'] = '';
                } else {
                    $this->rebuildUnitsMap();
                    $pid   = (int)$value;
                    $list  = $pid ? ($this->unitsByProduct[$pid] ?? []) : [];
                    $first = $list[0] ?? null;

                    $this->rows[$i]['unit_id'] = $first ? (int)$first['id'] : '';
                    $this->rows[$i]['uom']     = $first ? ($first['code'] ?? $first['name'] ?? '') : '';
                }
            }

            if ($m[2] === 'unit_id') {
                $pid  = (int)($this->rows[$i]['product_id'] ?? 0);
                $list = $pid ? ($this->unitsByProduct[$pid] ?? []) : [];
                $u    = collect($list)->firstWhere('id', (int)$value);
                $this->rows[$i]['uom'] = $u ? ($u['code'] ?? $u['name'] ?? '') : '';
            }

            $this->refreshOnhand($i);
        }
    }

    /* ===================== قواعد التحقق ===================== */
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
            'warehouse_to_id'   => [
                'nullable',
                Rule::requiredIf(fn() => in_array($this->type,['in','transfer','direct_add'])),
                'integer','exists:warehouses,id'
            ],

            'status'  => ['required', Rule::in(['draft','posted','cancelled'])],
            'notes'   => ['nullable'],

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

    public function messages(): array
    {
        return [
            'trx_date.required'          => 'يرجى تحديد تاريخ الحركة',
            'trx_date.date'              => 'صيغة تاريخ غير صحيحة',
            'type.required'              => 'اختر نوع الحركة',
            'type.in'                    => 'نوع الحركة غير مسموح',
            'warehouse_from_id.required' => 'اختر مخزن المصدر',
            'warehouse_to_id.required'   => 'اختر مخزن الوجهة',
            'rows.required'              => 'أضِف على الأقل صفًا واحدًا',
            'rows.min'                   => 'أضِف على الأقل صفًا واحدًا',
            'rows.*.product_id.required' => 'اختر الصنف',
            'rows.*.product_id.exists'   => 'الصنف غير موجود',
            'rows.*.qty.required'        => 'أدخل الكمية',
            'rows.*.qty.not_in'          => 'لا يجوز أن تكون الكمية صفرًا',
        ];
    }

    /* ===================== صفوف ===================== */
    public function addRow(): void
    {
        $this->rows[] = $this->blankRow();
        $this->sanitizeRowsProductsToWarehouse();
        $this->rebuildUnitsMap();
    }

    public function removeRow($i): void
    {
        unset($this->rows[$i]);
        $this->rows = array_values($this->rows);
        $this->rebuildUnitsMap();
    }

    /* ===================== Onhand ===================== */
    public function refreshOnhand(int $i): void
    {
        $wid = $this->effectiveWarehouseForOnhand();
        $pid = (int)($this->rows[$i]['product_id'] ?? 0);
        $uom = (string)($this->rows[$i]['uom'] ?? '');
        $this->rows[$i]['onhand'] = $this->getOnhand($wid, $pid, $uom);
    }
    public function refreshAllOnhand(): void
    {
        foreach (array_keys($this->rows) as $i) $this->refreshOnhand($i);
    }

    private function effectiveWarehouseForOnhand(): ?int
    {
        return match ($this->type) {
            'in','direct_add' => (int)($this->warehouse_to_id ?? 0),
            'out','transfer'  => (int)($this->warehouse_from_id ?? 0),
            default           => null,
        };
    }

    private function getOnhand(?int $warehouseId, int $productId, string $uom=''): float
    {
        if (!$warehouseId || !$productId) return 0.0;
        if (!DB::getSchemaBuilder()->hasTable('stock_balances')) return 0.0;

        $q = DB::table('stock_balances')
            ->where('warehouse_id', $warehouseId)
            ->where('product_id',  $productId);

        if ($uom !== '') $q->where('uom', $uom);

        $row = $q->select('onhand')->first();
        return (float)($row->onhand ?? 0.0);
    }

    /* ===================== Notes JSON/نصي ===================== */
    private function normalizeNotes($notes): ?array
    {
        if (is_array($notes)) return ['ar'=> (string)Arr::get($notes,'ar',''), 'en'=> (string)Arr::get($notes,'en','')];
        if (is_string($notes)) {
            $d = json_decode($notes, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($d)) return $this->normalizeNotes($d);
            return ['ar'=> trim($notes), 'en'=> ''];
        }
        return null;
    }

    /* ===================== منتجات المخزن الحالي فقط ===================== */
    private function getProductsForCurrentWarehouse()
    {
        $wid = $this->effectiveWarehouseForOnhand();
        if (!$wid) return collect();
        return $this->getProductsForWarehouse($wid);
    }

    private function getProductsForWarehouse(int $warehouseId)
    {
        $schema = DB::getSchemaBuilder();
        $cols   = ['p.id','p.name'];
        if ($schema->hasColumn('products','code'))     $cols[] = 'p.code';
        if ($schema->hasColumn('products','barcode')) $cols[] = 'p.barcode';

        if ($schema->hasTable('stock_balances')) {
            $rows = DB::table('stock_balances as sb')
                ->join('products as p','p.id','=','sb.product_id')
                ->where('sb.warehouse_id',$warehouseId)
                ->where('sb.onhand','>',0)
                ->when($schema->hasColumn('products','status'), fn($q)=>$q->where('p.status','active'))
                ->groupBy('p.id','p.name', ...(array)array_diff($cols,['p.id','p.name']))
                ->orderBy('p.name')
                ->get($cols);

            return $rows->map(function($p){
                $p->name = $this->t($p->name);
                if (isset($p->code))     $p->code     = $this->t($p->code);
                if (isset($p->barcode)) $p->barcode = $this->t($p->barcode);
                return $p;
            });
        }

        return collect();
    }

    private function sanitizeRowsProductsToWarehouse(): void
    {
        $validIds = $this->getProductsForCurrentWarehouse()->pluck('id')->all();
        foreach ($this->rows as $i => $r) {
            if (!empty($r['product_id']) && !in_array((int)$r['product_id'], $validIds, true)) {
                $this->rows[$i]['product_id'] = '';
                $this->rows[$i]['unit_id'] = '';
                $this->rows[$i]['uom'] = '';
                $this->rows[$i]['onhand'] = 0.0;
            }
        }
    }

    /* ===================== وحدات المنتج (units_matrix / unit_id) مع التعريب ===================== */
    private function rebuildUnitsMap(): void
    {
        $pids = [];
        foreach ($this->rows as $r) if (!empty($r['product_id'])) $pids[] = (int)$r['product_id'];
        $pids = array_values(array_unique($pids));
        $this->unitsByProduct = $this->getUnitsForProductsFromMatrix($pids);
    }

    private function getUnitsForProductsFromMatrix(array $productIds): array
    {
        $productIds = array_values(array_filter(array_unique(array_map('intval', $productIds))));
        $map = [];
        if (empty($productIds)) return $map;

        $schema = DB::getSchemaBuilder();
        $pcols  = ['id'];
        if ($schema->hasColumn('products','units_matrix')) $pcols[] = 'units_matrix';
        if ($schema->hasColumn('products','unit_id'))      $pcols[] = 'unit_id';

        $products = DB::table('products')->whereIn('id', $productIds)->get($pcols);

        $allUnitIds = [];
        $unitsIdsByProduct = [];
        foreach ($products as $p) {
            $list = [];

            if (isset($p->units_matrix) && $p->units_matrix) {
                $raw = json_decode($p->units_matrix, true);
                if (is_array($raw)) {
                    foreach ($raw as $entry) {
                        if (is_array($entry)) {
                            $uid = $entry['unit_id'] ?? $entry['id'] ?? null;
                            if ($uid) $list[] = (int)$uid;
                        } elseif (is_numeric($entry)) {
                            $list[] = (int)$entry;
                        }
                    }
                }
            }

            if (empty($list) && isset($p->unit_id) && $p->unit_id) {
                $list[] = (int)$p->unit_id;
            }

            $list = array_values(array_unique($list));
            $unitsIdsByProduct[(int)$p->id] = $list;
            $allUnitIds = array_merge($allUnitIds, $list);
        }

        $allUnitIds = array_values(array_unique($allUnitIds));
        if (empty($allUnitIds)) { foreach ($productIds as $pid) $map[$pid] = []; return $map; }

        $ucols = ['id','name'];
        if ($schema->hasColumn('unit','code')) $ucols[] = 'code';
        $units = DB::table('unit')->whereIn('id',$allUnitIds)->get($ucols)->keyBy('id');

        foreach ($unitsIdsByProduct as $pid => $uIds) {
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
            $map[$pid] = array_values($arr);
        }

        return $map;
    }

    private function validateUnitsBelongToProducts(): void
    {
        if (!Schema::hasColumn('stock_transaction_lines','unit_id')) return;

        $this->rebuildUnitsMap();

        foreach ($this->rows as $i => $r) {
            $pid = (int)($r['product_id'] ?? 0);
            $uid = (int)($r['unit_id'] ?? 0);
            if ($uid === 0) continue;

            $allowed = collect($this->unitsByProduct[$pid] ?? [])->pluck('id')->all();
            if (!in_array($uid, $allowed, true)) {
                $this->addError("rows.$i.unit_id", 'الوحدة المختارة غير مسجّلة لهذا المنتج.');
            }
        }

        if ($this->getErrorBag()->isNotEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages($this->getErrorBag()->toArray());
        }
    }

    /* ===================== تلاعب الرصيد ===================== */

    /** يزود/ينقص الرصيد مباشرةً (قد تكون القيمة سالبة) */
    private function bumpBalance(int $warehouseId, int $productId, string $uom, float $delta): void
    {
        if (!$warehouseId || !$productId || !DB::getSchemaBuilder()->hasTable('stock_balances')) return;

        $sql = "INSERT INTO stock_balances (warehouse_id, product_id, uom, onhand, created_at, updated_at)
                VALUES (?, ?, ?, ?, NOW(), NOW())
                ON DUPLICATE KEY UPDATE onhand = onhand + VALUES(onhand), updated_at = NOW()";
        DB::statement($sql, [$warehouseId, $productId, $uom, $delta]);
    }

    /** يطبّق أثر الحركة (جديد) */
    private function applyNewBalances(string $type, $fromId, $toId, int $productId, string $uom, float $qty): void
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

    /** يعكس أثر الحركة القديمة بالكامل */
    private function reverseOldBalances(StockTransaction $old): void
    {
        $old->loadMissing('lines:id,stock_transaction_id,product_id,uom,qty');
        foreach ($old->lines as $ln) {
            $pid = (int)$ln->product_id;
            $uom = (string)$ln->uom;
            $qty = (float)$ln->qty;

            if (in_array($old->type, ['in','direct_add'])) {
                if ($old->warehouse_to_id) $this->bumpBalance((int)$old->warehouse_to_id, $pid, $uom, -$qty);
            } elseif ($old->type === 'out') {
                if ($old->warehouse_from_id) $this->bumpBalance((int)$old->warehouse_from_id, $pid, $uom, +$qty);
            } elseif ($old->type === 'transfer') {
                if ($old->warehouse_from_id) $this->bumpBalance((int)$old->warehouse_from_id, $pid, $uom, +$qty);
                if ($old->warehouse_to_id)   $this->bumpBalance((int)$old->warehouse_to_id,   $pid, $uom, -$qty);
            }
        }
    }

    /* ===================== تحقق الرصيد ===================== */
    private function assertNotExceedingOnhand(): void
    {
        if (!in_array($this->type, ['out','transfer'])) return;
        foreach ($this->rows as $i => $r) {
            $qty = (float)($r['qty'] ?? 0);
            $onh = (float)($r['onhand'] ?? 0);
            if ($qty > $onh) $this->addError("rows.$i.qty", 'الكمية المُدخلة تتجاوز الرصيد المتاح.');
        }
        if ($this->getErrorBag()->isNotEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages($this->getErrorBag()->toArray());
        }
    }

    /* ===================== حفظ (تحديث) ===================== */
    public function save()
    {
        $this->validate();

        if ($this->type === 'transfer' && (int)$this->warehouse_from_id === (int)$this->warehouse_to_id) {
            $this->addError('warehouse_to_id','لا يمكن أن يكون المصدر هو نفسه الوجهة.');
            return;
        }

        $this->validateUnitsBelongToProducts();
        $this->refreshAllOnhand();
        $this->assertNotExceedingOnhand();

        $notes = $this->normalizeNotes($this->notes);
        $hasUnitId = Schema::hasColumn('stock_transaction_lines', 'unit_id');

        DB::beginTransaction();
        try {
            $trx = StockTransaction::with('lines')->lockForUpdate()->findOrFail($this->trx_id);

            // 1) اعكس الرصيد القديم
            $this->reverseOldBalances($trx);

            // 2) حدّث الهيدر
            $trx->update([
                'trx_date'          => Carbon::parse($this->trx_date),
                'type'              => $this->type,
                'warehouse_from_id' => $this->warehouse_from_id ?: null,
                'warehouse_to_id'   => $this->warehouse_to_id   ?: null,
                'notes'             => $notes,
                'status'            => $this->status,
                'user_id'           => auth()->id() ?: $trx->user_id,
            ]);

            // 3) مسح السطور القديمة ثم إنشاء الجديدة
            //    (SoftDeletes في الموديل => delete() يكفي)
            foreach ($trx->lines as $ln) $ln->delete();

            foreach ($this->rows as $r) {
                $lineData = [
                    'stock_transaction_id' => $trx->id,
                    'product_id'  => (int)$r['product_id'],
                    'uom'         => $r['uom'] ?: '',
                    'qty'         => (float)$r['qty'],
                    'reason'      => $r['reason'] ?: null,
                    'expiry_date' => $r['expiry_date'] ? Carbon::parse($r['expiry_date']) : null,
                    'batch_no'    => $r['batch_no'] ?: null,
                ];
                if ($hasUnitId) {
                    $lineData['unit_id'] = $r['unit_id'] ?: null;
                }

                $line = StockTransactionLine::create($lineData);

                // 4) طبّق الرصيد الجديد
                $this->applyNewBalances(
                    $this->type,
                    $this->warehouse_from_id,
                    $this->warehouse_to_id,
                    $line->product_id,
                    $line->uom,
                    (float)$line->qty
                );
            }

            DB::commit();
            session()->flash('success','تم تحديث الحركة وترحيل الرصيد.');
            return redirect()->route('inv.trx.index');

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            session()->flash('error','تعذّر الحفظ: '.$e->getMessage());
        }
    }

    /* ===================== Render ===================== */
    public function render()
    {
        $warehouses = Warehouse::orderBy('name')->get(['id','name']);
        $products   = $this->getProductsForCurrentWarehouse();

        return view('livewire.inventory.transactions.edit', [
            'warehouses'     => $warehouses,
            'products'       => $products,
            'unitsByProduct' => $this->unitsByProduct,
        ]);
    }
}
