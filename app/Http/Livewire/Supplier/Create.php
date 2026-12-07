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

class Create extends Component
{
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

    public function mount()
    {
        // صف افتراضي واحد علشان اليوزر يكتب فيه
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

    protected $rules = [
        'code' => 'required|string|max:50|unique:suppliers,code',
        'name.ar' => 'required|string|max:255',
        'name.en' => 'required|string|max:255',
        'commercial_register' => 'nullable|string|max:100',
        'tax_number' => 'nullable|string|max:100',
        'category_id' => 'nullable|exists:categories,id',
        'payment_term_id' => 'nullable|exists:payment_terms,id',

        // ⚠️ أسماء الجداول كما ذكرت
        'country_id' => 'nullable|exists:country,id',
        'governorate_id' => 'nullable|exists:governorate,id',
        'city_id' => 'nullable|exists:city,id',
        'area_id' => 'nullable|exists:Area,id',

        'status' => 'required|in:active,inactive',

        // 🆕 قواعد بسيطة للعناوين وجهات الاتصال (اختيارية)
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

    protected $messages = [
        'code.required' => 'كود المورد مطلوب',
        'code.unique'   => 'هذا الكود مستخدم من قبل',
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

    // ريسيت سلسلي للـ selects
    public function updatedGovernorateId()
    {
        $this->city_id = null;
        $this->area_id = null;
    }

    public function updatedCityId()
    {
        $this->area_id = null;
    }

    /** 🆕 إضافة / حذف صف عنوان */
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

    /** 🆕 إضافة / حذف صف جهة اتصال */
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

    public function save()
    {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            $this->validate();

            $supplier = supplier::create([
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

            // 🆕 حفظ العناوين إن وُجدت العلاقة والجدول
            $this->syncAddresses($supplier);

            // 🆕 حفظ جهات الاتصال إن وُجدت العلاقة والجدول
            $this->syncContacts($supplier);

            session()->flash('success', __('pos.created_success'));
            return redirect()->route('suppliers.index');
        });
    }

    /** 🆕 مزامنة العناوين مع علاقة supplier->addresses() إن وُجدت */
    protected function syncAddresses(supplier $supplier)
    {
        if (empty($this->addresses) || ! method_exists($supplier, 'addresses')) {
            return;
        }

        $relation = $supplier->addresses();
        $table    = $relation->getRelated()->getTable();

        if (! Schema::hasTable($table)) {
            return;
        }

        $columns = Schema::getColumnListing($table);

        foreach ($this->addresses as $row) {
            // لو السطر كله فاضي سيبه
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
                // نفترض أن الحقول translatable: label + address_line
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
                // ممكن لاحقًا نضيف country_id .. إلخ لو حبيت
            ];

            // فلترة الأعمدة الموجودة فعليًا في الجدول
            $payload = array_intersect_key($payload, array_flip($columns));
            if (empty($payload)) {
                continue;
            }

            $relation->create($payload);
        }
    }

    /** 🆕 مزامنة جهات الاتصال مع علاقة supplier->contacts() إن وُجدت */
    protected function syncContacts(supplier $supplier)
    {
        if (empty($this->contacts) || ! method_exists($supplier, 'contacts')) {
            return;
        }

        $relation = $supplier->contacts();
        $table    = $relation->getRelated()->getTable();

        if (! Schema::hasTable($table)) {
            return;
        }

        $columns = Schema::getColumnListing($table);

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
        $country      = country::orderBy('id', 'asc')->get();
        $governorates = governorate::orderBy('id', 'asc')->get();
        $cities       = $this->governorate_id
            ? city::where('governorate_ides', $this->governorate_id)->orderBy('id', 'asc')->get()
            : collect();
        $areas        = $this->city_id
            ? area::where('city_id', $this->city_id)->orderBy('id', 'asc')->get()
            : collect();

        return view('livewire.supplier.create', [
            'categories'   => category::where('status', 'active')->get(),
            'terms'        => paymentterm::where('status', 'active')->get(),
            'country'      => $country,
            'governorates' => $governorates,
            'cities'       => $cities,
            'areas'        => $areas,
        ]);
    }
}
