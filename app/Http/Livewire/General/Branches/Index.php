<?php

namespace App\Http\Livewire\General\Branches;

use App\models\general\branch;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use WithPagination;

    /** ترقيم الصفحات بتصميم Bootstrap (الافتراضي Tailwind غير محمّل في المشروع) */
    protected $paginationTheme = 'bootstrap';

    public $search = '';

    public $status = ''; // '' الكل، 1 فعّال، 0 غير فعّال

    public $perPage = 10;

    protected $queryString = ['search', 'status', 'page'];

    // الواجهة ترسل deleteConfirmed من نافذة التأكيد
    protected $listeners = ['deleteConfirmed' => 'delete', 'confirmDelete' => 'delete'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->delete();
        session()->flash('success', 'تم حذف الفرع بنجاح');
        $this->resetPage();
    }

    public function render()
    {
        $q = Branch::query()
            ->when(strlen($this->search), function ($q) {
                $s = "%{$this->search}%";
                $q->where(function ($qq) use ($s) {
                    $qq->where('name', 'like', $s)
                        ->orWhere('address', 'like', $s);
                });
            })
            // الفلتر يرسل 1 / 0 والعمود يخزن active / inactive
            ->when($this->status !== '' && $this->status !== null, function ($q) {
                $q->where('status', (string) $this->status === '1' ? 'active' : 'inactive');
            })
            ->orderByDesc('id');

        return view('livewire.general.branches.index', [
            'rows' => $q->paginate($this->perPage),
        ]);
    }
}
