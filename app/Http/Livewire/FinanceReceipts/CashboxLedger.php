<?php

namespace App\Http\Livewire\FinanceReceipts;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

use App\models\finance\finance_settings as Settings;
// لو أنشأت جدول الحركات FinanceMovement استخدمه؛ وإلا هنجمع من الإيصالات كعرض أولي
use App\models\finance\finance_receipt as Receipt;

class CashboxLedger extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // فلاتر
    public $cashbox_id = null;
    public $date_from = null;
    public $date_to   = null;
    public $perPage   = 15;

    // مصادر
    public $cashboxes;

    public function mount()
    {
        $this->cashboxes = Settings::select('id','name')->orderBy('id')->get();
    }

    public function updating($name)
    {
        if (in_array($name, ['cashbox_id','date_from','date_to','perPage'])) {
            $this->resetPage();
        }
    }

    /** رصيد افتتاحي بسيط حتى بداية الفترة (من الإيصالات): إجمالي - مرتجع */
    public function getOpeningBalanceProperty(): float
    {
        if (!$this->cashbox_id) return 0.0;

        $q = Receipt::query()
            ->where('finance_settings_id', $this->cashbox_id)
            ->whereIn('status', ['draft','posted','returned']); // تجاهل الملغي

        if ($this->date_from) {
            $q->whereDate('receipt_date', '<', $this->date_from);
        }

        $sumTotal   = (float) (clone $q)->sum('amount_total');
        $sumReturns = (float) (clone $q)->sum('return_amount');

        return round($sumTotal - $sumReturns, 2);
    }

    /** حركات الفترة */
    public function getRowsProperty()
    {
        $q = Receipt::query()
            ->where('finance_settings_id', $this->cashbox_id)
            ->whereIn('status', ['draft','posted','returned'])
            ->orderBy('receipt_date','asc')
            ->orderBy('id','asc');

        if ($this->date_from) $q->whereDate('receipt_date','>=',$this->date_from);
        if ($this->date_to)   $q->whereDate('receipt_date','<=',$this->date_to);

        return $q->paginate($this->perPage);
    }

    /** رصيد ختامي: افتتاحي + صافي الفترة */
    public function getClosingBalanceProperty(): float
    {
        $opening = $this->openingBalance;

        $rows = Receipt::query()
            ->where('finance_settings_id', $this->cashbox_id)
            ->whereIn('status', ['draft','posted','returned']);

        if ($this->date_from) $rows->whereDate('receipt_date','>=',$this->date_from);
        if ($this->date_to)   $rows->whereDate('receipt_date','<=',$this->date_to);

        $sumTotal   = (float) (clone $rows)->sum('amount_total');
        $sumReturns = (float) (clone $rows)->sum('return_amount');

        return round($opening + ($sumTotal - $sumReturns), 2);
    }

    public function render()
    {
        return view('livewire.finance-receipts.cashbox-ledger', [
            'rows'           => $this->rows,
            'openingBalance' => $this->openingBalance,
            'closingBalance' => $this->closingBalance,
        ]);
    }
}
