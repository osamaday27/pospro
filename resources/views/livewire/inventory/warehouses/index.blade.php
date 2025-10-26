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

        * {
            box-sizing: border-box
        }

        body {
            background: var(--bg);
            color: var(--text)
        }

        /* ====== Layout (full width) ====== */
        .page {
            max-width: none;
            width: 100%;
            margin: 0
        }

        .hero {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            margin: 6px 0 12px;
            border: 1px solid var(--border);
            background: radial-gradient(900px 420px at 120% -30%, rgba(255, 255, 255, .35) 0%, transparent 70%),
                linear-gradient(135deg, var(--sky) 0%, var(--sky-600) 100%);
            color: #fff;
            box-shadow: var(--shadow-md)
        }

        .hero-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px
        }

        .hero-title {
            display: flex;
            align-items: center;
            gap: 10px
        }

        .hero-title i {
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .25);
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center
        }

        .hero h1 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 900
        }

        .hero-sub {
            opacity: .95;
            font-size: .8rem;
            margin-top: 2px
        }

        .hero-actions {
            display: flex;
            gap: 8px;
            align-items: center
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            border-radius: 999px;
            padding: .32rem .7rem;
            font-size: .78rem;
            border: 1px solid rgba(255, 255, 255, .22);
            background: rgba(255, 255, 255, .15);
            backdrop-filter: blur(4px)
        }

        .chip.gray {
            background: rgba(255, 255, 255, .12)
        }

        .btn-primary {
            background: #fff;
            color: #0b1220;
            border: none;
            border-radius: 10px;
            padding: .45rem .8rem;
            font-weight: 800
        }

        .btn-primary:hover {
            filter: brightness(.98)
        }

        /* ====== Filters (tighter) ====== */
        .section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 12px;
            margin-bottom: 10px
        }

        .section h6 {
            font-weight: 900;
            font-size: .9rem;
            margin: 0 0 10px;
            display: flex;
            align-items: center;
            gap: 6px
        }

        .filters .form-label {
            font-weight: 700;
            color: #334155;
            font-size: .85rem;
            margin-bottom: .25rem
        }

        .filters .form-control,
        .filters .form-select {
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            padding: .25rem .6rem
        }

        .filters .form-control:focus,
        .filters .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .12)
        }

        .btn-ghost {
            background: #fff;
            border: 1px solid var(--border);
            color: #111827;
            border-radius: 10px;
            padding: .45rem .9rem;
            font-weight: 700
        }

        .btn-ghost:hover {
            border-color: #dbeafe;
            background: #f8fbff
        }

        /* ====== Cards grid: one row per card, compact ====== */
        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px
        }

        .cardx {
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            overflow: hidden;
            box-shadow: var(--shadow)
        }

        /* صف رئيسي داخل الكارت: اسم + شارات + أكشنات بنفس السطر */
        .cardx-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            background: linear-gradient(180deg, #fbfdff, #f7faff);
            border-bottom: 1px dashed var(--border)
        }

        .cardx-col {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0
        }

        /* min-width:0 لقص النص */
        .title-wrap {
            min-width: 0
        }

        .title {
            font-weight: 900;
            font-size: .98rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 44vw
        }

        .muted {
            color: #64748b;
            font-size: .85rem;
            white-space: nowrap
        }

        .code-chip {
            font-weight: 800;
            background: #f5f7fb;
            border: 1px solid #e5ebf5;
            padding: .15rem .5rem;
            border-radius: 8px
        }

        .chips {
            display: flex;
            gap: 6px;
            flex-wrap: wrap
        }

        .pill {
            padding: .25rem .6rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid var(--border);
            font-size: .75rem;
            color: #334155;
            white-space: nowrap
        }

        .pill.success {
            background: #ecfdf5;
            border-color: #bbf7d0;
            color: #166534
        }

        .pill.gray {
            background: #f8fafc
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: nowrap
        }

        .action-btn {
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .32rem .65rem;
            box-shadow: 0 1px 2px rgba(16, 24, 40, .05)
        }

        .action-btn i {
            font-size: .95rem
        }

        @media (max-width: 992px) {
            .title {
                max-width: 38vw
            }

            .actions .action-text {
                display: none
            }

            .action-btn {
                padding: .32rem .5rem
            }
        }

        /* سطر سفلي صغير جداً للعداد/آخر تحديث */
        .cardx-foot {
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px
        }

        .foot-left {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap
        }

        .foot-badge {
            padding: .2rem .55rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid var(--border);
            font-size: .75rem;
            color: #475569
        }

        .stamp {
            font-size: .75rem;
            color: #64748b
        }

        .status-dot {
            display: inline-block;
            width: .48rem;
            height: .48rem;
            border-radius: 999px;
            margin-inline-end: .3rem
        }

        .dot-green {
            background: #22c55e
        }

        .dot-gray {
            background: #9ca3af
        }

        @media print {

            .filters,
            .pagination,
            .actions,
            .btn-primary,
            .btn-ghost {
                display: none
            }
        }


        /* --- العنوان في سطر واحد --- */
        .title-line {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            /* مهم للـ ellipsis */
            flex-wrap: nowrap;
        }

        .title {
            font-weight: 900;
            font-size: .98rem;
            min-width: 0;
            max-width: 44vw;
            /* اسم طويل؟ يقصه بأناقة */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .code-chip {
            flex: 0 0 auto
        }

        /* الكود ثابت العرض */
        .branch-text {
            color: #64748b;
            font-size: .85rem;
            /* شكل الفرع */
            white-space: nowrap;
            flex: 0 0 auto;
        }

        /* على الشاشات الأصغر نقلل عرض الاسم شوية */
        @media (max-width: 992px) {
            .title {
                max-width: 38vw
            }
        }

        @media (max-width: 576px) {
            .title-line {
                flex-wrap: wrap
            }

            /* اسم طويل جداً؟ ينزل الفرع تحت */
            .title {
                max-width: 100%
            }
        }
    </style>

    <div class="page">
        {{-- HERO --}}
        <div class="hero">
            <div class="hero-inner">
                <div class="hero-title">
                    <i class="mdi mdi-warehouse"></i>
                    <div>
                        <h1>{{ __('pos.warehouses_title') }}</h1>
                        <div class="hero-sub">{{ __('pos.wh.total') ?? 'Total' }}: {{ $warehouses->total() }}</div>
                    </div>
                </div>
                <div class="hero-actions">
                    <span class="chip gray"><i class="mdi mdi-translate-variant"></i>{{ strtoupper($locale) }}</span>
                    @if (Route::has('inventory.warehouses.create'))
                        <a href="{{ route('inventory.warehouses.create') }}" class="btn-primary">
                            <i class="mdi mdi-plus"></i> {{ __('pos.btn_new_warehouse') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="section filters">
            <h6><i class="mdi mdi-filter-variant"></i>{{ __('pos.search') }}</h6>
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-3 col-lg-3">
                    <label class="form-label"><i class="mdi mdi-magnify"></i> {{ __('pos.search') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.400ms="q"
                        placeholder="{{ __('pos.ph_search_wh') }}">
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <label class="form-label"><i class="mdi mdi-home-city-outline"></i> {{ __('pos.branch') }}</label>
                    <select class="form-select" wire:model="branch_id">
                        <option value="">{{ __('pos.all_branches') }}</option>
                        @foreach ($branches as $b)
                            @php
                                $bArr = is_array($b->name ?? null)
                                    ? $b->name
                                    : (json_decode($b->name ?? '', true) ?:
                                    []);
                                $bName = $bArr
                                    ? $bArr[$locale] ?? ($bArr['ar'] ?? ($bArr['en'] ?? ''))
                                    : (string) ($b->name ?? '');
                            @endphp
                            <option value="{{ $b->id }}">{{ $bName ?: '#' . $b->id }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label"><i class="mdi mdi-office-building-outline"></i>
                        {{ __('pos.warehouse_type') }}</label>
                    <select class="form-select" wire:model="warehouse_type">
                        <option value="">{{ __('pos.all') }}</option>
                        <option value="main">{{ __('pos.main') }}</option>
                        <option value="sub">{{ __('pos.sub') }}</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label"><i class="mdi mdi-toggle-switch"></i> {{ __('pos.status') }}</label>
                    <select class="form-select" wire:model="status">
                        <option value="">{{ __('pos.all') }}</option>
                        <option value="active">{{ __('pos.active') }}</option>
                        <option value="inactive">{{ __('pos.inactive') }}</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label"><i class="mdi mdi-format-list-numbered"></i>
                        {{ __('pos.per_page') ?? 'Per Page' }}</label>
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

        {{-- Cards list (compact) --}}
        <div class="grid">
            @forelse($warehouses as $w)
                @php
                    $wArr = is_array($w->name ?? null) ? $w->name : (json_decode($w->name ?? '', true) ?: []);
                    $wName = $wArr ? $wArr[$locale] ?? ($wArr['ar'] ?? ($wArr['en'] ?? '')) : (string) ($w->name ?? '');

                    $bRaw = optional($w->branch)->name;
                    $bArr = is_array($bRaw) ? $bRaw : (json_decode($bRaw ?? '', true) ?: []);
                    $branchName = $bArr
                        ? $bArr[$locale] ?? ($bArr['ar'] ?? ($bArr['en'] ?? ''))
                        : (string) ($bRaw ?? '');

                    $managersCount = method_exists($w, 'managers')
                        ? $w->managers->count() ?? 0
                        : (is_array($w->manager_ids ?? null)
                            ? count($w->manager_ids)
                            : 0);
                @endphp

                <div class="cardx">
                    {{-- صفّ واحد مضغوط --}}
                    <div class="cardx-row">
                        <div class="cardx-col">
                            <div class="title-line">
                                <div class="title">{{ $wName ?: '—' }}</div>
                                <span class="code-chip">{{ $w->code }}</span>
                                @if ($branchName)
                                    <span class="branch-text">• {{ $branchName }}</span>
                                @endif
                            </div>
                        </div>


                        <div class="cardx-col chips">
                            <span class="pill {{ $w->status === 'active' ? 'success' : '' }}">
                                <span
                                    class="status-dot {{ $w->status === 'active' ? 'dot-green' : 'dot-gray' }}"></span>
                                {{ $w->status === 'active' ? __('pos.active') : __('pos.inactive') }}
                            </span>
                            <span class="pill gray"><i class="mdi mdi-office-building"></i>
                                {{ $w->warehouse_type === 'sub' ? __('pos.sub') : __('pos.main') }}</span>
                        </div>

                        <div class="actions">
                            @if (Route::has('inventory.warehouses.show'))
                                <a href="{{ route('inventory.warehouses.show', $w->id) }}"
                                    class="btn btn-outline-info btn-sm action-btn" data-bs-toggle="tooltip"
                                    data-bs-title="{{ __('pos.btn_show') ?? 'عرض' }}">
                                    <i class="mdi mdi-eye-outline"></i><span
                                        class="action-text">{{ __('pos.btn_show') ?? 'عرض' }}</span>
                                </a>
                            @endif

                            @if (Route::has('inventory.warehouses.edit'))
                                <a href="{{ route('inventory.warehouses.edit', $w->id) }}"
                                    class="btn btn-outline-primary btn-sm action-btn" data-bs-toggle="tooltip"
                                    data-bs-title="{{ __('pos.btn_edit') }}">
                                    <i class="mdi mdi-pencil-outline"></i><span
                                        class="action-text">{{ __('pos.btn_edit') }}</span>
                                </a>
                            @endif

                            <button type="button" class="btn btn-outline-danger btn-sm action-btn"
                                onclick="confirmDelete({{ $w->id }})" data-bs-toggle="tooltip"
                                data-bs-title="{{ __('pos.btn_delete') }}">
                                <i class="mdi mdi-delete-outline"></i><span
                                    class="action-text">{{ __('pos.btn_delete') }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="cardx-foot">
                        <div class="foot-left">
                            <span class="foot-badge"><i class="mdi mdi-account-multiple-outline"></i>
                                {{ $managersCount ?: 0 }} {{ __('pos.managers_count') }}</span>
                        </div>
                        <div class="stamp">{{ __('pos.wh.last_update') ?? 'Last updated' }}:
                            {{ optional($w->updated_at)->format('Y-m-d H:i') }}</div>
                    </div>
                </div>
            @empty
                <div class="section" style="grid-column:1/-1;text-align:center">
                    {{ __('pos.no_data') }}
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="pagination mt-2">
            {{ $warehouses->onEachSide(1)->links() }}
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
                    Livewire.emit('deleteConfirmed', id);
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
