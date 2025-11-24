<?php

namespace App\Http\Livewire\Purchases;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\models\purchases\purchases as Purchase;

class PayInvoice extends Component
{
    public int $purchaseId;
    public $purchase;

    public string $payment_date;
    public float $amount = 0;
    public string $method = 'cash';
    public ?int $finance_settings_id = null;
    public ?string $notes = null;

    /** @var \Illuminate\Support\Collection */
    public $financeSettings;

    public bool $isPaid   = false;
    public bool $showForm = false;

    public function mount(int $purchaseId): void
    {
        $this->purchaseId = $purchaseId;
        $this->purchase   = Purchase::with(['supplier', 'warehouse'])->findOrFail($purchaseId);

        // تاريخ السداد الافتراضى اليوم
        $this->payment_date = now()->toDateString();
        // القيمة الافتراضية = إجمالى الفاتورة
        $this->amount = (float) ($this->purchase->grand_total ?? 0);

        // تحميل إعدادات المالية المتاحة
        $this->financeSettings = DB::table('finance_settings')
            ->select('id', 'name', 'warehouse_id', 'currency_id')
            ->whereNull('deleted_at')
            ->where('is_available', 1)
            ->orderBy('id')
            ->get();

        // اختيار إعداد مالى لنفس المخزن إن وجد، أو أول إعداد
        $fsForWarehouse = $this->financeSettings->firstWhere('warehouse_id', $this->purchase->warehouse_id);
        if ($fsForWarehouse) {
            $this->finance_settings_id = $fsForWarehouse->id;
        } elseif ($this->financeSettings->count()) {
            $this->finance_settings_id = $this->financeSettings->first()->id;
        }

        // هل تم سداد الفاتورة من قبل؟
        $this->isPaid = $this->checkIfPaid();
    }

    /**
     * نعتبر الفاتورة مسددة لو فيه حركة مالية بـ reference = "purchase:{id}"
     */
    protected function checkIfPaid(): bool
    {
        $ref = 'purchase:' . $this->purchaseId;

        return DB::table('finance_movements')
            ->where('reference', $ref)
            ->whereNull('deleted_at')
            ->where('status', 'posted')
            ->exists();
    }

    public function toggleForm(): void
    {
        if ($this->isPaid) {
            return;
        }

        $this->showForm = ! $this->showForm;
    }

    protected function rules(): array
    {
        return [
            'payment_date'        => ['required', 'date'],
            'amount'              => ['required', 'numeric', 'gt:0'],
            'method'              => ['required', 'in:cash,bank,pos,transfer'],
            'finance_settings_id' => ['nullable', 'integer'],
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
        // لو مسددة فعلاً
        if ($this->checkIfPaid()) {
            $this->isPaid   = true;
            $this->showForm = false;
            session()->flash('error', __('pos.invoice_already_paid') ?? 'تم سداد الفاتورة مسبقاً.');
            return;
        }

        $this->validate();

        DB::transaction(function () {
            $purchase = $this->purchase->fresh();

            // جلب إعدادات المالية المختارة (لو موجودة)
            $fs = null;
            if ($this->finance_settings_id) {
                $fs = DB::table('finance_settings')
                    ->where('id', $this->finance_settings_id)
                    ->first();
            }

            $currencyId = $fs->currency_id ?? null;
            $ref        = 'purchase:' . $purchase->id;

            // إدخال حركة مالية فى جدول finance_movements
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
        });

        $this->isPaid   = true;
        $this->showForm = false;

        session()->flash('success', __('pos.invoice_paid_ok') ?? 'تم تسجيل سداد الفاتورة بنجاح.');
    }

    public function render()
    {
        return view('livewire.purchases.pay-invoice', [
            'purchase'        => $this->purchase,
            'financeSettings' => $this->financeSettings,
        ]);
    }
}
