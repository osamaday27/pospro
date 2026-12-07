<?php

namespace App\Http\Livewire\Purchases;

use App\Exceptions\InsufficientStockException;
use App\models\inventory\warehouse as Warehouse;
use App\models\purchases\purchases as Purchase;
use App\models\supplier\supplier as Supplier;
use App\Services\Inventory\StoreBalanceService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use WithPagination;

    public $search = '';

    public $status = '';

    public $date_from;

    public $date_to;

    public $warehouse_id = '';

    public $supplier_id = '';

    public $perPage = 10;

    protected $queryString = [
        'search', 'status', 'date_from', 'date_to', 'warehouse_id', 'supplier_id', 'perPage',
    ];

    protected $listeners = ['deleteConfirmed' => 'destroy'];

    // خلى الباجيناشن بتصميم البوتستراب (لو عامل publish للـ views)
    protected $paginationTheme = 'bootstrap';

    // عشان كل ما تغيّر فلتر نرجّع لأول صفحة
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingDateFrom()
    {
        $this->resetPage();
    }

    public function updatingDateTo()
    {
        $this->resetPage();
    }

    public function updatingWarehouseId()
    {
        $this->resetPage();
    }

    public function updatingSupplierId()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()?->can('purchases.delete'), 403);

        try {
            DB::transaction(function () use ($id) {
                $p = Purchase::lockForUpdate()->findOrFail($id);

                // أخرج كميات الفاتورة من المخزون أولاً؛ يفشل لو جزء منها تم بيعه أو صرفه
                app(StoreBalanceService::class)->reverseReference(Purchase::class, (int) $p->id);

                $p->status = 'cancelled';
                $p->save();
                $p->delete();
            });
        } catch (InsufficientStockException $e) {
            session()->flash('error', __('لا يمكن حذف الفاتورة: جزء من كميتها تم صرفه أو بيعه بالفعل.'));

            return;
        }

        session()->flash('success', __('pos.deleted_ok'));
    }

    public function render()
    {
        $q = Purchase::query()
            ->with(['warehouse:id,name', 'supplier:id,name'])
            ->withCount('lines');

        if ($s = trim($this->search)) {
            $q->where(function ($qq) use ($s) {
                $qq->where('purchase_no', 'like', "%{$s}%")
                    ->orWhere('notes->ar', 'like', "%{$s}%")
                    ->orWhere('notes->en', 'like', "%{$s}%");
            });
        }

        $q->when($this->status, fn ($qq) => $qq->where('status', $this->status))
            ->when($this->warehouse_id, fn ($qq) => $qq->where('warehouse_id', $this->warehouse_id))
            ->when($this->supplier_id, fn ($qq) => $qq->where('supplier_id', $this->supplier_id))
            ->when($this->date_from, fn ($qq) => $qq->whereDate('purchase_date', '>=', $this->date_from))
            ->when($this->date_to, fn ($qq) => $qq->whereDate('purchase_date', '<=', $this->date_to))
            ->orderByDesc('id');

        $rows = $q->paginate($this->perPage);

        return view('livewire.purchases.index', [
            'rows' => $rows, // <-- مهم
            'warehouses' => Warehouse::select('id', 'name')->orderBy('id')->get(),
            'suppliers' => Supplier::select('id', 'name')->orderBy('id')->get(),
        ]);
    }
}
