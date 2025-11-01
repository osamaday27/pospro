<?php

namespace App\Http\Livewire\Inventory\Balances;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Arr;

// Models (حسب مساراتك المعتمدة)
use App\models\inventory\stock_balance as StockBalance;
use App\models\inventory\warehouse     as Warehouse;
use App\models\product\product         as Product;
use App\models\unit\unit               as Unit;

class Index extends Component
{
    use WithPagination;

    /** استخدم Bootstrap في الـ pagination */
    protected $paginationTheme = 'bootstrap';

    /* ----------------- فلاتر الواجهة ----------------- */
    public string $warehouse_id = '';
    public string $product_id   = '';
    public string $unit_id      = '';
    public string $batch_no     = '';
    /** '', 'yes', 'no' */
    public string $has_expiry   = '';
    public string $search       = '';

    /* ----------------- القوائم المنسدلة ----------------- */
    public $warehouses = [];
    public $products   = [];
    public $units      = [];

    /* ----------------- الاستماع لأزرار الطباعة/التصدير ----------------- */
    protected $listeners = [
        'balancesPrint' => 'print',
        // 'balancesExport' => 'export', // فعّلها لو عامل إكسبورت
    ];

    /* ----------------- حفظ حالة الفلاتر في الـ URL ----------------- */
    protected $queryString = [
        'warehouse_id' => ['except' => ''],
        'product_id'   => ['except' => ''],
        'unit_id'      => ['except' => ''],
        'batch_no'     => ['except' => ''],
        'has_expiry'   => ['except' => ''],
        'search'       => ['except' => ''],
        'page'         => ['except' => 1],
    ];

    /* ----------------- تحميل القوائم ----------------- */
    public function mount(): void
    {
        $this->warehouses = Warehouse::orderBy('name')->get(['id', 'name']);
        $this->products   = Product  ::orderBy('name')->get(['id', 'name', 'sku']);
        $this->units      = Unit     ::orderBy('name')->get(['id', 'name']);
    }

    /* ----------------- إعادة الصفحة للأولى عند تغيير أي فلتر ----------------- */
    public function updating($field): void
    {
        if (in_array($field, ['warehouse_id', 'product_id', 'unit_id', 'batch_no', 'has_expiry', 'search'], true)) {
            $this->resetPage();
        }
    }

    /* ----------------- الاستعلام الأساسي ----------------- */
    private function baseQuery()
    {
        $s = $this->search !== '' ? '%'.$this->search.'%' : null;

        return StockBalance::query()
            ->with([
                'warehouse:id,name',
                'product:id,name,sku',
                'unit:id,name',
            ])
            ->when($this->warehouse_id !== '',  fn($q) => $q->where('warehouse_id', $this->warehouse_id))
            ->when($this->product_id   !== '',  fn($q) => $q->where('product_id',   $this->product_id))
            ->when($this->unit_id      !== '',  fn($q) => $q->where('unit_id',      $this->unit_id))
            ->when($this->batch_no     !== '',  fn($q) => $q->where('batch_no', 'like', '%'.$this->batch_no.'%'))
            ->when($this->has_expiry === 'yes', fn($q) => $q->whereNotNull('expire_date'))
            ->when($this->has_expiry === 'no',  fn($q) => $q->whereNull('expire_date'))
            ->when($s, function ($q) use ($s) {
                $q->where(function ($x) use ($s) {
                    $x->whereHas('product',    fn($p) => $p->where('name', 'like', $s)->orWhere('sku', 'like', $s))
                      ->orWhereHas('warehouse', fn($w) => $w->where('name', 'like', $s))
                      ->orWhereHas('unit',      fn($u) => $u->where('name', 'like', $s))
                      ->orWhere('batch_no', 'like', $s);
                });
            })
            ->orderBy('warehouse_id')
            ->orderBy('product_id')
            ->orderBy('unit_id')
            ->orderBy('expire_date');
    }

    /* ----------------- تحويل الفلاتر لمصفوفة للروت ----------------- */
    private function filtersArray(): array
    {
        // إزالة القيم الفارغة فقط
        return Arr::where([
            'warehouse_id' => $this->warehouse_id,
            'product_id'   => $this->product_id,
            'unit_id'      => $this->unit_id,
            'batch_no'     => $this->batch_no,
            'has_expiry'   => $this->has_expiry,
            'search'       => $this->search,
        ], static fn($v) => $v !== '' && $v !== null);
    }

    /* ----------------- مسح الفلاتر ----------------- */
    public function clearFilters(): void
    {
        $this->warehouse_id = '';
        $this->product_id   = '';
        $this->unit_id      = '';
        $this->batch_no     = '';
        $this->has_expiry   = '';
        $this->search       = '';
        $this->resetPage();
    }

    /* ----------------- تصدير/طباعة ----------------- */
    public function export()
    {
        return redirect()->route('inventory.balances.export', $this->filtersArray());
    }

    public function print()
    {
        return redirect()->route('inventory.balances.print', $this->filtersArray());
    }

    /* ----------------- الرندر + KPIs ----------------- */
    public function render()
    {
        $query    = $this->baseQuery();
        $balances = $query->paginate(10);

        $totals = [
            'rows'   => (int) $balances->total(),
            'qty'    => (int) (clone $query)->sum('quantity'),
            'qty_bu' => (int) (clone $query)->sum('quantity_in_basic_unit'),
        ];

        // إرسال القيم للواجهة لتحديث KPIs
        $this->emit('balances-kpis', $totals);

        return view('livewire.inventory.balances.index', compact('balances', 'totals'));
    }
}
