<?php

namespace App\Http\Livewire\Inventory\Transactions;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;
use Carbon\Carbon;

// Models
use App\models\inventory\warehouse       as Warehouse;
use App\models\inventory\stock_transaction      as StockTransaction;
use App\models\inventory\stock_transaction_line as StockTransactionLine;

class Manage extends Component
{
    public $trx_date;
    public $type = 'out'; // in | out | transfer | direct_add
    public $warehouse_from_id = null;
    public $warehouse_to_id   = null;
    public $notes = null;

    /** @var array<int, array> rows: product_id, unit_id?, uom, qty, expiry_date, batch_no, reason, onhand */
    public $rows = [];

    /** map[product_id] = list of ['id','name','code?'] للـ unit */
    public array $unitsByProduct = [];

    protected $listeners = ['deleteConfirmed' => 'removeRow'];

    /* ===================== i18n helpers ===================== */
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

    /* ===================== Reactivity ===================== */
    public function updatedType()            { $this->afterWarehouseChange(); }
    public function updatedWarehouseFromId() { $this->afterWarehouseChange(); }
    public function updatedWarehouseToId()   { $this->afterWarehouseChange(); }

    private function afterWarehouseChange(): void
    {
        $this->sanitizeRowsProductsToWarehouse();
        $this->rebuildUnitsMap();
        $this->refreshAllOnhand();
    }

    public function updated($name, $value): void
    {
        if (preg_match('/^rows\.(\d+)\.(product_id|unit_id|uom)$/', $name, $m)) {
            $i = (int)$m[1];

            if ($m[2] === 'product_id') {
                $wid = $this->effectiveWarehouse();
                if (!$wid) {
                    $this->rows[$i]['product_id'] = '';
                    $this->addError('warehouse_required','اختر المخزن أولًا.');
                    return;
                }

                $validProducts = $this->getProductsWithOnhand($wid)->pluck('id')->all();
                if (!in_array((int)$value, $validProducts, true)) {
                    $this->rows[$i] = $this->blankRow();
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

    /* ===================== Validation ===================== */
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
                Rule::requiredIf(fn() => in_array($this->type,['in','transfer','direct_add'])) ,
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

    public function messages(): array
    {
        return [
            'trx_date.required'          => 'يرجى تحديد تاريخ الحركة',
            'type.required'              => 'اختر نوع الحركة',
            'warehouse_from_id.required' => 'اختر مخزن المصدر',
            'warehouse_to_id.required'   => 'اختر مخزن الوجهة',
            'rows.required'              => 'أضف على الأقل صفًا واحدًا',
            'rows.*.product_id.required' => 'اختر الصنف',
            'rows.*.qty.required'        => 'أدخل الكمية',
            'rows.*.qty.not_in'          => 'لا يجوز أن تكون الكمية صفرًا',
        ];
    }

    /* ===================== Rows ops ===================== */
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
        $wid = $this->effectiveWarehouse();
        $pid = (int)($this->rows[$i]['product_id'] ?? 0);
        $uom = (string)($this->rows[$i]['uom'] ?? '');
        $this->rows[$i]['onhand'] = $this->getOnhand($wid, $pid, $uom);
    }

    public function refreshAllOnhand(): void
    {
        foreach (array_keys($this->rows) as $i) $this->refreshOnhand($i);
    }

    private function effectiveWarehouse(): ?int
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

        // الرصيد الفعلي: COALESCE بين onhand و quantity_in_basic_unit
        $row = $q->selectRaw('COALESCE(onhand, quantity_in_basic_unit, 0) AS onhand')->first();

        return (float)($row->onhand ?? 0.0);
    }

    /* ===================== Products with balance (>0) ===================== */
    private function getProductsWithOnhand(int $warehouseId)
    {
        $schema = DB::getSchemaBuilder();
        $cols = ['p.id','p.name'];
        if ($schema->hasColumn('products','sku'))     $cols[] = 'p.sku';
        if ($schema->hasColumn('products','barcode')) $cols[] = 'p.barcode';

        $rows = DB::table('stock_balances as sb')
            ->join('products as p','p.id','=','sb.product_id')
            ->where('sb.warehouse_id', $warehouseId)
            ->whereRaw('COALESCE(sb.onhand, sb.quantity_in_basic_unit, 0) > 0')
            ->when($schema->hasColumn('products','status'), fn($q)=>$q->where('p.status','active'))
            ->groupBy('p.id','p.name', ...(array)array_diff($cols,['p.id','p.name']))
            ->orderBy('p.name')
            ->get($cols);

        return $rows->map(function($p){
            $p->name = $this->t($p->name);
            if (isset($p->sku))     $p->sku     = $this->t($p->sku);
            if (isset($p->barcode)) $p->barcode = $this->t($p->barcode);
            return $p;
        });
    }

    private function productsForCurrentWarehouse()
    {
        $wid = $this->effectiveWarehouse();
        if (!$wid) return collect();
        return $this->getProductsWithOnhand($wid);
    }

    private function sanitizeRowsProductsToWarehouse(): void
    {
        $wid = $this->effectiveWarehouse();
        if (!$wid) {
            foreach ($this->rows as $i => $r) {
                $this->rows[$i] = $this->blankRow();
            }
            return;
        }

        $valid = $this->getProductsWithOnhand($wid)->pluck('id')->all();
        foreach ($this->rows as $i => $r) {
            if (!empty($r['product_id']) && !in_array((int)$r['product_id'], $valid, true)) {
                $this->rows[$i] = $this->blankRow();
            }
        }
    }

    /* ===================== Units (from products.units_matrix / unit_id) ===================== */
    private function rebuildUnitsMap(): void
    {
        $pids = [];
        foreach ($this->rows as $r) if (!empty($r['product_id'])) $pids[] = (int)$r['product_id'];
        $pids = array_values(array_unique($pids));
        $this->unitsByProduct = $this->getUnitsForProducts($pids);
    }

    private function getUnitsForProducts(array $productIds): array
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
        $byProduct  = [];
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
            $byProduct[(int)$p->id] = $list;
            $allUnitIds = array_merge($allUnitIds, $list);
        }

        $allUnitIds = array_values(array_unique($allUnitIds));
        if (empty($allUnitIds)) { foreach ($productIds as $pid) $map[$pid] = []; return $map; }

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

    /* ===================== Balances & Save ===================== */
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
        if (!$warehouseId || !$productId || !DB::getSchemaBuilder()->hasTable('stock_balances')) return;

        $sql = "INSERT INTO stock_balances (warehouse_id, product_id, uom, onhand, created_at, updated_at)
                VALUES (?, ?, ?, ?, NOW(), NOW())
                ON DUPLICATE KEY UPDATE onhand = onhand + VALUES(onhand), updated_at = NOW()";
        DB::statement($sql, [$warehouseId, $productId, $uom, $delta]);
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

        $hasUnitId = Schema::hasColumn('stock_transaction_lines', 'unit_id');
        $notes = $this->normalizeNotes($this->notes);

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
                'notes'             => $notes,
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

    /* ===================== Render ===================== */
    public function render()
    {
        $warehouses = Warehouse::orderBy('name')->get(['id','name']);
        $products   = $this->productsForCurrentWarehouse(); // منتجات ذات رصيد فقط في المخزن الفعّال

        return view('livewire.inventory.transactions.manage', [
            'warehouses'     => $warehouses,
            'products'       => $products,
            'unitsByProduct' => $this->unitsByProduct,
        ]);
    }
}
