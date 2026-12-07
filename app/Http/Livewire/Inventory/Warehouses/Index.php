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
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    // لو كنت تستخدم Bootstrap للباجينيشن
    protected $paginationTheme = 'bootstrap';

    // فلاتر
    public $q = '';
    public $branch_id = '';
    public $warehouse_type = '';
    public $status = '';
    public $perPage = 15;

    // قوائم
    public $branches = [];

    protected $listeners = [
        'deleteConfirmed' => 'delete',
    ];

    public function mount(): void
    {
        $this->perPage = (int)($this->perPage ?: 15);

        // تحميل الفروع (سنقرأ الاسم حسب اللغة في الفيو كما وضعت)
        $this->branches = Branch::query()
            ->select('id', 'name')
            ->orderByDesc('id')
            ->get();
    }

    public function updatingQ() { $this->resetPage(); }
    public function updatingBranchId() { $this->resetPage(); }
    public function updatingWarehouseType() { $this->resetPage(); }
    public function updatingStatus() { $this->resetPage(); }
    public function updatingPerPage() { $this->resetPage(); }

    public function clearFilters(): void
    {
        $this->q = '';
        $this->branch_id = '';
        $this->warehouse_type = '';
        $this->status = '';
        $this->perPage = 15;
        $this->resetPage();
    }

    public function delete($id): void
    {
        abort_unless(auth()->user()?->can('inventory.warehouses.manage'), 403);
        $wh = Warehouse::find($id);
        if ($wh) {
            $wh->delete();
            session()->flash('success', trans_or('pos.deleted_successfully', 'تم الحذف بنجاح'));
        }
        $this->resetPage();
    }

    public function render()
    {
        $lang = app()->getLocale() ?: 'ar';

        $warehouses = Warehouse::query()
            ->with(['branch']) // حمّل الفرع فقط (العلاقات الأخرى اختيارية)
            ->when($this->q, function ($q) use ($lang) {
                $term = '%' . trim($this->q) . '%';
                // البحث في الكود + الاسم (JSON أو نص عادي)
                $q->where('code', 'like', $term)
                  ->orWhere(function($qq) use ($term, $lang) {
                      $qq->whereRaw("IF(JSON_VALID(name),
                              JSON_UNQUOTE(JSON_EXTRACT(name, '$.\"{$lang}\"')),
                              name
                          ) LIKE ?", [$term]);
                  });
            })
            ->when($this->branch_id, fn($q) => $q->where('branch_id', (int)$this->branch_id))
            ->when($this->warehouse_type !== '', fn($q) => $q->where('warehouse_type', $this->warehouse_type))
            ->when($this->status !== '', fn($q) => $q->where('status', $this->status))
            ->orderByDesc('id')
            ->paginate((int)$this->perPage);

        return view('livewire.inventory.warehouses.index', [
            'warehouses' => $warehouses,
            'branches'   => $this->branches,
        ]);
    }
}
