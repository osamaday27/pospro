<?php

namespace App\Http\Livewire\FinanceSettings;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\finance\finance_settings as Settings;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';

    // Filters
    public string $q = '';
    public string $type = 'all';        // all | main | sub
    public string $available = 'all';   // all | 1 | 0
    public string $trashed = 'active';  // active | with | only
    public int $perPage = 10;

    // Sorting
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    // 🔔 هنسمع الحدث deleteConfirmed ونشغّل ميثود delete
    protected $listeners = ['deleteConfirmed' => 'delete'];

    /** Livewire hooks لإعادة ضبط الصفحة مع تغيّر الفلاتر */
    public function updatingQ()         { $this->resetPage(); }
    public function updatedType()       { $this->resetPage(); }
    public function updatedAvailable()  { $this->resetPage(); }
    public function updatedTrashed()    { $this->resetPage(); }
    public function updatedPerPage()    { $this->resetPage(); }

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

    public function toggleStatus(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.settings.manage'), 403);
        $row = Settings::withTrashed()->findOrFail($id);
        $row->is_available = ! $row->is_available;
        $row->save();

        session()->flash('success', __('pos.msg_status_toggled'));
    }

    /** هذا هو الميثود الذي سيُستدعى من الـlistener deleteConfirmed */
    public function delete(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.settings.manage'), 403);
        $row = Settings::findOrFail($id);
        $row->delete(); // soft delete
        session()->flash('success', __('pos.msg_deleted_success'));
        $this->resetPage();
    }

    public function restore(int $id): void
    {
        abort_unless(auth()->user()?->can('finance.settings.manage'), 403);
        $row = Settings::onlyTrashed()->findOrFail($id);
        $row->restore();
        session()->flash('success', __('pos.msg_updated_success'));
    }

    public function clearFilters(): void
    {
        $this->q            = '';
        $this->type         = 'all';
        $this->available    = 'all';
        $this->trashed      = 'active';
        $this->perPage      = 10;
        $this->sortField    = 'id';
        $this->sortDirection= 'desc';
        $this->resetPage();
    }

    /**
     * خاصية rows المحسوبة: ترجع النتائج مُفلترة ومُرتبة ومُقسّمة صفحات،
     * مع تحميل علاقة العملة currency() لاستخدامها في الجدول.
     */
    public function getRowsProperty()
    {
        $query = Settings::query()
            ->with(['currency']); // ✅ eager-load currency relation

        // trashed scope
        if ($this->trashed === 'with') {
            $query->withTrashed();
        } elseif ($this->trashed === 'only') {
            $query->onlyTrashed();
        }

        // search on translated name (JSON: name->ar / name->en)
        if (trim($this->q) !== '') {
            $like = '%'.trim($this->q).'%';
            $query->where(function ($qBuilder) use ($like) {
                $qBuilder->where('name->ar', 'like', $like)
                         ->orWhere('name->en', 'like', $like)
                         ->orWhere('receipt_prefix', 'like', $like);
            });
        }

        // filter type
        if ($this->type === 'main' || $this->type === 'sub') {
            $query->where('cashbox_type', $this->type);
        }

        // filter availability
        if ($this->available === '1') {
            $query->where('is_available', true);
        } elseif ($this->available === '0') {
            $query->where('is_available', false);
        }

        // sorting
        $query->orderBy($this->sortField, $this->sortDirection);

        return $query->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.finance-settings.index', [
            'rows'   => $this->rows,
            'locale' => app()->getLocale(),
        ]);
    }
}
