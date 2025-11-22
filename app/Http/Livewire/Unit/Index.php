<?php

namespace App\Http\Livewire\Unit;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\unit\Unit; // نفس النيم سبيس بتاع الموديل عندك

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // فلاتر بسيطة
    public $status = ''; // active / inactive أو فاضي = الكل

    // للـ SweetAlert
    protected $listeners = [
        'deleteConfirmed' => 'delete',
    ];

    // إعادة الصفحة للأولى عند تغيير الفلتر
    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->status = '';
        $this->resetPage();
    }

    public function toggleStatus($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->status = $unit->status === Unit::STATUS_ACTIVE
            ? Unit::STATUS_INACTIVE
            : Unit::STATUS_ACTIVE;

        $unit->save();

        session()->flash('success', __('units.msg_status_toggled'));
    }

    public function delete($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->delete();

        session()->flash('success', __('units.msg_deleted'));
    }

    public function render()
    {
        $query = Unit::query();

        if ($this->status !== '') {
            $query->where('status', $this->status);
        }

        $units = $query->orderByDesc('id')->paginate(10);

        return view('livewire.unit.index', [
            'units' => $units,
        ]);
    }
}
