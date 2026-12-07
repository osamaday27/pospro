@extends('layouts.master')
@section('title', $cashbox->name)

@section('content')
    @php
        $label = fn ($v) => is_array($v) ? ($v[app()->getLocale()] ?? reset($v)) : (json_decode((string) $v, true)[app()->getLocale()] ?? $v);
        $balance = (float) $totals->total_in - (float) $totals->total_out;
    @endphp

    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4><i class="mdi mdi-safe me-1"></i> {{ $cashbox->name }}</h4>
        <div class="d-flex gap-2">
            @can('finance.settings.manage')
                <a href="{{ route('finance_settings.edit', $cashbox->id) }}" class="btn btn-primary btn-sm">
                    <i class="mdi mdi-pencil me-1"></i>{{ __('تعديل') }}
                </a>
            @endcan
            <a href="{{ route('finance_settings.index') }}" class="btn btn-light btn-sm">{{ __('رجوع') }}</a>
        </div>
    </div>

    <div class="row g-3">
        @foreach ([
            ['label' => __('إجمالي الوارد'), 'value' => $totals->total_in, 'class' => 'text-success'],
            ['label' => __('إجمالي المنصرف'), 'value' => $totals->total_out, 'class' => 'text-danger'],
            ['label' => __('الرصيد الحالي'), 'value' => $balance, 'class' => $balance >= 0 ? 'text-primary' : 'text-danger'],
        ] as $kpi)
            <div class="col-md-4">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="text-muted small mb-1">{{ $kpi['label'] }}</div>
                        <div class="fs-4 fw-bold {{ $kpi['class'] }}">
                            {{ number_format((float) $kpi['value'], 2) }}
                            <small class="text-muted fs-6">{{ $cashbox->currency?->symbol }}</small>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mt-1">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h6>{{ __('بيانات الخزينة') }}</h6></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted fw-normal">{{ __('الفرع') }}</dt>
                        <dd class="col-sm-7">{{ $cashbox->branch ? $label($cashbox->branch->getRawOriginal('name')) : '—' }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">{{ __('المخزن') }}</dt>
                        <dd class="col-sm-7">{{ $cashbox->warehouse?->name ?? '—' }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">{{ __('العملة') }}</dt>
                        <dd class="col-sm-7">{{ $cashbox->currency?->name ?? '—' }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">{{ __('بادئة الإيصالات') }}</dt>
                        <dd class="col-sm-7">{{ $cashbox->receipt_prefix }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">{{ __('مدة المرتجع (يوم)') }}</dt>
                        <dd class="col-sm-7">{{ $cashbox->return_window_days }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">{{ __('الحالة') }}</dt>
                        <dd class="col-sm-7 mb-0">
                            <span class="badge {{ $cashbox->is_available ? 'badge-soft-success' : 'badge-soft-danger' }}">
                                {{ $cashbox->is_available ? __('متاحة') : __('موقوفة') }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h6>{{ __('حدود المستخدمين') }}</h6></div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('المستخدم') }}</th>
                                <th>{{ __('عدد يومي') }}</th>
                                <th>{{ __('مبلغ يومي') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cashbox->userLimits as $limit)
                                <tr>
                                    <td>{{ $limit->user?->name ?? '—' }}</td>
                                    <td>{{ $limit->daily_count_limit ?? '—' }}</td>
                                    <td>{{ $limit->daily_amount_limit !== null ? number_format((float) $limit->daily_amount_limit, 2) : '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">{{ __('لا توجد حدود مخصصة') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
