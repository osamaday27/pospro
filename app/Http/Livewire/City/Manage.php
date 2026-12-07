<?php

namespace App\Http\Livewire\City;

use App\models\city;
use App\models\country;
use App\models\governorate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Manage extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    public $search = '';

    public $perPage = 10;

    // فلاتر أعلى الجدول
    public $filterCountry = '';

    public $filterGovernorate = '';

    // فورم
    public $showModal = false;

    public $editingId = null;

    public $name_ar = '';

    public $name_en = '';

    public $country_id = '';

    public $governorate_ides = '';

    public $countries = [];

    public $governoratesOptions = [];

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->countries = Country::select('id', 'name')->orderBy('name')->get();
    }

    protected function rules()
    {
        return [
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'country_id' => ['required', 'integer', Rule::exists((new Country)->getTable(), 'id')],
            'governorate_ides' => ['required', 'integer', Rule::exists((new Governorate)->getTable(), 'id')],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterCountry()
    {
        $this->filterGovernorate = '';
        $this->resetPage();
    }

    public function updatedFilterGovernorate()
    {
        $this->resetPage();
    }

    public function updatedIdCountry()
    {
        $this->governorate_ides = '';
        $this->loadGovernorates();
    }

    protected function loadGovernorates()
    {
        $this->governoratesOptions = [];
        if ($this->country_id) {
            $this->governoratesOptions = Governorate::where('country_id', $this->country_id)
                ->select('id', 'name')->orderBy('name')->get();
        }
    }

    public function openCreate()
    {
        $this->reset(['editingId', 'name_ar', 'name_en', 'country_id', 'governorate_ides']);
        $this->governoratesOptions = [];
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $row = City::findOrFail($id);
        $this->editingId = $row->id;
        $this->name_ar = $row->getTranslation('name', 'ar');
        $this->name_en = $row->getTranslation('name', 'en');
        $this->country_id = $row->country_id;
        $this->loadGovernorates();
        $this->governorate_ides = $row->governorate_ides;
        $this->showModal = true;
    }

    public function save()
    {
        $data = $this->validate();

        if ($this->editingId) {
            $row = City::findOrFail($this->editingId);
            $row->setTranslations('name', ['ar' => $data['name_ar'], 'en' => $data['name_en']]);
            $row->country_id = $data['country_id'];
            $row->governorate_ides = $data['governorate_ides'];
            $row->save();
        } else {
            City::create([
                'name' => ['ar' => $data['name_ar'], 'en' => $data['name_en']],
                'country_id' => $data['country_id'],
                'governorate_ides' => $data['governorate_ides'],
                'status' => 'active',
            ]);
        }

        $this->showModal = false;
        session()->flash('success', __('Saved successfully'));
    }

    public function delete($id)
    {
        City::findOrFail($id)->delete();
        session()->flash('success', __('Deleted successfully'));
    }

    public function getRowsProperty()
    {
        $q = City::with(['country:id,name', 'governoratees:id,name']);

        if ($this->filterCountry) {
            $q->where('country_id', $this->filterCountry);
        }
        if ($this->filterGovernorate) {
            $q->where('governorate_ides', $this->filterGovernorate);
        }
        if (filled($this->search)) {
            $s = "%{$this->search}%";
            $q->where(fn ($qq) => $qq->where('name->ar', 'like', $s)->orWhere('name->en', 'like', $s));
        }

        return $q->orderByDesc('id')->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.city.manage', [
            'rows' => $this->rows,
            'govsFilterOptions' => $this->filterCountry
                ? Governorate::where('country_id', $this->filterCountry)->select('id', 'name')->orderBy('name')->get()
                : collect(),
        ])->layout('layouts.master');
    }
}
