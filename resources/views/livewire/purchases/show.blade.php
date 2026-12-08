<div class="livewire-root">
@php
    use Illuminate\Support\Str;

    $locale = app()->getLocale();
    $rtl    = $locale === 'ar';

    // Helper لقراءة الاسم (supplier / warehouse / product / unit)
    $resolveName = function ($model, $field = 'name') use ($locale) {
        if (! $model) return '—';

        if (method_exists($model, 'getTranslation')) {
            try {
                $val = $model->getTranslation($field, $locale);
                if (! empty($val)) return $val;
            } catch (\Throwable $e) {
            }
        }

        $na = $model->name_ar ?? null;
        $ne = $model->name_en ?? null;
        if ($na || $ne) {
            return $locale === 'ar'
                ? ($na ?? $ne ?? '—')
                : ($ne ?? $na ?? '—');
        }

        $raw = $model->{$field} ?? null;
        if (is_string($raw) && Str::startsWith(trim($raw), '{')) {
            $arr = json_decode($raw, true) ?: [];
            return $arr[$locale] ?? ($arr['ar'] ?? ($arr['en'] ?? $raw));
        }

        return $raw ?: '—';
    };

    $supplierName  = $resolveName($row->supplier ?? null, 'name');
    $warehouseName = $resolveName($row->warehouse ?? null, 'name');

    $statusClass = match ($row->status) {
        'draft'    => 'badge bg-warning-subtle text-warning border border-warning-subtle',
        'approved' => 'badge bg-info-subtle text-info border border-info-subtle',
        'posted'   => 'badge bg-success-subtle text-success border border-success-subtle',
        'cancelled'=> 'badge bg-danger-subtle text-danger border border-danger-subtle',
        default    => 'badge bg-light text-muted border',
    };
@endphp

@can('purchases.view')
<div class="container-fluid">

    <style>
        .stylish-card {
            border-radius: 1.2rem;
            border: 1px solid rgba(15,23,42,0.06);
            box-shadow: 0 10px 25px rgba(15,23,42,0.06);
        }
        .bg-gradient-pos {
            background: linear-gradient(135deg, #0d6efd, #1a5490);
        }
        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f9fafb;
            border: 1px solid rgba(148,163,184,.5);
            font-size: .75rem;
            color: #334155;
        }
        .meta-chip i {
            font-size: 1rem;
        }
        .mini-title {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b7280;
            margin-bottom: .15rem;
        }
        .value-lg {
            font-size: 1rem;
            font-weight: 600;
            color: #111827;
        }
        .kpi-box {
            border-radius: 1rem;
            background: #f9fafb;
            padding: .9rem 1rem;
            border: 1px solid rgba(148,163,184,.35);
        }
        .kpi-label {
            font-size: .8rem;
            color: #6b7280;
        }
        .kpi-value {
            font-size: 1.05rem;
            font-weight: 700;
            color: #111827;
        }
        .table-purchase thead th {
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }
        .table-purchase tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        .badge-soft-id {
            background: #eef2ff;
            color: #3730a3;
            border-radius: 999px;
            padding: 2px 10px;
            font-size: .75rem;
        }
    </style>

    <div class="card stylish-card mb-4">

        {{-- 🔵 الهيدر --}}
        <div class="card-header bg-gradient-pos text-white border-0 rounded-top-4 py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center"
                         style="width:40px;height:40px;">
                        <i class="mdi mdi-cash-multiple"></i>
                    </div>
                    <div>
                        <div class="fw-bold">
                            {{ __('pos.purchase_show_title') }} 
                            <span class="badge-soft-id ms-1 bg-white bg-opacity-10 text-white border-0">
                                #{{ $row->purchase_no }}
                            </span>
                        </div>
                        <div class="small text-white-50 mt-1">
                            {{ __('pos.purchase_date') }}:
                            <span class="fw-semibold">{{ $row->purchase_date }}</span>
                            &nbsp; • &nbsp;
                            {{ __('pos.supplier') }}:
                            <span class="fw-semibold">{{ $supplierName }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="{{ $statusClass }}">
                        <i class="mdi mdi-circle-medium"></i>
                        {{ __('pos.status_'.$row->status) }}
                    </span>

                    <a href="{{ route('purchases.print', $row->id) }}" target="_blank"
                       class="btn btn-outline-light btn-sm rounded-pill px-3">
                        <i class="mdi mdi-printer me-1"></i> {{ __('pos.print') }}
                    </a>

                    @can('purchases.view')
                        <a href="{{ route('purchases.index') }}"
                           class="btn btn-light btn-sm text-secondary rounded-pill px-3">
                            <i class="mdi mdi-arrow-left me-1"></i> {{ __('pos.back') }}
                        </a>
                    @endcan
                </div>
            </div>
        </div>

        {{-- 🧾 جسم الصفحة --}}
        <div class="card-body">

            {{-- 🧩 بيانات أساسية + ملخص مالية --}}
            <div class="row g-3 mb-3">

                <div class="col-lg-8">

                    <div class="row g-3">

                        <div class="col-sm-6 col-md-4">
                            <div class="mini-title">{{ __('pos.purchase_no') }}</div>
                            <div class="value-lg">
                                {{ $row->purchase_no }}
                            </div>
                            <div class="meta-chip mt-2">
                                <i class="mdi mdi-calendar"></i>
                                <span>{{ __('pos.purchase_date') }}: {{ $row->purchase_date }}</span>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="mini-title">{{ __('pos.delivery_date') }}</div>
                            <div class="value-lg">{{ $row->supply_date ?? '—' }}</div>
                            <div class="small text-muted mt-1">
                                {{ __('pos.status') }}:
                                <span class="fw-semibold">{{ __('pos.status_'.$row->status) }}</span>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="mini-title">{{ __('pos.warehouse') }}</div>
                            <div class="value-lg">{{ $warehouseName }}</div>
                            <div class="small text-muted mt-1">
                                {{ __('pos.supplier') }}:
                                <span class="fw-semibold">{{ $supplierName }}</span>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6">
                            <div class="mini-title">{{ trans_or('pos.created_at', 'تاريخ الإنشاء') }}</div>
                            <div class="value-lg">{{ $row->created_at?->format('Y-m-d H:i') }}</div>
                        </div>

                        <div class="col-sm-6 col-md-6">
                            <div class="mini-title">{{ trans_or('pos.updated_at', 'آخر تحديث') }}</div>
                            <div class="value-lg">{{ $row->updated_at?->format('Y-m-d H:i') }}</div>
                        </div>

                    </div>
                </div>

                {{-- 💰 ملخص مالية الفاتورة --}}
                <div class="col-lg-4">
                    <div class="kpi-box h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="kpi-label">{{ trans_or('pos.invoice_summary', 'ملخص الفاتورة') }}</span>
                            <i class="mdi mdi-chart-arc text-primary"></i>
                        </div>

                        <div class="d-flex justify-content-between kpi-row mb-1">
                            <span class="kpi-label">{{ __('pos.subtotal') }}</span>
                            <span class="kpi-value">
                                {{ number_format((float)($row->subtotal ?? 0), 2) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between kpi-row mb-1">
                            <span class="kpi-label">{{ __('pos.discount') }}</span>
                            <span class="kpi-value text-danger">
                                {{ number_format((float)($row->discount ?? 0), 2) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between kpi-row mb-1">
                            <span class="kpi-label">{{ __('pos.tax') }}</span>
                            <span class="kpi-value">
                                {{ number_format((float)($row->tax ?? 0), 2) }}
                            </span>
                        </div>

                        <hr class="my-2">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="kpi-label text-uppercase">
                                {{ __('pos.grand_total') }}
                            </span>
                            <span class="kpi-value text-success fs-5">
                                {{ number_format((float)($row->grand_total ?? 0), 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 📦 جدول الأصناف --}}
            <div class="mt-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="fw-bold">
                        <i class="mdi mdi-format-list-bulleted me-1 text-primary"></i>
                        {{ trans_or('pos.items_details', 'تفاصيل الأصناف') }}
                    </div>
                    <span class="badge bg-light text-muted border">
                        {{ trans_or('pos.items_count', 'عدد الأصناف') }}:
                        <strong>{{ count($lines) }}</strong>
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-purchase table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:40px" class="text-center">#</th>
                                <th>{{ __('pos.product') }}</th>
                                <th class="text-center" style="width:140px">{{ __('pos.unit') }}</th>
                                <th class="text-center" style="width:140px">{{ __('pos.qty') }}</th>
                                <th class="text-end" style="width:150px">{{ __('pos.unit_price') }}</th>
                                <th class="text-end" style="width:150px">{{ __('pos.total') }}</th>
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
                                    <td>
                                        <div class="fw-semibold">{{ $productName }}</div>
                                        @if(!empty($l->batch_no) || !empty($l->expiry_date))
                                            <div class="small text-muted mt-1">
                                                @if(!empty($l->batch_no))
                                                    <span class="me-2">
                                                        <i class="mdi mdi-tag-outline"></i>
                                                        {{ trans_or('pos.batch_no', 'باتش') }}: {{ $l->batch_no }}
                                                    </span>
                                                @endif
                                                @if(!empty($l->expiry_date))
                                                    <span>
                                                        <i class="mdi mdi-calendar-clock"></i>
                                                        {{ trans_or('pos.expiry_date', 'الصلاحية') }}: {{ $l->expiry_date }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $unitName }}</td>
                                    <td class="text-center">{{ number_format((float)$l->qty, 4) }}</td>
                                    <td class="text-end">{{ number_format((float)$l->unit_price, 2) }}</td>
                                    <td class="text-end">{{ number_format($lineTotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-end">
                                    {{ __('pos.grand_total') }}
                                </th>
                                <th class="text-end">
                                    {{ number_format((float)$row->grand_total, 2) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- 📝 ملاحظات الفاتورة إن وجدت --}}
            @php
                $notes = is_array($row->notes)
                    ? $row->notes
                    : (json_decode((string)$row->notes, true) ?: []);
                $noteText = $notes[$locale] ?? ($notes['ar'] ?? ($notes['en'] ?? ''));
            @endphp

            @if(!empty($noteText))
                <div class="mt-3">
                    <div class="mini-title">{{ trans_or('pos.notes', 'ملاحظات') }}</div>
                    <div class="border rounded-3 p-2 bg-light-subtle">
                        {{ $noteText }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@else
    <div class="container mt-4">
        <div class="alert alert-warning shadow-sm rounded-3">
            <i class="mdi mdi-lock-outline me-1"></i>
            {{ trans_or('pos.no_permission_purchases_view', 'ليس لديك صلاحية لعرض تفاصيل أمر الشراء.') }}
        </div>
    </div>
@endcan
</div>
