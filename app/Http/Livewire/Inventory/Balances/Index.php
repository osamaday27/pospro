<?php

namespace App\Http\Livewire\Inventory\Balances;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Arr;

// موديلاتك (حسب مساراتك المعتمدة)
use App\models\inventory\stock_balance as StockBalance;
use App\models\inventory\warehouse     as Warehouse;
use App\models\product\product         as Product;
use App\models\unit\unit               as Unit;

class Index extends Component
{
    use WithPagination;

    /** ----------------- فلاتر الواجهة ----------------- */
    public $warehouse_id = '';
    public $product_id   = '';
    public $unit_id      = '';
    public $batch_no     = '';
    public $has_expiry   = '';   // '', 'yes', 'no'
    public $search       = '';

    /** ----------------- القوائم المنسدلة ----------------- */
    public $warehouses = [];
    public $products   = [];
    public $units      = [];

    /** ----------------- الاستماع لأزرار الهيرو ----------------- */
    protected $listeners = [
        'balancesPrint'  => 'print',   // زر الطباعة
    ];

    /** حفظ حالة الفلاتر في كويري سترنج */
    protected $queryString = [
        'warehouse_id' => ['except' => ''],
        'product_id'   => ['except' => ''],
        'unit_id'      => ['except' => ''],
        'batch_no'     => ['except' => ''],
        'has_expiry'   => ['except' => ''],
        'search'       => ['except' => ''],
        'page'         => ['except' => 1],
    ];

    /** تحميل القوائم */
    public function mount()
    {
        $this->warehouses = Warehouse::orderBy('name')->get(['id','name']);
        $this->products   = Product  ::orderBy('name')->get(['id','name','sku']);
        $this->units      = Unit     ::orderBy('name')->get(['id','name']);
    }

    /** إعادة الصفحة للأولى عند تغيير أي فلتر */
    public function updating($field)
    {
        if (in_array($field, ['warehouse_id','product_id','unit_id','batch_no','has_expiry','search'])) {
            $this->resetPage();
        }
    }

    /** الكويري الأساسية مع الفلاتر والـ relations لعرض الأسماء */
    private function baseQuery()
    {
        $s = $this->search ? '%'.$this->search.'%' : null;

        return StockBalance::query()
            ->with([
                'warehouse:id,name',
                'product:id,name,sku',
                'unit:id,name',
            ])
            ->when($this->warehouse_id !== '', fn($q) => $q->where('warehouse_id', $this->warehouse_id))
            ->when($this->product_id   !== '', fn($q) => $q->where('product_id',   $this->product_id))
            ->when($this->unit_id      !== '', fn($q) => $q->where('unit_id',      $this->unit_id))
            ->when($this->batch_no     !== '', fn($q) => $q->where('batch_no', 'like', '%'.$this->batch_no.'%'))
            ->when($this->has_expiry === 'yes', fn($q) => $q->whereNotNull('expire_date'))
            ->when($this->has_expiry === 'no',  fn($q) => $q->whereNull('expire_date'))
            ->when($s, function($q) use ($s){
                $q->where(function($x) use ($s){
                    $x->whereHas('product',   fn($p)=>$p->where('name','like',$s)->orWhere('sku','like',$s))
                      ->orWhereHas('warehouse',fn($w)=>$w->where('name','like',$s))
                      ->orWhereHas('unit',     fn($u)=>$u->where('name','like',$s))
                      ->orWhere('batch_no','like',$s);
                });
            })
            ->orderBy('warehouse_id')
            ->orderBy('product_id')
            ->orderBy('unit_id')
            ->orderBy('expire_date');
    }

    /** تحويل الفلاتر لمصفوفة تُمرَّر للـ routes (Export/Print) */
    private function filtersArray(): array
    {
        return Arr::where([
            'warehouse_id' => $this->warehouse_id,
            'product_id'   => $this->product_id,
            'unit_id'      => $this->unit_id,
            'batch_no'     => $this->batch_no,
            'has_expiry'   => $this->has_expiry,
            'search'       => $this->search,
        ], fn($v) => $v !== '' && $v !== null);
    }

    /** مسح الفلاتر */
    public function clearFilters()
    {
        $this->warehouse_id = '';
        $this->product_id   = '';
        $this->unit_id      = '';
        $this->batch_no     = '';
        $this->has_expiry   = '';
        $this->search       = '';
        $this->resetPage();
    }

    /** استجابة زر "تصدير Excel" في الهيرو */
    public function export()
    {
        return redirect()->route('inventory.balances.export', $this->filtersArray());
    }

    /** استجابة زر "طباعة" في الهيرو */
    public function print()
    {
        return redirect()->route('inventory.balances.print', $this->filtersArray());
    }

    /** الرندر + إرسال KPIs للهيرو */
    public function render()
    {
        $query    = $this->baseQuery();
        $balances = $query->paginate(10);

        $totals = [
            'rows'   => $balances->total(),
            'qty'    => (clone $query)->sum('quantity'),
            'qty_bu' => (clone $query)->sum('quantity_in_basic_unit'),
        ];

        // إرسال القيم للهيرو لتحديث الكروت
        $this->emit('balances-kpis', $totals);

        return view('livewire.inventory.balances.index', compact('balances','totals'));
    }
}
