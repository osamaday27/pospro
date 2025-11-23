<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>سند قبض خزينة - Locker Cash Receipt</title>

    <style>
        * {
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 10mm 10mm 12mm 10mm;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: "Tahoma", "Segoe UI", sans-serif;
            background: #f3f4f6;
            direction: rtl;
        }

        .receipt-wrap {
            max-width: 900px;
            margin: 0 auto;
        }

        .receipt-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px 24px 26px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, .12);
            page-break-inside: avoid;
        }

        .receipt-header {
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            flex-direction: row-reverse; /* عشان الـ RTL يبان مظبوط */
        }

        .receipt-title {
            text-align: right;
        }
        .receipt-title h2 {
            margin: 0;
            font-size: 20px;
            color: #0f172a;
        }
        .receipt-title small {
            display: block;
            color: #64748b;
            font-size: 11px;
        }

        .receipt-meta {
            text-align: right;
            font-size: 12px;
            color: #0f172a;
        }
        .receipt-meta div {
            line-height: 1.6;
        }

        .badge-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
        }
        .badge-status.draft   { background: #6b7280; }
        .badge-status.posted  { background: #16a34a; }
        .badge-status.returned{ background: #f59e0b; }
        .badge-status.canceled{ background: #dc2626; }

        .section-title {
            margin: 10px 0 6px;
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        table.main-table th,
        table.main-table td {
            padding: 8px 10px;
            border: 1px solid #e5e7eb;
            font-size: 13px;
        }

        table.main-table th {
            background: #eff6ff;
            color: #0f172a;
            text-align: center;
            font-weight: 700;
        }

        table.main-table td.label {
            width: 18%;
            background: #f9fafb;
            font-weight: 600;
            color: #0f172a;
        }

        table.main-table td.value {
            width: 32%;
            background: #ffffff;
        }

        .amount-box {
            background: linear-gradient(135deg,#0284c7,#0ea5e9);
            color: #fff;
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0 16px;
        }
        .amount-box .label {
            font-size: 13px;
            opacity: .9;
        }
        .amount-box .value {
            font-size: 20px;
            font-weight: 700;
        }

        .signatures {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            gap: 40px;
            font-size: 13px;
        }
        .sign-box {
            flex: 1;
            text-align: center;
        }
        .sign-box .title {
            margin-bottom: 40px;
        }
        .sign-box .line {
            border-top: 1px dashed #cbd5f5;
            margin-top: 25px;
        }

        .footer-bar {
            margin-top: 15px;
            font-size: 11px;
            color: #94a3b8;
            text-align: center;
        }

        .actions {
            margin: 15px auto 0;
            text-align: center;
        }
        .print-btn {
            padding: 6px 18px;
            border-radius: 999px;
            border: none;
            background: #0284c7;
            color: #fff;
            cursor: pointer;
            font-size: 13px;
        }
        .print-btn:hover {
            background: #0369a1;
        }

        /* وضع الطباعة */
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .receipt-wrap {
                margin: 0;
            }
            .receipt-card {
                box-shadow: none;
                border-radius: 0;
                padding: 10px 6px 12px;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt-wrap">
    <div class="receipt-card">

        {{-- Header --}}
        <div class="receipt-header">
            <div class="receipt-title">
                <h2>سند قبض خزينة</h2>
                <small>Locker Cash Receipt</small>
            </div>

            <div class="receipt-meta">
                <div>
                    <strong>رقم السند:</strong>
                    {{ $receipt->doc_no ?? $receipt->id }}
                </div>
                <div>
                    <strong>التاريخ:</strong>
                    {{ optional($receipt->receipt_date)->format('Y-m-d') }}
                </div>
                <div>
                    <strong>الخزنة:</strong>
                    {{ optional($receipt->cashbox)->name }}
                </div>
                <div>
                    <span class="badge-status {{ $receipt->status }}">
                        @switch($receipt->status)
                            @case('posted')   تم ترحيله @break
                            @case('returned') مرتجع        @break
                            @case('canceled') ملغى          @break
                            @default          مسودة
                        @endswitch
                    </span>
                </div>
            </div>
        </div>

        {{-- Amount highlight --}}
        <div class="amount-box">
            <div class="label">المبلغ / Amount</div>
            <div class="value">
                {{ number_format($receipt->amount, 2) }}
                {{ optional($receipt->currency)->code ?? optional($receipt->currency)->symbol }}
            </div>
        </div>

        {{-- Main info table --}}
        <div class="section-title">بيانات السند / Receipt Details</div>
        <table class="main-table">
            <tr>
                <td class="label">العميل</td>
                <td class="value">
                    {{ optional($receipt->customer)->name ?? '-' }}
                </td>

                <td class="label">طريقة الدفع</td>
                <td class="value">
                    @switch($receipt->method)
                        @case('bank')     تحويل بنكي / Bank @break
                        @case('pos')      نقاط بيع / POS    @break
                        @case('transfer') تحويل / Transfer   @break
                        @default          نقداً / Cash
                    @endswitch
                </td>
            </tr>

            <tr>
                <td class="label">المسلِّم</td>
                <td class="value">
                    {{ optional($receipt->deliveredBy)->name ?? '-' }}
                </td>

                <td class="label">المستلم</td>
                <td class="value">
                    {{ optional($receipt->receivedBy)->name ?? '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">المرجع</td>
                <td class="value">
                    {{ $receipt->reference ?? '-' }}
                </td>

                <td class="label">ملاحظات</td>
                <td class="value">
                    {{ $receipt->notes ?? '-' }}
                </td>
            </tr>
        </table>

        {{-- Signatures --}}
        <div class="signatures">
            <div class="sign-box">
                <div class="title">توقيع أمين الخزينة / Cashier Signature</div>
                <div class="line"></div>
            </div>
            <div class="sign-box">
                <div class="title">توقيع المستلم / Recipient Signature</div>
                <div class="line"></div>
            </div>
        </div>

        <div class="footer-bar">
            تم توليد هذا السند من النظام بتاريخ
            {{ now()->format('Y-m-d H:i') }}
        </div>
    </div>

    <div class="actions">
        <button class="print-btn" onclick="window.print()">
            طباعة السند / Print
        </button>
    </div>
</div>

</body>
</html>
