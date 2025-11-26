@can('pos.sales.view')
    <div class="container-fluid px-3" x-data>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.rtl.min.css" />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

        <style>
            :root {
                --bg: #f7fafc;
                --card: #fff;
                --text: #0f172a;
                --muted: #64748b;
                --border: #e2e8f0;
                --radius: 12px;
                --shadow: 0 1px 3px rgba(0, 0, 0, .08);
                --shadow-md: 0 6px 16px rgba(0, 0, 0, .08);
                --sky: #0ea5e9;
                --sky-600: #0284c7
            }

            body {
                background: var(--bg);
                color: var(--text)
            }

            .hero {
                position: relative;
                border-radius: 16px;
                overflow: hidden;
                margin: 10px 0 14px;
                border: 1px solid var(--border);
                background:
                    radial-gradient(800px 400px at 100% -20%, rgba(255, 255, 255, .35) 0%, transparent 70%),
                    linear-gradient(135deg, var(--sky) 0%, var(--sky-600) 100%);
                color: #fff;
                box-shadow: var(--shadow-md)
            }

            .hero-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 16px 18px
            }

            .hero-title {
                display: flex;
                align-items: center;
                gap: 12px
            }

            .hero-title i {
                background: rgba(255, 255, 255, .18);
                border: 1px solid rgba(255, 255, 255, .25);
                width: 40px;
                height: 40px;
                border-radius: 12px;
                display: inline-flex;
                align-items: center;
                justify-content: center
            }

            .hero h1 {
                margin: 0;
                font-size: 1.15rem;
                font-weight: 800
            }

            .hero-sub {
                opacity: .95;
                font-size: .85rem;
                margin-top: 2px
            }

            .hero-actions {
                display: flex;
                gap: 8px;
                align-items: center;
                flex-wrap: wrap
            }

            .btn-ghost {
                background: rgba(255, 255, 255, .15);
                color: #fff;
                border: 1px solid rgba(255, 255, 255, .25);
                padding: .45rem .8rem;
                border-radius: 10px;
                font-size: .85rem;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 6px
            }

            .btn-ghost:hover {
                background: rgba(255, 255, 255, .22)
            }

            .panel {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: var(--radius);
                box-shadow: var(--shadow)
            }

            .panel-body {
                padding: 14px
            }

            .summary {
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 14px;
                margin-top: 12px
            }

            .summary-row {
                display: flex;
                justify-content: space-between;
                font-size: .9rem;
                margin-bottom: 8px;
                padding-bottom: 6px;
                border-bottom: 1px dashed var(--border)
            }

            .summary-row:last-child {
                border-bottom: none
            }

            .table-sm td,
            .table-sm th {
                padding: .5rem .75rem;
                font-size: .86rem
            }
        </style>

        {{-- HERO --}}
        <div class="hero">
            <div class="hero-inner">
                <div class="hero-title">
                    <i class="mdi mdi-clipboard-list-outline"></i>
                    <div>
                        <h1>{{ __('pos.title_pos_show') }}</h1>
                        <div class="hero-sub">
                            {{ __('pos.sale_no') }}: {{ $sale->pos_no ?? '—' }} ·
                            {{ __('pos.sale_date') }}: {{ $sale->pos_date ?? '—' }}
                        </div>
                    </div>
                </div>
                <div class="hero-actions">
                    @php
                        $status = $sale->status ?? 'draft';
                        $badge =
                            $status === 'posted'
                                ? 'success'
                                : ($status === 'approved'
                                    ? 'primary'
                                    : ($status === 'draft'
                                        ? 'secondary'
                                        : 'danger'));
                    @endphp

                    <div class="btn-ghost">
                        <i class="fa-regular fa-rectangle-list"></i>
                        <span class="small">
                            {{ __('pos.status') }}:
                            <span class="badge rounded-pill text-bg-{{ $badge }}">
                                {{ __('pos.status_' . $status) ?? $status }}
                            </span>
                        </span>
                    </div>
                    @can('pos.sales.manage')
                        <a href="{{ route('pos.index') }}" class="btn-ghost">
                            <i class="fa-solid fa-arrow-left-long"></i> {{ __('pos.back_to_list') }}
                        </a>


                        <a href="{{ route('pos.edit', $sale->id) }}" class="btn-ghost">
                            <i class="fa-regular fa-pen-to-square"></i> {{ __('pos.btn_edit') }}
                        </a>
                        <button type="button" class="btn-ghost" onclick="confirmDelete({{ $sale->id }})">
                            <i class="fa-regular fa-trash-can"></i> {{ __('pos.btn_delete') }}
                        </button>
                    @endcan

                    <button type="button" class="btn-ghost" onclick="printArea()">
                        <i class="fa-solid fa-print"></i> {{ __('pos.print') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- بطاقة التفاصيل --}}
        <section class="panel" id="printArea">
            <div class="panel-body">
                <div class="row g-3 mb-3">
                    {{-- بيانات الفاتورة --}}
                    <div class="col-lg-6">
                        <div class="p-3 border rounded-3 h-100">
                            <div class="fw-bold mb-2">{{ __('pos.invoice_info') }}</div>

                            <div class="small text-muted mb-1">
                                {{ __('pos.sale_no') }}:
                                <strong>{{ $sale->pos_no ?? '—' }}</strong>
                            </div>
                            <div class="small text-muted mb-1">
                                {{ __('pos.sale_date') }}:
                                <strong>{{ $sale->pos_date ?? '—' }}</strong>
                            </div>
                            <div class="small text-muted mb-1">
                                {{ __('pos.delivery_date') }}:
                                <strong>{{ $sale->delivery_date ?? '—' }}</strong>
                            </div>

                            <hr class="my-2">

                            <div class="small text-muted mb-1">
                                {{ __('pos.payment_method') }}:
                                <strong>{{ $paymentLabel ?: '—' }}</strong>
                            </div>

                            {{-- العملة من الجداول --}}
                            <div class="small text-muted mb-1">
                                {{ __('pos.currency') }}:
                                <strong>
                                    {{ $currencyName ?? '—' }}
                                    @if ($currencySymbol)
                                        ({{ $currencySymbol }})
                                    @endif
                                </strong>
                            </div>

                            {{-- الخزينة من الجداول --}}
                            <div class="small text-muted mb-1">
                                {{ __('pos.treasury') }}:
                                <strong>{{ $treasuryName ?? '—' }}</strong>
                                @if ($treasuryBranch)
                                    <span class="text-muted">— {{ __('pos.branch') }} #{{ $treasuryBranch }}</span>
                                @endif
                            </div>

                            @if ($sale->coupon_code)
                                <div class="small text-muted mb-1">
                                    {{ __('pos.coupon_code') }}:
                                    <strong>{{ $sale->coupon_code }}</strong>
                                    @if ($sale->coupon_value)
                                        — <span class="text-success">
                                            {{ __('pos.coupon_discount') }}:
                                            {{ number_format((float) $sale->coupon_value, 2) }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            @if ($sale->notes)
                                <div class="small text-muted mt-1">
                                    {{ __('pos.note') }}:
                                    <strong>{{ $sale->notes }}</strong>
                                </div>
                            @endif

                            <div class="small text-muted mt-1">
                                ID: <strong>#{{ $sale->id }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- بيانات الأطراف + الملخص --}}
                    <div class="col-lg-6">
                        @php
                            $wName = $this->warehouseLabel($sale->warehouse ?? null);
                            $cName = $sale->customer ? $this->localize($sale->customer->name ?? '') : '';
                            if (trim($cName) === '') {
                                $cName = '—';
                            }
                        @endphp

                        <div class="p-3 border rounded-3 h-100">
                            <div class="fw-bold mb-2">{{ __('pos.parties_info') }}</div>

                            <div class="small text-muted mb-1">
                                {{ __('pos.warehouse') }}:
                                <strong>{{ $wName }}</strong>
                            </div>
                            <div class="small text-muted mb-1">
                                {{ __('pos.customer') }}:
                                <strong>{{ $cName }}</strong>
                            </div>
                            <div class="small text-muted mb-1">
                                {{ __('pos.created_by') }}:
                                <strong>{{ $sale->user->name ?? '—' }}</strong>
                            </div>

                            {{-- Summary --}}
                            <div class="summary mt-2">
                                <div class="summary-row">
                                    <span>{{ __('pos.subtotal') }}</span>
                                    <span>{{ number_format((float) ($sale->subtotal ?? 0), 2) }}</span>
                                </div>

                                @if ((float) ($sale->discount ?? 0) > 0)
                                    <div class="summary-row">
                                        <span>{{ __('pos.discount') }}</span>
                                        <span>-{{ number_format((float) $sale->discount, 2) }}</span>
                                    </div>
                                @endif

                                @if ((float) ($sale->coupon_value ?? 0) > 0)
                                    <div class="summary-row">
                                        <span>{{ __('pos.coupon_discount') }}</span>
                                        <span>-{{ number_format((float) $sale->coupon_value, 2) }}</span>
                                    </div>
                                @endif

                                @if ((float) ($sale->tax ?? 0) > 0)
                                    <div class="summary-row">
                                        <span>{{ __('pos.tax') }}</span>
                                        <span>{{ number_format((float) $sale->tax, 2) }}</span>
                                    </div>
                                @endif

                                <div class="summary-row">
                                    <span>{{ __('pos.grand_total') }}</span>
                                    <strong>{{ number_format((float) ($sale->grand_total ?? 0), 2) }}</strong>
                                </div>

                                @php $chg = (float)($sale->change_due ?? 0); @endphp
                                @if ($chg !== 0.0)
                                    <div class="summary-row">
                                        <span>{{ __('pos.change_due') }}</span>
                                        <span>{{ number_format($chg, 2) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- جدول البنود --}}
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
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
                            @forelse($sale->lines as $i => $line)
                                @php
                                    $pName = $this->productName($line->product ?? null);

                                    // الوحدة من جدول الوحدات / النص المخزن
                                    $uomRaw = $line->uom_text ?? ($line->unit->name ?? ($line->unit_name ?? '—'));
                                    $uom = $this->localize($uomRaw);

                                    $qty = (float) ($line->qty ?? 0);
                                    $price = (float) ($line->unit_price ?? 0);
                                    $total = $qty * $price;
                                    $code = $line->code ?? ($line->product->code ?? null);
                                    $bar = $line->product->barcode ?? null;
                                @endphp
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $pName }}</div>
                                        @if ($code || $bar)
                                            <div class="text-muted small">
                                                @if ($code)
                                                    {{ __('pos.code') }}: {{ $code }}
                                                @endif
                                                @if ($code && $bar)
                                                    &nbsp;•&nbsp;
                                                @endif
                                                @if ($bar)
                                                    {{ __('pos.barcode') }}: {{ $bar }}
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $uom }}</td>
                                    <td class="text-center">{{ number_format($qty, 2) }}</td>
                                    <td class="text-center">{{ number_format($price, 2) }}</td>
                                    <td class="text-end">{{ number_format($total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">
                                        {{ __('pos.no_items') ?? 'لا توجد بنود في الفاتورة.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="small text-muted">
                    <i class="fa-regular fa-circle-question"></i>
                    {{ __('pos.print_hint') ?? 'يمكنك طباعة هذه الفاتورة من زر الطباعة أعلى الشاشة.' }}
                </div>
            </div>
        </section>

        {{-- طباعة --}}
        <script>
            function printArea() {
                const el = document.getElementById('printArea').innerHTML;
                const old = document.body.innerHTML;
                document.body.innerHTML = el;
                window.print();
                document.body.innerHTML = old;
                location.reload();
            }
        </script>

        {{-- SweetAlert2 للحذف --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function confirmDelete(id) {
                Swal.fire({
                    title: '{{ __('تحذير') }}',
                    text: '⚠️ {{ __('هل أنت متأكد؟ هذا الإجراء لا يمكن التراجع عنه!') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#0d6efd',
                    confirmButtonText: '{{ __('نعم، احذف') }}',
                    cancelButtonText: '{{ __('إلغاء') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emit("deleteConfirmed", id);
                        Swal.fire('{{ __('تم الحذف!') }}', '✅ {{ __('تم الحذف بنجاح.') }}', 'success');
                    }
                })
            }
        </script>
    </div>
@endcan

@cannot('pos.sales.view')
    <div class="container mt-4">
        <div class="alert alert-warning shadow-sm rounded-3">
            <i class="mdi mdi-lock-outline me-2"></i>
            {{ __('pos.no_permission_sales_view') ?? 'ليس لديك صلاحية لعرض فاتورة المبيعات.' }}
        </div>
    </div>
@endcannot
