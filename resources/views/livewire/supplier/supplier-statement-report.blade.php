<div class="container-fluid" dir="rtl">

    <style>
        .statement-hero {
            overflow: hidden;
            border-radius: 1.25rem
        }

        .statement-hero-bg {
            position: relative;
            background: linear-gradient(135deg, #0d6efd, #1a5490);
            color: #fff;
        }

        .statement-hero-bg::before,
        .statement-hero-bg::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            opacity: .15;
            pointer-events: none;
        }

        .statement-hero-bg::before {
            width: 260px;
            height: 260px;
            background: #fff;
            top: -80px;
            right: -60px;
        }

        .statement-hero-bg::after {
            width: 220px;
            height: 220px;
            background: #0dcaf0;
            bottom: -90px;
            left: -40px;
        }

        .statement-hero-title {
            font-weight: 800;
            letter-spacing: .03em;
        }

        .statement-chip {
            background: rgba(255, 255, 255, .12);
            border-radius: 999px;
            padding: .35rem .9rem;
            font-size: .85rem;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, .25);
            display: inline-flex;
            align-items: center;
            gap: .25rem;
        }

        .statement-metric {
            border-radius: 1rem;
            border: 1px solid rgba(0, 0, 0, .06);
            background: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .04);
        }

        .statement-metric .label {
            font-size: .8rem;
            color: #6b7280
        }

        .statement-metric .value {
            font-size: 1.2rem;
            font-weight: 800
        }

        .statement-table thead th {
            background: #f8fafc;
            font-size: .85rem;
            color: #6b7280;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .statement-table tbody td {
            font-size: .9rem;
            vertical-align: middle
        }

        .text-debit {
            color: #b91c1c
        }

        .text-credit {
            color: #166534
        }

        .badge-type {
            border-radius: 999px;
            font-size: .75rem;
            padding: .15rem .5rem
        }
    </style>

    {{-- 🎯 الهيدر الأزرق --}}
    <div class="card border-0 shadow-lg mb-4 statement-hero">
        <div class="card-body statement-hero-bg p-3 p-md-4">
            <div
                class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                <div class="d-flex align-items-start gap-3">
                   
                    <div>
                        <h3 class="mb-1 statement-hero-title text-white">
                            {{ 'كشف حساب المورد' }}
                        </h3>
                        <div class="small opacity-90">
                            متابعة حركة فواتير المشتريات ودفعات السداد لكل مورد مع رصيد تراكمي مفصل.
                        </div>

                        {{-- بيانات المورد المختار --}}
                        @if ($supplier)
                            @php
                                $loc = app()->getLocale();
                                $nm = $supplier->getTranslation('name', $loc) ?? ($supplier->name ?? '');
                            @endphp
                            <div class="mt-3 d-flex flex-wrap gap-2">
                                <span class="statement-chip">
                                    <i class="mdi mdi-account-outline"></i>
                                    {{ $nm }}
                                </span>
                                <span class="statement-chip">
                                    <i class="mdi mdi-pound"></i>
                                    كود: {{ $supplier->code ?? '-' }}
                                </span>
                                <span class="statement-chip">
                                    <i class="mdi mdi-counter"></i>
                                    حركات: {{ $movements->count() }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>



            </div>
        </div>
    </div>

    {{-- 🧮 كروت الملخص --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="statement-metric p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">إجمالي المدين (فواتير)</div>
                    <div class="value text-debit">{{ number_format($totals['debit'], 2) }}</div>
                </div>
                <i class="mdi mdi-arrow-up-bold fs-2 text-debit opacity-75"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="statement-metric p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">إجمالي الدائن (دفعات)</div>
                    <div class="value text-credit">{{ number_format($totals['credit'], 2) }}</div>
                </div>
                <i class="mdi mdi-arrow-down-bold fs-2 text-credit opacity-75"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="statement-metric p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">الرصيد الحالي على المورد</div>
                    <div class="value">{{ number_format($totals['balance'], 2) }}</div>
                </div>
                <i class="mdi mdi-scale-balance fs-2 text-primary opacity-75"></i>
            </div>
        </div>
    </div>
    {{-- فلاتر المورد والفترة --}}
    <div class="card border-0 shadow-sm rounded-4" style="min-width:260px;">
        <div class="card-body p-3">
            <div class="mb-2">
                <label class="form-label small mb-1">
                    <i class="mdi mdi-truck-fast-outline text-primary me-1"></i>
                    اختر المورد
                </label>
                <select class="form-select form-select-sm" wire:model="supplierId">
                    <option value="">-- اختر المورد --</option>
                    @foreach ($suppliers as $s)
                        @php
                            $nm = $s->getTranslation('name', app()->getLocale()) ?? ($s->name ?? '');
                        @endphp
                        <option value="{{ $s->id }}">
                            {{ $s->code }} - {{ $nm }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row g-1">
                <div class="col-6">
                    <label class="form-label small mb-1">من تاريخ</label>
                    <input type="date" class="form-control form-control-sm" wire:model="from_date">
                </div>
                <div class="col-6">
                    <label class="form-label small mb-1">إلى تاريخ</label>
                    <input type="date" class="form-control form-control-sm" wire:model="to_date">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2">
                <button type="button" wire:click="resetFilters"
                    class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="mdi mdi-broom"></i> مسح
                </button>
            </div>
        </div>
    </div>
    {{-- 📑 جدول كشف الحساب --}}
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
            <span>
                <i class="mdi mdi-table-account me-1"></i>
                تفاصيل الحركات
            </span>
            <small class="text-muted">
                عدد السطور: {{ $movements->count() }}
            </small>
        </div>
        <div class="card-body p-0">
            @if (!$supplier)
                <div class="p-4 text-center text-muted">
                    برجاء اختيار مورد لعرض كشف الحساب.
                </div>
            @elseif($movements->isEmpty())
                <div class="p-4 text-center text-muted">
                    لا توجد حركات في الفترة المحددة لهذا المورد.
                </div>
            @else
                <div class="table-responsive" style="max-height:550px;">
                    <table class="table table-striped align-middle mb-0 statement-table">
                        <thead>
                            <tr>
                                <th style="width:130px">التاريخ</th>
                                <th style="width:120px">النوع</th>
                                <th style="width:140px">المرجع</th>
                                <th>الوصف</th>
                                <th style="width:140px" class="text-end">مدين</th>
                                <th style="width:140px" class="text-end">دائن</th>
                                <th style="width:140px" class="text-end">الرصيد</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($movements as $row)
                                <tr>
                                    <td>{{ $row['date']->format('Y-m-d') }}</td>
                                    <td>
                                        @if ($row['type'] === 'invoice')
                                            <span class="badge-type bg-primary-subtle text-primary">
                                                فاتورة
                                            </span>
                                        @else
                                            <span class="badge-type bg-success-subtle text-success">
                                                دفعة
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $row['ref'] ?: '—' }}</td>
                                    <td>{{ $row['description'] }}</td>
                                    <td class="text-end text-debit">
                                        {{ $row['debit'] ? number_format($row['debit'], 2) : '—' }}
                                    </td>
                                    <td class="text-end text-credit">
                                        {{ $row['credit'] ? number_format($row['credit'], 2) : '—' }}
                                    </td>
                                    <td class="text-end fw-semibold">
                                        {{ number_format($row['balance'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">الإجمالي</th>
                                <th class="text-end text-debit">{{ number_format($totals['debit'], 2) }}</th>
                                <th class="text-end text-credit">{{ number_format($totals['credit'], 2) }}</th>
                                <th class="text-end fw-bold">{{ number_format($totals['balance'], 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
