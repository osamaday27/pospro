<?php

namespace App\Http\Livewire\Inventory\DirectToShowroom;

use App\models\inventory\warehouse as Warehouse;
use App\models\product\product as Product;
use App\models\supplier\supplier as Supplier;
use App\models\unit\unit as Unit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Manage extends Component
{
    // ===== Header =====
    public $movement_date;

    public $warehouse_id;

    public $supplier_id;

    public $invoice_no;

    public $manual_ref;

    public $notes;

    // ===== Rows =====
    public $rows = []; // [{product_id, unit_id, qty, uom, expiry_date, batch_no, ...}]

    // ===== Lists / caches =====
    public $warehouses = [];

    public $suppliers = [];

    public $products = [];   // سنحمّل معه الحقول (id,name,unit_id,units_matrix,sale_unit_key)

    public $allUnits = [];   // [['id'=>..,'name'=>..], ...] من جدول unit

    public $unitsOptions = []; // [rowIndex => [['id','name'], ...]]

    /* ========================= Validation ========================= */
    protected function rules()
    {
        $whRule = Rule::exists((new Warehouse)->getTable(), 'id');
        $supRule = Rule::exists((new Supplier)->getTable(), 'id');
        $prodRule = Rule::exists((new Product)->getTable(), 'id');
        $unitRule = Rule::exists((new Unit)->getTable(), 'id');

        return [
            'movement_date' => ['required', 'date'],
            'warehouse_id' => ['required', $whRule],
            'supplier_id' => ['nullable', $supRule],
            'invoice_no' => ['nullable', 'string', 'max:50'],
            'manual_ref' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],

            'rows' => ['required', 'array', 'min:1'],
            'rows.*.product_id' => ['required', $prodRule],
            'rows.*.unit_id' => ['required', $unitRule],
            'rows.*.qty' => ['required', 'numeric', 'min:0.0001'],

            // UI-only
            'rows.*.expiry_date' => ['nullable', 'date'],
            'rows.*.batch_no' => ['nullable', 'string', 'max:60'],
            'rows.*.cost_price' => ['nullable', 'numeric', 'min:0'],
            'rows.*.sale_price' => ['nullable', 'numeric', 'min:0'],
            'rows.*.uom' => ['nullable', 'string', 'max:50'],
        ];
    }

    protected $messages = [
        'movement_date.required' => 'برجاء إدخال تاريخ الحركة',
        'warehouse_id.required' => 'اختر المخزن',
        'rows.required' => 'أضف صفًا واحدًا على الأقل',
        'rows.*.product_id.required' => 'اختر الصنف',
        'rows.*.unit_id.required' => 'اختر الوحدة',
        'rows.*.qty.min' => 'الكمية يجب أن تكون أكبر من صفر',
    ];

    public function mount()
    {
        $this->movement_date = now()->toDateString();

        $this->warehouses = Warehouse::query()->orderBy('name')->get(['id', 'name']);
        $this->suppliers = Supplier::query()->orderBy('name')->get(['id', 'name']);

        // حمّل المنتجات مع حقول الوحدات المطلوبة
        $this->products = Product::query()
            ->orderBy('name')
            ->get(['id', 'name', 'unit_id', 'units_matrix', 'sale_unit_key']);

        // جدول الوحدات اسمه unit (مش units)
        $this->allUnits = Unit::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($u) => ['id' => (int) $u->id, 'name' => (string) $u->name])
            ->values()->all();

        // أول صف
        $this->rows = [$this->blankRow()];
        $this->unitsOptions = [0 => $this->allUnits];
    }

    private function blankRow(): array
    {
        return [
            'product_id' => null,
            'unit_id' => null,
            'qty' => 1,
            'uom' => null,
            'expiry_date' => null,
            'batch_no' => null,
            'cost_price' => null,
            'sale_price' => null,
            'onhand' => 0,
            'reason' => 'direct_add',
        ];
    }

    public function addRow()
    {
        $this->rows[] = $this->blankRow();
        $this->unitsOptions[] = $this->allUnits;
    }

    public function removeRow($index)
    {
        unset($this->rows[$index], $this->unitsOptions[$index]);
        $this->rows = array_values($this->rows);
        $this->unitsOptions = array_values($this->unitsOptions);
        if (empty($this->rows)) {
            $this->rows = [$this->blankRow()];
            $this->unitsOptions = [0 => $this->allUnits];
        }
    }

    public function resetForm()
    {
        $this->mount();
    }

    /* ====================== Units logic from products table ====================== */

    /** يحوّل units_matrix لأي Array آمنة (array | json string | null) */
    private function matrixFrom($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /** اسم الوحدة من الكاش */
    private function unitNameById($unitId): ?string
    {
        if (! $unitId) {
            return null;
        }
        foreach ($this->allUnits as $u) {
            if ((int) $u['id'] === (int) $unitId) {
                return (string) $u['name'];
            }
        }
        $u = Unit::find($unitId);

        return $u?->name;
    }

    /** ابحث عن ID بالاسم (لو الـ matrix حفظت أسماء فقط) */
    private function unitIdByName(?string $name): ?int
    {
        if (! $name) {
            return null;
        }
        foreach ($this->allUnits as $u) {
            if (mb_strtolower($u['name']) === mb_strtolower($name)) {
                return (int) $u['id'];
            }
        }
        $u = Unit::where('name', $name)->first();

        return $u?->id;
    }

    /**
     * رجّع وحدات الصنف من:
     * - products.unit_id (الأساسية)
     * - products.units_matrix (minor/middle/major) مع unit_id أو name
     * وحدات مرجّعة بالشكل: ['list' => [['id','name'], ...], 'defaultId' => <int|null>]
     */
    private function unitsForProduct(int $productId): array
    {
        $list = [];
        $defaultId = null;

        $product = collect($this->products)->firstWhere('id', $productId);
        if (! $product) {
            return ['list' => $this->allUnits, 'defaultId' => null];
        }

        // 1) الوحدة الأساسية
        if (! empty($product->unit_id)) {
            $uid = (int) $product->unit_id;
            $uname = $this->unitNameById($uid);
            if ($uname) {
                $list[$uid] = ['id' => $uid, 'name' => $uname];
            }
        }

        // 2) units_matrix — Array أو JSON
        $matrix = $this->matrixFrom($product->units_matrix);
        $keys = ['minor', 'middle', 'major'];

        if ($matrix) {
            foreach ($keys as $k) {
                if (! array_key_exists($k, $matrix)) {
                    continue;
                }
                $entry = $matrix[$k];

                $uid = null;
                $uname = null;

                if (is_array($entry)) {
                    // محاولات: unit_id | id | name | unit | text
                    $uid = $entry['unit_id'] ?? $entry['id'] ?? null;
                    $uname = $entry['name'] ?? $entry['unit'] ?? $entry['text'] ?? null;

                    if (! $uid && $uname) {
                        $uid = $this->unitIdByName($uname);
                    }
                    if ($uid && ! $uname) {
                        $uname = $this->unitNameById($uid);
                    }
                } elseif (is_numeric($entry)) {
                    $uid = (int) $entry;
                    $uname = $this->unitNameById($uid);
                } elseif (is_string($entry)) {
                    $uid = $this->unitIdByName($entry);
                    $uname = $uid ? $this->unitNameById($uid) : $entry;
                }

                if ($uid && $uname) {
                    $list[$uid] = ['id' => $uid, 'name' => $uname];
                }
            }
        }

        // 3) اختر الافتراضي من sale_unit_key لو متاح
        $saleKey = $product->sale_unit_key ?? null;
        if ($saleKey && isset($matrix[$saleKey])) {
            $entry = $matrix[$saleKey];
            $def = null;
            if (is_array($entry)) {
                $def = $entry['unit_id'] ?? $entry['id'] ?? ($entry['name'] ?? $entry['unit'] ?? null);
            } else {
                $def = $entry;
            }
            if (is_numeric($def)) {
                $defaultId = (int) $def;
            } elseif (is_string($def)) {
                $defaultId = $this->unitIdByName($def);
            }
        }

        $units = array_values($list);

        // fallback: لو مفيش ربط للصنف ارجع كل الوحدات
        if (empty($units)) {
            return ['list' => $this->allUnits, 'defaultId' => null];
        }

        // لو الافتراضي مش ضمن القائمة اختَر أول عنصر
        $validIds = array_column($units, 'id');
        if (! $defaultId || ! in_array($defaultId, $validIds, true)) {
            $defaultId = $units[0]['id'];
        }

        return ['list' => $units, 'defaultId' => $defaultId];
    }

    /** عند تغيير المنتج/الوحدة */
    public function updated($name, $value)
    {
        if (preg_match('/^rows\.(\d+)\.product_id$/', $name, $m)) {
            $this->refreshUnits((int) $m[1]);
        }
        if (preg_match('/^rows\.(\d+)\.unit_id$/', $name, $m)) {
            $idx = (int) $m[1];
            $this->rows[$idx]['uom'] = $this->unitNameById($this->rows[$idx]['unit_id']);
        }
    }

    /** حدّث قائمة الوحدات لصف معيّن + عيّن الافتراضي + عبّي uom */
    public function refreshUnits(int $index)
    {
        $pid = (int) ($this->rows[$index]['product_id'] ?? 0);
        $res = $this->unitsForProduct($pid);

        $this->unitsOptions[$index] = $res['list'];

        $currentUnitId = $this->rows[$index]['unit_id'] ?? null;
        $validIds = array_column($res['list'], 'id');

        if (! $currentUnitId || ! in_array((int) $currentUnitId, $validIds, true)) {
            $this->rows[$index]['unit_id'] = $res['defaultId'];
        }

        $this->rows[$index]['uom'] = $this->unitNameById($this->rows[$index]['unit_id']);
    }

    /* ========================= Helpers لقيود الأعمدة ========================= */

    private function columnMeta(string $table, string $column): ?object
    {
        return DB::table('information_schema.COLUMNS')
            ->select('DATA_TYPE', 'COLUMN_TYPE', 'CHARACTER_MAXIMUM_LENGTH', 'IS_NULLABLE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', $column)
            ->first();
    }

    private function enumOptions(?object $meta): array
    {
        if (! $meta || strtolower($meta->DATA_TYPE) !== 'enum') {
            return [];
        }
        preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'/", $meta->COLUMN_TYPE, $m);

        return array_map(fn ($v) => str_replace("\\'", "'", $v), $m[1] ?? []);
    }

    private function fitString(string $table, string $column, ?string $value): ?string
    {
        $meta = $this->columnMeta($table, $column);
        if (! $value || ! $meta || ! $meta->CHARACTER_MAXIMUM_LENGTH) {
            return $value;
        }

        return mb_substr($value, 0, (int) $meta->CHARACTER_MAXIMUM_LENGTH);
    }

    private function fitValue(string $table, string $column, $preferred, array $synonyms = [])
    {
        $meta = $this->columnMeta($table, $column);
        if (! $meta) {
            return $preferred;
        }
        $type = strtolower($meta->DATA_TYPE);

        if ($type === 'enum') {
            $opts = $this->enumOptions($meta);
            if ($opts) {
                $lcOpts = array_map('mb_strtolower', $opts);
                $cands = array_merge((array) $preferred, $synonyms);
                foreach ($cands as $cand) {
                    $idx = array_search(mb_strtolower((string) $cand), $lcOpts, true);
                    if ($idx !== false) {
                        return $opts[$idx];
                    }
                }

                return $opts[0];
            }
        }
        if (in_array($type, ['tinyint', 'smallint', 'int', 'bigint', 'mediumint', 'decimal', 'double', 'float'])) {
            return 1;
        }
        $val = is_array($preferred) ? ($preferred[0] ?? 'IN') : (string) $preferred;

        return $this->fitString($table, $column, $val);
    }

    /* ========================= الحفظ + تحديث الرصيد ========================= */

    private function makeTrxNo(string $date, string $prefix = 'IN'): string
    {
        $day = Carbon::parse($date)->format('Ymd');
        $base = $prefix.'-'.$day.'-';

        $last = DB::table('stock_transactions')
            ->where('trx_no', 'like', $base.'%')
            ->orderBy('trx_no', 'desc')
            ->value('trx_no');

        $seq = 1;
        if ($last && preg_match('/(\d{3,})$/', $last, $m)) {
            $seq = (int) $m[1] + 1;
        }

        return $base.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    public function save()
    {
        $data = $this->validate();

        try {
            DB::transaction(function () use ($data) {

                $typeVal = $this->fitValue('stock_transactions', 'type', 'IN', ['RECEIVE', 'DIRECT_ADD', 'PURCHASE', 'INBOUND']);
                $statusVal = $this->fitValue('stock_transactions', 'status', 'posted', ['APPROVED', 'CONFIRMED', 'OPEN', 'SAVED', 'DRAFT', 'POSTED']);
                $refType = ! empty($data['supplier_id'])
                           ? $this->fitValue('stock_transactions', 'ref_type', 'supplier', ['vendor', 'sup', 'vend'])
                           : null;

                $trxNo = $this->makeTrxNo($data['movement_date'], 'IN');

                $trxId = DB::table('stock_transactions')->insertGetId([
                    'trx_no' => $trxNo,
                    'trx_date' => Carbon::parse($data['movement_date'])->format('Y-m-d'),
                    'warehouse_to_id' => $data['warehouse_id'],
                    'type' => $typeVal,
                    'user_id' => auth()->id(),
                    'ref_type' => $refType,
                    'ref_id' => $refType ? $data['supplier_id'] : null,
                    'notes' => $this->fitString('stock_transactions', 'notes', $data['notes'] ?? null),
                    'status' => $statusVal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $lines = [];
                foreach ($data['rows'] as $r) {
                    // داخل foreach ($data['rows'] as $r)
                    $lines[] = [
                        'stock_transaction_id' => $trxId,
                        'product_id' => $r['product_id'],
                        'unit_id' => $r['unit_id'] ?? null,
                        'qty' => $r['qty'],
                        'batch_no' => $r['batch_no'] ?? null,
                        'expiry_date' => $r['expiry_date'] ?? null,
                        'reason' => $this->fitString('stock_transaction_lines', 'reason', 'direct_add'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                }
                if ($lines) {
                    DB::table('stock_transaction_lines')->insert($lines);
                }

                $this->applyBalances($trxId);
            });

            session()->flash('success', __('inventory.saved_ok') ?? 'تم الحفظ بنجاح');

            return $this->goToWarehouses();

        } catch (\Throwable $e) {
            report($e);
            session()->flash('error', 'تعذّر الحفظ: '.$e->getMessage());

            return;
        }
    }

    /** تجميع وتحديث رصيد المخزن بناءً على الحركة المحفوظة (باستخدام الأعمدة الجديدة) */
    private function applyBalances(int $trxId): void
    {
        $trx = DB::table('stock_transactions')
            ->select('id', 'trx_date', 'warehouse_from_id', 'warehouse_to_id')
            ->where('id', $trxId)->first();
        if (! $trx) {
            return;
        }

        // ملاحظة: لازم تكون حفظت unit_id/batch_no/expiry_date في سطور الحركة
        $lines = DB::table('stock_transaction_lines')
            ->select('product_id', 'qty', 'unit_id', 'batch_no', 'expiry_date')
            ->where('stock_transaction_id', $trxId)
            ->get();

        foreach ($lines as $line) {
            // حوّل الكمية إلى الوحدة الأساسية لو عندك خدمة تحويل — مؤقتاً نساويها بالكمية نفسها
            $qtyBU = (float) $line->qty; // TODO: استبدلها بالتحويل الفعلي لو متاح

            // وارد للمخزن (to) => زيادة
            if (! empty($trx->warehouse_to_id)) {
                $this->upsertBalance(
                    (int) $trx->warehouse_to_id,
                    (int) $line->product_id,
                    (int) ($line->unit_id ?? 0) ?: null,
                    $line->batch_no ?: null,
                    $line->expiry_date ? (string) $line->expiry_date : null,
                    (float) $line->qty,            // +quantity
                    (float) $qtyBU                 // +quantity_in_basic_unit
                );
            }
            // صادر من المخزن (from) => نقصان
            if (! empty($trx->warehouse_from_id)) {
                $this->upsertBalance(
                    (int) $trx->warehouse_from_id,
                    (int) $line->product_id,
                    (int) ($line->unit_id ?? 0) ?: null,
                    $line->batch_no ?: null,
                    $line->expiry_date ? (string) $line->expiry_date : null,
                    -1 * (float) $line->qty,       // -quantity
                    -1 * (float) $qtyBU            // -quantity_in_basic_unit
                );
            }
        }
    }

    /**
     * Upsert على stock_balances باستخدام UNIQUE(warehouse_id,product_id,unit_id,batch_no,expire_date)
     */
    private function upsertBalance(
        int $warehouseId,
        int $productId,
        ?int $unitId,
        ?string $batchNo,
        ?string $expireDate,
        float $deltaQty,
        float $deltaQtyBU
    ): void {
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
            $warehouseId,
            $productId,
            $unitId,         // ممكن يكون NULL
            $batchNo,        // ممكن يكون NULL
            $expireDate,     // ممكن يكون NULL
            $deltaQty,
            $deltaQtyBU,
        ]);
    }

    private function goToWarehouses()
    {
        foreach (['inventory.warehouses.index', 'warehouses.index', 'inventory.warehouses', 'warehouses.list'] as $name) {
            if (Route::has($name)) {
                return redirect()->route($name);
            }
        }
        $loc = app()->getLocale();
        $path = $loc ? "/$loc/inventory/warehouses" : '/inventory/warehouses';

        return redirect()->to(url($path));
    }

    public function render()
    {
        return view('livewire.inventory.direct-to-showroom.manage');
    }
}
