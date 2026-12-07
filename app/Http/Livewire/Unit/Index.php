<?php

namespace App\Http\Livewire\Unit;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\unit\unit;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';

    // فلاتر
    public $status = '';          // active | inactive | ''
    public $level  = '';          // minor | middle | major | ''
    public $perPage = 10;         // عدد الصفوف في الصفحة

    // حذف
    public $deleteId = null;

    protected $listeners = [
        'deleteConfirmed' => 'delete',
    ];

    /** لو غيّرنا الفلاتر نرجّع لأول صفحة */
    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function updatedLevel()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['status', 'level']);
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        // SweetAlert من الفيو هيطلع الـ popup وبعدين يـ emit('deleteConfirmed', $id)
    }

    public function delete($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->delete();

        session()->flash('success', trans_or('units.msg_deleted', 'تم حذف الوحدة بنجاح'));

        $this->reset('deleteId');
        $this->resetPage();
    }

    public function toggleStatus($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->status = $unit->status === Unit::STATUS_ACTIVE
            ? Unit::STATUS_INACTIVE
            : Unit::STATUS_ACTIVE;
        $unit->save();

        session()->flash('success', trans_or('units.msg_status_toggled', 'تم تغيير حالة الوحدة بنجاح'));

        $this->resetPage();
    }

    public function render()
    {
        $query = Unit::query();

        if ($this->status !== '' && $this->status !== null) {
            $query->where('status', $this->status);
        }

        if ($this->level !== '' && $this->level !== null) {
            $query->where('level', $this->level);
        }

        $units = $query
            ->orderByDesc('id')
            ->paginate($this->perPage);

        return view('livewire.unit.index', compact('units'));
    }
}
