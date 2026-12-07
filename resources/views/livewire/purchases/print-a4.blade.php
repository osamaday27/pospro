<!doctype html>
@php
    use Illuminate\Support\Str;

    $locale = app()->getLocale();
    $rtl    = $locale === 'ar';

    // 🔧 Helper بسيط لقراءة اسم بالعربي/إنجليزي أو من JSON أو من Spatie
    $resolveName = function ($model, $field = 'name') use ($locale) {
        if (! $model) {
            return '—';
        }

        // لو Spatie HasTranslations
        if (method_exists($model, 'getTranslation')) {
            try {
                $val = $model->getTranslation($field, $locale);
                if (! empty($val)) {
                    return $val;
                }
            } catch (\Throwable $e) {
                // تجاهل
            }
        }

        // أعمدة name_ar / name_en
        $na = $model->name_ar ?? null;
        $ne = $model->name_en ?? null;
        if ($na || $ne) {
            return $locale === 'ar'
                ? ($na ?? $ne ?? '—')
                : ($ne ?? $na ?? '—');
        }

        // حقل واحد (ممكن يكون JSON)
        $raw = $model->{$field} ?? null;
        if (is_string($raw) && Str::startsWith(trim($raw), '{')) {
            $arr = json_decode($raw, true) ?: [];

            return $arr[$locale] ?? ($arr['ar'] ?? ($arr['en'] ?? $raw));
        }

        return $raw ?: '—';
    };

    $supplierName  = $resolveName($row->supplier ?? null, 'name');
    $warehouseName = $resolveName($row->warehouse ?? null, 'name');
@endphp
<html lang="{{ $locale }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('pos.purchase_invoice') }} #{{ $row->purchase_no }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: Tahoma, Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .invoice-wrapper {
            max-width: 900px;
            margin: 0 auto;
        }

        .invoice-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .invoice-header {
            padding: 18px 24px;
            background: linear-gradient(135deg, #0d6efd, #1a5490);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .invoice-header-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: .03em;
        }

        .invoice-badge {
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.1);
            font-size: 11px;
        }

        .invoice-body {
            padding: 20px 24px 24px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 24px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .meta-item-label {
            font-weight: 600;
            color: #4b5563;
        }

        .meta-item-value {
            color: #111827;
        }

        .meta-row {
            display: flex;
            gap: 6px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f3f4ff;
            color: #1f2937;
            font-size: 11px;
            border: 1px solid #e5e7eb;
        }

        .chip-status-posted {
            background: #ecfdf5;
            color: #166534;
            border-color: #bbf7d0;
        }

        .chip-status-draft {
            background: #fefce8;
            color: #854d0e;
            border-color: #fef3c7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead th {
            background: #f9fafb;
            color: #374151;
            font-weight: 700;
            white-space: nowrap;
        }

        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        tfoot th {
            background: #f3f4f6;
        }

        .text-center { text-align: center; }
        .text-end   { text-align: {{ $rtl ? 'left' : 'right' }}; }
        .text-start { text-align: {{ $rtl ? 'right' : 'left' }}; }

        .totals-box {
            margin-top: 16px;
            padding: 10px 14px;
            border-radius: 12px;
            background: #f9fafb;
            display: flex;
            justify-content: flex-end;
        }

        .totals-box-inner {
            min-width: 220px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            font-size: 13px;
        }

        .totals-row.total {
            font-weight: 700;
            border-top: 1px dashed #d1d5db;
            margin-top: 4px;
            padding-top: 8px;
        }

        .notes {
            margin-top: 18px;
            font-size: 12px;
            color: #4b5563;
        }

        .notes-title {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .footer-print {
            margin-top: 24px;
            font-size: 11px;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="invoice-wrapper">
    @can('purchases.view')

    <div class="invoice-card">

        {{-- 🔵 الهيدر --}}
        <div class="invoice-header">
            <div>
                <div class="invoice-header-title">
                    {{ __('pos.purchase_invoice') }} #{{ $row->purchase_no }}
                </div>
                <div style="font-size: 11px; opacity:.9;">
                    {{ __('pos.warehouse') }}:
                    <strong>{{ $warehouseName }}</strong>
                    &nbsp; | &nbsp;
                    {{ __('pos.supplier') }}:
                    <strong>{{ $supplierName }}</strong>
                </div>
            </div>

            <div style="text-align: {{ $rtl ? 'left' : 'right' }}">
                <div class="chip {{ $row->status === 'posted' ? 'chip-status-posted' : 'chip-status-draft' }}">
                    {{ __('pos.status') }}:
                    {{ __('pos.status_'.$row->status) }}
                </div>
                <div style="margin-top:6px;font-size:11px;">
                    {{ trans_or('pos.printed_at', 'Printed at') }}:
                    {{ now()->format('Y-m-d H:i') }}
                </div>
            </div>
        </div>

        {{-- 🧾 البيانات الأساسية --}}
        <div class="invoice-body">

            <div class="meta-grid">
                <div class="meta-row">
                    <div class="meta-item-label">{{ __('pos.purchase_date') }}:</div>
                    <div class="meta-item-value">{{ $row->purchase_date }}</div>
                </div>
                <div class="meta-row">
                    <div class="meta-item-label">{{ __('pos.delivery_date') }}:</div>
                    <div class="meta-item-value">{{ $row->supply_date ?? '—' }}</div>
                </div>

                <div class="meta-row">
                    <div class="meta-item-label">{{ __('pos.supplier') }}:</div>
                    <div class="meta-item-value">{{ $supplierName }}</div>
                </div>
                <div class="meta-row">
                    <div class="meta-item-label">{{ __('pos.warehouse') }}:</div>
                    <div class="meta-item-value">{{ $warehouseName }}</div>
                </div>
            </div>

            {{-- 📦 تفاصيل الأصناف --}}
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width:40px">#</th>
                        <th class="text-start">{{ __('pos.product') }}</th>
                        <th class="text-start" style="width:140px">{{ __('pos.unit') }}</th>
                        <th class="text-center" style="width:110px">{{ __('pos.qty') }}</th>
                        <th class="text-end" style="width:130px">{{ __('pos.unit_price') }}</th>
                        <th class="text-end" style="width:130px">{{ __('pos.total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sum = 0; @endphp
                    @foreach($lines as $i => $l)
                        @php
                            $productName = $resolveName($l->product ?? null, 'name');
                            $unitName    = $resolveName($l->unit ?? null, 'name');
                            $lineTotal   = (float)$l->qty * (float)$l->unit_price;
                            $sum        += $lineTotal;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-start">{{ $productName }}</td>
                            <td class="text-start">{{ $unitName }}</td>
                            <td class="text-center">{{ number_format((float)$l->qty, 4) }}</td>
                            <td class="text-end">{{ number_format((float)$l->unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format($lineTotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- 💰 الإجماليات --}}
            <div class="totals-box">
                <div class="totals-box-inner">
                    <div class="totals-row">
                        <div>{{ __('pos.subtotal') }}</div>
                        <div class="text-end">{{ number_format((float)$row->subtotal, 2) }}</div>
                    </div>
                    <div class="totals-row">
                        <div>{{ __('pos.discount') }}</div>
                        <div class="text-end">{{ number_format((float)$row->discount, 2) }}</div>
                    </div>
                    <div class="totals-row">
                        <div>{{ __('pos.tax') }}</div>
                        <div class="text-end">{{ number_format((float)$row->tax, 2) }}</div>
                    </div>
                    <div class="totals-row total">
                        <div>{{ __('pos.grand_total') }}</div>
                        <div class="text-end">{{ number_format((float)$row->grand_total, 2) }}</div>
                    </div>
                </div>
            </div>

            {{-- ملاحظات إن وجدت --}}
            @php
                $notes = is_array($row->notes)
                    ? $row->notes
                    : (json_decode((string)$row->notes, true) ?: []);
                $noteText = $notes[$locale] ?? ($notes['ar'] ?? ($notes['en'] ?? ''));
            @endphp
            @if(!empty($noteText))
                <div class="notes">
                    <div class="notes-title">{{ __('pos.notes') }}</div>
                    <div>{{ $noteText }}</div>
                </div>
            @endif
        </div>

        <div class="footer-print">
            {{ trans_or('pos.footer_invoice_hint', 'Generated by NeoPOS Purchase Module') }}
        </div>
    </div>
    @endcan
</div>

<script>
    // طباعة تلقائية عند الفتح (لو مش حاببها احذف السطر)
    window.addEventListener('load', function () {
        window.print();
    });
</script>
</body>
</html>
