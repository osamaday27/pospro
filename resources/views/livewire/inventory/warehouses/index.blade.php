@can('inventory.warehouses.view')
<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php $locale = app()->getLocale() ?: 'ar'; @endphp

    <style>
        :root {
            --bg: #f7fafc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e5e7eb;
            --radius: 16px;
            --shadow: 0 1px 3px rgba(0, 0, 0, .06);
            --shadow-md: 0 8px 24px rgba(15, 23, 42, .06);
            --sky: #0ea5e9;
            --sky-600: #0284c7;
            --success: #16a34a;
            --danger: #ef4444;
        }

        body { background: var(--bg); color: var(--text); }

        .page-wrap-wh {
            max-width: 100%;
            margin: 0 auto;
        }

        /* HERO */
        .hero {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            margin: 6px 0 12px;
            border: 1px solid rgba(148,163,184,.4);
            background:
                radial-gradient(900px 420px at 120% -30%, rgba(255,255,255,.35) 0%, transparent 70%),
                linear-gradient(135deg, var(--sky) 0%, var(--sky-600) 100%);
            color: #fff;
            box-shadow: var(--shadow-md);
        }
        .hero-inner {
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:12px 16px;
        }
        .hero-title {
            display:flex;
            align-items:center;
            gap:10px;
        }
        .hero-title i {
            background: rgba(255,255,255,.18);
            border:1px solid rgba(255,255,255,.25);
            width:40px;
            height:40px;
            border-radius:10px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .hero h1 {
            margin:0;
            font-size:1.05rem;
            font-weight:900;
        }
        .hero-sub {
            opacity:.95;
            font-size:.8rem;
            margin-top:2px;
        }
        .hero-actions {
            display:flex;
            gap:8px;
            align-items:center;
            flex-wrap:wrap;
        }
        .chip {
            display:inline-flex;
            align-items:center;
            gap:.35rem;
            border-radius:999px;
            padding:.32rem .7rem;
            font-size:.78rem;
            border:1px solid rgba(255,255,255,.22);
            background:rgba(255,255,255,.15);
            backdrop-filter:blur(4px);
        }
        .chip.gray { background: rgba(255,255,255,.12); }
        .btn-primary-hero {
            background:#fff;
            color:#0b1220;
            border:none;
            border-radius:10px;
            padding:.45rem .9rem;
            font-weight:800;
            display:inline-flex;
            align-items:center;
            gap:.25rem;
            box-shadow:0 8px 18px rgba(15,23,42,.18);
        }
        .btn-primary-hero:hover { filter: brightness(.98); text-decoration:none; }

        /* FILTERS */
        .section {
            background:var(--card);
            border:1px solid var(--border);
            border-radius:var(--radius);
            box-shadow:var(--shadow);
            padding:12px;
            margin-bottom:10px;
        }
        .section h6 {
            font-weight:900;
            font-size:.9rem;
            margin:0 0 10px;
            display:flex;
            align-items:center;
            gap:6px;
            color:#0f172a;
        }
        .section h6 i{ color:var(--sky-600); }

        .filters .form-label {
            font-weight:700;
            color:#334155;
            font-size:.82rem;
            margin-bottom:.25rem;
        }
        .filters .form-control,
        .filters .form-select {
            height:38px;
            border-radius:10px;
            border:1px solid var(--border);
            padding:.25rem .6rem;
            font-size:.85rem;
        }
        .filters .form-control:focus,
        .filters .form-select:focus {
            border-color:#93c5fd;
            box-shadow:0 0 0 3px rgba(59,130,246,.12);
        }
        .btn-ghost {
            background:#fff;
            border:1px solid var(--border);
            color:#111827;
            border-radius:10px;
            padding:.45rem .9rem;
            font-weight:700;
            font-size:.85rem;
        }
        .btn-ghost:hover {
            border-color:#dbeafe;
            background:#f8fbff;
        }

        /* TABLE */
        .wh-table-card{
            background:#fff;
            border:1px solid var(--border);
            border-radius:18px;
            box-shadow:var(--shadow);
            padding:0;
            overflow:hidden;
        }
        .wh-table-header{
            padding:10px 12px;
            border-bottom:1px solid #e2e8f0;
            background:linear-gradient(90deg,#f8fafc,#eef2ff);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:8px;
        }
        .wh-table-header-title{
            font-weight:800;
            font-size:.9rem;
            color:#0f172a;
            display:flex;
            align-items:center;
            gap:6px;
        }
        .wh-table-header-sub{
            font-size:.78rem;
            color:#64748b;
        }

        .table-wh{
            margin-bottom:0;
        }
        .table-wh thead th{
            font-size:.78rem;
            text-transform:uppercase;
            letter-spacing:.04em;
            color:#64748b;
            border-bottom:1px solid #e2e8f0 !important;
            background:linear-gradient(90deg,#f8fafc,#eef2ff);
            white-space:nowrap;
        }
        .table-wh tbody td{
            vertical-align:middle;
            font-size:.86rem;
            border-top:1px solid #f1f5f9;
        }
        .table-wh tbody tr:hover{
            background:#f8fafc;
        }

        .badge-status{
            border-radius:999px;
            padding:.15rem .6rem;
            font-size:.75rem;
            display:inline-flex;
            align-items:center;
            gap:.25rem;
        }
        .badge-status-active{
            background:#ecfdf5;
            color:#166534;
            border:1px solid #bbf7d0;
        }
        .badge-status-inactive{
            background:#f4f4f5;
            color:#4b5563;
            border:1px solid #e5e7eb;
        }
        .status-dot{
            width:.45rem;
            height:.45rem;
            border-radius:999px;
        }
        .dot-green{ background:#22c55e; }
        .dot-gray{ background:#9ca3af; }

        .badge-type{
            border-radius:999px;
            padding:.15rem .6rem;
            font-size:.75rem;
            background:#eff6ff;
            color:#1d4ed8;
            border:1px solid #dbeafe;
        }

        .code-chip{
            font-weight:700;
            background:#f5f7fb;
            border:1px solid #e5ebf5;
            padding:.12rem .45rem;
            border-radius:8px;
            font-size:.78rem;
        }

        .actions-cell{
            white-space:nowrap;
        }
        .action-btn{
            border-radius:999px;
            display:inline-flex;
            align-items:center;
            gap:.25rem;
            padding:.25rem .55rem;
            font-size:.78rem;
        }
        .action-btn i{ font-size:.9rem; }

        .wh-name{
            font-weight:700;
            color:#0f172a;
            max-width:210px;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .wh-branch{
            font-size:.8rem;
            color:#6b7280;
            max-width:180px;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .wh-stats-text{
            font-size:.78rem;
            color:#64748b;
        }

        @media (max-width: 992px){
            .hero-inner{ flex-direction:column; align-items:flex-start; gap:8px; }
        }
        @media (max-width: 768px){
            .table-responsive{ font-size:.8rem; }
            .action-text{ display:none; }
        }

        @media print {
            .filters,
            .pagination,
            .btn-primary-hero,
            .btn-ghost { display:none !important; }
            .hero{ box-shadow:none; border-radius:0; border:none; }
        }
    </style>

    <div class="page-wrap-wh">

        {{-- HERO --}}
        <div class="hero">
            <div class="hero-inner">
                <div class="hero-title">
                    <i class="mdi mdi-warehouse"></i>
                    <div>
                        <h1>{{ __('pos.warehouses_title') }}</h1>
                        <div class="hero-sub">
                            {{ __('pos.wh.total') ?? 'Total' }}:
                            <strong>{{ $warehouses->total() }}</strong>
                        </div>
                    </div>
                </div>
                <div class="hero-actions">
                    <span class="chip gray">
                        <i class="mdi mdi-translate-variant"></i>{{ strtoupper($locale) }}
                    </span>

                    @can('inventory.warehouses.manage')
                        @if (Route::has('inventory.warehouses.create'))
                            <a href="{{ route('inventory.warehouses.create') }}" class="btn-primary-hero">
                                <i class="mdi mdi-plus"></i> {{ __('pos.btn_new_warehouse') }}
                            </a>
                        @endif
                    @endcan
                </div>
            </div>
        </div>

        {{-- FILTERS --}}
        <div class="section filters">
            <h6><i class="mdi mdi-filter-variant"></i>{{ __('pos.search') }}</h6>
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-3 col-lg-3">
                    <label class="form-label">
                        <i class="mdi mdi-magnify"></i> {{ __('pos.search') }}
                    </label>
                    <input type="text"
                           class="form-control"
                           wire:model.debounce.400ms="q"
                           placeholder="{{ __('pos.ph_search_wh') }}">
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <label class="form-label">
                        <i class="mdi mdi-home-city-outline"></i> {{ __('pos.branch') }}
                    </label>
                    <select class="form-select" wire:model="branch_id">
                        <option value="">{{ __('pos.all_branches') }}</option>
                        @foreach ($branches as $b)
                            @php
                                $bArr = is_array($b->name ?? null) ? $b->name : (json_decode($b->name ?? '', true) ?: []);
                                $bName = $bArr ? ($bArr[$locale] ?? ($bArr['ar'] ?? ($bArr['en'] ?? ''))) : (string)($b->name ?? '');
                            @endphp
                            <option value="{{ $b->id }}">{{ $bName ?: '#' . $b->id }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">
                        <i class="mdi mdi-office-building-outline"></i> {{ __('pos.warehouse_type') }}
                    </label>
                    <select class="form-select" wire:model="warehouse_type">
                        <option value="">{{ __('pos.all') }}</option>
                        <option value="main">{{ __('pos.main') }}</option>
                        <option value="sub">{{ __('pos.sub') }}</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">
                        <i class="mdi mdi-toggle-switch"></i> {{ __('pos.status') }}
                    </label>
                    <select class="form-select" wire:model="status">
                        <option value="">{{ __('pos.all') }}</option>
                        <option value="active">{{ __('pos.active') }}</option>
                        <option value="inactive">{{ __('pos.inactive') }}</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">
                        <i class="mdi mdi-format-list-numbered"></i> {{ __('pos.per_page') ?? 'Per Page' }}
                    </label>
                    <select class="form-select" wire:model="perPage">
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>

                <div class="col-12 text-end">
                    <button type="button" wire:click="clearFilters" class="btn-ghost">
                        <i class="mdi mdi-refresh"></i> {{ __('pos.btn_reset') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="wh-table-card">
            <div class="wh-table-header">
                <div>
                    <div class="wh-table-header-title">
                        <i class="mdi mdi-table"></i>
                        <span>{{ __('pos.warehouses_title') }}</span>
                    </div>
                    <div class="wh-table-header-sub">
                        {{ __('pos.wh.total') ?? 'Total' }}: {{ $warehouses->total() }}
                        @if($warehouses->total())
                            • {{ __('pos.per_page') ?? 'Per page' }}: {{ $perPage ?? 10 }}
                        @endif
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle table-wh mb-0">
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>{{ __('pos.wh_name') ?? 'الاسم' }}</th>
                            <th style="width:110px">{{ __('pos.code') ?? 'الكود' }}</th>
                            <th>{{ __('pos.branch') }}</th>
                            <th style="width:120px">{{ __('pos.warehouse_type') }}</th>
                            <th style="width:120px">{{ __('pos.status') }}</th>
                            <th style="width:150px">{{ __('pos.managers_count') }}</th>
                            <th style="width:160px">{{ __('pos.wh.last_update') ?? 'Last update' }}</th>
                            <th style="width:190px" class="text-end">{{ __('pos.col_actions') ?? 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warehouses as $index => $w)
                            @php
                                $wArr = is_array($w->name ?? null) ? $w->name : (json_decode($w->name ?? '', true) ?: []);
                                $wName = $wArr ? ($wArr[$locale] ?? ($wArr['ar'] ?? ($wArr['en'] ?? ''))) : (string)($w->name ?? '');

                                $bRaw = optional($w->branch)->name;
                                $bArr = is_array($bRaw) ? $bRaw : (json_decode($bRaw ?? '', true) ?: []);
                                $branchName = $bArr ? ($bArr[$locale] ?? ($bArr['ar'] ?? ($bArr['en'] ?? ''))) : (string)($bRaw ?? '');

                                $managersCount = method_exists($w, 'managers')
                                    ? ($w->managers->count() ?? 0)
                                    : (is_array($w->manager_ids ?? null) ? count($w->manager_ids) : 0);
                            @endphp
                            <tr>
                                <td class="text-muted">
                                    {{ ($warehouses->firstItem() ?? 0) + $index }}
                                </td>
                                <td>
                                    <div class="wh-name">{{ $wName ?: '—' }}</div>
                                </td>
                                <td>
                                    <span class="code-chip">{{ $w->code }}</span>
                                </td>
                                <td>
                                    <div class="wh-branch">{{ $branchName ?: '—' }}</div>
                                </td>
                                <td>
                                    <span class="badge-type">
                                        <i class="mdi mdi-office-building"></i>
                                        {{ $w->warehouse_type === 'sub' ? __('pos.sub') : __('pos.main') }}
                                    </span>
                                </td>
                                <td>
                                    @if($w->status === 'active')
                                        <span class="badge-status badge-status-active">
                                            <span class="status-dot dot-green"></span>
                                            {{ __('pos.active') }}
                                        </span>
                                    @else
                                        <span class="badge-status badge-status-inactive">
                                            <span class="status-dot dot-gray"></span>
                                            {{ __('pos.inactive') }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="wh-stats-text">
                                        <i class="mdi mdi-account-multiple-outline me-1"></i>
                                        {{ $managersCount ?: 0 }} {{ __('pos.managers_count') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="wh-stats-text">
                                        {{ optional($w->updated_at)->format('Y-m-d H:i') }}
                                    </span>
                                </td>
                                <td class="text-end actions-cell">
                                    <div class="d-inline-flex gap-1">

                                        @can('inventory.warehouses.view')
                                            @if (Route::has('inventory.warehouses.show'))
                                                <a href="{{ route('inventory.warehouses.show', $w->id) }}"
                                                   class="btn btn-outline-info btn-sm action-btn"
                                                   data-bs-toggle="tooltip"
                                                   data-bs-title="{{ __('pos.btn_show') ?? 'عرض' }}">
                                                    <i class="mdi mdi-eye-outline"></i>
                                                    <span class="action-text">{{ __('pos.btn_show') ?? 'عرض' }}</span>
                                                </a>
                                            @endif
                                        @endcan

                                        @can('inventory.warehouses.manage')
                                            @if (Route::has('inventory.warehouses.edit'))
                                                <a href="{{ route('inventory.warehouses.edit', $w->id) }}"
                                                   class="btn btn-outline-primary btn-sm action-btn"
                                                   data-bs-toggle="tooltip"
                                                   data-bs-title="{{ __('pos.btn_edit') }}">
                                                    <i class="mdi mdi-pencil-outline"></i>
                                                    <span class="action-text">{{ __('pos.btn_edit') }}</span>
                                                </a>
                                            @endif

                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm action-btn"
                                                    onclick="confirmDelete({{ $w->id }})"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-title="{{ __('pos.btn_delete') }}">
                                                <i class="mdi mdi-delete-outline"></i>
                                                <span class="action-text">{{ __('pos.btn_delete') }}</span>
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    {{ __('pos.no_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center px-3 py-2">
                <div class="text-muted small">
                    @if($warehouses->total())
                        {{ __('عرض') }}
                        <strong>{{ $warehouses->firstItem() }}</strong>
                        {{ __('إلى') }}
                        <strong>{{ $warehouses->lastItem() }}</strong>
                        {{ __('من') }}
                        <strong>{{ $warehouses->total() }}</strong>
                    @else
                        {{ __('pos.no_data') }}
                    @endif
                </div>
                <div class="pagination mb-0">
                    {{ $warehouses->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert2 + Tooltips --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '{{ __('تحذير') }}',
                text: '⚠️ {{ __('هل أنت متأكد أنك تريد حذف هذا الإجراء لا يمكن التراجع عنه!') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: '{{ __('نعم، احذفها') }}',
                cancelButtonText: '{{ __('إلغاء') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit("deleteConfirmed", id);
                    Swal.fire('{{ __('تم الحذف!') }}', '✅ {{ __('تم الحذف  بنجاح.') }}', 'success');
                }
            })
        }

        function initTooltips() {
            if (window.bootstrap) {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
            }
        }
        document.addEventListener('DOMContentLoaded', initTooltips);
        document.addEventListener('livewire:load', () => {
            if (window.Livewire) Livewire.hook('message.processed', initTooltips);
        });
    </script>
</div>
@endcan

@cannot('inventory.warehouses.view')
    <div class="container mt-4">
        <div class="alert alert-warning shadow-sm rounded-3">
            <i class="mdi mdi-lock-outline me-2"></i>
            {{ __('inventory.no_permission') ?? 'ليس لديك صلاحية لعرض قائمة المخازن.' }}
        </div>
    </div>
@endcannot
