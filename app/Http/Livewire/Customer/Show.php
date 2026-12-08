<?php

namespace App\Http\Livewire\Customer;

use App\models\customer\customer as Customer;
use App\models\pos\Pos;
use Illuminate\Support\Str;
use Livewire\Component;

class Show extends Component
{
    public $customerId;   // لا تستخدم $id

    public $row;

    // إحصائيات ملخصة
    public $stats = [
        'sales_count' => 0,
        'sales_total' => 0.0,
        'last_sale_at' => null,
        'balance_due'  => 0.0,
    ];

    // آخر فواتير للعرض
    public $invoices = [];

    protected $listeners = [
        'deleteConfirmed' => 'delete',
    ];

    public function mount($customerId)
    {
        $this->customerId = (int) $customerId;
        $this->row = Customer::findOrFail($this->customerId);
        $this->loadStats();
    }

    /** ترجمة قيمة (تدعم JSON) */
    public function tr($value, $fallback = '—')
    {
        if ($value === null || $value === '') {
            return $fallback;
        }

        if (is_string($value) && Str::startsWith(trim($value), '{')) {
            $a = json_decode($value, true) ?: [];

            return $a[app()->getLocale()] ?? $a['ar'] ?? $a['en'] ?? $fallback;
        }

        return $value;
    }

    /** تحميل إحصائيات وآخر فواتير العميل (الفواتير الملغاة مستبعدة من الإجماليات) */
    private function loadStats(): void
    {
        $base = Pos::query()
            ->where('customer_id', $this->row->id)
            ->where('status', Pos::STATUS_POSTED); // المؤكدة فقط (المسودات لا تُحتسب)

        $agg = (clone $base)
            ->selectRaw('COUNT(*) AS cnt, COALESCE(SUM(grand_total), 0) AS total, COALESCE(SUM(due_total), 0) AS due, MAX(pos_date) AS last_at')
            ->first();

        $this->stats = [
            'sales_count' => (int) ($agg->cnt ?? 0),
            'sales_total' => (float) ($agg->total ?? 0),
            'last_sale_at' => $agg->last_at ?? null,
            'balance_due' => (float) ($agg->due ?? 0),
        ];

        $this->invoices = Pos::query()
            ->where('customer_id', $this->row->id)
            ->latest('pos_date')
            ->latest('id')
            ->limit(10)
            ->get(['id', 'pos_no', 'pos_date', 'status', 'grand_total'])
            ->map(fn (Pos $r) => [
                'id' => $r->id,
                'sale_no' => $r->pos_no ?: ('#'.$r->id),
                'date' => $r->pos_date,
                'status' => $r->status,
                'grand_total' => (float) $r->grand_total,
            ])
            ->all();
    }

    public function toggleStatus(): void
    {
        abort_unless(auth()->user()?->can('customers.edit'), 403);
        $this->row->status = $this->row->status === 'active' ? 'inactive' : 'active';
        $this->row->save();
        session()->flash('success', __('pos.status_changed'));
        $this->dispatchBrowserEvent('toast', ['type' => 'success', 'text' => __('pos.status_changed')]);
    }

    public function delete()
    {
        abort_unless(auth()->user()?->can('customers.delete'), 403);
        $this->row->delete();
        session()->flash('success', __('pos.deleted_ok'));

        return redirect()->route('customers.index');
    }

    public function render()
    {
        return view('livewire.customer.show');
    }
}
