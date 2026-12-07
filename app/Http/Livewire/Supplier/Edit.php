<?php

namespace App\Http\Livewire\Supplier;

use Livewire\Component;
use App\models\supplier\supplier;
use App\models\product\category;
use App\models\supplier\paymentterm;
// ✅ الجغرافيا داخل App\models مباشرة
use App\models\country;
use App\models\governorate;
use App\models\city;
use App\models\area;
use Illuminate\Support\Facades\Schema;

class Edit extends Component
{
    public supplier $supplier;

    public $code;
    public $name = ['ar' => '', 'en' => ''];
    public $commercial_register;
    public $tax_number;

    public $category_id;
    public $payment_term_id;

    public $country_id;
    public $governorate_id;
    public $city_id;
    public $area_id;

    public $status = 'active';

    // 🆕 عناوين المورد
    public $addresses = [];

    // 🆕 جهات الاتصال
    public $contacts = [];

    public function mount(supplier $supplier)
    {
        $this->supplier = $supplier;

        $this->code = $supplier->code;
        $this->name = [
            'ar' => $supplier->getTranslation('name', 'ar'),
            'en' => $supplier->getTranslation('name', 'en'),
        ];
        $this->commercial_register = $supplier->commercial_register;
        $this->tax_number          = $supplier->tax_number;

        $this->category_id     = $supplier->category_id;
        $this->payment_term_id = $supplier->payment_term_id;

        $this->country_id      = $supplier->country_id;
        $this->governorate_id  = $supplier->governorate_id;
        $this->city_id         = $supplier->city_id;
        $this->area_id         = $supplier->area_id;

        $this->status = $supplier->status;

        // 🆕 تحميل العناوين الموجودة
        if (method_exists($supplier, 'addresses')) {
            $this->addresses = $supplier->addresses->map(function ($addr) {
                $label   = method_exists($addr, 'getTranslations') ? $addr->getTranslations('label') : ['ar' => $addr->label ?? '', 'en' => $addr->label ?? ''];
                $address = method_exists($addr, 'getTranslations') ? $addr->getTranslations('address_line') : ['ar' => $addr->address_line ?? '', 'en' => $addr->address_line ?? ''];

                return [
                    'label_ar'    => $label['ar'] ?? '',
                    'label_en'    => $label['en'] ?? '',
                    'address_ar'  => $address['ar'] ?? '',
                    'address_en'  => $address['en'] ?? '',
                    'postal_code' => $addr->postal_code ?? '',
                    'is_default'  => (bool) ($addr->is_default ?? false),
                ];
            })->toArray();
        }

        if (empty($this->addresses)) {
            $this->addresses = [
                [
                    'label_ar'    => '',
                    'label_en'    => '',
                    'address_ar'  => '',
                    'address_en'  => '',
                    'postal_code' => '',
                    'is_default'  => false,
                ],
            ];
        }

        // 🆕 تحميل جهات الاتصال
        if (method_exists($supplier, 'contacts')) {
            $this->contacts = $supplier->contacts->map(function ($c) {
                $name = method_exists($c, 'getTranslations') ? $c->getTranslations('name') : ['ar' => $c->name ?? '', 'en' => $c->name ?? ''];
                $role = method_exists($c, 'getTranslations') ? $c->getTranslations('role') : ['ar' => $c->role ?? '', 'en' => $c->role ?? ''];

                return [
                    'name_ar'   => $name['ar'] ?? '',
                    'name_en'   => $name['en'] ?? '',
                    'role_ar'   => $role['ar'] ?? '',
                    'role_en'   => $role['en'] ?? '',
                    'phone'     => $c->phone ?? '',
                    'email'     => $c->email ?? '',
                    'is_primary'=> (bool) ($c->is_primary ?? false),
                ];
            })->toArray();
        }

        if (empty($this->contacts)) {
            $this->contacts = [
                [
                    'name_ar'   => '',
                    'name_en'   => '',
                    'role_ar'   => '',
                    'role_en'   => '',
                    'phone'     => '',
                    'email'     => '',
                    'is_primary'=> false,
                ],
            ];
        }
    }

    protected function rules()
    {
        return [
            'code' => 'required|string|max:50|unique:suppliers,code,' . $this->supplier->id,
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'commercial_register' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'payment_term_id' => 'nullable|exists:payment_terms,id',

            'country_id' => 'nullable|exists:country,id',
            'governorate_id' => 'nullable|exists:governorate,id',
            'city_id' => 'nullable|exists:city,id',
            'area_id' => 'nullable|exists:Area,id',

            'status' => 'required|in:active,inactive',

            'addresses.*.label_ar'    => 'nullable|string|max:255',
            'addresses.*.label_en'    => 'nullable|string|max:255',
            'addresses.*.address_ar'  => 'nullable|string|max:500',
            'addresses.*.address_en'  => 'nullable|string|max:500',
            'addresses.*.postal_code' => 'nullable|string|max:50',
            'addresses.*.is_default'  => 'boolean',

            'contacts.*.name_ar'    => 'nullable|string|max:255',
            'contacts.*.name_en'    => 'nullable|string|max:255',
            'contacts.*.role_ar'    => 'nullable|string|max:255',
            'contacts.*.role_en'    => 'nullable|string|max:255',
            'contacts.*.phone'      => 'nullable|string|max:100',
            'contacts.*.email'      => 'nullable|email|max:255',
            'contacts.*.is_primary' => 'boolean',
        ];
    }

    protected $messages = [
        'code.required' => 'كود المورد مطلوب',
        'code.unique' => 'هذا الكود مستخدم من قبل',
        'name.ar.required' => 'الاسم بالعربية مطلوب',
        'name.en.required' => 'الاسم بالإنجليزية مطلوب',
        'category_id.exists' => 'تصنيف غير صحيح',
        'payment_term_id.exists' => 'شرط دفع غير صحيح',
        'country_id.exists' => 'الدولة غير صحيحة',
        'governorate_id.exists' => 'المحافظة غير صحيحة',
        'city_id.exists' => 'المدينة غير صحيحة',
        'area_id.exists' => 'المنطقة غير صحيحة',
        'status.in' => 'قيمة الحالة غير صحيحة',
    ];

    public function updatedGovernorateId()
    {
        $this->city_id = null;
        $this->area_id = null;
    }

    public function updatedCityId()
    {
        $this->area_id = null;
    }

    // 🆕 نفس دوال الإضافة/الحذف
    public function addAddressRow()
    {
        $this->addresses[] = [
            'label_ar'    => '',
            'label_en'    => '',
            'address_ar'  => '',
            'address_en'  => '',
            'postal_code' => '',
            'is_default'  => false,
        ];
    }

    public function removeAddressRow($index)
    {
        unset($this->addresses[$index]);
        $this->addresses = array_values($this->addresses);
    }

    public function addContactRow()
    {
        $this->contacts[] = [
            'name_ar'   => '',
            'name_en'   => '',
            'role_ar'   => '',
            'role_en'   => '',
            'phone'     => '',
            'email'     => '',
            'is_primary'=> false,
        ];
    }

    public function removeContactRow($index)
    {
        unset($this->contacts[$index]);
        $this->contacts = array_values($this->contacts);
    }

    public function update()
    {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            $this->validate();

            $this->supplier->update([
                'code'               => $this->code,
                'name'               => $this->name,
                'commercial_register'=> $this->commercial_register,
                'tax_number'         => $this->tax_number,
                'category_id'        => $this->category_id,
                'payment_term_id'    => $this->payment_term_id,
                'country_id'         => $this->country_id,
                'governorate_id'     => $this->governorate_id,
                'city_id'            => $this->city_id,
                'area_id'            => $this->area_id,
                'status'             => $this->status,
            ]);

            // 🆕 نحدّث العناوين/جهات الاتصال
            $this->resyncAddresses($this->supplier);
            $this->resyncContacts($this->supplier);

            session()->flash('success', __('pos.updated_success'));
            return redirect()->route('suppliers.index');
        });
    }

    protected function resyncAddresses(supplier $supplier)
    {
        if (! method_exists($supplier, 'addresses')) {
            return;
        }

        $relation = $supplier->addresses();
        $table    = $relation->getRelated()->getTable();

        if (! Schema::hasTable($table)) {
            return;
        }

        $columns = Schema::getColumnListing($table);

        // نمسح القديم ونبني من جديد
        $relation->delete();

        foreach ($this->addresses as $row) {
            if (
                empty($row['label_ar']) &&
                empty($row['label_en']) &&
                empty($row['address_ar']) &&
                empty($row['address_en']) &&
                empty($row['postal_code'])
            ) {
                continue;
            }

            $payload = [
                'label' => [
                    'ar' => $row['label_ar'] ?? '',
                    'en' => $row['label_en'] ?? '',
                ],
                'address_line' => [
                    'ar' => $row['address_ar'] ?? '',
                    'en' => $row['address_en'] ?? '',
                ],
                'postal_code' => $row['postal_code'] ?? null,
                'is_default'  => ! empty($row['is_default']),
            ];

            $payload = array_intersect_key($payload, array_flip($columns));
            if (empty($payload)) {
                continue;
            }

            $relation->create($payload);
        }
    }

    protected function resyncContacts(supplier $supplier)
    {
        if (! method_exists($supplier, 'contacts')) {
            return;
        }

        $relation = $supplier->contacts();
        $table    = $relation->getRelated()->getTable();

        if (! Schema::hasTable($table)) {
            return;
        }

        $columns = Schema::getColumnListing($table);

        $relation->delete();

        foreach ($this->contacts as $row) {
            if (
                empty($row['name_ar']) &&
                empty($row['name_en']) &&
                empty($row['phone']) &&
                empty($row['email'])
            ) {
                continue;
            }

            $payload = [
                'name' => [
                    'ar' => $row['name_ar'] ?? '',
                    'en' => $row['name_en'] ?? '',
                ],
                'role' => [
                    'ar' => $row['role_ar'] ?? '',
                    'en' => $row['role_en'] ?? '',
                ],
                'phone'      => $row['phone'] ?? null,
                'email'      => $row['email'] ?? null,
                'is_primary' => ! empty($row['is_primary']),
            ];

            $payload = array_intersect_key($payload, array_flip($columns));
            if (empty($payload)) {
                continue;
            }

            $relation->create($payload);
        }
    }

    public function render()
    {
        $country = country::orderBy('id', 'asc')->get();

        $governorates = governorate::orderBy('id', 'asc')->get();

        $cities = $this->governorate_id
            ? city::where('governorate_ides', $this->governorate_id)->orderBy('id', 'asc')->get()
            : ($this->supplier->governorate_id
                ? city::where('governorate_ides', $this->supplier->governorate_id)->orderBy('id', 'asc')->get()
                : collect());

        $areas = $this->city_id
            ? area::where('city_id', $this->city_id)->orderBy('id', 'asc')->get()
            : ($this->supplier->city_id
                ? area::where('city_id', $this->supplier->city_id)->orderBy('id', 'asc')->get()
                : collect());

        return view('livewire.supplier.edit', [
            'categories'   => category::where('status', 'active')->get(),
            'terms'        => paymentterm::where('status', 'active')->get(),
            'country'      => $country,
            'governorates' => $governorates,
            'cities'       => $cities,
            'areas'        => $areas,
        ]);
    }
}
