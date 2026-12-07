<?php

namespace App\Http\Livewire\FinanceHandovers;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\finance\finance_handover as Handover;
use App\models\finance\finance_settings as Settings;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['deleteConfirmed' => 'delete'];

    // فلاتر
    public string $q = '';
    public string $cashbox_id = 'all';
    public string $status = 'all'; // draft | submitted | received | rejected | all
    public ?string $date_from = null;
    public ?string $date_to   = null;
    public string $trashed = 'active'; // active | with | only
    public int $perPage = 10;

    // فرز
    public string $sortField = 'handover_date';
    public string $sortDirection = 'desc';

    /* إعادة الترقيم عند تغيير الفلاتر السريعة */
    public function updatingQ() { $this->resetPage(); }
    public function updated($name)
    {
        if (in_array($name, [
            'cashbox_id','status','trashed','perPage',
            'date_from','date_to'
        ])) $this->resetPage();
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
        $this->status = 'all';
        $this->date_from = $this->date_to = null;
        $this->trashed = 'active';
        $this->perPage = 10;
        $this->sortField = 'handover_date';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.handovers.manage'), 403);
        $row = Handover::findOrFail($id);
        $row->delete();
        session()->flash('success', __('pos.msg_deleted_success'));
        $this->resetPage();
    }

    public function restore(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.handovers.manage'), 403);
        $row = Handover::onlyTrashed()->findOrFail($id);
        $row->restore();
        session()->flash('success', __('pos.msg_updated_success'));
    }

    public function setStatus(int $id, string $status): void
    {
        abort_unless(auth()->user()?->can('finance.handovers.manage'), 403);
        if (!in_array($status, ['draft','submitted','received','rejected'])) return;

        $row = Handover::withTrashed()->findOrFail($id);
        $row->status = $status;
        if ($status === 'received' && !$row->received_at) {
            $row->received_at = now();
        }
        $row->save();

        session()->flash('success', __('pos.msg_status_toggled'));
    }

    public function getRowsProperty()
    {
        $q = Handover::query()->with('cashbox');

        // المحذوف
        if ($this->trashed === 'with')      $q->withTrashed();
        elseif ($this->trashed === 'only')  $q->onlyTrashed();

        // البحث
        if (trim($this->q) !== '') {
            $s = '%'.trim($this->q).'%';
            $q->where(function ($w) use ($s) {
                $w->where('doc_no', 'like', $s)
                  ->orWhere('notes->ar', 'like', $s)
                  ->orWhere('notes->en', 'like', $s);
            });
        }

        // خزنة
        if ($this->cashbox_id !== 'all') {
            $q->where('finance_settings_id', $this->cashbox_id);
        }

        // الحالة
        if (in_array($this->status, ['draft','submitted','received','rejected'])) {
            $q->where('status', $this->status);
        }

        // التاريخ
        if ($this->date_from) $q->whereDate('handover_date', '>=', $this->date_from);
        if ($this->date_to)   $q->whereDate('handover_date', '<=', $this->date_to);

        $q->orderBy($this->sortField, $this->sortDirection);

        return $q->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.finance-handovers.index', [
            'rows'      => $this->rows,
            'cashboxes' => Settings::orderBy('id')->get(),
        ]);
    }
}
