@can('pos.sales.view')
    
@endcan
    {{-- ====== CSS خاص بالشاشة ====== --}}
    <style>
        :root {
            --pos-blue: #0d8ddf;
            --pos-blue-dark: #1976d2;
            --pos-bg: #f5f7fb;
            --pos-card: #ffffff;
            --pos-border: #e2e8f0;
            --pos-muted: #64748b;
            --radius-lg: 18px;
            --shadow-lg: 0 14px 30px rgba(15, 23, 42, 0.10);
        }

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
    </style>

    @if (!$pos)
        <div class="alert alert-danger mt-3">
            {{ __('pos.invoice_not_found') ?? 'لم يتم العثور على الفاتورة.' }}
        </div>
        @php return; @endphp
    @endif
@can('pos.sales.manage')
    {{-- ============ HERO (الهيدر العلوي) ============ --}}
    <div class="invoice-hero">
        <div class="invoice-hero-inner">




            {{-- يمين: العنوان وبيانات الفاتورة --}}
            <div class="invoice-hero-title">
                <div class="d-flex align-items-center gap-2">
                   
                    <div class="title">
                        <h1>{{ __('pos.invoice_show_title') ?? 'عرض فاتورة البيع' }}</h1>
                        <div class="invoice-meta">
                            <span>
                                {{ __('pos.invoice_no') ?? 'رقم الفاتورة' }}:
                                {{ $pos->pos_no ?? 'POS-' . $pos->id }}
                            </span>
                            <span>
                                {{ __('pos.invoice_date') ?? 'تاريخ الفاتورة' }}:
                                {{ $invoiceDate }}
                            </span>
                            <span>
                                {{ __('pos.invoice_time') ?? 'وقت الفاتورة' }}:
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

                    {{-- حذف --}}
                    <form action="{{ route('pos.destroy', $pos->id ?? 0) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-hero"
                            onclick="return confirm('{{ __('pos.confirm_delete') ?? 'هل أنت متأكد من حذف الفاتورة؟' }}');">
                            <i class="fa-solid fa-trash"></i>
                            {{ __('pos.delete') }}
                        </button>
                    </form>


                    {{-- تعديل --}}
                    <a href="{{ route('pos.edit', $pos->id ?? 0) }}" class="btn-hero">
                        <i class="fa-regular fa-pen-to-square"></i>
                        {{ __('pos.edit') }}
                    </a>

                    {{-- رجوع للقائمة --}}
                    <a href="{{ route('pos.index') }}" class="btn-hero">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                        {{ __('pos.back_to_list') ?? 'رجوع للقائمة' }}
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
                    {{ __('pos.invoice_basic_info') ?? 'البيانات الأساسية' }}
                </h6>

                <div class="definition-row">
                    <span>{{ __('pos.invoice_no') ?? 'رقم الفاتورة' }}</span>
                    <span>#{{ $pos->id }} &mdash; {{ $pos->pos_no }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.invoice_date') ?? 'تاريخ الفاتورة' }}</span>
                    <span>{{ $invoiceDate }} {{ $invoiceTime }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.created_by') ?? 'المستخدم' }}</span>
                    <span>{{ $pos->user->name ?? '-' }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.note') ?? 'الملاحظة' }}</span>
                    <span>{{ $pos->notes ?: '-' }}</span>
                </div>
            </div>

            {{-- بطاقة العميل والمخزن --}}
            <div class="invoice-card mb-3">
                <h6>
                    <i class="fa-regular fa-user"></i>
                    {{ __('pos.customer_and_store') ?? 'العميل والمخزن' }}
                </h6>

                <div class="definition-row">
                    <span>{{ __('pos.customer') ?? 'العميل' }}</span>
                    <span>
                        @if ($pos->customer)
                            {{ $pos->customer->name_ar ?? ($pos->customer->name_en ?? ($pos->customer->name ?? '')) }}
                            @if (!empty($pos->customer->phone))
                                &nbsp;&mdash; {{ $pos->customer->phone }}
                            @endif
                        @else
                            {{ __('pos.walk_in_customer') ?? 'عميل نقدي' }}
                        @endif
                    </span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.warehouse') ?? 'المخزن' }}</span>
                    <span>{{ $pos->warehouse->name_ar ?? ($pos->warehouse->name_en ?? ($pos->warehouse->name ?? '-')) }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.status') ?? 'الحالة' }}</span>
                    <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
            </div>

            {{-- جدول البنود (منتجات + خدمات) --}}
            <div class="invoice-table-wrapper">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-basket-shopping"></i>
                        {{ __('pos.invoice_items') ?? 'بنود الفاتورة' }}
                    </h6>
                    <span class="small text-muted">
                        {{ __('pos.items_count') ?? 'عدد البنود' }}:
                        {{ count($rows) }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 4%;"></th>
                                <th>{{ __('pos.item_name') ?? 'الصنف / الخدمة' }}</th>
                                <th class="text-center">{{ __('pos.code') ?? 'الكود' }}</th>
                                <th class="text-center">{{ __('pos.unit') ?? 'الوحدة' }}</th>
                                <th class="text-center">{{ __('pos.qty') ?? 'الكمية' }}</th>
                                <th class="text-center">{{ __('pos.unit_price') ?? 'سعر الوحدة' }}</th>
                                <th class="text-end">{{ __('pos.total') ?? 'الإجمالي' }}</th>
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
                                                {{ __('pos.service_serial') ?? 'سيريال الخدمة' }}:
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
                                        {{ __('pos.no_items') ?? 'لا توجد بنود في هذه الفاتورة.' }}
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
                    {{ __('pos.financial_summary') ?? 'الملخص المالي' }}
                </h6>

                <div class="definition-row">
                    <span>{{ __('pos.subtotal') ?? 'الإجمالي قبل الخصم' }}</span>
                    <span>{{ number_format((float) $pos->subtotal, 2) }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.discount') ?? 'الخصم' }}</span>
                    <span>{{ number_format((float) $pos->discount, 2) }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.tax') ?? 'الضريبة' }}</span>
                    <span>{{ number_format((float) $pos->tax, 2) }}</span>
                </div>

                <div class="definition-row invoice-summary-rows">
                    <span>{{ __('pos.grand_total') ?? 'الإجمالي النهائي' }}</span>
                    <span class="amount-big">{{ number_format((float) $pos->grand_total, 2) }}</span>
                </div>
            </div>

            {{-- مساحة مستقبلية: معلومات السداد / العملة / الخزينة لو حاب تضيفها لاحقاً --}}
            <div class="invoice-card">
                <h6>
                    <i class="fa-solid fa-wallet"></i>
                    {{ __('pos.payment_info') ?? 'معلومات السداد' }}
                </h6>

                <div class="definition-row">
                    <span>{{ __('pos.payment_method') ?? 'طريقة الدفع' }}</span>
                    <span>{{ __('pos.pm_cash') ?? 'نقداً' }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.currency') ?? 'العملة' }}</span>
                    <span>{{ __('pos.default_currency') ?? 'جنيه مصري' }}</span>
                </div>

                <div class="definition-row">
                    <span>{{ __('pos.treasury') ?? 'الخزينة' }}</span>
                    <span>{{ __('pos.treasury_default') ?? '-' }}</span>
                </div>

                {{-- لو حبيت فيما بعد تربط بحركة مالية حقيقية من جدول finance_movements
                     عدّل هذه القيم لتقرأ من هناك --}}
            </div>

        </div>
    </div>
</div>
@endcan