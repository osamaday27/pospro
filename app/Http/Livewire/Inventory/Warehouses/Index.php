<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

use App\models\inventory\warehouse as Warehouse;
use App\models\general\branch as Branch;

class Index extends Component
{
    use WithPagination;

    /** فلاتر */
    public string $q = '';
    public ?int $branch_id = null;
    public string $warehouse_type = '';   // main|sub|''
    public string $status = '';           // active|inactive|''
    public int $perPage = 10;

    /** قوائم مساعدة */
    public $branches = [];

    /** مزامنة الفلاتر مع رابط الصفحة */
    protected $queryString = [
        'q'              => ['except' => ''],
        'branch_id'      => ['except' => null],
        'warehouse_type' => ['except' => ''],
        'status'         => ['except' => ''],
        'perPage'        => ['except' => 10],
        'page'           => ['except' => 1],
    ];

    /** الاستماع لزر الحذف من الـ SweetAlert */
    protected $listeners = [
        'deleteConfirmed' => 'deleteWarehouse',
    ];

    /* إعادة ضبط رقم الصفحة عند تغيير أي فلتر */
    public function updatingQ()              { $this->resetPage(); }
    public function updatingBranchId()       { $this->resetPage(); }
    public function updatingWarehouseType()  { $this->resetPage(); }
    public function updatingStatus()         { $this->resetPage(); }
    public function updatingPerPage()        { $this->resetPage(); }

    public function mount(): void
    {
        $this->branches = Branch::select('id','name')->orderBy('id')->get();
    }

    public function clearFilters(): void
    {
        $this->reset(['q','branch_id','warehouse_type','status','perPage']);
        $this->perPage = 10;
        $this->resetPage();
    }

    public function deleteWarehouse(int $id): void
    {
        if ($wh = Warehouse::find($id)) {
            $wh->delete();
            session()->flash('success', __('pos.wh.msg_deleted') ?? 'Deleted successfully');
            $this->resetPage();
        }
    }

    public function render()
    {
        $locale   = app()->getLocale() ?: 'ar';
        $nameExpr = "CASE WHEN JSON_VALID(name)
                        THEN JSON_UNQUOTE(JSON_EXTRACT(name, '$.\"{$locale}\"'))
                        ELSE name END";

        $query = Warehouse::query()
            ->with('branch') // لعرض اسم الفرع في الجدول
            ->when(trim($this->q) !== '', function ($q) use ($nameExpr) {
                $term = '%'.trim($this->q).'%';
                $q->where(function ($w) use ($term, $nameExpr) {
                    $w->where('code', 'like', $term)
                      ->orWhere(DB::raw($nameExpr), 'like', $term);
                });
            })
            ->when($this->branch_id, fn($q) => $q->where('branch_id', $this->branch_id))
            ->when(in_array($this->warehouse_type, ['main','sub'], true),
                   fn($q) => $q->where('warehouse_type', $this->warehouse_type))
            ->when(in_array($this->status, ['active','inactive'], true),
                   fn($q) => $q->where('status', $this->status))
            ->orderByDesc('id');

        $warehouses = $query->paginate($this->perPage);

        return view('livewire.inventory.warehouses.index', [
            'warehouses' => $warehouses,
            'branches'   => $this->branches,
        ]);
    }
}
