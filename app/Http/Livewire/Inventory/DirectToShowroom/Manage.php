<?php

namespace App\Http\Livewire\Inventory\DirectToShowroom;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

// Models
use App\models\inventory\warehouse as Warehouse;
use App\models\product\product   as Product;
use App\models\supplier\supplier as Supplier;
use App\models\unit\unit         as Unit;

class Manage extends Component
{
    public string $movement_date;
    public $warehouse_id = null;
    public $supplier_id  = null;
    public ?string $invoice_no = null;
    public ?string $manual_ref = null;
    public ?string $notes      = null;

    /** صفوف الإدخال */
    public array $rows = [];

    /** قوائم */
    public $warehouses = [];
    public $suppliers  = [];

    /** 👇 نخزن المنتجات كمصفوفة Arrays (وليس Collection ولا stdClass) */
    public array $products = [];

    /** وحدات النظام كلها */
    public array $allUnits = [];

    /** خيارات الوحدات لكل صف */
    public array $unitsOptions = [];

    private bool $onlyWithBalance = false;

    protected function rules()
    {
        $whRule  = Rule::exists((new Warehouse)->getTable(),'id');
        $supRule = Rule::exists((new Supplier)->getTable(),'id');
        $prodRule= Rule::exists((new Product)->getTable(),'id');
        $unitRule= Rule::exists((new Unit)->getTable(),'id');

        return [
            'movement_date'      => ['required','date'],
            'warehouse_id'       => ['required',$whRule],
            'supplier_id'        => ['nullable',$supRule],
            'invoice_no'         => ['nullable','string','max:50'],
            'manual_ref'         => ['nullable','string','max:50'],
            'notes'              => ['nullable','string','max:2000'],

            'rows'               => ['required','array','min:1'],
            'rows.*.product_id'  => ['required',$prodRule],
            'rows.*.unit_id'     => ['required',$unitRule],
            'rows.*.qty'         => ['required','numeric','min:0.0001'],

            'rows.*.expiry_date' => ['nullable','date'],
            'rows.*.batch_no'    => ['nullable','string','max:60'],
            'rows.*.uom'         => ['nullable','string','max:50'],
            'rows.*.cost_price'  => ['nullable','numeric','min:0'],
            'rows.*.sale_price'  => ['nullable','numeric','min:0'],
        ];
    }

    protected $messages = [
        'movement_date.required' => 'برجاء إدخال تاريخ الحركة',
        'warehouse_id.required'  => 'اختر المخزن',
        'rows.required'          => 'أضف صفًا واحدًا على الأقل',
        'rows.*.product_id.required' => 'اختر الصنف',
        'rows.*.unit_id.required'    => 'اختر الوحدة',
        'rows.*.qty.min'             => 'الكمية يجب أن تكون أكبر من صفر',
    ];

    public function mount(): void
    {
        $this->movement_date = now()->toDateString();

        $this->warehouses = Warehouse::orderBy('name')->get(['id','name']);
        $this->suppliers  = Supplier::orderBy('name')->get(['id','name']);

        $this->products   = []; // تُحمّل بعد اختيار المخزن

        // وحدات النظام
        $hasCode = DB::getSchemaBuilder()->hasColumn('unit','code');
        $cols    = $hasCode ? ['id','name','code'] : ['id','name'];
        $this->allUnits = Unit::orderBy('name')->get($cols)->map(function($u) use($hasCode){
            return [
                'id'   => (int)$u->id,
                'name' => (string)$u->name,
                'code' => $hasCode ? ($u->code ?? null) : null,
            ];
        })->values()->all();

        // أول صف
        $this->rows = [$this->blankRow()];
        $this->unitsOptions = [0 => $this->allUnits];
    }

    private function blankRow(): array
    {
        return [
            'product_id'  => null,
            'unit_id'     => null,
            'qty'         => 1,
            'uom'         => null,
            'expiry_date' => null,
            'batch_no'    => null,
            'cost_price'  => null,
            'sale_price'  => null,
            'onhand'      => 0,
            'reason'      => 'direct_add',
        ];
    }

    public function addRow(): void
    {
        $this->rows[] = $this->blankRow();
        $this->unitsOptions[] = $this->allUnits;
    }

    public function removeRow($index): void
    {
        unset($this->rows[$index], $this->unitsOptions[$index]);
        $this->rows = array_values($this->rows);
        $this->unitsOptions = array_values($this->unitsOptions);

        if (empty($this->rows)) {
            $this->rows = [$this->blankRow()];
            $this->unitsOptions = [0 => $this->allUnits];
        }
    }

    public function resetForm(): void
    {
        $this->mount();
    }
public function warehouseChanged($val): void
{
    $this->warehouse_id = (int)$val;
    $this->loadProductsForWarehouse($this->warehouse_id);

    // تصفية الصفوف من منتجات غير مرتبطة
    $validIds = array_column($this->products, 'id');
    foreach ($this->rows as $i => $r) {
        if (!empty($r['product_id']) && !in_array((int)$r['product_id'], $validIds, true)) {
            $this->rows[$i]['product_id'] = null;
            $this->rows[$i]['unit_id']    = null;
            $this->rows[$i]['uom']        = null;
        }
    }

    // 🔔 أرسل إشعار للواجهة لتعيد تهيئة Select2
    $this->dispatchBrowserEvent('products-updated');
}



    private function loadProductsForWarehouse(int $warehouseId): void
    {
        if (!$warehouseId) { $this->products = []; return; }

        $schema = DB::getSchemaBuilder();
        $q = DB::table('warehouse_product as wp')
            ->join('products as p','p.id','=','wp.product_id')
            ->where('wp.warehouse_id',$warehouseId)
            ->where('wp.status','active');

        if ($schema->hasColumn('products','status')) {
            $q->where('p.status','active');
        }

        if ($schema->hasTable('warehouse_category') && $schema->hasColumn('products','category_id')) {
            $allowedCats = DB::table('warehouse_category')
                ->where('warehouse_id',$warehouseId)
                ->where('status','active')
                ->pluck('category_id')->all();
            if (!empty($allowedCats)) {
                $q->whereIn('p.category_id',$allowedCats);
            }
        }

        if ($this->onlyWithBalance && $schema->hasTable('stock_balances')) {
            $q->join('stock_balances as sb', function($j) use ($warehouseId){
                $j->on('sb.product_id','=','p.id')
                  ->where('sb.warehouse_id',$warehouseId)
                  ->where('sb.onhand','>',0);
            });
        }

        $cols = ['p.id','p.name','p.unit_id','p.units_matrix','p.sale_unit_key'];
        if ($schema->hasColumn('products','sku'))     $cols[] = 'p.sku';
        if ($schema->hasColumn('products','barcode')) $cols[] = 'p.barcode';

        // 👇 نحول النتائج إلى Arrays (حتى لا تتحول في Livewire بشكل غير متوقع)
        $this->products = $q->orderBy('p.name')
            ->get($cols)
            ->map(fn($r) => (array)$r)
            ->toArray();
    }

    /* ================== ربط وحدات المنتج ================== */
    private function matrixFrom($raw): array
    {
        if (is_array($raw)) return $raw;
        if (is_string($raw) && $raw !== '') {
            $j = json_decode($raw,true);
            return is_array($j) ? $j : [];
        }
        return [];
    }

    private function unitNameById($unitId): ?string
    {
        if (!$unitId) return null;
        foreach ($this->allUnits as $u) {
            if ((int)$u['id'] === (int)$unitId) return (string)$u['name'];
        }
        $u = Unit::find($unitId);
        return $u?->name;
    }

    private function unitIdByName(?string $name): ?int
    {
        if (!$name) return null;
        foreach ($this->allUnits as $u) {
            if (mb_strtolower($u['name']) === mb_strtolower($name)) return (int)$u['id'];
        }
        $u = Unit::where('name',$name)->first();
        return $u?->id;
    }

    private function unitsForProduct(int $productId): array
    {
        $list = []; $defaultId = null;

        $product = collect($this->products)->firstWhere('id',$productId); // ← Array
        if (!$product) return ['list'=>$this->allUnits,'defaultId'=>null];

        // الوحدة الأساسية
        if (!empty($product['unit_id'])) {
            $uid = (int)$product['unit_id'];
            $uname = $this->unitNameById($uid);
            if ($uname) $list[$uid] = ['id'=>$uid,'name'=>$uname,'code'=>null];
        }

        // مصفوفة الوحدات
        $matrix = $this->matrixFrom($product['units_matrix'] ?? []);
        foreach (['minor','middle','major'] as $k) {
            if (!array_key_exists($k,$matrix)) continue;
            $e = $matrix[$k]; $uid=null; $uname=null;

            if (is_array($e)) {
                $uid   = $e['unit_id'] ?? $e['id'] ?? null;
                $uname = $e['name'] ?? $e['unit'] ?? $e['text'] ?? null;
                if (!$uid && $uname) $uid = $this->unitIdByName($uname);
                if ($uid && !$uname) $uname = $this->unitNameById($uid);
            } elseif (is_numeric($e)) {
                $uid = (int)$e; $uname = $this->unitNameById($uid);
            } elseif (is_string($e)) {
                $uid = $this->unitIdByName($e); $uname = $uid ? $this->unitNameById($uid) : $e;
            }

            if ($uid && $uname) $list[$uid] = ['id'=>$uid,'name'=>$uname,'code'=>null];
        }

        // اختيار الافتراضي من sale_unit_key (إن وجد)
        $saleKey = $product['sale_unit_key'] ?? null;
        if ($saleKey && isset($matrix[$saleKey])) {
            $def = is_array($matrix[$saleKey])
                ? ($matrix[$saleKey]['unit_id'] ?? $matrix[$saleKey]['id'] ?? ($matrix[$saleKey]['name'] ?? $matrix[$saleKey]['unit'] ?? null))
                : $matrix[$saleKey];
            $defaultId = is_numeric($def) ? (int)$def : $this->unitIdByName($def);
        }

        $units = array_values($list);
        if (empty($units)) return ['list'=>$this->allUnits,'defaultId'=>null];

        $validIds = array_column($units,'id');
        if (!$defaultId || !in_array($defaultId,$validIds,true)) $defaultId = $units[0]['id'];

        return ['list'=>$units,'defaultId'=>$defaultId];
    }

    public function updated($name, $value): void
    {
        if (preg_match('/^rows\.(\d+)\.product_id$/',$name,$m)) {
            $this->refreshUnits((int)$m[1]);
        }
        if (preg_match('/^rows\.(\d+)\.unit_id$/',$name,$m)) {
            $idx = (int)$m[1];
            $this->rows[$idx]['uom'] = $this->unitNameById($this->rows[$idx]['unit_id']);
        }
    }

    public function refreshUnits(int $index): void
    {
        $pid = (int)($this->rows[$index]['product_id'] ?? 0);
        $res = $this->unitsForProduct($pid);
        $this->unitsOptions[$index] = $res['list'];

        $currentUnitId = $this->rows[$index]['unit_id'] ?? null;
        $validIds = array_column($res['list'],'id');
        if (!$currentUnitId || !in_array((int)$currentUnitId,$validIds,true)) {
            $this->rows[$index]['unit_id'] = $res['defaultId'];
        }
        $this->rows[$index]['uom'] = $this->unitNameById($this->rows[$index]['unit_id']);
    }

    private function assertUnitBelongsToProduct(): void
    {
        foreach ($this->rows as $i => $r) {
            $pid = (int)($r['product_id'] ?? 0);
            $uid = (int)($r['unit_id'] ?? 0);
            if (!$pid || !$uid) continue;
            $valid = array_column($this->unitsForProduct($pid)['list'],'id');
            if (!in_array($uid,$valid,true)) {
                $this->addError("rows.$i.unit_id",'الوحدة المختارة غير مرتبطة بهذا الصنف.');
            }
        }
        if ($this->getErrorBag()->isNotEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages($this->getErrorBag()->toArray());
        }
    }

    /* ========================= الحفظ + الرصيد ========================= */
    private function fitString(string $table, string $column, ?string $value): ?string
    {
        $meta = DB::table('information_schema.COLUMNS')
            ->select('CHARACTER_MAXIMUM_LENGTH')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', $column)
            ->first();

        if (!$value || !$meta || !$meta->CHARACTER_MAXIMUM_LENGTH) return $value;
        return mb_substr($value, 0, (int)$meta->CHARACTER_MAXIMUM_LENGTH);
    }

    private function makeTrxNo(string $date, string $prefix='IN'): string
    {
        $day  = Carbon::parse($date)->format('Ymd');
        $base = $prefix.'-'.$day.'-';
        $last = DB::table('stock_transactions')
            ->where('trx_no','like',$base.'%')
            ->orderBy('trx_no','desc')
            ->value('trx_no');

        $seq  = 1;
        if ($last && preg_match('/(\d{3,})$/',$last,$m)) $seq = (int)$m[1] + 1;
        return $base.str_pad((string)$seq,4,'0',STR_PAD_LEFT);
    }

    public function save()
    {
        $data = $this->validate();
        $this->assertUnitBelongsToProduct();

        DB::transaction(function () use ($data) {
            $trxId = DB::table('stock_transactions')->insertGetId([
                'trx_no'          => $this->makeTrxNo($data['movement_date'],'IN'),
                'trx_date'        => Carbon::parse($data['movement_date'])->format('Y-m-d'),
                'warehouse_to_id' => $data['warehouse_id'],
                'type'            => 'adjustment',   // متوافق مع ENUM لديك
                'user_id'         => auth()->id(),
                'ref_type'        => !empty($data['supplier_id']) ? 'supplier' : null,
                'ref_id'          => !empty($data['supplier_id']) ? $data['supplier_id'] : null,
                'notes'           => $this->fitString('stock_transactions','notes',$data['notes'] ?? null),
                'status'          => 'posted',
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            $lines = [];
            foreach ($data['rows'] as $r) {
                $lines[] = [
                    'stock_transaction_id' => $trxId,
                    'product_id'  => $r['product_id'],
                    'unit_id'     => $r['unit_id'] ?? null,
                    'qty'         => $r['qty'],
                    'batch_no'    => $r['batch_no'] ?? null,
                    'expiry_date' => $r['expiry_date'] ?? null,
                    'reason'      => $this->fitString('stock_transaction_lines','reason','direct_add'),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }
            if ($lines) {
                DB::table('stock_transaction_lines')->insert($lines);
            }

            $this->applyBalances($trxId);
        });

        session()->flash('success','تم الحفظ بنجاح');
        return $this->goToWarehouses();
    }

    private function applyBalances(int $trxId): void
    {
        $trx = DB::table('stock_transactions')->select('id','warehouse_to_id')->where('id',$trxId)->first();
        if (!$trx) return;

        $lines = DB::table('stock_transaction_lines')
            ->select('product_id','qty','unit_id','batch_no','expiry_date')
            ->where('stock_transaction_id',$trxId)->get();

        foreach ($lines as $line) {
            DB::statement('
                INSERT INTO stock_balances
                    (warehouse_id, product_id, unit_id, batch_no, expire_date, quantity, quantity_in_basic_unit, created_at, updated_at)
                VALUES
                    (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                ON DUPLICATE KEY UPDATE
                    quantity = quantity + VALUES(quantity),
                    quantity_in_basic_unit = quantity_in_basic_unit + VALUES(quantity_in_basic_unit),
                    updated_at = NOW()
            ', [
                (int)$trx->warehouse_to_id,
                (int)$line->product_id,
                (int)($line->unit_id ?? 0) ?: null,
                $line->batch_no ?: null,
                $line->expiry_date ?: null,
                (float)$line->qty,
                (float)$line->qty,
            ]);
        }
    }

    private function goToWarehouses()
    {
        foreach (['inventory.warehouses.index','warehouses.index','inventory.warehouses','warehouses.list'] as $name) {
            if (Route::has($name)) return redirect()->route($name);
        }
        $loc = app()->getLocale();
        return redirect()->to(url(($loc?"/$loc":'').'/inventory/warehouses'));
    }

    public function render()
    {
        return view('livewire.inventory.direct-to-showroom.manage');
    }
}
