<?php

namespace App\Http\Livewire\Pos;

use App\models\customer\customer as Customer;
use App\models\inventory\warehouse as Warehouse;
use App\models\pos\Pos;
use App\Services\Pos\PosSaleService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use WithPagination;

    /** ترقيم الصفحات بتصميم Bootstrap (الافتراضي Tailwind غير محمّل في المشروع) */
    protected $paginationTheme = 'bootstrap';

    // 🔔 اسمع حدث الحذف القادم من SweetAlert
    protected $listeners = ['deleteConfirmed' => 'delete'];

    // فلاتر
    public string $q = '';

    public ?string $date_from = null;

    public ?string $date_to = null;

    public $warehouse_id = null;

    public $customer_id = null;

    public ?string $status = null;

    /** unpaid | partial | paid */
    public ?string $payment_status = null;

    // تحكم الجدول
    public $perPage = 10;

    public string $sortBy = 'pos_date';

    public string $sortDir = 'desc';

    // مصادر الفلاتر
    public $warehouses;

    public $customers;

    protected $queryString = [
        'q' => ['except' => ''],
        'date_from' => ['except' => null],
        'date_to' => ['except' => null],
        'warehouse_id' => ['except' => null],
        'customer_id' => ['except' => null],
        'status' => ['except' => null],
        'payment_status' => ['except' => null],
        'sortBy' => ['except' => 'pos_date'],
        'sortDir' => ['except' => 'desc'],
        'perPage' => ['except' => 10],
        'page' => ['except' => 1],
    ];

    public function mount(): void
    {
        $this->warehouses = Warehouse::orderBy('id')->get(['id', 'name']);
        $this->customers = Customer::latest('id')->limit(500)->get(['id', 'name']);

        if (! $this->date_from && ! $this->date_to) {
            $this->date_from = Carbon::today()->startOfMonth()->toDateString();
            $this->date_to = Carbon::today()->toDateString();
        }
    }

    /** اسم مترجم من JSON أو نص عادي مع فول-باك */
    private function localize($raw): string
    {
        $locale = app()->getLocale() ?: 'ar';

        if (is_array($raw)) {
            return (string) ($raw[$locale] ?? ($raw['ar'] ?? (reset($raw) ?: '')));
        }

        if (is_string($raw)) {
            $t = trim($raw);
            if ($t !== '' && (Str::startsWith($t, '{') || Str::startsWith($t, '['))) {
                $arr = json_decode($t, true);
                if (is_array($arr)) {
                    return (string) ($arr[$locale] ?? ($arr['ar'] ?? (reset($arr) ?: '')));
                }
            }

            return $t;
        }

        return (string) $raw;
    }

    // reset pagination عند تغيير أي فلتر
    public function updatingQ()
    {
        $this->resetPage();
    }

    public function updatingDateFrom()
    {
        $this->resetPage();
    }

    public function updatingDateTo()
    {
        $this->resetPage();
    }

    public function updatingWarehouseId()
    {
        $this->resetPage();
    }

    public function updatingCustomerId()
    {
        $this->resetPage();
    }

    public function updatingPaymentStatus()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function updatingSortDir()
    {
        $this->resetPage();
    }

    public function sort(string $col): void
    {
        if ($this->sortBy === $col) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $col;
            $this->sortDir = 'asc';
        }
    }

    public function clearFilters(): void
    {
        $this->q = '';
        $this->date_from = Carbon::today()->startOfMonth()->toDateString();
        $this->date_to = Carbon::today()->toDateString();
        $this->warehouse_id = null;
        $this->customer_id = null;
        $this->status = null;
        $this->payment_status = null;
        $this->perPage = 10;
        $this->sortBy = 'pos_date';
        $this->sortDir = 'desc';
        $this->resetPage();
    }

    /** إلغاء الفاتورة (يعيد المخزون ويبطل الحركة المالية) ثم حذفها حذفاً ناعماً */
    public function delete(int $id, PosSaleService $sales): void
    {
        abort_unless(auth()->user()->can('pos.sales.cancel'), 403);

        if (Pos::whereKey($id)->exists()) {
            $sales->cancel($id)->delete();
            session()->flash('success', __('pos.deleted_ok'));
        }

        $this->resetPage();
    }

    private function baseQuery()
    {
        return Pos::query()
            ->with(['warehouse:id,name', 'customer:id,name'])
            ->when($this->q, function ($qq) {
                $txt = mb_strtolower($this->q);
                $qq->where(function ($w) use ($txt) {
                    $w->whereRaw('LOWER(pos_no) LIKE ?', ["%{$txt}%"])
                        ->orWhereRaw('LOWER(status)  LIKE ?', ["%{$txt}%"])
                        ->orWhereRaw('LOWER(notes)   LIKE ?', ["%{$txt}%"]);
                });
            })
            ->when($this->date_from, fn ($qq) => $qq->whereDate('pos_date', '>=', $this->date_from))
            ->when($this->date_to, fn ($qq) => $qq->whereDate('pos_date', '<=', $this->date_to))
            ->when($this->warehouse_id, fn ($qq) => $qq->where('warehouse_id', $this->warehouse_id))
            ->when($this->customer_id, fn ($qq) => $qq->where('customer_id', $this->customer_id))
            ->when($this->status, fn ($qq) => $qq->where('status', $this->status))
            ->when(in_array($this->payment_status, ['unpaid', 'partial', 'paid'], true), fn ($qq) => $qq
                ->where('status', Pos::STATUS_POSTED)
                ->where('payment_status', $this->payment_status));
    }

    private const SORTABLE = ['pos_date', 'pos_no', 'grand_total', 'paid_total', 'due_total', 'status', 'id'];

    public function render()
    {
        // القيم تأتي من رابط الصفحة ⇒ نقيّدها بقائمة مسموحة
        $sortBy = in_array($this->sortBy, self::SORTABLE, true) ? $this->sortBy : 'pos_date';
        $sortDir = $this->sortDir === 'asc' ? 'asc' : 'desc';
        $perPage = in_array((int) $this->perPage, [10, 25, 50, 100], true) ? (int) $this->perPage : 10;

        $rows = $this->baseQuery()
            ->orderBy($sortBy, $sortDir)
            ->orderByDesc('id')
            ->paginate($perPage);

        return view('livewire.pos.index', [
            'rows' => $rows,
            'warehouses' => $this->warehouses,
            'customers' => $this->customers,
            // نمرر الدالة كـ callable للاستخدام في الـ Blade
            'loc' => fn ($v) => $this->localize($v),
        ]);
    }
}
