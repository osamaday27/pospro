<?php

namespace App\Http\Livewire\Inventory\Transactions;

use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

// Models
use App\models\inventory\warehouse as Warehouse;
use App\models\inventory\stock_transaction as StockTransaction;
use App\models\inventory\stock_transaction_line as StockTransactionLine;

// Service
use App\Services\Inventory\StockService;

class Manage extends Component
{
    public string $trx_date;
    public string $type = 'out'; // in | out | transfer | direct_add
    public $warehouse_from_id = null;
    public $warehouse_to_id   = null;
    public $notes = null;

    /** @var array<int,array{product_id:int|string,unit_id:int|string,uom:string,qty:float|null,batch_no:?string,expiry_date:?string,reason:?string,onhand:float}> */
    public array $rows = [];

    /** @var array<int,array<int,array{id:int,name:string,code?:?string}>> */
    public array $unitsByProduct = [];

    /** @var array<int,array<int,array{batch_no:?string,expire_date:?string,uom:?string,unit_id:?int,qty:float}>> */
    public array $batchesByProduct = [];

    /** منتجات المخزن الفعّال */
    public $products;

    protected $listeners = ['deleteConfirmed' => 'removeRow'];

    private StockService $stock;

    public function __construct()
    {
        parent::__construct();
        $this->stock = app(StockService::class);
    }

    private function blankRow(): array
    {
        return [
            'product_id'  => '',
            'unit_id'     => '',
            'uom'         => '',
            'qty'         => null,
            'batch_no'    => null,
            'expiry_date' => null,
            'reason'      => null,
            'onhand'      => 0.0,
        ];
    }

    /** حوّل اسم (قد يكون JSON) إلى نص */
    private function resolveNameMixed($val): string
    {
        if (is_string($val) && $val !== '' && $val[0] === '{') {
            $loc = app()->getLocale() ?: 'ar';
            $arr = json_decode($val, true) ?: [];
            return (string)($arr[$loc] ?? ($arr['ar'] ?? ($arr['en'] ?? $val)));
        }
        if (is_array($val)) {
            $loc = app()->getLocale() ?: 'ar';
            return (string)($val[$loc] ?? ($val['ar'] ?? ($val['en'] ?? reset($val))));
        }
        return (string)$val;
    }

    public function mount(): void
    {
        $this->trx_date = now()->toDateString();
        $this->rows = [ $this->blankRow() ];
        $this->rebuildUnitsAndBatches();
    }

    /* -------- Reactivity -------- */
    public function updatedType()            { $this->afterWarehouseChange(); }
    public function updatedWarehouseFromId() { $this->afterWarehouseChange(); }
    public function updatedWarehouseToId()   { $this->afterWarehouseChange(); }

    private function afterWarehouseChange(): void
    {
        $this->sanitizeRowsToWarehouse();
        $this->rebuildUnitsAndBatches();
        $this->refreshAllOnhand();
    }

    public function updated($name, $value): void
    {
        if (preg_match('/^rows\.(\d+)\.(product_id|unit_id|uom|batch_no)$/', $name, $m)) {
            $i = (int)$m[1];

            if ($m[2] === 'product_id') {
                $pid = (int)$value;

                // أعِد تحميل الوحدات/الباتشات للمنتج الحالي فقط
                $this->rebuildUnitsAndBatches([$pid]);

                // اضبط أول وحدة بشكل افتراضي إن وجدت
                $first = $pid ? ($this->unitsByProduct[$pid][0] ?? null) : null;
                $this->rows[$i]['unit_id'] = $first ? (int)$first['id'] : '';
                $this->rows[$i]['uom']     = $first
                    ? (string)($first['code'] ?? $this->resolveNameMixed($first['name'] ?? ''))
                    : '';

                // إعادة ضبط الباتش وتاريخ الصلاحية والرصيد
                $this->rows[$i]['batch_no']    = null;
                $this->rows[$i]['expiry_date'] = null;
                $this->rows[$i]['onhand']      = 0.0;

                $this->refreshOnhand($i);
                return;
            }

            if ($m[2] === 'unit_id') {
                $pid = (int)($this->rows[$i]['product_id'] ?? 0);
                $u   = collect($this->unitsByProduct[$pid] ?? [])->firstWhere('id',(int)$value);
                $this->rows[$i]['uom'] = $u
                    ? (string)($u['code'] ?? $this->resolveNameMixed($u['name'] ?? ''))
                    : '';
                // تغيير الوحدة قد يغيّر الرصيد
                $this->refreshOnhand($i);
                return;
            }

            if ($m[2] === 'uom') {
                // تعديل نص الUOM يدويًا => حدّث الرصيد وفق النص الجديد
                $this->refreshOnhand($i);
                return;
            }

            if ($m[2] === 'batch_no') {
                // عند اختيار باتش: عبّي الصلاحية والرصيد من نفس الباتش ولا تعيد الكتابة بعدها
                $pid  = (int)($this->rows[$i]['product_id'] ?? 0);
                $list = $pid ? ($this->batchesByProduct[$pid] ?? []) : [];
                $sel  = collect($list)->firstWhere('batch_no', (string)$value);

                $this->rows[$i]['expiry_date'] = $sel['expire_date'] ?? null;
                $this->rows[$i]['onhand']      = isset($sel['qty']) ? (float)$sel['qty'] : 0.0;

                // لا تستدعِ refreshOnhand هنا حتى لا نكتب 0 إذا كان uom مختلف
                return;
            }
        }
    }

    /* -------- Validation -------- */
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
            'rows'               => ['required','array','min:1'],
            'rows.*.product_id'  => ['required','integer','min:1','exists:products,id'],
            'rows.*.unit_id'     => $hasUnitId ? ['nullable','integer','min:1','exists:unit,id'] : ['nullable'],
            'rows.*.uom'         => ['nullable','string','max:30'],
            'rows.*.qty'         => ['required','numeric','not_in:0'],
            'rows.*.batch_no'    => ['nullable','string','max:64'],
            'rows.*.expiry_date' => ['nullable','date'],
            'rows.*.reason'      => ['nullable','string','max:64'],
        ];
    }

    /* -------- Data helpers -------- */
    private function effectiveWarehouse(): ?int
    {
        return $this->stock->effectiveWarehouse($this->type, $this->warehouse_from_id, $this->warehouse_to_id);
    }

    private function sanitizeRowsToWarehouse(): void
    {
        $wid = $this->effectiveWarehouse();
        if (!$wid) {
            foreach ($this->rows as $i => $r) $this->rows[$i] = $this->blankRow();
            return;
        }
        $valid = $this->stock->productsWithBalanceForWarehouse($wid)->pluck('id')->all();
        foreach ($this->rows as $i => $r) {
            if (!empty($r['product_id']) && !in_array((int)$r['product_id'], $valid, true)) {
                $this->rows[$i] = $this->blankRow();
            }
        }
    }

    private function rebuildUnitsAndBatches(?array $onlyProductIds = null): void
    {
        $pids = $onlyProductIds ?? array_values(array_unique(array_map(
            'intval', array_filter(array_column($this->rows,'product_id') ?: [])
        )));
        if (empty($pids)) return;

        // وحدات
        $this->unitsByProduct = array_replace($this->unitsByProduct, $this->stock->unitsMapForProducts($pids));

        // باتشات من جدول الرصيد
        $wid = $this->effectiveWarehouse();
        if ($wid) {
            foreach ($pids as $pid) {
                $this->batchesByProduct[$pid] = $this->stock->batchesFromBalance($wid, $pid);
            }
        }
    }

    /* -------- Onhand -------- */
    public function refreshOnhand(int $i): void
    {
        $wid = $this->effectiveWarehouse();
        $pid = (int)($this->rows[$i]['product_id'] ?? 0);
        $uom = (string)($this->rows[$i]['uom'] ?? '');
        $bat = $this->rows[$i]['batch_no'] ?? null;

        if (!$wid || !$pid) {
            $this->rows[$i]['onhand'] = 0.0;
            return;
        }

        $this->rows[$i]['onhand'] = (float)$this->stock->getOnhand($wid, $pid, $uom, $bat);
    }

    public function refreshAllOnhand(): void
    {
        foreach (array_keys($this->rows) as $i) $this->refreshOnhand($i);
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

    private function assertProductAllowedInWarehouse(): void
    {
        $wid = $this->effectiveWarehouse();
        if (!$wid) return;

        if (Schema::hasTable('warehouse_product')) {
            foreach ($this->rows as $i => $r) {
                $pid = (int)($r['product_id'] ?? 0);
                if (!$pid) continue;
                $exists = DB::table('warehouse_product')
                    ->where('warehouse_id',$wid)->where('product_id',$pid)->where('status','active')->exists();
                if (!$exists) $this->addError("rows.$i.product_id",'المنتج غير مُسجّل على هذا المخزن.');
            }
        }

        if ($this->getErrorBag()->isNotEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages($this->getErrorBag()->toArray());
        }
    }

    /* -------- Save -------- */
    private function nextTrxNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = 'ST-'.$date.'-';
        $last = DB::table('stock_transactions')->where('trx_no','like',$prefix.'%')->orderByDesc('id')->value('trx_no');
        $seq = 1;
        if ($last && preg_match('/-(\d{4})$/',$last,$m)) $seq = (int)$m[1]+1;
        return $prefix.str_pad((string)$seq,4,'0',STR_PAD_LEFT);
    }

    private function bumpBalance(int $warehouseId, int $productId, string $uom, float $delta): void
    {
        if (!Schema::hasTable('stock_balances')) return;

        $col  = $this->stock->balanceColumn() ?? 'quantity';
        $ins  = "INSERT INTO stock_balances (warehouse_id, product_id, uom, $col, created_at, updated_at)
                 VALUES (?, ?, ?, ?, NOW(), NOW())
                 ON DUPLICATE KEY UPDATE $col = $col + VALUES($col), updated_at = NOW()";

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

    public function addRow(): void { $this->rows[] = $this->blankRow(); }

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

        $this->sanitizeRowsToWarehouse();
        $this->rebuildUnitsAndBatches();
        $this->refreshAllOnhand();
        $this->assertNotExceedingOnhand();
        $this->assertProductAllowedInWarehouse();

        $hasUnitId = Schema::hasColumn('stock_transaction_lines','unit_id');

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
                    'batch_no'    => $r['batch_no'] ?: null,
                    'expiry_date' => $r['expiry_date'] ? Carbon::parse($r['expiry_date']) : null,
                    'reason'      => $r['reason'] ?: null,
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

    public function render()
    {
        $warehouses = Warehouse::orderBy('name')->get(['id','name']);
        $wid = $this->effectiveWarehouse();
        $this->products = $wid ? $this->stock->productsWithBalanceForWarehouse($wid) : collect();

        return view('livewire.inventory.transactions.manage', [
            'warehouses'       => $warehouses,
            'products'         => $this->products,
            'unitsByProduct'   => $this->unitsByProduct,
            'batchesByProduct' => $this->batchesByProduct,
        ]);
    }
}
