<?php

namespace App\Http\Livewire\FinanceReceipts;

use App\models\currencies\currencies as Currency;
use App\models\customer\customer as Customer;
use App\models\finance\finance_movement as FinanceMovement;
use App\models\finance\finance_receipt as FinanceReceipt;
use App\models\finance\finance_settings as FinanceSetting;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Manage extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // حقول النموذج
    public $receipt_id;

    public $finance_settings_id;

    public $source_finance_settings_id;

    public $target_finance_settings_id;

    public $receipt_date;

    public $handover_date;

    public $delivered_by_user_id;

    public $received_by_user_id;

    public $doc_no;

    public $reference;

    public $method;

    public $doc_type = FinanceReceipt::DOC_IN;

    public $amount = 0;

    public $status;

    public $currency_id;

    public $customer_id;

    public $notes;

    // القوائم
    public $financeSettingsList = [];

    public $usersList = [];

    public $currenciesList = [];

    public $customersList = [];

    // فلاتر الجدول
    public $filter_finance_settings_id;

    public $filter_status;

    public $filter_method;

    public $filter_doc_type;

    public $filter_from_date;

    public $filter_to_date;

  protected $rules = [
    'finance_settings_id' => 'required|exists:finance_settings,id',
    'receipt_date'        => 'required|date',
    'handover_date'       => 'nullable|date',
    'doc_no'              => 'nullable|string|max:100',
    'reference'           => 'nullable|string|max:100',
    'method'              => 'required|in:cash,bank,pos,transfer',
    'currency_id'         => 'required|exists:currencies,id',
    'amount'              => 'required|numeric|min:0',
    'status'              => 'required|in:draft,posted,returned,canceled',

    // 🔻 عدّل هذا السطر
    // 'customer_id'         => 'nullable|exists:customers,id',
    'customer_id'         => 'nullable|integer',

    'delivered_by_user_id'=> 'nullable|exists:users,id',
    'received_by_user_id' => 'nullable|exists:users,id',
    'notes'               => 'nullable|string|max:2000',
];

    

    protected $messages = [
        'finance_settings_id.required' => 'يجب اختيار الخزنة.',
        'finance_settings_id.exists' => 'الخزنة المختارة غير موجودة.',

        'receipt_date.required' => 'تاريخ السند مطلوب.',
        'receipt_date.date' => 'صيغة التاريخ غير صحيحة.',

        'method.required' => 'طريقة الدفع مطلوبة.',
        'method.in' => 'طريقة الدفع غير صحيحة.',

        'currency_id.required' => 'العملة مطلوبة.',
        'currency_id.exists' => 'العملة غير صحيحة.',

        'amount.required' => 'قيمة السند مطلوبة.',
        'amount.numeric' => 'القيمة يجب أن تكون رقمية.',
        'amount.min' => 'القيمة يجب أن تكون أكبر من أو تساوي صفر.',

        'status.required' => 'حالة السند مطلوبة.',
        'status.in' => 'حالة السند غير صحيحة.',
    ];

    protected $listeners = [
        'receiptDeleted' => '$refresh',
    ];

    public function mount()
    {
        $today = Carbon::now()->toDateString();

        $this->receipt_date = $today;
        $this->handover_date = $today;
        $this->status = FinanceReceipt::STATUS_DRAFT;
        $this->method = FinanceReceipt::METHOD_CASH;
        $this->doc_type = FinanceReceipt::DOC_IN;

        $this->loadLookups();
    }

    protected function loadLookups(): void
    {
        $this->financeSettingsList = FinanceSetting::query()
            ->where('is_available', 1)
            ->orderBy('name')
            ->get();

        $this->usersList = User::query()
            ->orderBy('name')
            ->get();

        $this->currenciesList = Currency::query()
            ->orderBy('name')
            ->get();

        $this->customersList = class_exists(Customer::class)
            ? Customer::query()->orderBy('name')->limit(100)->get()
            : collect();
    }

    public function updating($name, $value)
    {
        // علشان نضمن التوافق مع إصدارات PHP أقل من 8
        if (strpos($name, 'filter_') === 0) {
            $this->resetPage();
        }
    }

    public function resetForm()
    {
        $this->reset([
            'receipt_id',
            'finance_settings_id',
            'source_finance_settings_id',
            'target_finance_settings_id',
            'receipt_date',
            'handover_date',
            'delivered_by_user_id',
            'received_by_user_id',
            'doc_no',
            'reference',
            'method',
            'doc_type',
            'amount',
            'status',
            'currency_id',
            'customer_id',
            'notes',
        ]);

        $today = Carbon::now()->toDateString();
        $this->receipt_date = $today;
        $this->handover_date = $today;
        $this->status = FinanceReceipt::STATUS_DRAFT;
        $this->method = FinanceReceipt::METHOD_CASH;
        $this->doc_type = FinanceReceipt::DOC_IN;
        $this->amount = 0;
    }

    public function edit($id)
    {
        $receipt = FinanceReceipt::findOrFail($id);

        $this->receipt_id = $receipt->id;
        $this->finance_settings_id = $receipt->finance_settings_id;
        $this->source_finance_settings_id = $receipt->source_finance_settings_id;
        $this->target_finance_settings_id = $receipt->target_finance_settings_id;

        $this->receipt_date = optional($receipt->receipt_date)->format('Y-m-d');
        $this->handover_date = optional($receipt->handover_date)->format('Y-m-d');

        $this->delivered_by_user_id = $receipt->delivered_by_user_id;
        $this->received_by_user_id = $receipt->received_by_user_id;

        $this->doc_no = $receipt->doc_no;
        $this->reference = $receipt->reference;
        $this->method = $receipt->method;
        $this->doc_type = $receipt->doc_type ?? FinanceReceipt::DOC_IN;
        $this->amount = $receipt->amount;
        $this->status = $receipt->status;

        $this->currency_id = $receipt->currency_id;
        $this->customer_id = $receipt->customer_id;
        $this->notes = $receipt->notes;
    }

    public function save()
    {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            $data = $this->validate();
            $userId = Auth::id();

            if ($this->receipt_id) {
                $receipt = FinanceReceipt::findOrFail($this->receipt_id);
                $data['updated_by'] = $userId;
                $receipt->update($data);
            } else {
                $data['created_by'] = $userId;
                $data['updated_by'] = $userId;

                if (empty($data['doc_no'])) {
                    $data['doc_no'] = $this->generateDocNo();
                }

                $receipt = FinanceReceipt::create($data);
                $this->receipt_id = $receipt->id;
            }

            $this->syncMovement($receipt);

            session()->flash('success', __('pos.locker_receipt_saved'));
            $this->resetForm();
        });
    }

    protected function generateDocNo(): string
    {
        $prefix = 'RCPT-';
        $lastId = FinanceReceipt::max('id') + 1;

        return $prefix.str_pad($lastId, 6, '0', STR_PAD_LEFT);
    }

    public function postReceipt($id)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
            $receipt = FinanceReceipt::findOrFail($id);
            $receipt->status = FinanceReceipt::STATUS_POSTED;
            $receipt->updated_by = Auth::id();
            $receipt->save();

            $this->syncMovement($receipt);

            session()->flash('success', __('pos.locker_receipt_posted'));
        });
    }

    public function draftReceipt($id)
    {
        $receipt = FinanceReceipt::findOrFail($id);
        $receipt->status = FinanceReceipt::STATUS_DRAFT;
        $receipt->updated_by = Auth::id();
        $receipt->save();

        FinanceMovement::where('receipt_id', $receipt->id)->delete();

        session()->flash('success', __('pos.locker_receipt_back_to_draft'));
    }

    public function delete($id)
    {
        $receipt = FinanceReceipt::findOrFail($id);

        FinanceMovement::where('receipt_id', $receipt->id)->delete();
        $receipt->delete();

        session()->flash('success', __('pos.locker_receipt_deleted'));
    }

    public function printReceipt($id)
    {
        $receipt = FinanceReceipt::findOrFail($id);

        if ($receipt->status !== FinanceReceipt::STATUS_POSTED) {
            session()->flash('error', __('pos.locker_only_posted_can_print'));

            return;
        }

        $receipt->increment('print_count');
        $receipt->last_printed_at = now();
        $receipt->save();

        $url = route('finance.receipts.print', $receipt->id);

        $this->dispatchBrowserEvent('openPrintWindow', ['url' => $url]);
    }

    protected function syncMovement(FinanceReceipt $receipt): void
    {
        if ($receipt->status !== FinanceReceipt::STATUS_POSTED) {
            FinanceMovement::where('receipt_id', $receipt->id)->delete();

            return;
        }

        $direction = $receipt->doc_type === FinanceReceipt::DOC_OUT ? 'out' : 'in';

        FinanceMovement::updateOrCreate(
            ['receipt_id' => $receipt->id],
            [
                'finance_settings_id' => $receipt->finance_settings_id,
                'movement_date' => optional($receipt->receipt_date)->toDateString(),
                'direction' => $direction,
                'amount' => $receipt->amount,
                'currency_id' => $receipt->currency_id,
                'method' => $receipt->method,
                'doc_no' => $receipt->doc_no,
                'reference' => $receipt->reference,
                'status' => 'posted',
                'notes' => $receipt->notes,
                'created_by' => $receipt->created_by ?? Auth::id(),
                'updated_by' => Auth::id(),
            ]
        );
    }

    public function render()
    {
        $query = FinanceReceipt::with(['cashbox', 'currency'])
            ->orderByDesc('id');

        if ($this->filter_finance_settings_id) {
            $query->where('finance_settings_id', $this->filter_finance_settings_id);
        }

        if ($this->filter_status) {
            $query->where('status', $this->filter_status);
        }

        if ($this->filter_method) {
            $query->where('method', $this->filter_method);
        }

        if ($this->filter_doc_type) {
            $query->where('doc_type', $this->filter_doc_type);
        }

        if ($this->filter_from_date) {
            $query->whereDate('receipt_date', '>=', $this->filter_from_date);
        }

        if ($this->filter_to_date) {
            $query->whereDate('receipt_date', '<=', $this->filter_to_date);
        }

        $receipts = $query->paginate(10);

        return view('livewire.finance-receipts.manage', [
            'receipts' => $receipts,
        ]);
    }
}
