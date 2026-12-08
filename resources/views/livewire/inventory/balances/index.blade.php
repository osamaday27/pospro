<div class="livewire-root">
@php
    $locale = app()->getLocale();

    // Helper صغير داخل الـ Blade عشان نستخدمه في كذا مكان
    $getLocalized = function ($value) use ($locale) {
        if (is_null($value)) {
            return null;
        }

        // لو القيمة String شكل JSON
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded[$locale] ?? ($decoded['ar'] ?? reset($decoded));
            }
            return $value;
        }

        // لو array (Spatie Translatable cast)
        if (is_array($value)) {
            return $value[$locale] ?? ($value['ar'] ?? reset($value));
        }

        // أي نوع تاني نرجعه زي ما هو
        return $value;
    };
@endphp

<div class="row g-3" dir="rtl">
    @can('inventory.balances.view')
    {{-- 🔎 Filters --}}
    <div class="col-md-3 filters-col">
        <div class="card stylish-card shadow-sm h-100">
            <div class="card-header bg-light fw-bold d-flex align-items-center justify-content-between">
                <span><i class="mdi mdi-filter-variant me-1"></i> {{ __('inv_balance.filters_title') }}</span>
                <span class="badge bg-primary-subtle text-primary rounded-pill small">
                    <i class="mdi mdi-counter me-1"></i>{{ number_format($totals['rows'] ?? 0) }}
                </span>
            </div>

            <div class="card-body">
                {{-- المخزن --}}
                <div class="mb-2">
                    <label class="form-label small fw-semibold">
                        <i class="mdi mdi-warehouse me-1"></i> {{ __('inv_balance.filter_warehouse') }}
                    </label>
                    <select class="form-select form-select-sm" wire:model="warehouse_id">
                        <option value="">{{ __('inv_balance.all_warehouses') }}</option>
                        @foreach($warehouses as $w)
                            @php
                                $whName = $getLocalized($w->name);
                            @endphp
                            <option value="{{ $w->id }}">{{ $whName }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- الصنف --}}
                <div class="mb-2">
                    <label class="form-label small fw-semibold">
                        <i class="mdi mdi-package-variant-closed me-1"></i> {{ __('inv_balance.filter_product') }}
                    </label>
                    <select class="form-select form-select-sm" wire:model="product_id">
                        <option value="">{{ __('inv_balance.all_products') }}</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->name }}@if($p->code) [{{ $p->code }}] @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- الوحدة --}}
                <div class="mb-2">
                    <label class="form-label small fw-semibold">
                        <i class="mdi mdi-ruler-square me-1"></i> {{ __('inv_balance.filter_unit') }}
                    </label>
                    <select class="form-select form-select-sm" wire:model="unit_id">
                        <option value="">{{ __('inv_balance.all_units') }}</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- رقم الباتش --}}
                <div class="mb-2">
                    <label class="form-label small fw-semibold">
                        <i class="mdi mdi-barcode-scan me-1"></i> {{ __('inv_balance.filter_batch') }}
                    </label>
                    <input type="text"
                           class="form-control form-control-sm"
                           wire:model.debounce.500ms="batch_no"
                           placeholder="{{ __('inv_balance.ph_batch') }}">
                </div>

                {{-- الصلاحية --}}
                <div class="mb-2">
                    <label class="form-label small fw-semibold">
                        <i class="mdi mdi-calendar-clock-outline me-1"></i> {{ __('inv_balance.filter_expiry') }}
                    </label>
                    <select class="form-select form-select-sm" wire:model="has_expiry">
                        <option value="">{{ __('inv_balance.all_expiry') }}</option>
                        <option value="yes">{{ __('inv_balance.has_expiry') }}</option>
                        <option value="no">{{ __('inv_balance.no_expiry') }}</option>
                    </select>
                </div>

                {{-- بحث عام --}}
                <div class="mb-2">
                    <label class="form-label small fw-semibold">
                        <i class="mdi mdi-magnify me-1"></i> {{ __('inv_balance.filter_search') }}
                    </label>
                    <input type="text"
                           class="form-control form-control-sm"
                           wire:model.debounce.500ms="search"
                           placeholder="{{ __('inv_balance.ph_search_global') }}">
                    <small class="text-muted d-block mt-1">
                        {{ __('inv_balance.hint_search_global') }}
                    </small>
                </div>

                {{-- أزرار الفلاتر --}}
                <div class="d-grid gap-2 mt-3">
                    <button type="button"
                            class="btn btn-success rounded-pill px-4 shadow-sm"
                            wire:click="clearFilters">
                        <i class="mdi mdi-filter-remove-outline me-1"></i>
                        {{ __('inv_balance.btn_clear_filters') }}
                    </button>
                    <button type="button"
                            class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
                            wire:click="$refresh">
                        <i class="mdi mdi-refresh me-1"></i>
                        {{ __('inv_balance.btn_reload') }}
                    </button>
                </div>

                {{-- KPIs مصغّرة --}}
                <div class="mt-3 small text-muted kpi-mini">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('inv_balance.kpi_rows') }}</span>
                        <span class="fw-bold">{{ number_format($totals['rows'] ?? 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('inv_balance.kpi_qty') }}</span>
                        <span class="fw-bold">{{ number_format($totals['qty'] ?? 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>{{ __('inv_balance.kpi_qty_bu') }}</span>
                        <span class="fw-bold">{{ number_format($totals['qty_bu'] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🧾 Table --}}
    <div class="col-md-9">
        <div class="card stylish-card shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="toolbar d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                wire:click="$refresh">
                            <i class="mdi mdi-reload"></i>
                            {{ __('inv_balance.btn_reload') }}
                        </button>
                    </div>
                    <div class="small text-muted">
                        {{ __('inv_balance.results_total') }}:
                        <span class="fw-semibold">{{ number_format($totals['rows'] ?? 0) }}</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle pretty-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width:70px">#</th>
                                <th>{{ __('inv_balance.col_warehouse') }}</th>
                                <th>{{ __('inv_balance.col_product') }}</th>
                                <th>{{ __('inv_balance.col_unit') }}</th>
                                <th class="text-center">{{ __('inv_balance.col_qty') }}</th>
                                <th class="text-center">{{ __('inv_balance.col_qty_bu') }}</th>
                                <th>{{ __('inv_balance.col_batch') }}</th>
                                <th>{{ __('inv_balance.col_expiry') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $factors = $unitFactors ?? [];
                            @endphp

                            @forelse($balances as $i => $b)
                                @php
                                    $qty    = (int) ($b->quantity ?? 0);
                                    $factor = (int) ($factors[$b->unit_id] ?? 1);
                                    $qty_bu = $qty * $factor;

                                    $rawExpire = $b->expire_date ?? $b->expiry_date ?? null;
                                    $exp = $rawExpire
                                        ? \Illuminate\Support\Carbon::parse($rawExpire)->format('Y-m-d')
                                        : __('inv_balance.no_expiry_short');

                                    // اسم المخزن حسب اللغة المختارة
                                    $warehouseName = '—';
                                    if ($b->warehouse) {
                                        $warehouseName = $getLocalized($b->warehouse->name);
                                    }
                                @endphp

                                <tr>
                                    <td class="text-muted">
                                        {{ $balances->firstItem() + $i }}
                                    </td>

                                    {{-- المخزن --}}
                                    <td class="text-truncate" title="{{ $warehouseName }}">
                                        {{ $warehouseName }}
                                    </td>

                                    {{-- الصنف + الكود --}}
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-truncate" style="max-width:260px"
                                                  title="{{ $b->product?->name }}">
                                                {{ $b->product?->name ?? '—' }}
                                            </span>
                                            @if($b->product?->code)
                                                <span class="badge-soft small">
                                                    {{ $b->product->code }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- الوحدة --}}
                                    <td class="text-truncate" title="{{ $b->unit?->name }}">
                                        {{ $b->unit?->name ?? '—' }}
                                    </td>

                                    {{-- الكمية --}}
                                    <td class="text-center fw-semibold font-monospace">
                                        {{ number_format($qty) }}
                                    </td>

                                    {{-- بالوحدة الأساسية --}}
                                    <td class="text-center fw-bold font-monospace"
                                        title="{{ $qty }} × {{ $factor }} = {{ $qty_bu }}">
                                        {{ number_format($qty_bu) }}
                                    </td>

                                    {{-- الباتش --}}
                                    <td class="text-truncate" title="{{ $b->batch_no ?: '—' }}">
                                        {{ $b->batch_no ?: '—' }}
                                    </td>

                                    {{-- الصلاحية --}}
                                    <td class="text-truncate" title="{{ $exp }}">
                                        {{ $exp }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="mdi mdi-database-off d-block fs-3 mb-1"></i>
                                        {{ __('inv_balance.no_data') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-2 d-flex justify-content-between align-items-center small text-muted">
                    <div>
                        @if($balances->total())
                            {{ $balances->firstItem() }}–{{ $balances->lastItem() }}
                            / {{ $balances->total() }}
                        @else
                            0 / 0
                        @endif
                    </div>
                    <div>
                        {{ $balances->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcan
</div>

{{-- 💅 Styles --}}
<style>
    .stylish-card{
        border:1px solid rgba(15,23,42,.06);
        border-radius:1.4rem;
    }
    .filters-col{
        position:sticky;
        top:80px;
        align-self:flex-start;
    }
    .kpi-mini div span:last-child{
        font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }
    .badge-soft{
        padding:.1rem .45rem;
        border-radius:999px;
        background:#eef2ff;
        color:#1d4ed8;
        border:1px solid #e0e7ff;
    }
    .pretty-table thead th{
        position:sticky;
        top:0;
        z-index:1;
        background:#f9fafb;
        border-bottom:1px solid rgba(148,163,184,.4);
        font-size:.78rem;
        text-transform:uppercase;
        letter-spacing:.04em;
        color:#6b7280;
    }
    .pretty-table tbody td{
        font-size:.9rem;
        vertical-align:middle;
    }
    .table-hover tbody tr:hover{
        background:rgba(26,84,144,.04);
    }
</style>
</div>
