<?php

namespace App\Http\Livewire\financeReceipts;

use Livewire\Component;
use App\models\finance\finance_movement as FinanceMovement;
use App\models\finance\finance_settings as FinanceSetting;
use App\models\currencies\currencies     as Currency;
use Carbon\Carbon;

class CashboxLedger extends Component
{
    // فلاتر
    public $finance_settings_id;
    public $currency_id;
    public $direction;   // in / out
    public $method;      // cash / bank / pos / transfer
    public $status;      // draft / posted / void
    public $from_date;
    public $to_date;

    // قوائم للـ select
    public $financeSettingsList = [];
    public $currenciesList      = [];

    public function mount()
    {
        $today = Carbon::now()->toDateString();

        $this->from_date = $today;
        $this->to_date   = $today;
        $this->status    = 'posted'; // الافتراض عرض الحركات المترحلة فقط

        $this->loadLookups();
    }

    protected function loadLookups(): void
    {
        $this->financeSettingsList = FinanceSetting::query()
            ->where('is_available', 1)
            ->orderBy('name')
            ->get();

        $this->currenciesList = Currency::query()
            ->orderBy('name')
            ->get();
    }

    // كل ما يتغير فلتر نعمل refresh
    public function updating($name, $value)
    {
        if (strpos($name, 'filter_') === 0 || in_array($name, [
            'finance_settings_id',
            'currency_id',
            'direction',
            'method',
            'status',
            'from_date',
            'to_date',
        ], true)) {
            // مفيش pagination هنا، بس الاحتياط لو حبيت تضيفه
        }
    }

    /**
     * الحركات بعد تطبيق الفلاتر + رصيد متحرك
     */
    public function getRowsProperty()
    {
        $query = FinanceMovement::with(['cashbox', 'currency'])
            ->orderBy('movement_date')
            ->orderBy('id');

        if ($this->finance_settings_id) {
            $query->where('finance_settings_id', $this->finance_settings_id);
        }

        if ($this->currency_id) {
            $query->where('currency_id', $this->currency_id);
        }

        if ($this->direction) {
            $query->where('direction', $this->direction);
        }

        if ($this->method) {
            $query->where('method', $this->method);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->from_date) {
            $query->whereDate('movement_date', '>=', $this->from_date);
        }

        if ($this->to_date) {
            $query->whereDate('movement_date', '<=', $this->to_date);
        }

        $rows    = $query->get();
        $balance = 0;

        foreach ($rows as $row) {
            $delta    = $row->direction === 'in' ? $row->amount : -1 * $row->amount;
            $balance += $delta;
            $row->running_balance = $balance;
        }

        return $rows;
    }

    /**
     * ملخص سريع (إجمالي داخـل / خارِج / الرصيد الختامي)
     */
    public function getSummaryProperty(): array
    {
        $rows      = $this->rows;
        $totalIn   = 0;
        $totalOut  = 0;

        foreach ($rows as $row) {
            if ($row->direction === 'in') {
                $totalIn += $row->amount;
            } else {
                $totalOut += $row->amount;
            }
        }

        return [
            'total_in'   => $totalIn,
            'total_out'  => $totalOut,
            'balance'    => $totalIn - $totalOut,
            'count'      => $rows->count(),
        ];
    }

    public function render()
    {
        return view('livewire.finance-receipts.cashbox-ledger', [
            'rows'    => $this->rows,
            'summary' => $this->summary,
        ]);
    }
}
