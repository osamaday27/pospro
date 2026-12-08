    
    {{-- ====== CSS خاص بالشاشة ====== --}}
    <style>
body {
            background: var(--pos-bg);
        }

        .invoice-hero {
            background: radial-gradient(circle at 10% 20%, #42a5f5 0, #0d8ddf 25%, #1976d2 60%, #0f4fa8 100%);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            color: #fff;
            padding: 14px 18px;
            margin-top: 12px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .invoice-hero::before,
        .invoice-hero::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            opacity: .18;
            pointer-events: none;
        }

        .invoice-hero::before {
            width: 220px;
            height: 220px;
            background: #ffffff;
            top: -80px;
            left: -40px;
        }

        .invoice-hero::after {
            width: 190px;
            height: 190px;
            background: rgba(255, 255, 255, 0.25);
            bottom: -70px;
            right: -30px;
        }

        .invoice-hero-inner {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .invoice-hero-title {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .invoice-hero-title h1 {
            font-size: 1.35rem;
            font-weight: 800;
            color: white;
            margin: 0;
        }

        .invoice-meta {
            font-size: .82rem;
            opacity: .95;
        }

        .invoice-meta span+span::before {
            content: "•";
            margin: 0 6px;
            opacity: .7;
        }

        .invoice-hero-icon {
            width: 44px;
            height: 44px;
            border-radius: 16px;
            background: rgba(255, 255, 255, .17);
            border: 1px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-left: 10px;
        }

        .invoice-hero-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .invoice-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .invoice-actions .btn-hero {
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            background: transparent;
            color: #fff;
            font-size: .85rem;
            padding: .4rem 1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            backdrop-filter: blur(4px);
        }

        .invoice-actions .btn-hero:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        .badge-status {
            font-size: .78rem;
            padding: .2rem .75rem;
            border-radius: 999px;
            background: rgba(15, 23, 42, .12);
            color: #fff;
        }

        .badge-status span {
            margin-inline-start: 6px;
        }

        .invoice-body-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1.3fr);
            gap: 14px;
        }

        @media(max-width: 992px) {
            .invoice-body-grid {
                grid-template-columns: 1fr;
            }

            .invoice-hero-inner {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .invoice-hero-title {
                align-items: flex-start;
            }
        }

        .invoice-card {
            background: var(--pos-card);
            border-radius: 16px;
            border: 1px solid var(--pos-border);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.06);
            padding: 14px 16px;
        }

        .invoice-card h6 {
            font-size: .9rem;
            font-weight: 700;
            margin-bottom: 9px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .invoice-card h6 i {
            font-size: 1rem;
            color: var(--pos-blue-dark);
        }

        .definition-row {
            display: flex;
            justify-content: space-between;
            font-size: .86rem;
            padding: 3px 0;
        }

        .definition-row span:first-child {
            color: var(--pos-muted);
        }

        .definition-row span:last-child {
            font-weight: 600;
        }
.title h3{ 
    color: white;
}
        .invoice-table-wrapper {
            background: var(--pos-card);
            border-radius: 16px;
            border: 1px solid var(--pos-border);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
            padding: 12px 14px;
            margin-top: 6px;
        }

        .invoice-table-wrapper table thead th {
            font-size: .8rem;
            font-weight: 700;
            background: linear-gradient(90deg, #eef7ff, #e0f0ff);
            border-bottom: 1px solid #d0e3ff;
        }

        .invoice-table-wrapper table tbody td {
            font-size: .84rem;
            vertical-align: middle;
        }

        .invoice-summary-rows .definition-row {
            border-top: 1px dashed #e2e8f0;
            margin-top: 3px;
            padding-top: 6px;
        }

        .amount-big {
            font-size: 1.05rem;
            font-weight: 800;
            color: #111827;
        }
    
        .payment-row { display:flex; justify-content:space-between; align-items:center; gap:8px; padding:8px 0; border-bottom:1px dashed var(--pp-border); }
        .payment-row.is-void { opacity:.55; text-decoration: line-through; }
        .payment-form { background: var(--pp-surface-2); border:1px solid var(--pp-border-soft); border-radius: var(--pp-radius); padding:12px; }
    </style>

    @if (!$pos)
        <div class="alert alert-danger mt-3">
            {{ trans_or('pos.invoice_not_found', 'لم يتم العثور على الفاتورة.') }}
        </div>
        @php return; @endphp
    @endif

    @include('partials.flash')
    {{-- ============ HERO (الهيدر العلوي) ============ --}}
    <div class="invoice-hero">
        <div class="invoice-hero-inner">




            {{-- يمين: العنوان وبيانات الفاتورة --}}
            <div class="invoice-hero-title">
                <div class="d-flex align-items-center gap-2">
                   
                    <div class="title">
                        <h1>{{ trans_or('pos.invoice_show_title', 'عرض فاتورة البيع') }}</h1>
                        <div class="invoice-meta">
                            <span>
                                {{ trans_or('pos.invoice_no', 'رقم الفاتورة') }}:
                                {{ $pos->pos_no ?? 'POS-' . $pos->id }}
                            </span>
                            <span>
                                {{ trans_or('pos.invoice_date', 'تاريخ الفاتورة') }}:
                                {{ $invoiceDate }}
                            </span>
                            <span>
                                {{ trans_or('pos.invoice_time', 'وقت الفاتورة') }}:
                                {{ $invoiceTime }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>


            {{-- يسار: الأزرار + الحالة --}}
            <div class="invoice-hero-left">

                <div class="invoice-actions">
                    {{-- طباعة --}}
                    <a href="{{ route('pos.print', $pos->id ?? 0) }}"
                        class="btn-hero">
                        <i class="fa-solid fa-print"></i>
                        {{ __('pos.print') }}
                    </a>

                    @unless ($pos->isCancelled())
                        @can('pos.sales.edit')
                            <a href="{{ route('pos.edit', $pos->id) }}" class="btn-hero">
                                <i class="fa-regular fa-pen-to-square"></i>
                                {{ __('pos.edit') }}
                            </a>
                        @endcan

                        @can('pos.sales.cancel')
                            <button type="button" class="btn-hero" onclick="confirmCancelInvoice()">
                                <i class="fa-solid fa-ban"></i>
                                {{ trans_or('pos.cancel_invoice', 'إلغاء الفاتورة') }}
                            </button>
                        @endcan
                    @endunless

                    {{-- رجوع للقائمة --}}
                    <a href="{{ route('pos.index') }}" class="btn-hero">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                        {{ trans_or('pos.back_to_list', 'رجوع للقائمة') }}
                    </a>
                </div>

                {{-- شارة الحالة --}}
                <div class="badge-status ms-2">
                    {{ __('pos.status') }}:
                    <span class="{{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>


        </div>
    </div>

    {{-- ============ جسم الصفحة (تفاصيل + جدول البنود) ============ --}}
    <div class="invoice-body-grid">

        {{-- العمود الأيسر: بيانات الفاتورة + العميل + المخزن --}}
        <div>

            {{-- بطاقة بيانات أساسية --}}
            <div class="invoice-card mb-3">
                <h6>
                    <i class="fa-solid fa-circle-info"></i>
                    {{ trans_or('pos.invoice_basic_info', 'البيانات الأساسية') }}
                </h6>

                <div class="definition-row">
                    <span>{{ trans_or('pos.invoice_no', 'رقم الفاتورة') }}</span>
                    <span>#{{ $pos->id }} &mdash; {{ $pos->pos_no }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ trans_or('pos.invoice_date', 'تاريخ الفاتورة') }}</span>
                    <span>{{ $invoiceDate }} {{ $invoiceTime }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ trans_or('pos.created_by', 'المستخدم') }}</span>
                    <span>{{ $pos->user->name ?? '-' }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ trans_or('pos.note', 'الملاحظة') }}</span>
                    <span>{{ $pos->notes ?: '-' }}</span>
                </div>
            </div>

            {{-- بطاقة العميل والمخزن --}}
            <div class="invoice-card mb-3">
                <h6>
                    <i class="fa-regular fa-user"></i>
                    {{ trans_or('pos.customer_and_store', 'العميل والمخزن') }}
                </h6>

                <div class="definition-row">
                    <span>{{ trans_or('pos.customer', 'العميل') }}</span>
                    <span>
                        @if ($pos->customer)
                            {{ $pos->customer->name_ar ?? ($pos->customer->name_en ?? ($pos->customer->name ?? '')) }}
                            @if (!empty($pos->customer->phone))
                                &nbsp;&mdash; {{ $pos->customer->phone }}
                            @endif
                        @else
                            {{ trans_or('pos.walk_in_customer', 'عميل نقدي') }}
                        @endif
                    </span>
                </div>

                <div class="definition-row">
                    <span>{{ trans_or('pos.warehouse', 'المخزن') }}</span>
                    <span>{{ $pos->warehouse->name_ar ?? ($pos->warehouse->name_en ?? ($pos->warehouse->name ?? '-')) }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ trans_or('pos.status', 'الحالة') }}</span>
                    <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
            </div>

            {{-- جدول البنود (منتجات + خدمات) --}}
            <div class="invoice-table-wrapper">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-basket-shopping"></i>
                        {{ trans_or('pos.invoice_items', 'بنود الفاتورة') }}
                    </h6>
                    <span class="small text-muted">
                        {{ trans_or('pos.items_count', 'عدد البنود') }}:
                        {{ count($rows) }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 4%;"></th>
                                <th>{{ trans_or('pos.item_name', 'الصنف / الخدمة') }}</th>
                                <th class="text-center">{{ trans_or('pos.code', 'الكود') }}</th>
                                <th class="text-center">{{ trans_or('pos.unit', 'الوحدة') }}</th>
                                <th class="text-center">{{ trans_or('pos.qty', 'الكمية') }}</th>
                                <th class="text-center">{{ trans_or('pos.unit_price', 'سعر الوحدة') }}</th>
                                <th class="text-end">{{ trans_or('pos.total', 'الإجمالي') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $row)
                                <tr>
                                    <td class="text-center">
                                        @if ($row['type'] === 'service')
                                            <i class="fa-solid fa-stethoscope text-primary"></i>
                                        @else
                                            <i class="fa-solid fa-box text-secondary"></i>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $row['name'] }}</div>
                                        @if ($row['type'] === 'service' && !empty($row['serial']))
                                            <div class="small text-muted">
                                                {{ trans_or('pos.service_serial', 'سيريال الخدمة') }}:
                                                {{ $row['serial'] }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{ $row['code'] ?? '-' }}
                                    </td>
                                    <td class="text-center">
                                        {{ $row['uom'] }}
                                    </td>
                                    <td class="text-center">
                                        {{ number_format($row['qty'], 2) }}
                                    </td>
                                    <td class="text-center">
                                        {{ number_format($row['unit_price'], 2) }}
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($row['line_total'], 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted small py-3">
                                        {{ trans_or('pos.no_items', 'لا توجد بنود في هذه الفاتورة.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- العمود الأيمن: ملخص مالي / إجماليات --}}
        <div>

            {{-- ملخص مالي --}}
            <div class="invoice-card mb-3">
                <h6>
                    <i class="fa-solid fa-calculator"></i>
                    {{ trans_or('pos.financial_summary', 'الملخص المالي') }}
                </h6>

                <div class="definition-row">
                    <span>{{ trans_or('pos.subtotal', 'الإجمالي قبل الخصم') }}</span>
                    <span>{{ number_format((float) $pos->subtotal, 2) }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ trans_or('pos.discount', 'الخصم') }}</span>
                    <span>{{ number_format((float) $pos->discount, 2) }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ trans_or('pos.tax', 'الضريبة') }}</span>
                    <span>{{ number_format((float) $pos->tax, 2) }}</span>
                </div>

                <div class="definition-row invoice-summary-rows">
                    <span>{{ trans_or('pos.grand_total', 'الإجمالي النهائي') }}</span>
                    <span class="amount-big">{{ number_format((float) $pos->grand_total, 2) }}</span>
                </div>
            </div>

            {{-- ===== السداد: المدفوع / المتبقي / الدفعات ===== --}}
            @php
                $payBadge = ['paid' => 'badge-soft-success', 'partial' => 'badge-soft-warning', 'unpaid' => 'badge-soft-danger'][$pos->payment_status] ?? 'badge-soft-info';
                $payLabel = ['paid' => trans_or('pos.pay_status_paid', 'مدفوعة بالكامل'), 'partial' => trans_or('pos.pay_status_partial', 'مدفوعة جزئياً'), 'unpaid' => trans_or('pos.pay_status_unpaid', 'غير مدفوعة')][$pos->payment_status] ?? '';
            @endphp
            <div class="invoice-card">
                <h6 class="d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-wallet"></i> {{ trans_or('pos.payment_info', 'معلومات السداد') }}</span>
                    @if ($pos->isPosted())
                        <span class="badge {{ $payBadge }}">{{ $payLabel }}</span>
                    @endif
                </h6>

                <div class="definition-row">
                    <span>{{ trans_or('pos.grand_total', 'الإجمالي النهائي') }}</span>
                    <span>{{ number_format((float) $pos->grand_total, 2) }}</span>
                </div>
                <div class="definition-row text-success">
                    <span>{{ trans_or('pos.paid_total', 'إجمالي المدفوع') }}</span>
                    <span>{{ number_format((float) $pos->paid_total, 2) }}</span>
                </div>
                <div class="definition-row invoice-summary-rows">
                    <span>{{ trans_or('pos.remaining_due', 'المتبقي على الفاتورة') }}</span>
                    <span class="amount-big {{ (float) $pos->due_total > 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format((float) $pos->due_total, 2) }}
                    </span>
                </div>

                {{-- سجل الدفعات --}}
                <div class="mt-3">
                    <div class="small fw-bold mb-2">{{ trans_or('pos.payments_list', 'سجل الدفعات المسجلة على الفاتورة') }}</div>
                    @forelse ($payments as $p)
                        <div class="payment-row {{ $p->status === 'void' ? 'is-void' : '' }}">
                            <div>
                                <div class="fw-semibold">{{ number_format((float) $p->amount, 2) }}
                                    <span class="text-muted small">· {{ enum_label($p->method) }}</span>
                                    @if ($p->status === 'void')
                                        <span class="badge badge-soft-danger">{{ enum_label('void') }}</span>
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    {{ $p->paid_at?->format('Y-m-d H:i') }}
                                    · {{ $p->cashbox?->name ?? '—' }}
                                    · {{ $p->user?->name ?? '—' }}
                                    @if ($p->notes) · {{ $p->notes }} @endif
                                </div>
                            </div>
                            @if ($p->status === 'posted' && ! $pos->isCancelled())
                                @can('pos.sales.cancel')
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="confirmVoidPayment({{ $p->id }})"
                                        title="{{ trans_or('pos.void_payment', 'إبطال الدفعة') }}">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </button>
                                @endcan
                            @endif
                        </div>
                    @empty
                        <div class="text-muted small">{{ trans_or('pos.no_payments', 'لا توجد دفعات مسجلة.') }}</div>
                    @endforelse
                </div>

                {{-- تأكيد مسودة / تسجيل دفعة --}}
                @if ($pos->isDraft() || ($pos->isPosted() && (float) $pos->due_total > 0))
                    @can('pos.sales.create')
                        <div class="payment-form mt-3">
                            <div class="small fw-bold mb-2">
                                {{ $pos->isDraft()
                                    ? trans_or('pos.confirm_draft_title', 'تأكيد المسودة (يُخصم المخزون) مع دفعة اختيارية')
                                    : trans_or('pos.add_payment_title', 'تسجيل دفعة جديدة') }}
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" min="0" class="form-control @error('payAmount') is-invalid @enderror"
                                            placeholder="{{ trans_or('pos.amount', 'المبلغ') }}" wire:model.defer="payAmount">
                                        @if ($pos->isPosted())
                                            <button type="button" class="btn btn-light" wire:click="payRemaining">
                                                {{ trans_or('pos.pay_full_short', 'كامل') }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6">
                                    <select class="form-select form-select-sm" wire:model.defer="payMethod">
                                        @foreach (\App\models\pos\PosPayment::METHODS as $m)
                                            <option value="{{ $m }}">{{ enum_label($m) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <select class="form-select form-select-sm @error('payCashboxId') is-invalid @enderror" wire:model.defer="payCashboxId">
                                        <option value="">{{ trans_or('pos.choose_cashbox', 'اختر الخزينة') }}</option>
                                        @foreach ($cashboxes as $cb)
                                            <option value="{{ $cb->id }}">{{ $cb->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if ($pos->isPosted())
                                    <div class="col-12">
                                        <input type="text" class="form-control form-control-sm" maxlength="255"
                                            placeholder="{{ trans_or('pos.payment_notes', 'ملاحظة (اختياري)') }}" wire:model.defer="payNotes">
                                    </div>
                                @endif
                            </div>

                            @error('payAmount') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            @error('payCashboxId') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                            <div class="d-grid mt-2">
                                @if ($pos->isDraft())
                                    <button type="button" class="btn btn-primary btn-sm" wire:click="postInvoice" wire:loading.attr="disabled">
                                        <i class="fa-regular fa-circle-check me-1"></i>{{ trans_or('pos.confirm_invoice_btn', 'تأكيد الفاتورة') }}
                                    </button>
                                @else
                                    <button type="button" class="btn btn-success btn-sm" wire:click="addPayment" wire:loading.attr="disabled">
                                        <i class="fa-solid fa-money-bill-wave me-1"></i>{{ trans_or('pos.add_payment_btn', 'تسجيل الدفعة') }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endcan
                @endif
            </div>

            <script>
                function confirmVoidPayment(id) {
                    Swal.fire({
                        icon: 'warning',
                        title: @json(trans_or('pos.void_payment', 'إبطال الدفعة')),
                        text: @json(trans_or('pos.void_payment_confirm', 'سيتم إلغاء الدفعة وحركتها من الخزينة وزيادة المتبقي على الفاتورة.')),
                        showCancelButton: true,
                        confirmButtonText: @json(trans_or('pos.yes', 'نعم')),
                        cancelButtonText: @json(trans_or('pos.cancel', 'إلغاء')),
                    }).then((r) => { if (r.isConfirmed) Livewire.emit('voidPaymentConfirmed', id); });
                }

                function confirmCancelInvoice() {
                    Swal.fire({
                        icon: 'warning',
                        title: @json(trans_or('pos.cancel_invoice', 'إلغاء الفاتورة')),
                        text: @json(trans_or('pos.cancel_invoice_confirm', 'سيتم إرجاع الكميات للمخزون وإبطال كل الدفعات. لا يمكن التراجع.')),
                        showCancelButton: true,
                        confirmButtonText: @json(trans_or('pos.yes', 'نعم')),
                        cancelButtonText: @json(trans_or('pos.no', 'لا')),
                    }).then((r) => { if (r.isConfirmed) Livewire.emit('cancelInvoiceConfirmed'); });
                }
            </script>

        </div>
    </div>
</div>
