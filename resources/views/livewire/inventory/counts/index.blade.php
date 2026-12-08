<div class="livewire-root">
@php
    $locale = app()->getLocale();
@endphp

<div class="page-wrap">
@can('inventory.warehouses.view')
    {{-- ✅ Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3 rounded-pill px-4">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🧾 كارد إنشاء جرد جديد --}}
    <div class="card border-0 shadow-lg rounded-4 stylish-card mb-4">

        {{-- Header بالـ Gradient الجديد --}}
        <div class="card-header bg-gradient-pos text-white border-0 rounded-top-4 py-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-circle bg-soft-light text-white">
                        <i class="mdi mdi-clipboard-plus-outline fs-5"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-bold">
                            {{ __('pos.start_new_count') }}
                        </h5>
                        <div class="small opacity-75">
                            {{ trans_or('pos.start_new_count_sub', 'ابدأ عملية جرد جديدة لمخزن محدد مع اختيار نوع الجرد.') }}
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 ">
                    <span class="badge bg-soft-primary border-3">
                        <i class="mdi mdi-warehouse text-primary me-1"></i>
                        <p style="color: #ecfdf5">{{ __('pos.warehouse') }}</p>
                    </span>
                    <span class="badge bg-soft-primary border-3 ">
                        <i class="mdi mdi-clipboard-check-outline text-primary me-1"></i>
                        <p style="color: #ecfdf5">{{ __('pos.policy') }}</p>
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body p-4">
            <form wire:submit.prevent="startCount" class="row g-3">

                {{-- المخزن --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold mb-1">
                        <i class="mdi mdi-warehouse me-1 text-primary"></i>
                        {{ __('pos.warehouse') }}
                    </label>
                    <select class="form-select rounded-pill" wire:model.defer="warehouse_id">
                        <option value="">{{ __('pos.choose') }}</option>
                        @foreach ($warehouses as $w)
                            @php
                                $wNameRaw = $w->name; // ممكن يكون JSON string أو array
                                $wName = $wNameRaw;

                                if (is_string($wNameRaw)) {
                                    // نحاول نفك الـ JSON
                                    $decoded = json_decode($wNameRaw, true);
                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                        $wName = $decoded[$locale] ?? reset($decoded);
                                    }
                                } elseif (is_array($wNameRaw)) {
                                    // لو الـ model معمول له cast بالفعل
                                    $wName = $wNameRaw[$locale] ?? reset($wNameRaw);
                                }
                            @endphp

                            <option value="{{ $w->id }}">{{ $wName }}</option>
                        @endforeach


                    </select>
                    @error('warehouse_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <small class="text-muted d-block mt-1">
                        {{ trans_or('pos.hint_choose_warehouse', 'اختر المخزن الذي سيتم تنفيذ الجرد عليه.') }}
                    </small>
                </div>

                {{-- سياسة الجرد --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold mb-1">
                        <i class="mdi mdi-clipboard-list-outline me-1 text-info"></i>
                        {{ __('pos.policy') }}
                    </label>
                    <select class="form-select rounded-pill" wire:model.defer="policy">
                        <option value="periodic">{{ __('pos.count_periodic') }}</option>
                        <option value="spot">{{ __('pos.count_spot') }}</option>
                    </select>
                    @error('policy')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <small class="text-muted d-block mt-1">
                        {{ trans_or('pos.hint_count_policy', 'الجرد الدوري يغطي المخزون بالكامل، والجزئي (Spot) لجرد جزء محدد.') }}
                    </small>
                </div>

                {{-- ملاحظات --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold mb-1">
                        <i class="mdi mdi-note-text-outline me-1 text-secondary"></i>
                        {{ __('pos.notes') }}
                    </label>
                    <input type="text" class="form-control rounded-pill" wire:model.defer="notes"
                        placeholder="{{ __('pos.hint_notes') }}">
                    @error('notes')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <small class="text-muted d-block mt-1">
                        {{ trans_or('pos.hint_notes_optional', 'اكتب ملاحظات تساعدك لاحقاً في مراجعة نتيجة الجرد.') }}
                    </small>
                </div>

                <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
                    <div class="small text-muted">
                        <i class="mdi mdi-information-outline me-1"></i>
                        {{ trans_or('pos.count_start_hint', 'سيتم فتح جرد جديد بحالة مفتوحة ويمكن استكماله لاحقاً.') }}
                    </div>
                    <button class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-play-circle-outline me-1"></i>
                        {{ __('pos.btn_start') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 📊 كارد الجردات السابقة --}}
    <div class="card border-0 shadow-sm rounded-4 stylish-card">
        <div class="card-header bg-gradient-pos text-white border-0 rounded-top-4 py-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-circle bg-soft-light text-white">
                        <i class="mdi mdi-history fs-5"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-bold">
                            {{ __('pos.previous_counts') }}
                        </h5>
                        <div class="small opacity-75">
                            {{ trans_or('pos.previous_counts_sub', 'سجل عمليات الجرد السابقة مع حالة كل جرد وتوقيته.') }}
                        </div>
                    </div>
                </div>

                {{-- KPI بسيطة --}}
                <div class="d-flex flex-wrap gap-2 small">
                    <div class="kpi-chip">
                        <span class="kpi-label">{{ trans_or('pos.total_counts', 'إجمالي الجردات') }}</span>
                        <span class="kpi-value">{{ number_format($counts->total() ?? 0) }}</span>
                    </div>
                    <div class="kpi-chip d-none d-md-flex">
                        <span class="kpi-label">{{ trans_or('pos.open_counts', 'الجردات المفتوحة') }}</span>
                        <span class="kpi-value">
                            {{ number_format($counts->where('status', 'open')->count()) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 pretty-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px">#</th>
                            <th>{{ __('pos.warehouse') }}</th>
                            <th>{{ __('pos.policy') }}</th>
                            <th>{{ __('pos.status') }}</th>
                            <th>{{ __('pos.started_at') }}</th>
                            <th>{{ __('pos.notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($counts as $c)
                            @php
                                $rawName = $c->warehouse?->name; // JSON string أو array
                                $wName = $rawName;

                                if (is_string($rawName)) {
                                    $decoded = json_decode($rawName, true);
                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                        $wName = $decoded[$locale] ?? reset($decoded);
                                    }
                                } elseif (is_array($rawName ?? null)) {
                                    $wName = $rawName[$locale] ?? reset($rawName);
                                }

                                $statusClass = $c->status === 'open' ? 'badge-soft-warning' : 'badge-soft-success';
                            @endphp
                            {{-- باقي الصف كما هو --}}


                            <tr>
                                <td class="text-muted small">{{ $c->id }}</td>

                                {{-- المخزن --}}
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold text-truncate">
                                            {{ $wName ?? '-' }}
                                        </span>
                                        @if ($c->warehouse?->code ?? false)
                                            <span class="badge bg-light border text-muted mt-1">
                                                {{ $c->warehouse->code }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- السياسة --}}
                                <td>
                                    <span class="badge bg-light text-dark rounded-pill px-3">
                                        <i class="mdi mdi-clipboard-list-outline me-1"></i>
                                        {{ __('pos.count_' . $c->policy) }}
                                    </span>
                                </td>

                                {{-- الحالة --}}
                                <td>
                                    <span class="badge {{ $statusClass }} rounded-pill px-3">
                                        <i
                                            class="mdi {{ $c->status === 'open' ? 'mdi-lock-open-variant-outline' : 'mdi-check-decagram-outline' }} me-1"></i>
                                        {{ __('pos.' . $c->status) }}
                                    </span>
                                </td>

                                {{-- تاريخ البداية --}}
                                <td class="small text-muted">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($c->started_at)->format('Y-m-d') }}
                                        </span>
                                        <span>
                                            {{ \Carbon\Carbon::parse($c->started_at)->format('H:i') }}
                                        </span>
                                    </div>
                                </td>

                                {{-- الملاحظات --}}
                                <td class="small text-truncate" style="max-width:260px">
                                    {{ $c->notes ?: '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="mdi mdi-database-off-outline d-block fs-2 mb-1"></i>
                                    {{ __('pos.no_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center small text-muted">
            <div>
                @if ($counts->total())
                    {{ $counts->firstItem() }}–{{ $counts->lastItem() }} / {{ $counts->total() }}
                @else
                    0 / 0
                @endif
            </div>
            <div>
                {{ $counts->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
    @endcan
</div>

{{-- 🎨 Styles عامة تعتمدها في كل الكروت --}}
<style>
    .bg-gradient-pos {
        background: linear-gradient(135deg, #0284c7, #0ea5e9);
    }

    .icon-circle {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .bg-soft-light {
        background: rgba(255, 255, 255, .14);
    }

    .bg-soft-primary {
        background: rgba(15, 118, 210, .2);
    }

    .stylish-card {
        border-radius: 1.4rem;
        border: 1px solid rgba(15, 23, 42, .06);
    }

    .pretty-table thead th {
        font-size: .8rem;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .badge-soft-warning {
        background: #fffbeb;
        color: #92400e;
        border: 1px solid #fed7aa;
    }

    .badge-soft-success {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .kpi-chip {
        padding: .35rem .75rem;
        border-radius: 999px;
        background: #f9fafb;
        border: 1px solid rgba(148, 163, 184, .45);
        display: flex;
        flex-direction: column;
        min-width: 130px;
        text-align: center;
    }

    .kpi-chip .kpi-label {
        font-size: .7rem;
        color: #6b7280;
    }

    .kpi-chip .kpi-value {
        font-size: .9rem;
        font-weight: 700;
        color: #111827;
    }
</style>
</div>
