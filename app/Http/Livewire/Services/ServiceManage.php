<?php

namespace App\Http\Livewire\Services;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\service as Service;

class ServiceManage extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // نموذج
    public $service_id;
    public $code;
    public $barcode;
    public $name_ar;
    public $name_en;
    public $description_ar;
    public $description_en;
    public $cost_price;   // ⭐ جديد
    public $sale_price;   // ⭐ جديد
    public $status = 'active';

    // فلاتر / بحث
    public $search = '';
    public $filter_status = '';

    // ليستنر للحذف من SweetAlert
    protected $listeners = [
        'deleteConfirmed' => 'delete',
    ];

    /* ================== Rules & Messages ================== */

    protected function rules(): array
    {
        $id = $this->service_id ?: 'NULL';

        return [
            'code'           => 'required|string|max:191|unique:services,code,' . $id . ',id,deleted_at,NULL',
            'barcode'        => 'nullable|string|max:191|unique:services,barcode,' . $id . ',id,deleted_at,NULL',
            'name_ar'        => 'required|string|max:191',
            'name_en'        => 'required|string|max:191',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'cost_price'     => 'nullable|numeric|min:0', // ⭐ جديد
            'sale_price'     => 'nullable|numeric|min:0', // ⭐ جديد
            'status'         => 'required|in:active,inactive',
        ];
    }

    protected $messages = [
        'code.required'    => 'كود الخدمة مطلوب.',
        'code.unique'      => 'كود الخدمة مستخدم من قبل.',
        'barcode.unique'   => 'الباركود مستخدم من قبل.',
        'name_ar.required' => 'الاسم العربي للخدمة مطلوب.',
        'name_en.required' => 'الاسم الإنجليزي للخدمة مطلوب.',
        'cost_price.numeric' => 'سعر التكلفة يجب أن يكون رقمًا.',
        'sale_price.numeric' => 'سعر البيع يجب أن يكون رقمًا.',
        'status.required'  => 'حالة الخدمة مطلوبة.',
        'status.in'        => 'قيمة حالة الخدمة غير صحيحة.',
    ];

    /* ================== Hooks ================== */

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    /* ================== أزرار وأكشنز ================== */

    public function createNew(): void
    {
        $this->resetForm();
        $this->status = 'active';
    }

    public function edit(int $id): void
    {
        $service = Service::findOrFail($id);

        $this->service_id      = $service->id;
        $this->code            = $service->code;
        $this->barcode         = $service->barcode;
        $this->name_ar         = $service->name_ar;
        $this->name_en         = $service->name_en;
        $this->description_ar  = $service->description_ar;
        $this->description_en  = $service->description_en;
        $this->cost_price      = $service->cost_price;   // ⭐ جديد
        $this->sale_price      = $service->sale_price;   // ⭐ جديد
        $this->status          = $service->status;
    }

    public function toggleStatus(int $id): void
    {
        $service = Service::findOrFail($id);

        $service->status = $service->status === 'active' ? 'inactive' : 'active';
        $service->save();

        session()->flash('success', trans('pos.msg_service_status_toggled', [], app()->getLocale())
            ?? 'تم تغيير حالة الخدمة بنجاح.');
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'code'           => $this->code,
            'barcode'        => $this->barcode ?: null,
            'name_ar'        => $this->name_ar,
            'name_en'        => $this->name_en,
            'description_ar' => $this->description_ar ?: null,
            'description_en' => $this->description_en ?: null,
            'cost_price'     => $this->cost_price !== '' ? $this->cost_price : null, // ⭐
            'sale_price'     => $this->sale_price !== '' ? $this->sale_price : null, // ⭐
            'status'         => $this->status ?: 'active',
        ];

        if ($this->service_id) {
            $service = Service::findOrFail($this->service_id);
            $service->update($data);

            session()->flash('success', trans('pos.msg_service_updated', [], app()->getLocale())
                ?? 'تم تحديث بيانات الخدمة بنجاح.');
        } else {
            $service = Service::create($data);
            $this->service_id = $service->id;

            session()->flash('success', trans('pos.msg_service_created', [], app()->getLocale())
                ?? 'تم إنشاء الخدمة بنجاح.');
        }
    }

    public function delete(int $id): void
    {
        $service = Service::findOrFail($id);
        $service->delete();

        if ($this->service_id == $id) {
            $this->resetForm();
        }

        session()->flash('success', trans('pos.msg_service_deleted', [], app()->getLocale())
            ?? 'تم حذف الخدمة بنجاح.');
    }

    public function resetForm(): void
    {
        $this->reset([
            'service_id',
            'code',
            'barcode',
            'name_ar',
            'name_en',
            'description_ar',
            'description_en',
            'cost_price',   // ⭐
            'sale_price',   // ⭐
        ]);

        $this->status = 'active';
        $this->resetValidation();
    }

    /* ================== إحصائيات الهيدر ================== */

    public function getStatsProperty(): array
    {
        return [
            'total'    => Service::count(),
            'active'   => Service::where('status', 'active')->count(),
            'inactive' => Service::where('status', 'inactive')->count(),
        ];
    }

    /* ================== Render ================== */

    public function render()
    {
        $query = Service::query();

        if ($this->search) {
            $s = '%' . $this->search . '%';

            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', $s)
                    ->orWhere('barcode', 'like', $s)
                    ->orWhere('name_ar', 'like', $s)
                    ->orWhere('name_en', 'like', $s);
            });
        }

        if ($this->filter_status !== '') {
            $query->where('status', $this->filter_status);
        }

        $services = $query
            ->orderBy('code')
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.services.service-manage', [
            'services' => $services,
            'stats'    => $this->stats,
        ]);
    }
}
