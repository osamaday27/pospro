<!doctype html>
@php
    use Illuminate\Support\Str;

    $rtl = app()->getLocale() === 'ar';
    $dir = $rtl ? 'rtl' : 'ltr';
    $align = $rtl ? 'right' : 'left';
    $opp = $rtl ? 'left' : 'right';

    $pos = $pos ?? null;
    $lines = $lines ?? collect();
    $customer = $pos?->customer;
    $warehouse = $pos?->warehouse;
    $user = $pos?->user;
    $currency = $pos?->currency;

    $title = __('pos.invoice_sale') . ' - ' . ($pos->pos_no ?? '');
@endphp
<html lang="{{ app()->getLocale() }}" dir="{{ $dir }}">

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: "Tahoma", "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, "Helvetica Neue", sans-serif;
            font-size: 13px;
            background: #f5f7fb;
            color: #0f172a;
        }

        .page {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, .12);
            padding: 18px 22px 22px;
        }

        .header {
            border-radius: 12px;
            padding: 16px 18px;
            margin: -10px -14px 16px;
            background: linear-gradient(135deg, #0d6efd 0%, #1a5490 60%, #0ea5e9 100%);
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .header::before,
        .header::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            opacity: .15;
            pointer-events: none;
        }

        .header::before {
            width: 220px;
            height: 220px;
            background: #fff;
            top: -60px;
            {{ $opp }}: -40px;
        }

        .header::after {
            width: 180px;
            height: 180px;
            background: rgba(56, 189, 248, 1);
            bottom: -70px;
            {{ $align }}: -30px;
        }

        .header-inner {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            z-index: 1;
        }

        .header-title {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .header-sub {
            font-size: 12px;
            opacity: .9;
        }

        .header-meta {
            text-align: {{ $opp }};
            font-size: 12px;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 2px 10px;
            font-size: 11px;
            font-weight: 600;
            background: #e0f2fe;
            color: #1d4ed8;
        }

        .badge-status.badge-posted {
            background: #dcfce7;
            color: #166534;
        }

        .badge-status.badge-draft {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-status.badge-approved {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-status.badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .section {
            margin-bottom: 14px;
        }

        .section-title {
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 6px;
            color: #1e293b;
        }

        .section-card {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 8px 10px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 4px 14px;
            font-size: 12px;
        }

        .meta-label {
            color: #64748b;
        }

        .meta-value {
            color: #0f172a;
            font-weight: 600;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 12px;
        }

        .items-table th,
        .items-table td {
            padding: 6px 6px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .items-table thead th {
            background: linear-gradient(90deg, #eff6ff, #e0f2fe);
            color: #0f172a;
            font-weight: 700;
        }

        .text-end {
            text-align: {{ $opp }};
        }

        .text-center {
            text-align: center;
        }

        .totals {
            margin-top: 10px;
            max-width: 260px;
            margin-{{ $opp }}: 0;
            margin-{{ $align }}: auto;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            font-size: 12px;
        }

        .totals-row.total {
            font-weight: 800;
            border-top: 1px dashed #cbd5e1;
            margin-top: 4px;
            padding-top: 6px;
            font-size: 13px;
        }

        .footer {
            margin-top: 18px;
            font-size: 11px;
            color: #94a3b8;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .page {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                margin: 0;
            }

            .header {
                margin: 0 0 12px;
                border-radius: 0;
            }
        }
    </style>
</head>

<body>
    <div class="page">
        {{-- =================== الهيدر =================== --}}
        <div class="header">
            <div class="header-inner">
                <div>
                    <div class="header-title">{{ __('pos.invoice_sale') }}</div>
                    <div class="header-sub">
                        {{ __('pos.invoice_no') }}:
                        <strong>{{ $pos->pos_no ?? '#' . $pos->id }}</strong>
                    </div>
                </div>
                <div class="header-meta">
                    <div style="margin-bottom:4px;">
                        @php
                            $statusClass = 'badge-status';
                            $statusLabel = $pos->status;
                            switch ($pos->status) {
                                case \App\models\pos\Pos::STATUS_POSTED:
                                    $statusClass .= ' badge-posted';
                                    $statusLabel = trans_or('pos.status_posted', 'مسجّلة');
                                    break;
                                case \App\models\pos\Pos::STATUS_APPROVED:
                                    $statusClass .= ' badge-approved';
                                    $statusLabel = trans_or('pos.status_approved', 'معتمدة');
                                    break;
                                case \App\models\pos\Pos::STATUS_CANCELLED:
                                    $statusClass .= ' badge-cancelled';
                                    $statusLabel = trans_or('pos.status_cancelled', 'ملغاة');
                                    break;
                                default:
                                    $statusClass .= ' badge-draft';
                                    $statusLabel = trans_or('pos.status_draft', 'مسودة');
                            }
                        @endphp
                        <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>

                    <div>
                        {{ __('pos.date') }}:
                        {{ optional($pos->pos_date)->format('Y-m-d') }}
                    </div>
                    <div>
                        {{ trans_or('pos.time', 'الوقت') }}:
                        {{ optional($pos->created_at)->format('H:i:s') }}
                    </div>
                    <div>
                        {{ trans_or('pos.user', 'المستخدم') }}:
                        {{ $user?->name ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- =================== بيانات العميل والمخزن =================== --}}
        <div class="section">
            <div class="section-title">{{ trans_or('pos.invoice_info', 'بيانات الفاتورة') }}</div>
            <div class="section-card">
                <div class="meta-grid">
                    <div>
                        <div class="meta-label">{{ __('pos.customer') }}</div>
                        <div class="meta-value">
                            @if ($customer)
                                {{ $customer->name ?? ($customer->full_name ?? '') }}
                                @if (!empty($customer->phone))
                                    - {{ $customer->phone }}
                                @endif
                            @else
                                {{ trans_or('pos.walk_in_customer', 'عميل نقدي') }}
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="meta-label">{{ __('pos.warehouse') }}</div>
                        <div class="meta-value">
                            {{ $warehouse?->name ?? '#' . $pos->warehouse_id }}
                        </div>
                    </div>

                    <div>
                        <div class="meta-label">{{ __('pos.payment_method') }}</div>
                        <div class="meta-value">
                            @php
                                // ممكن تعدل الترجمة حسب مفاتيحك
                                $pm = $pos->payment_method ?? 'cash';
                                $pmLabel = match ($pm) {
                                    'card' => trans_or('pos.pm_card', 'visa'),
                                    'instapay' => trans_or('pos.pm_instapay', 'Instapay'),
                                    'wallet' => trans_or('pos.pm_wallet', 'Wallet'),
                                    default => trans_or('pos.pm_cash', 'نقداً'),
                                };
                            @endphp
                            {{ $pmLabel }}
                        </div>
                    </div>

                    <div>
                        <div class="meta-label">{{ __('pos.currency') }}</div>
                        <div class="meta-value">
                            @if ($currency)
                                {{ $currency->name }} ({{ $currency->symbol }})
                            @else
                                {{ trans_or('pos.default_currency', '-') }}
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="meta-label">{{ __('pos.treasury') }}</div>
                        <div class="meta-value">
                            @if ($pos->financeSettings)
                                {{ $pos->financeSettings->name }}
                            @else
                                {{ '-' }}
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="meta-label">{{ __('pos.note') }}</div>
                        <div class="meta-value">
                            {{ $pos->notes ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- =================== جدول البنود =================== --}}
        <div class="section">
            <div class="section-title">{{ trans_or('pos.items', 'بنود الفاتورة') }}</div>

            <table class="items-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('pos.product') }}</th>
                        <th class="text-center">{{ __('pos.unit') }}</th>
                        <th class="text-center">{{ __('pos.qty') }}</th>
                        <th class="text-center">{{ __('pos.unit_price') }}</th>
                        <th class="text-end">{{ __('pos.total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 1; @endphp
                    @foreach ($lines as $line)
                        @php
                            $serviceMeta = $line->serviceMeta();
                            $isService = $serviceMeta !== null;
                            $name = '';
                            $uom = $line->uom_text ?? '-';
                            $code = $line->code ?? null;

                            if ($isService) {
                                $name = $serviceMeta['name'] ?: trans_or('pos.service', 'خدمة');
                            } else {
                                $p = $line->product;
                                if ($p) {
                                    $locale = app()->getLocale() ?: 'ar';
                                    $val =
                                        $locale === 'en'
                                            ? $p->name_en ?? ($p->name_ar ?? '')
                                            : $p->name_ar ?? ($p->name_en ?? '');
                                    if (!trim($val) && !empty($p->name)) {
                                        $json = is_string($p->name) ? json_decode($p->name, true) : $p->name;
                                        if (is_array($json)) {
                                            $val = $json[$locale] ?? ($json['ar'] ?? ($json['en'] ?? ''));
                                        }
                                    }
                                    $name = $val ?: $p->code ?? ($p->barcode ?? __('pos.product'));
                                } else {
                                    $name = __('pos.product');
                                }
                            }

                            $qty = (float) $line->qty;
                            $price = (float) $line->unit_price;
                            $total = $qty * $price;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $i++ }}</td>
                            <td>
                                <div style="font-weight:600;">{{ $name }}</div>
                                @if ($code)
                                    <div style="color:#64748b;font-size:11px;">
                                        {{ __('pos.code') }}: {{ $code }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">{{ $uom }}</td>
                            <td class="text-center">{{ number_format($qty, 2) }}</td>
                            <td class="text-center">{{ number_format($price, 2) }}</td>
                            <td class="text-end">{{ number_format($total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- =================== المجاميع =================== --}}
        <div class="totals">
            <div class="totals-row">
                <span>{{ __('pos.subtotal') }}</span>
                <span>{{ number_format((float) $pos->subtotal, 2) }}</span>
            </div>

            @if ((float) $pos->discount > 0)
                <div class="totals-row">
                    <span>{{ __('pos.discount') }}</span>
                    <span>-{{ number_format((float) $pos->discount, 2) }}</span>
                </div>
            @endif

            @if ((float) $pos->tax > 0)
                <div class="totals-row">
                    <span>{{ __('pos.tax') }}</span>
                    <span>{{ number_format((float) $pos->tax, 2) }}</span>
                </div>
            @endif

            <div class="totals-row total">
                <span>{{ __('pos.grand_total') }}</span>
                <span>{{ number_format((float) $pos->grand_total, 2) }}</span>
            </div>

            @if ($pos->isPosted())
                <div class="totals-row">
                    <span>{{ trans_or('pos.paid_total', 'إجمالي المدفوع') }}</span>
                    <span>{{ number_format((float) $pos->paid_total, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span>{{ trans_or('pos.remaining_due', 'المتبقي على الفاتورة') }}</span>
                    <span>{{ number_format((float) $pos->due_total, 2) }}</span>
                </div>
            @elseif ($pos->isDraft())
                <div class="totals-row"><span>{{ trans_or('pos.draft_not_final', 'مسودة — غير نهائية') }}</span><span></span></div>
            @elseif ($pos->isCancelled())
                <div class="totals-row"><span>{{ enum_label('cancelled') }}</span><span></span></div>
            @endif
        </div>

        {{-- =================== الفوتر =================== --}}
        <div class="footer">
            <div>
                {{ trans_or('pos.printed_at', 'تاريخ الطباعة') }}:
                {{ now()->format('Y-m-d H:i:s') }}
            </div>
            <div>
                {{ trans_or('pos.thank_you', 'شكراً لتعاملكم معنا') }}
            </div>
        </div>
    </div>

    <script>
        // لو حابب يبدأ الطباعة مباشرة عند فتح الصفحة
        window.onload = function() {
            window.print();
        };
    </script>
</body>

</html>