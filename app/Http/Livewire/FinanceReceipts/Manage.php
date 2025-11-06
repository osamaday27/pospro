<?php

namespace App\Http\Livewire\FinanceReceipts;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use App\models\finance\finance_receipt as Receipt;
use App\models\finance\finance_settings as Settings;
use App\Services\Finance\CashboxLedger;

class Manage extends Component
{
    // مفاتيح
    public $receipt_id;

    // الحقول
    public $finance_settings_id;
    public $receipt_date;
    public $doc_no;
    public $reference;
    public $method = 'cash';    // cash|bank|pos|transfer
    public $amount_total;
    public $return_amount = 0;
    public $status = 'draft';   // draft|posted|returned|canceled
    public $cancel_reason = ['ar' => '', 'en' => ''];
    public $notes = ['ar' => '', 'en' => ''];
    public $currency_id;
    public $customer_id;

    // مصادر
    public $cashboxes;
    public $currencies;

    protected $rules = [
        'finance_settings_id' => 'required|integer|exists:finance_settings,id',
        'receipt_date'        => 'required|date',
        'doc_no'              => 'nullable|string|max:50',
        'reference'           => 'nullable|string|max:100',
        'method'              => 'required|in:cash,bank,pos,transfer',
        'amount_total'        => 'required|numeric|min:0.01',
        'return_amount'       => 'nullable|numeric|min:0',
        'status'              => 'required|in:draft,posted,returned,canceled',
        'cancel_reason.ar'    => 'nullable|string|max:500',
        'cancel_reason.en'    => 'nullable|string|max:500',
        'notes.ar'            => 'nullable|string|max:1000',
        'notes.en'            => 'nullable|string|max:1000',
        'currency_id'         => 'nullable|integer',
        'customer_id'         => 'nullable|integer',
    ];

    public function mount($id = null)
    {
        // مصادر
        $this->cashboxes = Settings::orderBy('id')->get();
        try {
            $this->currencies = DB::table('currencies')->select('id', 'code', 'symbol', 'name')->orderBy('code')->get();
        } catch (\Throwable $e) {
            $this->currencies = collect();
        }

        $this->receipt_date = now()->toDateString();

        if ($id) {
            $this->receipt_id = (int) $id;
            $r = Receipt::findOrFail($id);

            $this->finance_settings_id = $r->finance_settings_id;
            $this->receipt_date        = optional($r->receipt_date)?->format('Y-m-d') ?? $this->receipt_date;
            $this->doc_no              = $r->doc_no;
            $this->reference           = $r->reference;
            $this->method              = $r->method ?? 'cash';
            $this->amount_total        = (float) $r->amount_total;
            $this->return_amount       = (float) ($r->return_amount ?? 0);
            $this->status              = $r->status ?? 'draft';
            $this->cancel_reason       = method_exists($r, 'getTranslations') ? ($r->getTranslations('cancel_reason') ?: $this->cancel_reason) : $this->cancel_reason;
            $this->notes               = method_exists($r, 'getTranslations') ? ($r->getTranslations('notes') ?: $this->notes) : $this->notes;
            $this->currency_id         = $r->currency_id;
            $this->customer_id         = $r->customer_id;
        }
    }

    /**
     * رقم تلقائي بسيط يومي: RCPT-YYYYMMDD-XXXX
     */
    private function nextDocNo(): string
    {
        $day = now()->format('Ymd');

        $max = Receipt::whereDate('receipt_date', now()->toDateString())
            ->where('doc_no', 'like', "RCPT-$day-%")
            ->max('doc_no');

        $seq = 1;
        if ($max) {
            $n = (int) substr($max, strrpos($max, '-') + 1);
            $seq = $n + 1;
        }

        return sprintf('RCPT-%s-%04d', $day, $seq);
    }

    /**
     * فلترة الـ payload للأعمدة الموجودة فعلاً في الجدول.
     */
    private function keepExistingColumns(array $data, string $table): array
    {
        $filtered = [];
        foreach ($data as $k => $v) {
            if (Schema::hasColumn($table, $k)) {
                $filtered[$k] = $v;
            }
        }
        return $filtered;
    }

    public function updatedStatus($v)
    {
        if ($v === 'canceled' && empty($this->cancel_reason['ar']) && empty($this->cancel_reason['en'])) {
            $this->addError('cancel_reason.ar', __('pos.required') ?? 'This field is required.');
        }

        if ($v === 'returned' && (float) $this->return_amount <= 0) {
            $this->addError('return_amount', __('pos.required') ?? 'This field is required.');
        }
    }

    public function save()
    {
        // تحقق إضافي مرتبط بالحالة
        if ($this->status === 'returned') {
            $ret = (float) ($this->return_amount ?? 0);
            $tot = (float) ($this->amount_total ?? 0);
            if ($ret <= 0 || $ret > $tot) {
                $this->addError('return_amount', __('pos.return_gt_total') ?? 'Return must be > 0 and <= total.');
                return;
            }
        }
        if ($this->status === 'canceled' && empty($this->cancel_reason['ar']) && empty($this->cancel_reason['en'])) {
            $this->addError('cancel_reason.ar', __('pos.required') ?? 'This field is required.');
            return;
        }

        $this->validate();

        $payload = [
            'finance_settings_id' => (int) $this->finance_settings_id,
            'receipt_date'        => $this->receipt_date,
            'doc_no'              => $this->doc_no ?: $this->nextDocNo(),
            'reference'           => $this->reference,
            'method'              => $this->method,
            'amount_total'        => (float) $this->amount_total,
            'return_amount'       => (float) ($this->return_amount ?? 0),
            'status'              => $this->status,
            'cancel_reason'       => $this->cancel_reason,
            'notes'               => $this->notes,
            'currency_id'         => $this->currency_id,
            'customer_id'         => $this->customer_id,
            'updated_by'          => Auth::id(),
        ];

        // في حالة الإلغاء خزّن بيانات الإلغاء إن كان العمودين موجودين
        if ($this->status === 'canceled') {
            $payload['canceled_by'] = Auth::id();
            $payload['canceled_at'] = now();
        }

        $payload = $this->keepExistingColumns($payload, 'finance_receipts');

        if ($this->receipt_id) {
            Receipt::findOrFail($this->receipt_id)->update($payload);
            $row = Receipt::findOrFail($this->receipt_id);
        } else {
            $payload = $this->keepExistingColumns(array_merge($payload, ['created_by' => Auth::id()]), 'finance_receipts');
            $row = Receipt::create($payload);
            $this->receipt_id = $row->id;
        }

        // ⬇️ أهم سطر: مزامنة الدفتر + تحديث رصيد الخزنة
        app(CashboxLedger::class)->syncInput($row);

        session()->flash('success', __('pos.msg_saved') ?? 'Saved successfully.');
        return redirect()->route('finance.receipts');
    }

    public function render()
    {
        return view('livewire.finance-receipts.manage', [
            'cashboxes'  => $this->cashboxes,
            'currencies' => $this->currencies,
        ]);
    }
}
