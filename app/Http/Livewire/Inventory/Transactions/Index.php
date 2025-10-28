<?php

namespace App\Http\Livewire\Inventory\Transactions;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

use App\models\inventory\stock_transaction as StockTransaction;
use App\models\inventory\warehouse        as Warehouse;

class Index extends Component
{
    use WithPagination;

    /* ====== فلاتر / إعدادات ====== */
    public $search        = '';
    public $type          = '';
    public $status        = '';
    public $date_from     = '';
    public $date_to       = '';
    public $warehouse_id  = '';
    public $perPage       = 10;

    /** أنواع الحركة (أكواد) لعرضها في الفلتر */
    public array $stockTrxTypes = [
        'sales_issue',
        'sales_return',
        'adjustment',
        'transfer',
        'purchase_receive',
        // أضف إن كان لديك أنواع أخرى
    ];

    protected $listeners = [
        'deleteConfirmed' => 'deleteTrx',
    ];

    /* ====== قواعد بسيطة (للاستدعاءات اليدوية) ====== */
    protected function rules()
    {
        return [
            'type'         => ['nullable', Rule::in($this->stockTrxTypes)],
            'status'       => ['nullable', Rule::in(['draft','posted','cancelled'])],
            'date_from'    => ['nullable','date'],
            'date_to'      => ['nullable','date','after_or_equal:date_from'],
            'warehouse_id' => ['nullable','integer','exists:warehouses,id'],
            'perPage'      => ['required','integer','in:10,20,30,50'],
        ];
    }

    /* تغيير صفحة الترقيم عند تغيير أي فلتر */
    public function updated($prop): void
    {
        if (in_array($prop, ['search','type','status','date_from','date_to','warehouse_id','perPage'])) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->type = '';
        $this->status = '';
        $this->date_from = '';
        $this->date_to = '';
        $this->warehouse_id = '';
        $this->perPage = 10;
        $this->resetPage();
    }

    /* تغيير حالة حركة */
    public function changeStatus(int $id, string $status): void
    {
        if (!in_array($status, ['draft','posted','cancelled'], true)) return;

        $trx = StockTransaction::find($id);
        if (!$trx) return;

        $trx->status = $status;
        $trx->save();

        session()->flash('success', __('pos.status_changed'));
    }

    /* حذف حركة */
    public function deleteTrx(int $id): void
    {
        $trx = StockTransaction::find($id);
        if (!$trx) return;

        // إن كان لديك SoftDeletes فهيكفي:
        $trx->delete();

        session()->flash('success', __('pos.deleted_success'));
        $this->resetPage();
    }

    /* الاستعلام مع الفلاتر */
    private function baseQuery()
    {
        $q = StockTransaction::query()
            ->with(['warehouseFrom:id,name', 'warehouseTo:id,name', 'user:id,name'])
            ->orderByDesc('trx_date')
            ->orderByDesc('id');

        // بحث عام
        if ($this->search !== '') {
            $s = trim($this->search);
            $q->where(function($qq) use ($s) {
                $qq->where('trx_no', 'like', "%{$s}%")
                   ->orWhere('type', 'like', "%{$s}%")
                   ->orWhereHas('user', fn($uq)=>$uq->where('name','like',"%{$s}%"));

                // بحث في أسماء المخازن (قد تكون JSON)
                $qq->orWhereHas('warehouseFrom', function($w) use ($s) {
                    $w->where('name','like',"%{$s}%");
                })->orWhereHas('warehouseTo', function($w) use ($s) {
                    $w->where('name','like',"%{$s}%");
                });
            });
        }

        // نوع الحركة
        if ($this->type !== '') {
            $q->where('type', $this->type);
        }

        // الحالة
        if ($this->status !== '') {
            $q->where('status', $this->status);
        }

        // المدى الزمني
        if ($this->date_from) {
            $q->whereDate('trx_date', '>=', $this->date_from);
        }
        if ($this->date_to) {
            $q->whereDate('trx_date', '<=', $this->date_to);
        }

        // المخزن (أي من/إلى)
        if ($this->warehouse_id) {
            $wid = (int)$this->warehouse_id;
            $q->where(function($qq) use ($wid) {
                $qq->where('warehouse_from_id', $wid)
                   ->orWhere('warehouse_to_id',   $wid);
            });
        }

        return $q;
    }

    public function render()
    {
        // تحميل المخازن للفلتر
        $warehouses = Warehouse::orderBy('name')->get(['id','name']);

        // البيانات للجدول
        $rows = $this->baseQuery()->paginate($this->perPage);

        return view('livewire.inventory.transactions.index', [
            'rows'          => $rows,
            'warehouses'    => $warehouses,
            'stockTrxTypes' => $this->stockTrxTypes,
        ]);
    }
}
