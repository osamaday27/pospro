<?php

namespace App\Http\Livewire\Inventory\Balances;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Arr;
use App\models\inventory\productstorebalance as StockBalance;
use App\models\inventory\warehouse     as Warehouse;
use App\models\product\product         as Product;
use App\models\unit\unit               as Unit;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';

    // فلاتر
    public string $warehouse_id = ''; // فعلياً store_id
    public string $product_id   = '';
    public string $unit_id      = ''; // فعلياً base_unit_id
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

    /** عمود اسم المنتج الحقيقي فى جدول products */
    protected string $productNameColumn = 'name_ar';

    public function mount(): void
    {
        $nameCol = $this->productNameColumn;

        // المخازن (stores)
        $this->warehouses = Warehouse::orderBy('name')
            ->get(['id', 'name']);

        // المنتجات
        $this->products = Product::query()
            ->orderBy($nameCol)
            ->get([
                'id',
                'code',
                "{$nameCol} as name",
            ]);

        // الوحدات
        $this->units = Unit::orderBy('name')
            ->get(['id', 'name']);
    }

    public function updating($field): void
    {
        if (in_array($field, ['warehouse_id', 'product_id', 'unit_id', 'batch_no', 'has_expiry', 'search'], true)) {
            $this->resetPage();
        }
    }

    private function baseQuery()
    {
        $s       = $this->search !== '' ? '%' . $this->search . '%' : null;
        $nameCol = $this->productNameColumn;

        return StockBalance::query()
            ->with([
                // نفترض إن العلاقات معرفة فى الموديل كالتالى:
                // warehouse() -> store_id
                // unit()      -> base_unit_id
                'warehouse:id,name',
                'unit:id,name',
                'product' => function ($q) use ($nameCol) {
                    $q->select(
                        'id',
                        'code',
                        "{$nameCol} as name"
                    );
                },
            ])
            // ✅ استخدم store_id بدلاً من warehouse_id
            ->when($this->warehouse_id !== '', fn($q) => $q->where('store_id', $this->warehouse_id))
            ->when($this->product_id   !== '', fn($q) => $q->where('product_id',   $this->product_id))
            // ✅ استخدم base_unit_id بدلاً من unit_id
            ->when($this->unit_id      !== '', fn($q) => $q->where('base_unit_id', $this->unit_id))
            ->when($this->batch_no     !== '', fn($q) => $q->where('batch_no', 'like', '%' . $this->batch_no . '%'))
            // فى جدول product_store_balances العمود اسمه expiry_date
            ->when($this->has_expiry === 'yes', fn($q) => $q->whereNotNull('expiry_date'))
            ->when($this->has_expiry === 'no',  fn($q) => $q->whereNull('expiry_date'))
            ->when($s, function ($q) use ($s, $nameCol) {
                $q->where(function ($x) use ($s, $nameCol) {
                    $x->whereHas('product', function ($p) use ($s, $nameCol) {
                            $p->where($nameCol, 'like', $s)
                              ->orWhere('code', 'like', $s);
                        })
                        ->orWhereHas('warehouse', fn($w) => $w->where('name', 'like', $s))
                        ->orWhereHas('unit',      fn($u) => $u->where('name', 'like', $s))
                        ->orWhere('batch_no', 'like', $s);
                });
            })
            // ✅ ترتيب على أعمدة موجودة فى الجدول
            ->orderBy('store_id')
            ->orderBy('product_id')
            ->orderBy('base_unit_id')
            ->orderBy('expiry_date');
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

        // إجمالي الكمية من قاعدة البيانات مباشرة
        $totalQty   = (float) (clone $query)->sum('quantity');
        // بما أن quantity بالفعل بالوحدة الأساسية
        $totalBasic = $totalQty;

        $totals = [
            'rows'   => $balances->total(),
            'qty'    => $totalQty,
            'qty_bu' => (float) $totalBasic,
        ];

        $this->emit('balances-kpis', $totals);

        return view('livewire.inventory.balances.index', compact('balances', 'totals'));
    }
}
