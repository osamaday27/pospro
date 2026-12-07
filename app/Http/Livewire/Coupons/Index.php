<?php

namespace App\Http\Livewire\Coupons;

use Livewire\Component;
use Livewire\WithPagination;
use App\models\offers\coupons as Coupon;

class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';
    protected $listeners       = ['deleteConfirmed' => 'delete'];

    public $search     = '';
    public $status     = '';
    public $type       = '';
    public $date_from  = null;
    public $date_to    = null;
    public $toDeleteId = null;

    /**
     * لما أي فلتر يتغير نرجّع الباجيناشن لأول صفحة
     */
    public function updating($field)
    {
        if (in_array($field, ['search', 'status', 'type', 'date_from', 'date_to'], true)) {
            $this->resetPage();
        }
    }

    /**
     * فتح الـ SweetAlert لتأكيد الحذف
     */
    public function confirmDelete($id)
    {
        $this->toDeleteId = $id;

        $this->dispatchBrowserEvent('confirm-delete', [
            'id' => $id,
        ]);
    }

    /**
     * تنفيذ الحذف الفعلي
     */
    public function delete($id = null)
    {
        abort_unless(auth()->user()?->can('offers.coupons.manage'), 403);
        $id = $id ?? $this->toDeleteId;

        if (!$id) {
            return;
        }

        if ($coupon = Coupon::find($id)) {
            $coupon->delete(); // SoftDelete من الموديل
            $this->resetPage();
            session()->flash('success', trans('pos.msg_deleted_ok'));
        }
    }

    /**
     * تبديل الحالة بين active / paused فقط
     */
    public function toggleStatus($id)
    {
        abort_unless(auth()->user()?->can('offers.coupons.manage'), 403);
        $coupon = Coupon::findOrFail($id);

        if ($coupon->status === 'active') {
            $coupon->status = 'paused';
        } elseif ($coupon->status === 'paused') {
            $coupon->status = 'active';
        }

        $coupon->save();

        session()->flash('success', trans('pos.msg_status_changed'));
    }

    public function render()
    {
        $locale     = app()->getLocale();
        $searchTerm = $this->search ? '%' . $this->search . '%' : null;

        $query = Coupon::query()
            // 🔍 البحث في الكود والاسم (اللغة الحالية) داخل جروب واحد
            ->when($searchTerm, function ($q) use ($searchTerm, $locale) {
                $q->where(function ($sub) use ($searchTerm, $locale) {
                    $sub->where('code', 'like', $searchTerm)
                        ->orWhere("name->{$locale}", 'like', $searchTerm);
                });
            })

            // فلتر الحالة
            ->when($this->status !== '', function ($q) {
                $q->where('status', $this->status);
            })

            // فلتر النوع
            ->when($this->type !== '', function ($q) {
                $q->where('type', $this->type);
            })

            // فلتر من تاريخ (start_at) مع مراعاة null
            ->when($this->date_from, function ($q) {
                $from = $this->date_from;

                $q->where(function ($w) use ($from) {
                    $w->whereNull('start_at')
                      ->orWhereDate('start_at', '>=', $from);
                });
            })

            // فلتر إلى تاريخ (end_at) مع مراعاة null
            ->when($this->date_to, function ($q) {
                $to = $this->date_to;

                $q->where(function ($w) use ($to) {
                    $w->whereNull('end_at')
                      ->orWhereDate('end_at', '<=', $to);
                });
            })

            ->orderByDesc('id');

        return view('livewire.coupons.index', [
            'coupons' => $query->paginate(10),
        ]);
    }
}
