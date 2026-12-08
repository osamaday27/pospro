<?php

namespace App\Http\Livewire\Pos;

use App\Exceptions\InsufficientStockException;
use App\models\finance\finance_settings as FinanceSettings;
use App\models\pos\Pos;
use App\models\pos\PosLine;
use App\models\pos\PosPayment;
use App\Services\Pos\PosSaleService;
use Illuminate\Support\Str;
use Livewire\Component;

class Show extends Component
{
    public int $posId;

    public ?Pos $pos = null;

    /** @var array<int,array> */
    public array $rows = [];

    public string $statusLabel = '';
    public string $statusClass = '';

    public string $invoiceDate = '';
    public string $invoiceTime = '';

    /* ===== نموذج تسجيل دفعة / تأكيد مسودة ===== */
    public $payAmount = null;

    public string $payMethod = 'cash';

    public $payCashboxId = null;

    public string $payNotes = '';

    protected $listeners = ['voidPaymentConfirmed' => 'voidPayment', 'cancelInvoiceConfirmed' => 'cancelInvoice'];

    public function mount(int $posId): void
    {
        $this->posId = $posId;
        $this->payCashboxId = FinanceSettings::where('is_available', 1)->orderBy('id')->value('id');
        $this->loadInvoice();
    }

    private function loadInvoice(): void
    {
        $this->pos = Pos::with([
            'lines.product',
            'warehouse',
            'customer',
            'user',
            'payments' => fn ($q) => $q->with(['cashbox', 'user'])->latest('id'),
        ])->findOrFail($this->posId);

        $this->invoiceDate = optional($this->pos->pos_date)->format('Y-m-d') ?? $this->pos->pos_date;
        $this->invoiceTime = optional($this->pos->created_at)->format('H:i:s');

        $this->prepareStatusMeta();
        $this->buildRowsForView();
    }

    /* ======================= إجراءات دورة الفاتورة ======================= */

    /** تأكيد مسودة: خصم المخزون + دفعة اختيارية */
    public function postInvoice(PosSaleService $sales): void
    {
        abort_unless(auth()->user()->can('pos.sales.create'), 403);
        $this->validatePayment(required: false);

        $this->runAction(fn () => $sales->post(
            $this->posId, (float) ($this->payAmount ?: 0), $this->payMethod, $this->cashboxId(), $this->currencyId()
        ), __('تم تأكيد الفاتورة وخصم المخزون.'));
    }

    /** تسجيل دفعة جديدة على فاتورة مؤكدة */
    public function addPayment(PosSaleService $sales): void
    {
        abort_unless(auth()->user()->can('pos.sales.create'), 403);
        $this->validatePayment(required: true);

        $this->runAction(fn () => $sales->addPayment(
            $this->posId, (float) $this->payAmount, $this->payMethod, $this->cashboxId(), $this->currencyId(), $this->payNotes ?: null
        ), __('تم تسجيل الدفعة.'));
    }

    public function payRemaining(): void
    {
        $this->payAmount = round((float) $this->pos->due_total, 2);
    }

    public function voidPayment(int $paymentId, PosSaleService $sales): void
    {
        abort_unless(auth()->user()->can('pos.sales.cancel'), 403);
        abort_unless(PosPayment::whereKey($paymentId)->where('pos_id', $this->posId)->exists(), 404);

        $this->runAction(fn () => $sales->voidPayment($paymentId), __('تم إبطال الدفعة وإلغاء حركتها من الخزينة.'));
    }

    public function cancelInvoice(PosSaleService $sales): void
    {
        abort_unless(auth()->user()->can('pos.sales.cancel'), 403);

        $this->runAction(fn () => $sales->cancel($this->posId), __('تم إلغاء الفاتورة وإرجاع المخزون وإبطال الدفعات.'));
    }

    private function runAction(callable $action, string $success): void
    {
        try {
            $action();
        } catch (InsufficientStockException $e) {
            $this->addError('payAmount', __('لا توجد كمية كافية في المخزن لبعض الأصناف.'));

            return;
        } catch (\DomainException $e) {
            $this->addError('payAmount', $e->getMessage());

            return;
        }

        $this->reset(['payAmount', 'payNotes']);
        $this->resetErrorBag();
        $this->loadInvoice();
        session()->flash('success', $success);
    }

    private function validatePayment(bool $required): void
    {
        $this->validate([
            'payAmount' => [$required ? 'required' : 'nullable', 'numeric', 'min:0'],
            'payMethod' => ['required', 'in:'.implode(',', PosPayment::METHODS)],
            'payCashboxId' => [$required || (float) $this->payAmount > 0 ? 'required' : 'nullable', 'integer', 'exists:finance_settings,id'],
            'payNotes' => ['nullable', 'string', 'max:255'],
        ], [], [
            'payAmount' => __('المبلغ'),
            'payCashboxId' => __('الخزينة'),
        ]);
    }

    private function cashboxId(): ?int
    {
        return $this->payCashboxId ? (int) $this->payCashboxId : null;
    }

    private function currencyId(): ?int
    {
        $id = FinanceSettings::whereKey($this->cashboxId())->value('currency_id');

        return $id ? (int) $id : null;
    }

    private function prepareStatusMeta(): void
    {
        $status = (string) $this->pos->status;

        switch ($status) {
            case Pos::STATUS_POSTED:
                $this->statusLabel = trans_or('pos.status_posted', 'مُرحّلة');
                $this->statusClass = 'badge bg-success-subtle text-success';
                break;

            case Pos::STATUS_APPROVED:
                $this->statusLabel = trans_or('pos.status_approved', 'معتمدة');
                $this->statusClass = 'badge bg-primary-subtle text-primary';
                break;

            case Pos::STATUS_CANCELLED:
                $this->statusLabel = trans_or('pos.status_cancelled', 'ملغاة');
                $this->statusClass = 'badge bg-danger-subtle text-danger';
                break;

            case Pos::STATUS_DRAFT:
            default:
                $this->statusLabel = trans_or('pos.status_draft', 'مسودة');
                $this->statusClass = 'badge bg-warning-subtle text-warning';
                break;
        }
    }

    /**
     * تجهيز صفوف العرض (منتجات + خدمات) في جدول واحد
     */
    private function buildRowsForView(): void
    {
        $this->rows = [];

        if (! $this->pos) {
            return;
        }

        foreach ($this->pos->lines as $line) {

            // سطر خدمة (بياناتها محفوظة JSON في notes)
            if ($meta = $line->serviceMeta()) {
                $serviceId = $meta['service_id'];
                $serial = $meta['serial'];
                $name = $meta['name'] ?: trans_or('pos.service', 'الخدمة');

                $qty   = (float) $line->qty;
                $price = (float) $line->unit_price;

                $this->rows[] = [
                    'type'        => 'service',
                    'name'        => $name,
                    'code'        => $serial,                 // بنعرض السيريال في عمود الكود
                    'barcode'     => null,
                    'uom'         => trans_or('pos.service_uom', 'خدمة'),
                    'qty'         => $qty,
                    'unit_price'  => $price,
                    'line_total'  => $qty * $price,
                    'serial'      => $serial,
                    'service_id'  => $serviceId,
                ];

                continue;
            }

            // 👈 سطر منتج
            $p = $line->product;
            $name = $p ? $this->productName($p) : ($line->code ?? __('pos.product'));

            $this->rows[] = [
                'type'        => 'product',
                'name'        => $name,
                'code'        => $p->code ?? $line->code ?? null,
                'barcode'     => $p->barcode ?? null,
                'uom'         => $line->uom_text ?? __('pos.unit'),
                'qty'         => (float) $line->qty,
                'unit_price'  => (float) $line->unit_price,
                'line_total'  => (float) $line->line_total,
                'serial'      => null,
                'product_id'  => $line->product_id,
            ];
        }
    }

    private function productName($product): string
    {
        $locale = app()->getLocale() ?: 'ar';

        $val = $locale === 'en'
            ? (string) ($product->name_en ?? '')
            : (string) ($product->name_ar ?? '');

        if (trim($val) === '') {
            $val = $locale === 'en'
                ? (string) ($product->name_ar ?? '')
                : (string) ($product->name_en ?? '');
        }

        if (trim($val) !== '') {
            return $val;
        }

        if (! empty($product->name)) {
            $raw = $product->name;
            if (is_string($raw) && (Str::startsWith($raw, '{') || Str::startsWith($raw, '['))) {
                $arr = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($arr)) {
                    foreach ([$locale, 'ar', 'en'] as $k) {
                        if (! empty($arr[$k])) {
                            return (string) $arr[$k];
                        }
                    }
                    foreach ($arr as $v) {
                        if (! empty($v)) {
                            return (string) $v;
                        }
                    }
                }
            }
        }

        return (string) ($product->code ?? $product->barcode ?? __('pos.product'));
    }

    public function render()
    {
        return view('livewire.pos.show', [
            'cashboxes' => FinanceSettings::where('is_available', 1)->orderBy('id')->get(['id', 'name']),
            'payments' => $this->pos->payments()->with(['cashbox:id,name', 'user:id,name'])->latest('id')->get(),
        ]);
    }
}
