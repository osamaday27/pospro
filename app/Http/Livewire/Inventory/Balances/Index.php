<?php

namespace App\Http\Livewire\Inventory\Balances;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Arr;
use App\models\inventory\stock_balance as StockBalance;
use App\models\inventory\warehouse     as Warehouse;
use App\models\product\product         as Product;
use App\models\unit\unit               as Unit;
use App\Services\Inventory\UnitConversion;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // فلاتر
    public string $warehouse_id = '';
    public string $product_id   = '';
    public string $unit_id      = '';
    public string $batch_no     = '';
    public string $has_expiry   = '';
    public string $search       = '';

    // قوائم
    public $warehouses = [];
    public $products   = [];
    public $units      = [];

    protected $listeners = [
        'balancesPrint' => 'print',
    ];

    protected $queryString = [
        'warehouse_id' => ['except' => ''],
        'product_id'   => ['except' => ''],
        'unit_id'      => ['except' => ''],
        'batch_no'     => ['except' => ''],
        'has_expiry'   => ['except' => ''],
        'search'       => ['except' => ''],
        'page'         => ['except' => 1],
    ];

    public function mount(): void
    {
        $this->warehouses = Warehouse::orderBy('name')->get(['id','name']);
        // مهم: نجيب units_matrix مع المنتج مرة واحدة
        $this->products   = Product  ::orderBy('name')->get(['id','name','code','units_matrix']);
        $this->units      = Unit     ::orderBy('name')->get(['id','name']);
    }

    public function updating($field): void
    {
        if (in_array($field, ['warehouse_id','product_id','unit_id','batch_no','has_expiry','search'], true)) {
            $this->resetPage();
        }
    }

    private function baseQuery()
    {
        $s = $this->search !== '' ? '%'.$this->search.'%' : null;

        return StockBalance::query()
            ->with([
                'warehouse:id,name',
                // نحتاج units_matrix داخل المنتج للحساب
                'product:id,name,code,units_matrix',
                'unit:id,name',
            ])
            ->when($this->warehouse_id !== '',  fn($q) => $q->where('warehouse_id', $this->warehouse_id))
            ->when($this->product_id   !== '',  fn($q) => $q->where('product_id',   $this->product_id))
            ->when($this->unit_id      !== '',  fn($q) => $q->where('unit_id',      $this->unit_id))
            ->when($this->batch_no     !== '',  fn($q) => $q->where('batch_no','like','%'.$this->batch_no.'%'))
            ->when($this->has_expiry === 'yes', fn($q) => $q->whereNotNull('expire_date'))
            ->when($this->has_expiry === 'no',  fn($q) => $q->whereNull('expire_date'))
            ->when($s, function ($q) use ($s) {
                $q->where(function ($x) use ($s) {
                    $x->whereHas('product',    fn($p) => $p->where('name','like',$s)->orWhere('code','like',$s))
                      ->orWhereHas('warehouse', fn($w) => $w->where('name','like',$s))
                      ->orWhereHas('unit',      fn($u) => $u->where('name','like',$s))
                      ->orWhere('batch_no','like',$s);
                });
            })
            ->orderBy('warehouse_id')
            ->orderBy('product_id')
            ->orderBy('unit_id')
            ->orderBy('expire_date');
    }

    private function filtersArray(): array
    {
        return Arr::where([
            'warehouse_id' => $this->warehouse_id,
            'product_id'   => $this->product_id,
            'unit_id'      => $this->unit_id,
            'batch_no'     => $this->batch_no,
            'has_expiry'   => $this->has_expiry,
            'search'       => $this->search,
        ], static fn($v) => $v !== '' && $v !== null);
    }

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

    public function export()
    {
        return redirect()->route('inventory.balances.export', $this->filtersArray());
    }

    public function print()
    {
        return redirect()->route('inventory.balances.print', $this->filtersArray());
    }

    public function render()
    {
        $query    = $this->baseQuery();
        $balances = $query->paginate(10);

        // نحسب الإجماليات (بالوحدة الأساسية) ديناميكياً من units_matrix
        $conv = app(UnitConversion::class);

        // إجمالي الكمية العادية من قاعدة البيانات مباشرة
        $totalQty = (float) (clone $query)->sum('quantity');

        // نجلب كل الصفوف المفلترة (بدون ترقيم) لنجمع “بالأساسية” صح
        $allRowsForTotals = (clone $query)->get(['product_id','unit_id','quantity']);

        $totalBasic = 0;
        foreach ($allRowsForTotals as $r) {
            $totalBasic += $conv->toSmallestByProduct(
                (int)$r->product_id,
                $r->unit_id ? (int)$r->unit_id : null,
                (float)$r->quantity
            );
        }

        $totals = [
            'rows'   => $balances->total(),
            'qty'    => $totalQty,
            'qty_bu' => (float) $totalBasic,
        ];

        $this->emit('balances-kpis', $totals);

        return view('livewire.inventory.balances.index', compact('balances', 'totals'));
    }
}
