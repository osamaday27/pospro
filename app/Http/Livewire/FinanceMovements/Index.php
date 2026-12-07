<?php

namespace App\Http\Livewire\FinanceMovements;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\finance\finance_movement as Movement;
use App\models\finance\finance_settings as Settings;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';

    /** سنستقبل حدث الحذف من الواجهة عبر SweetAlert */
    protected $listeners = ['deleteConfirmed' => 'delete'];

    // فلاتر
    public string $q = '';
    public string $cashbox_id = 'all';
    public string $direction  = 'all'; // all | in | out
    public string $status     = 'all'; // all | draft | posted | void
    public ?string $date_from = null;
    public ?string $date_to   = null;
    public $min_amount = null;
    public $max_amount = null;
    public string $trashed = 'active'; // active | with | only
    public int $perPage = 10;

    // فرز
    public string $sortField = 'movement_date';
    public string $sortDirection = 'desc';

    /** إعادة ضبط الصفحة عند تغيّر أي فلتر أو البحث */
    public function updatingQ() { $this->resetPage(); }
    public function updated($name)
    {
        if (in_array($name, [
            'cashbox_id','direction','status','trashed','perPage',
            'date_from','date_to','min_amount','max_amount'
        ], true)) {
            $this->resetPage();
        }
    }

    public function setSort(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->q = '';
        $this->cashbox_id = 'all';
        $this->direction = 'all';
        $this->status = 'all';
        $this->date_from = $this->date_to = null;
        $this->min_amount = $this->max_amount = null;
        $this->trashed = 'active';
        $this->perPage = 10;
        $this->sortField = 'movement_date';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    /** الحذف (Soft Delete) — يُستدعى عبر listener deleteConfirmed */
    public function delete(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.movements.manage'), 403);
        $row = Movement::findOrFail($id);
        $row->delete();
        session()->flash('success', __('pos.msg_deleted_success'));
        $this->resetPage();
    }

    public function restore(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.movements.manage'), 403);
        $row = Movement::onlyTrashed()->findOrFail($id);
        $row->restore();
        session()->flash('success', __('pos.msg_updated_success'));
    }

    public function togglePost(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.movements.manage'), 403);
        $row = Movement::withTrashed()->findOrFail($id);
        if ($row->status === 'draft') {
            $row->status = 'posted';
        } elseif ($row->status === 'posted') {
            $row->status = 'draft';
        }
        $row->save();
        session()->flash('success', __('pos.msg_status_toggled'));
    }

    public function void(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.movements.manage'), 403);
        $row = Movement::withTrashed()->findOrFail($id);
        $row->status = 'void';
        $row->save();
        session()->flash('success', __('pos.msg_updated_success'));
    }

    /** النتائج مع تحميل العملة cashbox+currency */
    public function getRowsProperty()
    {
        $q = Movement::query()
            ->with(['cashbox', 'currency']); // ✅ تشغيل العملة هنا

        // trashed scope
        if ($this->trashed === 'with') {
            $q->withTrashed();
        } elseif ($this->trashed === 'only') {
            $q->onlyTrashed();
        }

        // البحث
        if (trim($this->q) !== '') {
            $s = '%'.trim($this->q).'%';
            $q->where(function ($w) use ($s) {
                $w->where('doc_no', 'like', $s)
                  ->orWhere('reference', 'like', $s)
                  ->orWhere('notes->ar', 'like', $s)
                  ->orWhere('notes->en', 'like', $s);
            });
        }

        // فلتر الخزينة
        if ($this->cashbox_id !== 'all') {
            $q->where('finance_settings_id', $this->cashbox_id);
        }

        // الاتجاه
        if (in_array($this->direction, ['in', 'out'], true)) {
            $q->where('direction', $this->direction);
        }

        // الحالة
        if (in_array($this->status, ['draft', 'posted', 'void'], true)) {
            $q->where('status', $this->status);
        }

        // الفترة
        if ($this->date_from) {
            $q->whereDate('movement_date', '>=', $this->date_from);
        }
        if ($this->date_to) {
            $q->whereDate('movement_date', '<=', $this->date_to);
        }

        // نطاق المبلغ
        if ($this->min_amount !== null && $this->min_amount !== '') {
            $q->where('amount', '>=', $this->min_amount);
        }
        if ($this->max_amount !== null && $this->max_amount !== '') {
            $q->where('amount', '<=', $this->max_amount);
        }

        // الفرز
        $q->orderBy($this->sortField, $this->sortDirection);

        return $q->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.finance-movements.index', [
            'rows'      => $this->rows,                         // فيها currency جاهزة
            'cashboxes' => Settings::orderBy('id')->get(),      // لاختيار الخزينة في الفلاتر
        ]);
    }
}
