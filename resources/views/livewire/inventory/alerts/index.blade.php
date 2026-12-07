<div>
    <div class="card border-0 shadow-lg rounded-4 stylish-card mb-4">
@can('inventory.alerts.view')
        {{-- 🔔 Header --}}
        <div class="card-header bg-gradient-inv text-white border-0 rounded-top-4 py-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-circle bg-soft-light text-white">
                        <i class="mdi mdi-bell-outline fs-5"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-bold">
                            {{ __('pos.inventory_alerts_title') }}
                        </h5>
                        <div class="small opacity-75">
                            {{ trans_or('pos.inventory_alerts_sub', 'متابعة تنبيهات مستويات إعادة الطلب والصلاحية قبل نفاد المخزون.') }}
                        </div>
                    </div>
                </div>

                {{-- Legend --}}
                <div class="d-flex flex-wrap gap-2 small">
                    <span class="badge rounded-pill bg-soft-warning text-warning">
                        <i class="mdi mdi-alert-outline me-1"></i> {{ __('pos.alert_reorder') }}
                    </span>
                    <span class="badge rounded-pill bg-soft-danger text-danger">
                        <i class="mdi mdi-timer-outline me-1"></i> {{ __('pos.alert_expiry') }}
                    </span>
                    <span class="badge rounded-pill bg-soft-dark text-danger">
                        <i class="mdi mdi-timer-off-outline me-1"></i> {{ __('pos.alert_expired') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body p-3">

            {{-- 🎚️ Filter row --}}
            <div class="row g-3 mb-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold mb-1">
                        <i class="mdi mdi-filter-variant me-1 text-primary"></i>
                        {{ __('pos.alert_type') }}
                    </label>
                    <select class="form-select form-select-sm rounded-pill" wire:model="type">
                        <option value="reorder">{{ __('pos.alert_reorder') }}</option>
                        <option value="expiry">{{ __('pos.alert_expiry') }}</option>
                        <option value="expired">{{ __('pos.alert_expired') }}</option>
                    </select>
                </div>

                <div class="col-md-8 d-flex justify-content-md-end justify-content-start gap-2 small">
                    <div class="kpi-chip">
                        <span class="kpi-label">{{ trans_or('pos.total_alerts', 'إجمالي التنبيهات') }}</span>
                        <span class="kpi-value">{{ number_format($alerts?->count() ?? 0) }}</span>
                    </div>
                    <div class="kpi-chip d-none d-md-flex">
                        <span class="kpi-label">{{ trans_or('pos.current_filter', 'نوع التنبيه الحالي') }}</span>
                        <span class="kpi-value">
                            @if($type === 'reorder')
                                {{ __('pos.alert_reorder') }}
                            @elseif($type === 'expiry')
                                {{ __('pos.alert_expiry') }}
                            @else
                                {{ __('pos.alert_expired') }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            {{-- 📋 Alerts table --}}
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 pretty-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">#</th>
                            <th>{{ __('pos.item') }}</th>
                            <th>{{ __('pos.warehouse') }}</th>
                            <th class="text-center">{{ __('pos.qty') }}</th>
                            <th style="width:35%">{{ __('pos.alert_message') }}</th>
                            <th style="width:150px">{{ __('pos.created_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alerts as $a)
                            @php
                                $rowClass = match($type) {
                                    'reorder' => 'table-soft-warning',
                                    'expiry'  => 'table-soft-danger',
                                    'expired' => 'table-soft-danger-strong',
                                    default   => '',
                                };
                            @endphp
                            <tr class="{{ $rowClass }}">
                                <td class="text-muted small">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- الصنف --}}
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-truncate">
                                            {{ $a->item ?? '-' }}
                                        </span>
                                        @if(!empty($a->code))
                                            <span class="badge bg-light border text-muted mt-1">
                                                {{ $a->code }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- المخزن --}}
                                <td>
                                    <span class="badge bg-soft-primary text-primary rounded-pill px-3">
                                        <i class="mdi mdi-warehouse me-1"></i>
                                        {{ $a->warehouse ?? '-' }}
                                    </span>
                                </td>

                                {{-- الكمية --}}
                                <td class="text-center">
                                    <span class="fw-bold font-monospace">
                                        {{ $a->qty ?? '-' }}
                                    </span>
                                </td>

                                {{-- الرسالة --}}
                                <td>
                                    @if($type=='reorder')
                                        <span class="text-warning small d-inline-flex align-items-center">
                                            <i class="mdi mdi-alert-outline me-1"></i>
                                            {{ __('pos.reorder_alert_msg', ['item'=>$a->item]) }}
                                        </span>
                                    @elseif($type=='expiry')
                                        <span class="text-danger small d-inline-flex align-items-center">
                                            <i class="mdi mdi-timer-outline me-1"></i>
                                            {{ __('pos.expiry_alert_msg', ['item'=>$a->item]) }}
                                        </span>
                                    @else
                                        <span class="text-danger small d-inline-flex align-items-center">
                                            <i class="mdi mdi-timer-off-outline me-1"></i>
                                            {{ __('pos.expired_alert_msg', ['item'=>$a->item]) }}
                                        </span>
                                    @endif
                                </td>

                                {{-- التاريخ --}}
                                <td>
                                    <div class="small text-muted d-flex flex-column">
                                        <span class="fw-semibold">
                                            {{ optional($a->created_at)->format('Y-m-d') ?? now()->format('Y-m-d') }}
                                        </span>
                                        <span class="text-muted">
                                            {{ optional($a->created_at)->format('H:i') ?? now()->format('H:i') }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="mdi mdi-bell-off-outline d-block fs-2 mb-1"></i>
                                    {{ __('pos.no_alerts') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @endcan
</div>

{{-- 🌈 Styles --}}
<style>
    .bg-gradient-inv{
        background: linear-gradient(135deg,#0284c7,#0ea5e9);
    }
    .icon-circle{
        width: 38px;
        height: 38px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .bg-soft-light{background:rgba(255,255,255,.12);}
    .bg-soft-warning{background:#fff7ed;border:1px solid #fed7aa;}
    .bg-soft-danger{background:#fef2f2;border:1px solid #fecaca;}
    .bg-soft-dark{background:#f1f5f9;border:1px solid #cbd5f5;}
    .bg-soft-primary{background:#eef2ff;border:1px solid #e0e7ff;}

    .pretty-table thead th{
        font-size:.8rem;
        text-transform:uppercase;
        letter-spacing:.04em;
    }
    .table-soft-warning td{
        background: #fffbeb !important;
    }
    .table-soft-danger td{
        background: #fef2f2 !important;
    }
    .table-soft-danger-strong td{
        background: #fee2e2 !important;
    }

    .kpi-chip{
        padding:.35rem .75rem;
        border-radius:999px;
        background:#f9fafb;
        border:1px solid rgba(148,163,184,.45);
        display:flex;
        flex-direction:column;
        min-width:130px;
        text-align:center;
    }
    .kpi-chip .kpi-label{
        font-size:.7rem;
        color:#6b7280;
    }
    .kpi-chip .kpi-value{
        font-size:.9rem;
        font-weight:700;
        color:#111827;
    }
</style>
