<?php

namespace App\Http\Livewire\Supplier;

use Livewire\Component;
use App\models\supplier\supplier;
use App\models\purchases\purchases;
use App\models\supplier\supplierpaymentplan;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;

class SupplierStatementReport extends Component
{
    public $supplierId;
    public $from_date;
    public $to_date;

    public function mount($supplierId = null)
    {
        $this->supplierId = $supplierId;
        $this->from_date  = null;
        $this->to_date    = null;
    }

    public function updatedSupplierId()
    {
        // عند تغيير المورد نظف التواريخ
        $this->from_date = null;
        $this->to_date   = null;
    }

    protected function buildMovements(purchases $purchasesModel, supplierpaymentplan $plansModel, $supplierId): Collection
    {
        $movements = collect();

        // 🧾 فواتير المشتريات (مدين)
        $purchases = $purchasesModel->newQuery()
            ->where('supplier_id', $supplierId)
            ->where('status', 'posted')
            ->when($this->from_date, fn($q) => $q->whereDate('purchase_date', '>=', $this->from_date))
            ->when($this->to_date, fn($q) => $q->whereDate('purchase_date', '<=', $this->to_date))
            ->orderBy('purchase_date')
            ->get();

        foreach ($purchases as $p) {
            $movements->push([
                'date'        => Carbon::parse($p->purchase_date),
                'type'        => 'invoice',
                'ref'         => $p->purchase_no,
                'description' => 'فاتورة مشتريات #' . $p->purchase_no,
                'debit'       => (float) $p->grand_total,
                'credit'      => 0.0,
                'meta'        => ['purchase_id' => $p->id],
            ]);
        }

        // 💸 دفعات الأقساط (دائن)
        $plans = $plansModel->newQuery()
            ->where('supplier_id', $supplierId)
            ->whereIn('status', ['paid', 'pending']) // ممكن تعدلها حسب المطلوب
            ->when($this->from_date, fn($q) => $q->whereDate('due_date', '>=', $this->from_date))
            ->when($this->to_date, fn($q) => $q->whereDate('due_date', '<=', $this->to_date))
            ->orderBy('due_date')
            ->get();

        foreach ($plans as $plan) {
            $date = $plan->paid_at ?: $plan->due_date;

            $movements->push([
                'date'        => Carbon::parse($date),
                'type'        => 'payment',
                'ref'         => optional($plan->purchase)->purchase_no ?? '',
                'description' => 'سداد قسط رقم ' . $plan->installment_no .
                                 ' للفاتورة #' . (optional($plan->purchase)->purchase_no ?? ''),
                'debit'       => 0.0,
                'credit'      => (float) $plan->amount,
                'meta'        => [
                    'purchase_id'     => $plan->purchase_id,
                    'payment_plan_id' => $plan->id,
                ],
            ]);
        }

        // ترتيب حسب التاريخ + بناء الرصيد التراكمي
        $movements = $movements
            ->sortBy('date')
            ->values();

        $running = 0.0;

        return $movements->map(function ($row) use (&$running) {
            $running += $row['debit'] - $row['credit'];
            $row['balance'] = $running;

            return $row;
        });
    }

    public function resetFilters()
    {
        $this->from_date = null;
        $this->to_date   = null;
    }

    public function render()
    {
        $suppliers = supplier::orderBy('code')->get();
        $supplier  = null;
        $movements = collect();

        if ($this->supplierId) {
            $supplier = supplier::find($this->supplierId);

            if ($supplier) {
                $movements = $this->buildMovements(
                    new purchases(),
                    new supplierpaymentplan(),
                    $supplier->id
                );
            }
        }

        $totals = [
            'debit'   => $movements->sum('debit'),
            'credit'  => $movements->sum('credit'),
            'balance' => optional($movements->last())['balance'] ?? 0,
        ];

        return view('livewire.supplier.supplier-statement-report', [
            'suppliers' => $suppliers,
            'supplier'  => $supplier,
            'movements' => $movements,
            'totals'    => $totals,
        ]);
    }
}
