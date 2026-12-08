<div class="livewire-root">
{{-- resources/views/livewire/pos/index.blade.php --}}
<div class="container-fluid px-3">
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 small">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        /* ====== Variables & Base ====== */
* { box-sizing: border-box }

        body {
            background: var(--bg);
            color: var(--text)
        }

        a { text-decoration: none }

        /* ====== HERO RIBBON (ستايل شبيه بقائمة المورّدين) ====== */
        .pos-hero{
            position:relative;
            margin:10px 0 18px;
            padding:18px 26px;
            border-radius:30px;
            background:linear-gradient(90deg,#0d6efd,#0b5ed7,#1a5490);
            color:#fff;
            box-shadow:0 18px 45px rgba(15,23,42,.18);
            overflow:hidden;
        }
        .pos-hero::before{
            content:"";
            position:absolute;
            inset:-40%;
            background:
                radial-gradient(circle at 0 100%,rgba(255,255,255,.2) 0,transparent 55%),
                radial-gradient(circle at 100% 0,rgba(255,255,255,.18) 0,transparent 60%);
            opacity:.9;
            z-index:0;
        }
        .pos-hero-inner{
            position:relative;
            z-index:1;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:24px;
            flex-wrap:wrap;
        }
        .pos-hero-left{
            min-width:210px;
            max-width:260px;
            position:relative;
        }
        .pos-hero-bubble{
            position:absolute;
            inset:0;
            margin:auto;
            width:190px;
            height:190px;
            border-radius:999px;
            background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.3) 0,transparent 60%);
            border:1px solid rgba(255,255,255,.25);
            opacity:.9;
        }
        .pos-hero-main-btn{
            position:relative;
            z-index:1;
            display:inline-flex;
            align-items:center;
            gap:.5rem;
            padding:.7rem 1.8rem;
            border-radius:999px;
            background:#e0f2ff;
            color:#0b5ed7;
            text-decoration:none;
            font-weight:700;
            font-size:.95rem;
            box-shadow:0 10px 22px rgba(15,23,42,.2);
        }
        .pos-hero-main-btn:hover{
            background:#f1f9ff;
            color:#0a58ca;
        }
        .pos-hero-main-btn i{
            font-size:1.2rem;
        }

        .pos-hero-right{
            flex:1;
            text-align:end;
        }
        .pos-hero-title{
            font-size:1.45rem;
            font-weight:800;
            letter-spacing:.02em;
            margin-bottom:.25rem;
        }
        .pos-hero-icon{
            width:46px;
            height:46px;
            border-radius:999px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:rgba(255,255,255,.14);
            border:1px solid rgba(255,255,255,.35);
            box-shadow:0 6px 16px rgba(15,23,42,.25);
            font-size:1.4rem;
        }
        .pos-hero-sub{
            font-size:.9rem;
            opacity:.9;
            margin-bottom:1rem;
        }
        .pos-hero-chips{
            display:flex;
            flex-wrap:wrap;
            justify-content:flex-end;
            gap:.6rem;
        }
        .pos-hero-chip{
            display:inline-flex;
            align-items:center;
            gap:.35rem;
            padding:.35rem 1rem;
            border-radius:999px;
            font-size:.82rem;
            background:rgba(15,23,42,.16);
            border:1px solid rgba(255,255,255,.5);
            color:#f9fbff;
            backdrop-filter:blur(10px);
            white-space:nowrap;
        }
        .pos-hero-chip--action{
            cursor:pointer;
            background:rgba(255,255,255,.13);
            color:#e0f2ff;
        }
        .pos-hero-chip--action:hover{
            background:rgba(255,255,255,.22);
        }

        @media (max-width:768px){
            .pos-hero{
                border-radius:22px;
                padding:14px 16px;
            }
            .pos-hero-inner{
                flex-direction:column-reverse;
                align-items:stretch;
            }
            .pos-hero-left{
                align-self:flex-start;
            }
            .pos-hero-title{
                font-size:1.2rem;
            }
            .pos-hero-bubble{
                display:none;
            }
        }

        /* ====== Toolbar / Filters ====== */
        .toolbar {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 12px 14px;
            margin-bottom: 12px
        }
        .toolbar .form-control,
        .toolbar .form-select {
            height: 36px;
            padding: .35rem .7rem;
            font-size: .9rem;
            border: 1px solid var(--border);
            border-radius: 10px
        }
        .toolbar .form-control:focus,
        .toolbar .form-select:focus {
            border-color: var(--sky);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, .15);
            outline: none
        }
        .toolbar .input-group-text {
            font-size: .85rem;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: var(--muted)
        }
        .small-note {
            font-size: .75rem;
            color: var(--muted);
            margin-top: 4px
        }

        /* ====== Layout Panels ====== */
        .panel {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow)
        }
        .panel-body { padding: 14px }
        .stylish-card { border: 1px solid rgba(0, 0, 0, .06); border-radius: 16px }

        /* ====== POS Grid (يسار المنتجات / يمين السلة) ====== */
        .pos-grid {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 14px
        }
        @media (max-width: 992px) {
            .pos-grid { grid-template-columns: 1fr }
        }

        /* ====== Chips (تصنيفات) ====== */
        .chips {
            display: flex;
            gap: 8px;
            overflow: auto;
            padding: 4px 0 10px;
            margin-bottom: 4px
        }
        .chip {
            border: 1px solid var(--border);
            background: var(--card);
            border-radius: 999px;
            padding: .35rem .8rem;
            font-size: .8rem;
            white-space: nowrap;
            cursor: pointer;
            transition: .18s
        }
        .chip:hover {
            background: #f8fafc;
            border-color: var(--sky-300)
        }
        .chip.active {
            background: var(--sky);
            color: #fff;
            border-color: var(--sky)
        }

        /* ====== Products Grid + Cards ====== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 10px;
            max-height: 55vh;
            overflow: auto;
            padding: 4px
        }
        .product-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--card);
            padding: 12px;
            cursor: pointer;
            transition: .18s;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden
        }
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--sky-300)
        }
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--sky), var(--accent))
        }
        .product-thumb {
            height: 88px;
            border-radius: 10px;
            background: linear-gradient(135deg, #eef7ff, #e6f6ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sky-600);
            font-size: 1.5rem;
            margin-bottom: 8px;
            overflow: hidden
        }
        .product-name {
            font-size: .92rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
            line-height: 1.25
        }
        .product-meta {
            display: flex;
            justify-content: space-between;
            font-size: .8rem;
            color: var(--muted);
            margin-top: auto
        }
        .product-price {
            font-weight: 800;
            color: var(--sky-600)
        }

        /* ====== Cart ====== */
        .cart-items {
            max-height: 52vh;
            overflow: auto;
            padding-right: 4px
        }
        .cart-item {
            display: flex;
            gap: 10px;
            border-bottom: 1px dashed var(--border);
            padding: 10px 0;
            transition: .18s
        }
        .cart-item:hover {
            background: #f8fafc;
            margin: 0 -8px;
            padding: 10px 8px;
            border-radius: 10px
        }
        .cart-thumb {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: linear-gradient(135deg, #eef7ff, #e6f6ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sky-600);
            overflow: hidden
        }
        .cart-name {
            font-weight: 700;
            font-size: .9rem;
            margin-bottom: 2px
        }
        .price-badge {
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: .18rem .6rem;
            font-size: .8rem;
            background: var(--card);
            color: var(--sky-600);
            font-weight: 700
        }
        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .15s
        }
        .qty-btn:hover {
            background: var(--sky);
            color: #fff;
            border-color: var(--sky)
        }

        /* ====== Summary ====== */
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
        .summary-row.align-items-center { align-items: center }
        .summary-total {
            font-weight: 900;
            font-size: 1.08rem;
            color: var(--sky-600);
            border-bottom: none;
            padding-top: 8px;
            margin-top: 8px;
            border-top: 1px solid var(--border)
        }

        /* ====== Buttons (Bootstrap-friendly) ====== */
        .btn-primary {
            background: var(--sky);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: .5rem 1rem;
            font-weight: 700;
            transition: transform .12s ease, box-shadow .12s ease
        }
        .btn-primary:hover {
            background: var(--sky-600);
            transform: translateY(-1px)
        }
        .btn-outline {
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            border-radius: 10px;
            padding: .45rem .9rem;
            font-weight: 600;
            transition: border-color .12s ease, transform .12s ease
        }
        .btn-outline:hover {
            border-color: var(--sky-300);
            transform: translateY(-1px)
        }

        /* أزرار حديثة للأكشن داخل الجداول */
        .action-buttons {
            display: flex;
            gap: .35rem;
            justify-content: end;
            flex-wrap: wrap
        }
        .btn-neo {
            border-radius: 999px;
            padding: .4rem .9rem;
            font-weight: 700;
            letter-spacing: .2px;
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            border: 0;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
            transition: transform .15s ease, box-shadow .15s ease, filter .15s ease
        }
        .btn-neo:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .12)
        }
        .btn-neo:active {
            transform: translateY(0);
            filter: brightness(.96)
        }
        .btn-neo i { font-size: .95rem }
        .btn-neo.btn-sm {
            padding: .35rem .8rem;
            font-weight: 600
        }
        .btn-neo-view {
            background: linear-gradient(135deg, var(--sky), var(--indigo))
        }
        .btn-neo-edit {
            background: linear-gradient(135deg, var(--emerald), var(--teal))
        }
        .btn-neo-delete {
            background: linear-gradient(135deg, var(--red), var(--rose))
        }
        @media (max-width: 992px) {
            .btn-label { display: none }
        }

        /* ====== Tables / Scrollbar / Utils ====== */
        .table-sm td,
        .table-sm th { padding: .5rem .75rem }
        ::-webkit-scrollbar { width: 6px; height: 6px }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px
        }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8 }
        .cursor-pointer { cursor: pointer }
    </style>

    {{-- ====== HERO RIBBON (قائمة المبيعات) ====== --}}
    <div class="pos-hero">
        <div class="pos-hero-inner">

            {{-- اليسار: زر إنشاء فاتورة جديدة داخل فقاعة --}}
            <div class="pos-hero-left d-flex align-items-center">
                <div class="pos-hero-bubble"></div>

                @can('pos.sales.create')
                    <a href="{{ route('pos.create') }}" class="pos-hero-main-btn">
                        <i class="fa-solid fa-plus"></i>
                        {{ __('pos.btn_new_sale') }}
                    </a>
                @endcan
            </div>

            {{-- اليمين: العنوان + الوصف + الشرائح --}}
            <div class="pos-hero-right">
                <div class="d-flex align-items-center justify-content-end gap-2 mb-2">
                    <div class="pos-hero-title mb-0">
                        {{ __('pos.title_pos_index') }}
                    </div>
                    <div class="pos-hero-icon d-none d-md-flex">
                        <i class="mdi mdi-clipboard-list-outline"></i>
                    </div>
                </div>

                <div class="pos-hero-sub">
                    {{ __('pos.modern_fast_interface') }}
                </div>

                <div class="pos-hero-chips">
                    {{-- إجمالي الفواتير --}}
                    <div class="pos-hero-chip">
                        <i class="mdi mdi-database-outline"></i>
                        {{ trans_or('pos.records_total', 'إجمالي الفواتير') }}:
                        <strong>{{ $rows->total() }}</strong>
                    </div>

                    {{-- عدد المعروض حالياً --}}
                    <div class="pos-hero-chip">
                        <i class="mdi mdi-eye-outline"></i>
                        {{ trans_or('pos.records_showing', 'المعروض الآن') }}:
                        <strong>{{ $rows->count() }}</strong>
                    </div>

                    {{-- الفترة الزمنية --}}
                    <div class="pos-hero-chip">
                        <i class="fa-regular fa-calendar"></i>
                        {{ __('pos.date_from') }}: {{ $date_from ?? '—' }} &nbsp;|&nbsp;
                        {{ __('pos.date_to') }}: {{ $date_to ?? '—' }}
                    </div>

                    {{-- زر الذهاب للفلتر --}}
                    <button type="button"
                            class="pos-hero-chip pos-hero-chip--action"
                            onclick="scrollToPosFilters()">
                        <i class="mdi mdi-tune-variant"></i>
                        {{ __('pos.filter_status') ?? __('pos.filters') }}
                    </button>

                    {{-- زر مسح الفلاتر --}}
                    <button type="button"
                            class="pos-hero-chip pos-hero-chip--action d-none d-md-inline-flex"
                            wire:click="clearFilters">
                        <i class="fa-solid fa-filter-circle-xmark"></i>
                        {{ __('pos.clear_filters') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="toolbar" id="posFilters">
        <div class="row g-2 align-items-end">
            <div class="col-lg-3">
                <label class="form-label mb-1">{{ __('pos.search') }}</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control" wire:model.debounce.400ms="q"
                           placeholder="{{ __('pos.ph_search_sale') }}">
                </div>
            </div>

            <div class="col-lg-2">
                <label class="form-label mb-1">{{ __('pos.date_from') }}</label>
                <input type="date" class="form-control" wire:model.lazy="date_from">
            </div>
            <div class="col-lg-2">
                <label class="form-label mb-1">{{ __('pos.date_to') }}</label>
                <input type="date" class="form-control" wire:model.lazy="date_to">
            </div>

            <div class="col-lg-2">
                <label class="form-label mb-1">{{ __('pos.warehouse') }}</label>
                <select class="form-select" wire:model="warehouse_id">
                    <option value="">{{ __('pos.all') }}</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}">{{ $loc($w->name) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2">
                <label class="form-label mb-1">{{ __('pos.customer') }}</label>
                <select class="form-select" wire:model="customer_id">
                    <option value="">{{ __('pos.all') }}</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}">{{ $loc($c->name) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-1">
                <label class="form-label mb-1">{{ __('pos.status') }}</label>
                <select class="form-select" wire:model="status">
                    <option value="">{{ __('pos.all') }}</option>
                    <option value="draft">{{ __('pos.status_draft') }}</option>
                    <option value="posted">{{ __('pos.status_posted') }}</option>
                    <option value="cancelled">{{ __('pos.status_cancelled') }}</option>
                </select>
            </div>

            <div class="col-lg-2">
                <label class="form-label mb-1">{{ trans_or('pos.payment_status', 'حالة السداد') }}</label>
                <select class="form-select" wire:model="payment_status">
                    <option value="">{{ __('pos.all') }}</option>
                    <option value="unpaid">{{ trans_or('pos.pay_status_unpaid', 'غير مدفوعة') }}</option>
                    <option value="partial">{{ trans_or('pos.pay_status_partial', 'مدفوعة جزئياً') }}</option>
                    <option value="paid">{{ trans_or('pos.pay_status_paid', 'مدفوعة بالكامل') }}</option>
                </select>
            </div>

            <div class="col-lg-12 d-flex justify-content-between align-items-center mt-2">
                <div>
                    <label class="small me-2">{{ __('pos.per_page') }}</label>
                    <select class="form-select d-inline-block" style="width:auto" wire:model="perPage">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                        <option>100</option>
                    </select>
                </div>
                <div class="text-muted small">
                    <i class="fa-regular fa-circle-question"></i> {{ __('pos.hint_click_to_sort') }}
                </div>
            </div>
        </div>
    </div>

    {{-- LIST --}}
    <section class="panel">
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th wire:click="sort('id')" class="cursor-pointer">#</th>
                            <th wire:click="sort('pos_no')" class="cursor-pointer">{{ __('pos.sale_no') }}</th>
                            <th wire:click="sort('pos_date')" class="cursor-pointer">{{ __('pos.sale_date') }}</th>
                            <th>{{ __('pos.customer') }}</th>
                            <th>{{ __('pos.warehouse') }}</th>
                            <th wire:click="sort('status')" class="cursor-pointer">{{ __('pos.status') }}</th>
                            <th class="text-end cursor-pointer" wire:click="sort('subtotal')">
                                {{ __('pos.subtotal') }}
                            </th>
                            <th class="text-end cursor-pointer" wire:click="sort('grand_total')">
                                {{ __('pos.grand_total') }}
                            </th>
                            <th class="text-end cursor-pointer" wire:click="sort('paid_total')">{{ trans_or('pos.paid_total', 'المدفوع') }}</th>
                            <th class="text-end cursor-pointer" wire:click="sort('due_total')">{{ trans_or('pos.remaining_due', 'المتبقي') }}</th>
                            <th>{{ trans_or('pos.payment_status', 'حالة السداد') }}</th>
                            <th class="text-end">{{ __('pos.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            @php
                                $badge =
                                    $r->status === 'posted'
                                        ? 'success'
                                        : ($r->status === 'approved'
                                            ? 'primary'
                                            : ($r->status === 'draft'
                                                ? 'secondary'
                                                : 'danger'));
                            @endphp
                            <tr>
                                <td>{{ $r->id }}</td>
                                <td>{{ $r->pos_no ?? '—' }}</td>
                                <td>{{ $r->pos_date?->format('Y-m-d') }}</td>
                                <td>{{ isset($r->customer) ? $loc($r->customer->name) : '—' }}</td>
                                <td>{{ isset($r->warehouse) ? $loc($r->warehouse->name) : '—' }}</td>
                                <td>
                                    <span class="badge rounded-pill text-bg-{{ $badge }}">
                                        {{ __('pos.status_' . $r->status) }}
                                    </span>
                                </td>
                                <td class="text-end">{{ number_format((float) $r->subtotal, 2) }}</td>
                                <td class="text-end">{{ number_format((float) $r->grand_total, 2) }}</td>
                                <td class="text-end text-success">{{ number_format((float) $r->paid_total, 2) }}</td>
                                <td class="text-end {{ (float) $r->due_total > 0 ? 'text-danger fw-semibold' : '' }}">{{ number_format((float) $r->due_total, 2) }}</td>
                                <td>
                                    @if ($r->status === 'posted')
                                        <span class="badge {{ ['paid' => 'badge-soft-success', 'partial' => 'badge-soft-warning', 'unpaid' => 'badge-soft-danger'][$r->payment_status] ?? '' }}">
                                            {{ ['paid' => trans_or('pos.pay_status_paid', 'مدفوعة بالكامل'), 'partial' => trans_or('pos.pay_status_partial', 'مدفوعة جزئياً'), 'unpaid' => trans_or('pos.pay_status_unpaid', 'غير مدفوعة')][$r->payment_status] ?? '—' }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="action-buttons">

                                        {{-- عرض متاح مع صلاحية view --}}
                                        <a href="{{ route('pos.show', $r->id) }}"
                                           class="btn btn-sm shadow-sm btn-neo btn-neo-view"
                                           title="{{ __('pos.btn_show') }}">
                                            <i class="fa-regular fa-eye"></i>
                                            <span class="btn-label">{{ __('pos.btn_show') }}</span>
                                        </a>

                                        @if ($r->status !== 'cancelled')
                                            @can('pos.sales.edit')
                                                <a href="{{ route('pos.edit', $r->id) }}"
                                                   class="btn btn-sm shadow-sm btn-neo btn-neo-edit"
                                                   title="{{ __('pos.btn_edit') }}">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                    <span class="btn-label">{{ __('pos.btn_edit') }}</span>
                                                </a>
                                            @endcan
                                            @can('pos.sales.cancel')
                                                <button type="button"
                                                        class="btn btn-sm shadow-sm btn-neo btn-neo-delete"
                                                        onclick="confirmDelete({{ $r->id }})"
                                                        title="{{ __('pos.btn_delete') }}">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                    <span class="btn-label">{{ __('pos.btn_delete') }}</span>
                                                </button>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">{{ __('pos.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="small text-muted">
                    {{ __('pos.pagination_info', [
                        'from'  => $rows->firstItem(),
                        'to'    => $rows->lastItem(),
                        'total' => $rows->total(),
                    ]) }}
                </div>
                <div>{{ $rows->links() }}</div>
            </div>
        </div>
    </section>
</div>

{{-- SweetAlert2 --}}
<script>
    function scrollToPosFilters() {
        const el = document.getElementById('posFilters');
        if (!el) return;
        window.scrollTo({
            top: el.offsetTop - 80,
            behavior: 'smooth'
        });
    }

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
                Livewire.emit('deleteConfirmed', id);
            }
        });
    }
</script>

@cannot('pos.sales.view')
    <div class="container mt-4">
        <div class="alert alert-warning shadow-sm rounded-3">
            <i class="mdi mdi-lock-outline me-2"></i>
            {{ trans_or('pos.no_permission_sales', 'ليس لديك صلاحية لعرض فواتير المبيعات.') }}
        </div>
    </div>
@endcannot
</div>
