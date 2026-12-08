<?php

namespace App\Http\Livewire\Purchases;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\models\purchases\purchases as Purchase;
use App\models\supplier\supplierpaymentplan;

class PayInvoice extends Component
{
    public int $purchaseId;
    public $purchase;

    public string $payment_date;
    public $amount = 0;
    public string $method = 'cash';
    public $finance_settings_id = null;
    public $currency_id = null;
    public ?string $notes = null;

    /** @var \Illuminate\Support\Collection */
    public $financeSettings;
    /** @var \Illuminate\Support\Collection */
    public $currencies;
    /** @var \Illuminate\Support\Collection */
    public $payments;

    public bool $isPaid   = false;
    public bool $showForm = false;

    public function mount(int $purchaseId): void
    {
        $this->purchaseId = $purchaseId;
        $this->purchase   = Purchase::with(['supplier', 'warehouse'])->findOrFail($purchaseId);

        // تحميل إعدادات المالية المتاحة
        $this->financeSettings = DB::table('finance_settings')
            ->select('id', 'name', 'warehouse_id', 'currency_id')
            ->whereNull('deleted_at')
            ->where('is_available', 1)
            ->orderBy('id')
            ->get();

        // تحميل العملات
        $this->currencies = DB::table('currencies')
            ->select('id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get();

        // اختيار إعداد مالى لنفس المخزن إن وجد، أو أول إعداد
        $fsForWarehouse = $this->financeSettings->firstWhere('warehouse_id', $this->purchase->warehouse_id);
        if ($fsForWarehouse) {
            $this->finance_settings_id = $fsForWarehouse->id;
            $this->currency_id         = $fsForWarehouse->currency_id;
        } elseif ($this->financeSettings->count()) {
            $firstFs                   = $this->financeSettings->first();
            $this->finance_settings_id = $firstFs->id;
            $this->currency_id         = $firstFs->currency_id;
        } elseif ($this->currencies->count()) {
            // fallback لو مافيش إعداد مالى
            $this->currency_id = $this->currencies->first()->id;
        }

        // تاريخ السداد الافتراضى اليوم
        $this->payment_date = now()->toDateString();

        // تحميل الدفعات الحالية + تحديد حالة الفاتورة
        $this->loadPayments();

        // المبلغ الافتراضى = المتبقى أو إجمالى الفاتورة
        $this->amount = $this->isPaid ? 0.0 : (float) $this->remainingAmount;
    }

    /**
     * تحميل جدول الدفعات من supplier_payment_plans
     */
    protected function loadPayments(): void
    {
        $this->payments = supplierpaymentplan::where('purchase_id', $this->purchaseId)
            ->orderBy('due_date')
            ->get();

        $this->isPaid = $this->checkIfPaid();
    }

    /**
     * إجمالى الفاتورة
     */
    public function getGrandTotalProperty(): float
    {
        return (float) ($this->purchase->grand_total ?? 0);
    }

    /**
     * إجمالى المدفوع (من جدول supplier_payment_plans)
     */
    public function getTotalPaidProperty(): float
    {
        if (! $this->payments) {
            return 0.0;
        }

        return (float) $this->payments
            ->where('status', 'paid')
            ->sum('amount');
    }

    /**
     * المبلغ المتبقى على الفاتورة
     */
    public function getRemainingAmountProperty(): float
    {
        $remaining = $this->grandTotal - $this->totalPaid;
        return $remaining > 0 ? $remaining : 0.0;
    }

    /**
     * نعتبر الفاتورة مسددة لو مجموع الدفعات >= إجمالى الفاتورة
     */
    protected function checkIfPaid(): bool
    {
        if ($this->grandTotal <= 0) {
            return false;
        }

        return $this->totalPaid + 0.0001 >= $this->grandTotal;
    }

    public function toggleForm(): void
    {
        if ($this->isPaid) {
            return;
        }

        $this->showForm = ! $this->showForm;

        // عند فتح النموذج، خلي المبلغ الافتراضى = المتبقى
        if ($this->showForm) {
            $this->amount = (float) $this->remainingAmount;
        }
    }

    protected function rules(): array
    {
        return [
            'payment_date'        => ['required', 'date'],
            'amount'              => ['required', 'numeric', 'gt:0'],
            'method'              => ['required', 'in:cash,bank,pos,transfer'],
            'finance_settings_id' => ['nullable', 'integer'],
            'currency_id'         => ['nullable', 'integer'],
            'notes'               => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function messages(): array
    {
        return [
            'payment_date.required' => __('pos.v_required'),
            'amount.required'       => __('pos.v_required'),
            'amount.numeric'        => __('pos.v_number'),
            'amount.gt'             => __('pos.v_gt_zero'),
            'method.required'       => __('pos.v_required'),
            'method.in'             => __('pos.v_invalid'),
        ];
    }

    public function pay(): void
    {
        // لو الفاتورة مسددة بالكامل
        if ($this->checkIfPaid()) {
            $this->isPaid   = true;
            $this->showForm = false;
            session()->flash('error', trans_or('pos.invoice_already_paid', 'تم سداد الفاتورة مسبقاً.'));
            return;
        }

        $this->validate();

        // تحقق إضافى: المبلغ لا يتجاوز المتبقى
        if ($this->amount > $this->remainingAmount + 0.0001) {
            $this->addError('amount', trans_or('pos.amount_gt_remaining', 'المبلغ المدفوع أكبر من المبلغ المتبقى على الفاتورة.'));
            return;
        }

        DB::transaction(function () {
            $purchase = $this->purchase->fresh();

            // جلب إعدادات المالية المختارة (لو موجودة)
            $fs = null;
            if ($this->finance_settings_id) {
                $fs = DB::table('finance_settings')
                    ->where('id', $this->finance_settings_id)
                    ->first();
            }

            // ?: (وليس ??) لأن الحقل الفارغ يصل كنص فارغ ""
            $currencyId = $this->currency_id ?: ($fs->currency_id ?? null);
            $ref        = 'purchase:' . $purchase->id;

            // 1️⃣ إدخال حركة مالية فى جدول finance_movements
            DB::table('finance_movements')->insert([
                'finance_settings_id' => $fs->id    ?? null,
                'receipt_id'          => null,
                'movement_date'       => $this->payment_date,
                'direction'           => 'out',                    // خروج من الخزينة
                'amount'              => $this->amount,
                'currency_id'         => $currencyId,
                'method'              => $this->method,
                'doc_no'              => $purchase->purchase_no,
                'reference'           => $ref,                     // تمييز الحركة أنها خاصة بهذه الفاتورة
                'status'              => 'posted',
                'notes'               => $this->notes,
                'created_by'          => Auth::id(),
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            // 2️⃣ تسجيل الدفعة فى جدول supplier_payment_plans كقسط مدفوع
            $lastInstallmentNo = supplierpaymentplan::where('purchase_id', $purchase->id)
                ->max('installment_no');

            $installmentNo = $lastInstallmentNo ? $lastInstallmentNo + 1 : 1;

            supplierpaymentplan::create([
                'supplier_id'   => $purchase->supplier_id,
                'purchase_id'   => $purchase->id,
                'installment_no'=> $installmentNo,
                'due_date'      => $this->payment_date,   // هنا التاريخ الفعلى يعتبر تاريخ استحقاق
                'amount'        => $this->amount,
                'status'        => 'paid',
                'paid_at'       => $this->payment_date,
                'notes'         => $this->notes,
            ]);
        });

        // إعادة تحميل الدفعات وتحديث الحالة
        $this->loadPayments();

        $this->isPaid   = $this->checkIfPaid();
        $this->showForm = false;

        // لو لسه فيه جزء متبقى و حابب تسدد دفعة بعدها
        if (! $this->isPaid) {
            $this->amount = (float) $this->remainingAmount;
        } else {
            $this->amount = 0.0;
        }

        session()->flash('success', trans_or('pos.invoice_paid_ok', 'تم تسجيل الدفعة بنجاح.'));
    }

    public function render()
    {
        return view('livewire.purchases.pay-invoice', [
            'purchase'        => $this->purchase,
            'financeSettings' => $this->financeSettings,
            'currencies'      => $this->currencies,
            'payments'        => $this->payments,
            'grandTotal'      => $this->grandTotal,
            'totalPaid'       => $this->totalPaid,
            'remainingAmount' => $this->remainingAmount,
        ]);
    }
}
