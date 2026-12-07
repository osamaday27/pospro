<?php

namespace App\Http\Livewire\Area;

use App\models\area;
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

    public $filterCountry = '';

    public $filterGovernorate = '';

    public $filterCity = '';

    public $showModal = false;

    public $editingId = null;

    public $name_ar = '';

    public $name_en = '';

    public $country_id = '';

    public $governorate_ides = '';

    public $city_id = '';

    public $countries = [];

    public $governoratesOptions = [];

    public $citiesOptions = [];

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
            'city_id' => ['required', 'integer', Rule::exists((new City)->getTable(), 'id')],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterCountry()
    {
        $this->filterGovernorate = '';
        $this->filterCity = '';
        $this->resetPage();
    }

    public function updatedFilterGovernorate()
    {
        $this->filterCity = '';
        $this->resetPage();
    }

    public function updatedFilterCity()
    {
        $this->resetPage();
    }

    public function updatedIdCountry()
    {
        $this->governorate_ides = '';
        $this->city_id = '';
        $this->loadGovernorates();
        $this->citiesOptions = [];
    }

    public function updatedIdGovernoratees()
    {
        $this->city_id = '';
        $this->loadCities();
    }

    protected function loadGovernorates()
    {
        $this->governoratesOptions = [];
        if ($this->country_id) {
            $this->governoratesOptions = Governorate::where('country_id', $this->country_id)
                ->select('id', 'name')->orderBy('name')->get();
        }
    }

    protected function loadCities()
    {
        $this->citiesOptions = [];
        if ($this->governorate_ides) {
            $this->citiesOptions = City::where('governorate_ides', $this->governorate_ides)
                ->select('id', 'name')->orderBy('name')->get();
        }
    }

    public function openCreate()
    {
        $this->reset(['editingId', 'name_ar', 'name_en', 'country_id', 'governorate_ides', 'city_id']);
        $this->governoratesOptions = [];
        $this->citiesOptions = [];
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $row = Area::findOrFail($id);
        $this->editingId = $row->id;
        $this->name_ar = $row->getTranslation('name', 'ar');
        $this->name_en = $row->getTranslation('name', 'en');
        $this->country_id = $row->country_id;
        $this->loadGovernorates();
        $this->governorate_ides = $row->governorate_ides;
        $this->loadCities();
        $this->city_id = $row->city_id;
        $this->showModal = true;
    }

    public function save()
    {
        $data = $this->validate();

        if ($this->editingId) {
            $row = Area::findOrFail($this->editingId);
            $row->setTranslations('name', ['ar' => $data['name_ar'], 'en' => $data['name_en']]);
            $row->fill([
                'country_id' => $data['country_id'],
                'governorate_ides' => $data['governorate_ides'],
                'city_id' => $data['city_id'],
            ])->save();
        } else {
            Area::create([
                'name' => ['ar' => $data['name_ar'], 'en' => $data['name_en']],
                'country_id' => $data['country_id'],
                'governorate_ides' => $data['governorate_ides'],
                'city_id' => $data['city_id'],
                'status' => 'active',
            ]);
        }

        $this->showModal = false;
        session()->flash('success', __('Saved successfully'));
    }

    public function delete($id)
    {
        Area::findOrFail($id)->delete();
        session()->flash('success', __('Deleted successfully'));
    }

    public function getRowsProperty()
    {
        $q = Area::with(['country:id,name', 'governoratees:id,name', 'city:id,name']);

        if ($this->filterCountry) {
            $q->where('country_id', $this->filterCountry);
        }
        if ($this->filterGovernorate) {
            $q->where('governorate_ides', $this->filterGovernorate);
        }
        if ($this->filterCity) {
            $q->where('city_id', $this->filterCity);
        }

        if (filled($this->search)) {
            $s = "%{$this->search}%";
            $q->where(fn ($qq) => $qq->where('name->ar', 'like', $s)->orWhere('name->en', 'like', $s));
        }

        return $q->orderByDesc('id')->paginate($this->perPage);
    }

    public function render()
    {
        $govsFilter = $this->filterCountry
            ? Governorate::where('country_id', $this->filterCountry)->select('id', 'name')->orderBy('name')->get()
            : collect();

        $citiesFilter = $this->filterGovernorate
            ? City::where('governorate_ides', $this->filterGovernorate)->select('id', 'name')->orderBy('name')->get()
            : collect();

        return view('livewire.area.manage', [
            'rows' => $this->rows,
            'govsFilterOptions' => $govsFilter,
            'citiesFilterOptions' => $citiesFilter,
        ])->layout('layouts.master');
    }
}
