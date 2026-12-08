<div x-data>

        @php
            // هل يوجد أي منتج في السلة؟
            $hasProductInCart = false;
            foreach ($rows as $r) {
                if (($r['type'] ?? 'product') === 'product' && !empty($r['product_id'] ?? null)) {
                    $hasProductInCart = true;
                    break;
                }
            }
            // تعطيل الأزرار إذا: السلة فاضية || في منتجات بدون مخزن
            $disableActions = empty($rows) || ($hasProductInCart && empty($warehouse_id));
        @endphp

        {{-- Alerts --}}
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 small">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2 small">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2 small">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                <strong>{{ __('pos.input_errors') }}</strong>
                <ul class="mb-0 mt-1 small">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ====== CSS ====== --}}
        <style>
body {
                background: var(--bg);
                color: var(--text);
            }

            .hero {
                position: relative;
                border-radius: 16px;
                overflow: hidden;
                margin: 10px 0 14px;
                border: 1px solid rgba(255, 255, 255, .12);
                background:
                    radial-gradient(700px 340px at 110% -20%, rgba(255, 255, 255, .32) 0%, transparent 65%),
                    radial-gradient(520px 280px at -10% 120%, rgba(13, 202, 240, .24) 0%, transparent 60%),
                    linear-gradient(135deg, var(--sky) 0%, var(--sky-600) 100%);
                color: #fff;
                box-shadow: var(--shadow-md);
            }

            .hero::before,
            .hero::after {
                content: "";
                position: absolute;
                border-radius: 999px;
                pointer-events: none;
                opacity: .18;
            }

            .hero::before {
                width: 220px;
                height: 220px;
                background: #fff;
                top: -70px;
                right: -40px;
            }

            .hero::after {
                width: 180px;
                height: 180px;
                background: rgba(13, 202, 240, .8);
                bottom: -70px;
                left: -40px;
            }

            .hero-inner {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 16px 18px;
                z-index: 1;
            }

            .hero-title {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .hero-title i {
                background: rgba(255, 255, 255, 0.18);
                border: 1px solid rgba(255, 255, 255, .3);
                width: 44px;
                height: 44px;
                border-radius: 14px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
            }

            .hero h1 {
                margin: 0;
                font-size: 1.15rem;
                font-weight: 800;
                letter-spacing: .03em;
            }

            .hero-sub {
                opacity: .96;
                font-size: .85rem;
                margin-top: 2px;
            }

            .hero-actions {
                display: flex;
                gap: 8px;
                align-items: center;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .hero .btn-ghost {
                background: rgba(255, 255, 255, .16);
                color: #fff;
                border: 1px solid rgba(255, 255, 255, .3);
                padding: .45rem .9rem;
                border-radius: 999px;
                font-size: .85rem;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: .35rem;
            }

            .hero .btn-ghost:hover {
                background: rgba(255, 255, 255, .24);
            }

            .hero .stat {
                display: inline-flex;
                gap: 8px;
                align-items: center;
                padding: .35rem .8rem;
                border-radius: 999px;
                background: rgba(15, 23, 42, .18);
                border: 1px solid rgba(255, 255, 255, .28);
                font-size: .8rem;
                backdrop-filter: blur(4px);
            }

            .hero .stat i {
                opacity: .9;
            }

            .toolbar {
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 18px;
                box-shadow: var(--shadow);
                padding: 14px 16px;
                margin-bottom: 14px;
            }

            .toolbar .form-control,
            .toolbar .form-select {
                height: 38px;
                padding: .4rem .75rem;
                font-size: .9rem;
                border: 1px solid var(--border);
                border-radius: 10px;
            }

            .toolbar .form-control:focus,
            .toolbar .form-select:focus {
                border-color: var(--sky);
                box-shadow: 0 0 0 3px rgba(13, 110, 253, .18);
            }

            .toolbar .input-group-text {
                font-size: .85rem;
                background: #f8fafc;
                border: 1px solid var(--border);
                color: var(--muted);
            }

            .small-note {
                font-size: .75rem;
                color: var(--muted);
                margin-top: 4px;
            }

            .pos-grid {
                display: grid;
                grid-template-columns: minmax(0, 1.7fr) minmax(360px, 1.3fr);
                gap: 14px;
            }

            @media(max-width:992px) {
                .pos-grid {
                    grid-template-columns: 1fr;
                }
            }

            .panel {
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: var(--radius);
                box-shadow: var(--shadow);
                display: flex;
                flex-direction: column;
            }

            .panel-body {
                padding: 14px;
            }

            .panel-body+.panel-body {
                border-top: 1px dashed var(--border);
            }

            .chips {
                display: flex;
                gap: 8px;
                overflow: auto;
                padding: 4px 0 10px;
                margin-bottom: 4px;
            }

            .chip {
                border: 1px solid var(--border);
                background: var(--card);
                border-radius: 999px;
                padding: .35rem .8rem;
                font-size: .8rem;
                white-space: nowrap;
                cursor: pointer;
                transition: .18s;
            }

            .chip:hover {
                background: #f8fafc;
                border-color: var(--sky-300);
            }

            .chip.active {
                background: var(--sky);
                color: #fff;
                border-color: var(--sky);
            }

            .dim {
                opacity: .45;
                pointer-events: none;
            }

            .products-grid,
            .services-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 10px;
                max-height: 55vh;
                overflow: auto;
                padding: 4px;
            }

            .product-card,
            .service-card {
                border: 1px solid var(--border);
                border-radius: 12px;
                background: var(--card);
                padding: 12px;
                cursor: pointer;
                transition: .18s;
                display: flex;
                flex-direction: column;
                position: relative;
                overflow: hidden;
            }

            .product-card:hover,
            .service-card:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-md);
                border-color: var(--sky-300);
            }

            .product-card::before,
            .service-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: linear-gradient(90deg, var(--sky), var(--accent));
            }

            .product-thumb,
            .service-thumb {
                height: 88px;
                border-radius: 10px;
                background: linear-gradient(135deg, #eef7ff, #e6f6ff);
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--sky-600);
                font-size: 1.5rem;
                margin-bottom: 8px;
                overflow: hidden;
            }

            .product-name,
            .service-name {
                font-size: .92rem;
                font-weight: 700;
                color: var(--text);
                margin-bottom: 4px;
                line-height: 1.25;
            }

            .product-meta,
            .service-meta {
                display: flex;
                justify-content: space-between;
                font-size: .8rem;
                color: var(--muted);
                margin-top: auto;
            }

            .cart-panel-title {
                font-size: .9rem;
                font-weight: 700;
                margin-bottom: 4px;
            }

            .cart-items {
                max-height: 52vh;
                overflow: auto;
                padding-right: 4px;
            }

            .cart-item {
                display: flex;
                gap: 10px;
                border-bottom: 1px dashed var(--border);
                padding: 10px 0;
                transition: .18s;
            }

            .cart-item:hover {
                background: #f8fafc;
                margin: 0 -8px;
                padding: 10px 8px;
                border-radius: 10px;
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
                overflow: hidden;
            }

            .cart-name {
                font-weight: 700;
                font-size: .9rem;
                margin-bottom: 2px;
            }

            .price-badge {
                border: 1px solid var(--border);
                border-radius: 999px;
                padding: .18rem .6rem;
                font-size: .8rem;
                background: var(--card);
                color: var(--sky-600);
                font-weight: 700;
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
            }

            .qty-btn:hover {
                background: var(--sky);
                color: #fff;
                border-color: var(--sky);
            }

            .summary {
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                border: 1px solid var(--border);
                border-radius: 14px;
                padding: 14px;
                margin-top: 10px;
            }

            .summary-row {
                display: flex;
                justify-content: space-between;
                font-size: .9rem;
                margin-bottom: 8px;
                padding-bottom: 6px;
                border-bottom: 1px dashed var(--border);
            }

            .summary-change,
            .summary-credit {
                border: 0;
                border-radius: var(--pp-radius-sm);
                padding: 8px 10px;
            }

            .summary-change { background: var(--pp-success-50); color: var(--pp-success); }
            .summary-credit { background: var(--pp-warning-50); color: var(--pp-warning); }

            /* العميل المختار */
            .customer-chip {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                padding: 8px 12px;
                border: 1px solid var(--pp-primary-100);
                background: var(--pp-primary-50);
                border-radius: var(--pp-radius);
                min-height: 40px;
            }

            /* نتائج البحث عن عميل */
            .customer-results {
                position: absolute;
                inset-inline: 4px;
                top: 100%;
                z-index: 20;
                margin-top: 4px;
                background: var(--pp-surface);
                border: 1px solid var(--pp-border);
                border-radius: var(--pp-radius);
                box-shadow: var(--pp-shadow-lg);
                max-height: 280px;
                overflow-y: auto;
            }

            .customer-result {
                display: flex;
                justify-content: space-between;
                gap: 8px;
                width: 100%;
                padding: 8px 12px;
                background: none;
                border: 0;
                border-bottom: 1px solid var(--pp-border-soft);
                text-align: start;
            }

            button.customer-result:hover,
            button.customer-result:focus { background: var(--pp-primary-50); }

            .btn-primary {
                background: var(--sky);
                color: #fff;
                border: none;
                border-radius: 10px;
                padding: .5rem 1rem;
                font-weight: 700;
            }

            .btn-primary:hover {
                background: var(--sky-600);
            }

            .btn-outline {
                border: 1px solid var(--border);
                background: #fff;
                color: var(--text);
                border-radius: 10px;
                padding: .45rem .9rem;
                font-weight: 600;
            }

            .btn-outline:hover {
                border-color: var(--sky-300);
            }
        </style>

        {{-- HERO --}}
        <div class="hero">
            <div class="hero-inner">
                <div class="hero-title">
                    <i class="mdi mdi-cash-register"></i>
                    <div>
                        <h1 style="color:white;">{{ __('pos.sales_management') }}</h1>
                        <div class="hero-sub">
                            {{ __('pos.modern_fast_interface') }}
                        </div>
                    </div>
                </div>
                <div class="hero-actions">
                    @if ($posNo)
                        <div class="stat">
                            <i class="fa-solid fa-receipt"></i>
                            <span class="small">{{ $posNo }} — {{ enum_label($posStatus) }}</span>
                        </div>
                        <button class="btn-ghost" type="button" wire:click="newInvoice">
                            <i class="fa-solid fa-plus"></i> {{ trans_or('pos.new_invoice', 'فاتورة جديدة') }}
                        </button>
                    @endif
                    <div class="stat">
                        <i class="fa-regular fa-calendar"></i>
                        <span class="small">{{ __('pos.today') }}: {{ $pos_date }}</span>
                    </div>
                    <a class="btn-ghost" href="{{ route('pos.index') }}">
                        <i class="fa-solid fa-list"></i> {{ __('pos.sales_list') }}
                    </a>
                    <button class="btn-ghost" type="button" data-bs-toggle="modal"
                        data-bs-target="#orderPreviewModal" {{ $disableActions ? 'disabled' : '' }}>
                        <i class="fa-regular fa-eye"></i> {{ __('pos.preview_order') }}
                    </button>
                    <button class="btn-ghost" type="button" onclick="printOrder()"
                        {{ $disableActions ? 'disabled' : '' }}>
                        <i class="fa-solid fa-print"></i> {{ __('pos.print') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- TOP BAR: Barcode + Customer --}}
        <div class="toolbar">
            <div class="row g-3 align-items-end">
                {{-- باركود (منتج أو خدمة) --}}
                <div class="col-lg-4 col-md-5">
                    <label class="small mb-1">
                        <i class="fa-solid fa-barcode me-1"></i>{{ __('pos.barcode') }}
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-barcode"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="{{ __('pos.barcode_search_ph') }}"
                            wire:model.lazy="barcode" wire:keydown.enter.prevent="addByBarcode">
                    </div>
                    <div class="small-note">{{ __('pos.hint_barcode_enter') }}</div>
                </div>

                {{-- العميل: بحث حي بالاسم أو الموبايل أو الكود، أو إضافة عميل جديد --}}
                <div class="col-lg-8 col-md-7">
                    <label class="small mb-1">
                        <i class="fa-regular fa-user me-1"></i>{{ __('pos.customer') }}
                        <span class="text-muted">({{ trans_or('pos.customer_required_for_credit', 'إجباري عند البيع الآجل') }})</span>
                    </label>

                    @if ($selectedCustomer)
                        <div class="customer-chip">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <i class="fa-regular fa-circle-user fs-5 text-primary"></i>
                                <strong>{{ $selectedCustomer['name'] }}</strong>
                                @if ($selectedCustomer['mobile'])
                                    <span class="text-muted small"><i class="fa-solid fa-phone me-1"></i>{{ $selectedCustomer['mobile'] }}</span>
                                @endif
                                <span class="text-muted small">{{ $selectedCustomer['code'] }}</span>
                                @if ($selectedCustomer['balance'] > 0)
                                    <span class="badge badge-soft-warning">
                                        {{ trans_or('pos.customer_previous_balance', 'رصيد سابق مستحق') }}:
                                        {{ number_format($selectedCustomer['balance'], 2) }}
                                    </span>
                                @else
                                    <span class="badge badge-soft-success">{{ trans_or('pos.customer_no_balance', 'لا توجد مستحقات سابقة') }}</span>
                                @endif
                            </div>
                            <button type="button" class="btn btn-sm btn-light" wire:click="clearCustomer"
                                title="{{ trans_or('pos.change_customer', 'تغيير العميل') }}">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    @else
                        <div class="row g-2">
                            <div class="col-md-7 position-relative">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input type="search" class="form-control" autocomplete="off"
                                        placeholder="{{ trans_or('pos.customer_search_ph', 'ابحث بالاسم أو رقم الموبايل أو الكود') }}"
                                        wire:model.debounce.300ms="customerSearch"
                                        wire:keydown.enter.prevent="{{ count($customerResults) ? 'chooseCustomer('.$customerResults[0]['id'].')' : '$refresh' }}">
                                </div>

                                @if (mb_strlen(trim($customerSearch)) >= 2)
                                    <div class="customer-results">
                                        @forelse ($customerResults as $c)
                                            <button type="button" class="customer-result" wire:click="chooseCustomer({{ $c['id'] }})">
                                                <span class="fw-semibold">{{ $c['name'] }}</span>
                                                <span class="text-muted small">{{ $c['mobile'] ?: '—' }} · {{ $c['code'] }}</span>
                                            </button>
                                        @empty
                                            <div class="customer-result text-muted">
                                                {{ trans_or('pos.customer_not_found_add', 'لا يوجد عميل مطابق — اكتب اسمه في خانة "عميل جديد".') }}
                                            </div>
                                        @endforelse
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-5">
                                <input type="text" class="form-control"
                                    placeholder="{{ __('pos.new_customer_now') }}" wire:model.defer="new_customer_name">
                            </div>
                        </div>
                        <div class="small-note">
                            {{ trans_or('pos.customer_search_hint2', 'اكتب حرفين على الأقل من الاسم أو 3 أرقام من الموبايل ثم اختر من القائمة، أو اكتب اسم عميل جديد.') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- MAIN GRID --}}
        <form wire:submit.prevent="save" class="pos-grid">
            {{-- LEFT: Tabs (Products / Services) + Finish Card --}}
            <section class="panel">
                <div class="panel-body">

                    {{-- Tabs --}}
                    <ul class="nav nav-pills mb-2 small">
                        <li class="nav-item">
                            <button type="button" class="nav-link @if ($browseTab === 'products') active @endif"
                                wire:click="$set('browseTab','products')">
                                <i class="fa-solid fa-box-open me-1"></i>
                                {{ trans_or('pos.cart_tab_products', 'المنتجات') }}
                            </button>
                        </li>
                        
                    </ul>

                    <div class="tab-content">
                        {{-- تاب المنتجات --}}
                        <div class="tab-pane fade show active"
                            style="@if ($browseTab !== 'products') display:none!important; @endif">

                            {{-- المخزن + بحث المنتج بالاسم/الكود --}}
                            <div class="row g-2 align-items-end mb-2">
                                <div class="col-md-5">
                                    <label class="small mb-1">
                                        <i class="fa-solid fa-warehouse me-1"></i>{{ __('pos.warehouse') }}
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fa-solid fa-warehouse"></i>
                                        </span>

                                        <input type="text" class="form-control"
                                            placeholder="{{ __('pos.search_warehouse_ph') }}" list="dl-warehouses"
                                            wire:model.lazy="warehouseSearch" wire:change="selectWarehouseUnified"
                                            wire:blur="selectWarehouseUnified">

                                        @if (!empty($warehouseSearch))
                                            <button class="btn btn-outline-secondary" type="button"
                                                title="{{ __('pos.clear') }}"
                                                wire:click="$set('warehouseSearch',''); $set('warehouse_id', null)">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <datalist id="dl-warehouses">
                                        @foreach ($warehouses as $w)
                                            <option value="{{ $this->warehouseLabel($w) }} — (#{{ $w->id }})">
                                            </option>
                                        @endforeach
                                    </datalist>

                                    @error('warehouse_id')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @else
                                        @if ($hasProductInCart)
                                            <div class="small-note">{{ __('pos.choose_warehouse_first') }}</div>
                                        @endif
                                    @enderror

                                                                        <div class="small-note">{{ 'اختر اسم المخزن'}}</div>

                                </div>

                                <div class="col-md-7">
                                    <label class="small mb-1">
                                        <i class="fa-solid fa-magnifying-glass me-1"></i>{{ __('pos.product_search_ph') }}
                                    </label>
                                    <div class="input-group {{ empty($warehouse_id) ? 'dim' : '' }}">
                                        <span class="input-group-text">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                        </span>
                                        <input type="text" class="form-control"
                                            placeholder="{{ __('pos.product_search_ph') }}"
                                            wire:model.debounce.350ms="filterProductText"
                                            {{ empty($warehouse_id) ? 'disabled' : '' }}>
                                    </div>
                                    <div class="small-note">{{ __('pos.hint_product_enter') }}</div>
                                </div>
                            </div>

                            @if ($hasProductInCart && empty($warehouse_id))
                                <div class="alert alert-info small mb-2">
                                    <i class="fa-regular fa-circle-info me-1"></i>{{ __('pos.choose_warehouse_first') }}
                                </div>
                            @endif

                            {{-- فلاتر الأقسام --}}
                            <div class="chips {{ empty($warehouse_id) ? 'dim' : '' }}">
                                <div class="chip {{ empty($activeCategoryId) ? 'active' : '' }}"
                                    wire:click="selectCategory(null)">
                                    {{ __('pos.all') }}
                                </div>

                                @foreach ($categories as $cat)
                                    <div class="chip {{ (int) $activeCategoryId === (int) $cat->id ? 'active' : '' }}"
                                        wire:click="selectCategory({{ $cat->id }})">
                                        {{ $this->jsonName($cat->name) }}
                                    </div>
                                @endforeach
                            </div>

                            {{-- شبكة المنتجات --}}
                            <div class="products-grid {{ empty($warehouse_id) ? 'dim' : '' }}">
                                @php $grid = collect($catalogProducts ?? $products); @endphp

                                @forelse($grid as $p)
                                    @php
                                        $passCat =
                                            empty($activeCategoryId) ||
                                            (int) ($p->department_id ?? 0) === (int) $activeCategoryId;

                                        $txt = trim((string) $filterProductText);
                                        $pname = $this->productName($p);
                                        $hay = mb_strtolower(
                                            $pname . ' ' . ($p->code ?? '') . ' ' . ($p->barcode ?? ''),
                                        );
                                        $match = !$txt || str_contains($hay, mb_strtolower($txt));
                                        $img = $p->image_path
                                            ? asset('attachments/' . ltrim($p->image_path, '/'))
                                            : null;

                                        $availBase = (float) ($stockBalances[$p->id] ?? 0);
                                    @endphp

                                    @if ($passCat && $match)
                                        <div class="product-card" wire:click="addProductToCart({{ $p->id }})"
                                            title="{{ __('pos.add_to_cart') }}">
                                            <div class="product-thumb">
                                                @if ($img)
                                                    <img src="{{ $img }}" alt="{{ $pname }}"
                                                        style="width:100%;height:100%;object-fit:cover;border-radius:10px"
                                                        onerror="this.style.display='none'">
                                                @else
                                                    <i class="fa-solid fa-box-open"></i>
                                                @endif
                                            </div>

                                            <div class="product-name">{{ $pname }}</div>

                                            <div class="product-meta">
                                                <span class="text-muted">
                                                    {{ __('pos.available_qty') }}:
                                                    <strong>{{ number_format($availBase, 2) }}</strong>
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                @empty
                                    <div class="text-muted small">{{ __('pos.no_products') }}</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- تاب الخدمات --}}
                        <div class="tab-pane fade"
                            style="@if ($browseTab !== 'services') display:none!important;@else display:block!important; @endif">
                            {{-- بحث عن خدمة بالاسم/الكود --}}
                            <div class="mb-2">
                                <label class="small mb-1">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i>
                                    {{ trans_or('pos.service_search_ph', 'بحث عن خدمة بالاسم أو الكود') }}
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </span>
                                    <input type="text" class="form-control"
                                        placeholder="{{ trans_or('pos.service_search_ph', 'بحث عن خدمة بالاسم أو الكود') }}"
                                        wire:model.debounce.350ms="serviceSearch">
                                </div>
                                <div class="small-note">
                                    {{ trans_or('pos.service_search_hint', 'يمكنك إدخال اسم الخدمة أو كودها، أو استخدام الباركود أعلى الشاشة.') }}
                                </div>
                            </div>

                            {{-- شبكة الخدمات --}}
                            <div class="services-grid">
                                @forelse($services ?? [] as $srv)
                                    @php
                                        $sname = $this->serviceName($srv);
                                        $hay = mb_strtolower(
                                            $sname . ' ' . ($srv->code ?? '') . ' ' . ($srv->barcode ?? ''),
                                        );
                                        $txt = trim((string) $serviceSearch);
                                        $match = !$txt || str_contains($hay, mb_strtolower($txt));
                                    @endphp

                                    @if ($match)
                                        <div class="service-card"
                                            wire:click="$set('browseTab','services'); $set('service_id', {{ $srv->id }})"
                                            title="{{ trans_or('pos.choose_service_first', 'اختيار الخدمة وإدخال السيريال يمين الشاشة') }}">
                                            <div class="service-thumb">
                                                <i class="fa-solid fa-stethoscope"></i>
                                            </div>
                                            <div class="service-name">{{ $sname }}</div>
                                            <div class="service-meta">
                                                <span>
                                                    @if (!empty($srv->code))
                                                        {{ __('pos.code') }}: {{ $srv->code }}
                                                    @endif
                                                </span>
                                                <span>
                                                    @if (!empty($srv->sale_price))
                                                        {{ number_format($srv->sale_price, 2) }}
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                @empty
                                    <div class="text-muted small">
                                        {{ trans_or('pos.no_services_found', 'لا توجد خدمات متاحة.') }}
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Finish Process (tfoot) --}}
                <div class="panel-body">
                    <div class="summary">
                        <div class="summary-row">
                            <span>{{ __('pos.subtotal') }}</span>
                            <span>{{ number_format((float) $subtotal, 2) }}</span>
                        </div>

                        <div class="summary-row align-items-center">
                            <span>{{ __('pos.discount') }}</span>
                            <input type="number" step="0.01" class="form-control form-control-sm"
                                style="width:120px" wire:model.lazy="discount">
                        </div>

                        @if ($coupon_value > 0)
                            <div class="summary-row">
                                <span>{{ __('pos.coupon_discount') }}</span>
                                <span>-{{ number_format((float) $coupon_value, 2) }}</span>
                            </div>
                        @endif

                        @if ($offer_value > 0)
                            <div class="summary-row">
                                <span>{{ __('pos.offer_discount') }}</span>
                                <span>-{{ number_format((float) $offer_value, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-row align-items-center">
                            <span>{{ __('pos.tax') }}</span>
                            <input type="number" step="0.01" class="form-control form-control-sm"
                                style="width:120px" wire:model.lazy="tax">
                        </div>

                        <div class="summary-row">
                            <span>{{ __('pos.grand_total') }}</span>
                            <strong>{{ number_format((float) $grand, 2) }}</strong>
                        </div>

                        @if ($alreadyPaid > 0)
                            <div class="summary-row text-success">
                                <span>{{ trans_or('pos.paid_before', 'مدفوع سابقاً') }}</span>
                                <span>{{ number_format($alreadyPaid, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-row">
                            <span>{{ trans_or('pos.remaining_due', 'المتبقي على الفاتورة') }}</span>
                            <strong>{{ number_format($remaining, 2) }}</strong>
                        </div>

                        <div class="summary-row align-items-center">
                            <span>{{ trans_or('pos.paid_now', 'المدفوع الآن') }}</span>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light"
                                    wire:click="$set('amount_paid', {{ $remaining }})"
                                    title="{{ trans_or('pos.pay_full', 'سداد كامل المتبقي') }}">
                                    {{ trans_or('pos.pay_full_short', 'كامل') }}
                                </button>
                                <input type="number" step="0.01" min="0" class="form-control form-control-sm"
                                    style="width:130px" wire:model.debounce.400ms="amount_paid">
                            </div>
                        </div>

                        @php
                            $balanceAfter = max(0, $remaining - (float) $amount_paid);
                        @endphp
                        @if ($change_due > 0)
                            <div class="summary-row summary-change">
                                <span>{{ __('pos.change_due') }}</span>
                                <strong>{{ number_format((float) $change_due, 2) }}</strong>
                            </div>
                        @elseif ($balanceAfter > 0 && $grand > 0)
                            <div class="summary-row summary-credit">
                                <span>{{ trans_or('pos.balance_after_payment', 'يُسجَّل متبقٍ على العميل') }}</span>
                                <strong>{{ number_format($balanceAfter, 2) }}</strong>
                            </div>
                        @endif

                        @error('rows')
                            <div class="alert alert-danger py-2 small mb-0 mt-2">{{ $message }}</div>
                        @enderror

                        <div class="d-grid mt-2">
                            <button class="btn btn-primary" type="submit" wire:loading.attr="disabled"
                                {{ $disableActions ? 'disabled' : '' }}>
                                <span wire:loading wire:target="save"
                                    class="spinner-border spinner-border-sm me-1"></span>
                                <i class="fa-regular fa-circle-check me-1"></i>
                                {{ $posStatus === 'posted' ? trans_or('pos.update_posted_btn', 'حفظ التعديلات') : trans_or('pos.confirm_invoice_btn', 'تأكيد الفاتورة') }}
                            </button>
                        </div>

                        @if ($posStatus !== 'posted')
                            <div class="d-grid mt-2">
                                <button class="btn btn-outline-secondary" type="button" wire:click="saveDraft"
                                    wire:loading.attr="disabled" {{ $disableActions ? 'disabled' : '' }}>
                                    <span wire:loading wire:target="saveDraft"
                                        class="spinner-border spinner-border-sm me-1"></span>
                                    <i class="fa-regular fa-floppy-disk me-1"></i>
                                    {{ trans_or('pos.save_draft_btn', 'حفظ كمسودة (بدون خصم مخزون)') }}
                                </button>
                            </div>
                        @endif

                        <div class="d-grid mt-2">
                            <button class="btn-outline" type="button" wire:click="clearCart">
                                <i class="fa-solid fa-trash me-1"></i>{{ __('pos.clear_cart') }}
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            {{-- RIGHT: Payments + Service Form + Cart --}}
            <aside class="panel">
                {{-- تاريخ + ملاحظة + الدفع/العملة/الخزينة/كوبون/عرض/خدمة --}}
                <div class="panel-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="small mb-1">{{ __('pos.date') }}</label>
                            <input type="date" class="form-control form-control-sm" wire:model="pos_date">
                            @error('pos_date')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-6">
                            <label class="small mb-1">{{ __('pos.note') }}</label>
                            <input type="text" class="form-control form-control-sm"
                                placeholder="{{ __('pos.note') }}" wire:model.defer="notes_ar">
                        </div>
                    </div>

                    {{-- Payments / Currency / Treasury --}}
                    <div class="p-2 border rounded-3 mb-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="small mb-1">{{ __('pos.payment_method') }}</label>
                                <select class="form-select form-select-sm" wire:model="payment_method">
                                    <option value="cash">{{ __('pos.pm_cash') }}</option>
                                    <option value="card">{{ __('pos.pm_card') }} (Visa)</option>
                                    <option value="instapay">{{ __('pos.pm_instapay') }}</option>
                                    <option value="wallet">{{ __('pos.pm_wallet') }}</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small mb-1">{{ __('pos.currency') }}</label>
                                <select class="form-select form-select-sm" wire:model="currency_id">
                                    @foreach ($currencies as $cur)
                                        <option value="{{ $cur->id }}">
                                            {{ $cur->name }} ({{ $cur->symbol }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="small mb-1">{{ __('pos.treasury') }}</label>
                                <select class="form-select form-select-sm" wire:model="finance_settings_id">
                                    @foreach ($finSettings as $fs)
                                        <option value="{{ $fs->id }}">
                                            {{ $fs->name }} — {{ __('pos.branch') }} #{{ $fs->branch_id }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Coupon --}}
                    <div class="p-2 border rounded-3 mb-3">
                        <div class="row g-2 align-items-end">
                            <div class="col-8">
                                <label class="small mb-1">{{ __('pos.coupon_code') }}</label>
                                <input type="text" class="form-control form-control-sm" wire:model.defer="coupon_code"
                                    placeholder="ABC123">
                            </div>
                            <div class="col-4">
                                <button type="button" class="btn btn-outline w-100" wire:click="applyCoupon">
                                    {{ __('pos.apply') }}
                                </button>
                            </div>

                            @if ($coupon_applied)
                                <div class="col-12 small text-success mt-1">
                                    {{ __('pos.coupon_applied') }} — {{ $coupon_note }}
                                </div>
                            @endif
                            @if ($coupon_error)
                                <div class="col-12 small text-danger mt-1">{{ $coupon_error }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Offers --}}
                    <div class="p-2 border rounded-3 mb-3">
                        <div class="row g-2 align-items-end">
                            <div class="col-12">
                                <label class="small mb-1">{{ __('pos.offer') }}</label>
                                <select class="form-select form-select-sm" wire:model="offer_id">
                                    <option value="">{{ __('pos.choose_offer') }}</option>
                                    @foreach ($offers as $off)
                                        <option value="{{ $off->id }}">
                                            {{ $this->jsonName($off->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @if ($offer_applied)
                                <div class="col-12 small text-success mt-1">
                                    {{ __('pos.offer_applied') }} — {{ $offer_note }}
                                </div>
                            @endif
                            @if ($offer_error)
                                <div class="col-12 small text-danger mt-1">{{ $offer_error }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Service Quick Form --}}
                    <div class="p-2 border rounded-3 mb-3">
                        <div class="row g-1 align-items-end">
                            <div class="col-12">
                                <label class="small mb-1">
                                    <i class="fa-solid fa-stethoscope me-1"></i>
                                    {{ trans_or('pos.service', 'الخدمة') }}
                                </label>
                                <select class="form-select form-select-sm" wire:model="service_id">
                                    <option value="">{{ trans_or('pos.choose_service_first', 'اختر خدمة') }}</option>
                                    @foreach ($services ?? [] as $srv)
                                        <option value="{{ $srv->id }}">
                                            {{ $this->serviceName($srv) }}
                                            @if (!empty($srv->code))
                                                — {{ $srv->code }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_id')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- بحث سريع عن الخدمة بالاسم/الكود مع datalist --}}
                           

                            <div class="col-6">
                                <label class="small mb-1">{{ trans_or('pos.service_serial', 'سيريال الخدمة') }}</label>
                                <input type="text" id="service-serial-input" class="form-control form-control-sm"
                                    wire:model.defer="service_serial">
                                @error('service_serial')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-3">
                                <label class="small mb-1">{{ __('pos.qty') }}</label>
                                <input type="number" min="0.01" step="0.01"
                                    class="form-control form-control-sm" wire:model.lazy="service_qty">
                            </div>

                            <div class="col-3">
                                <label class="small mb-1">{{ __('pos.unit_price') }}</label>
                                <input type="number" min="0" step="0.01"
                                    class="form-control form-control-sm" wire:model.lazy="service_price">
                            </div>

                            <div class="col-12 mt-1">
                                <button type="button" class="btn btn-outline w-100"
                                    wire:click="addServiceToCart">
                                    <i class="fa-solid fa-plus me-1"></i>
                                  <p class="text-secondary">  {{ trans_or('pos.add_service_to_cart', 'إضافة الخدمة للسلة') }}</p>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cart --}}
                <div class="panel-body">
                    <div class="cart-panel-title">
                        <i class="fa-solid fa-cart-shopping me-1"></i>
                        {{ trans_or('pos.cart_title', 'سلة المنتجات والخدمات') }}
                    </div>

                    <div class="cart-items">
                        @forelse($rows as $i => $r)
                            @php $type = $r['type'] ?? 'product'; @endphp

                            @if ($type === 'service')
                                {{-- سطر خدمة --}}
                                <div class="cart-item" wire:key="row-service-{{ $i }}">
                                    <div class="cart-thumb">
                                        <i class="fa-solid fa-wrench"></i>
                                    </div>
                                    <div class="flex-fill">
                                        <div class="cart-name">
                                            {{ $r['preview']['name'] ?? __('pos.service') }}
                                        </div>
                                        <div class="small text-muted">
                                            {{ trans_or('pos.service_serial', 'سيريال الخدمة') }}:
                                            {{ $r['serial'] ?? '—' }}
                                        </div>

                                        <div class="small text-muted mt-1">
                                            {{ __('pos.qty') }}:
                                            <input type="number" class="form-control form-control-sm d-inline-block"
                                                style="width:90px;text-align:center" min="0.01" step="0.01"
                                                wire:model.lazy="rows.{{ $i }}.qty">
                                            &nbsp;&nbsp;
                                            {{ __('pos.unit_price') }}:
                                            <input type="number" class="form-control form-control-sm d-inline-block"
                                                style="width:90px;text-align:center" min="0" step="0.01"
                                                wire:model.lazy="rows.{{ $i }}.unit_price">
                                        </div>

                                        <div class="small text-muted mt-1">
                                            {{ __('pos.total') }}:
                                            <strong>
                                                {{ number_format((float) ($r['qty'] ?? 0) * (float) ($r['unit_price'] ?? 0), 2) }}
                                            </strong>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <button class="btn-outline btn btn-sm" type="button"
                                            wire:click="removeRow({{ $i }})"
                                            title="{{ __('pos.delete') }}">
                                            <i class="mdi mdi-delete-outline text-danger"></i>
                                        </button>
                                    </div>
                                </div>
                            @else
                                {{-- سطر منتج --}}
                                @php
                                    $prodForRow = collect($products)->firstWhere('id', $r['product_id'] ?? null);
                                    $pnameRow =
                                        $r['preview']['name'] ?? ($prodForRow ? $this->productName($prodForRow) : null);
                                    if (trim((string) $pnameRow) === '') {
                                        $pnameRow =
                                            $r['code'] ?? ($prodForRow->code ?? ($prodForRow->barcode ?? __('pos.product')));
                                    }

                                    $availableRow = isset($r['product_id'])
                                        ? (float) ($stockBalances[$r['product_id']] ?? 0)
                                        : 0;
                                @endphp

                                <div class="cart-item" wire:key="row-{{ $i }}">
                                    <div class="cart-thumb">
                                        @php $rimg = $r['preview']['image'] ?? null; @endphp
                                        @if ($rimg)
                                            <img src="{{ $rimg }}" alt=""
                                                style="width:100%;height:100%;object-fit:cover;border-radius:10px"
                                                onerror="this.style.display='none'">
                                        @else
                                            <i class="fa-solid fa-box"></i>
                                        @endif
                                    </div>

                                    <div class="flex-fill">
                                        <div class="cart-name">{{ $pnameRow }}</div>
                                        <div class="small text-muted">
                                            @php
                                                $codeRow = $r['preview']['code'] ?? ($prodForRow->code ?? null);
                                                $barRow = $r['preview']['barcode'] ?? ($prodForRow->barcode ?? null);
                                            @endphp
                                            @if ($codeRow)
                                                {{ __('pos.code') }}: {{ $codeRow }}
                                            @endif
                                            @if ($codeRow && $barRow)
                                                &nbsp;•&nbsp;
                                            @endif
                                            @if ($barRow)
                                                {{ __('pos.barcode') }}: {{ $barRow }}
                                            @endif
                                        </div>

                                        <div class="small text-muted mt-1">
                                            {{ __('pos.available_qty') }}:
                                            <strong>{{ number_format($availableRow, 2) }}</strong>
                                        </div>

                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <select class="form-select form-select-sm" style="width:auto"
                                                wire:model="rows.{{ $i }}.unit_id"
                                                wire:change="rowUnitChanged({{ $i }})">
                                                @foreach ($r['unit_options'] ?? [] as $uid => $uname)
                                                    <option value="{{ $uid }}">{{ $uname }}</option>
                                                @endforeach
                                            </select>
                                            <span class="price-badge">
                                                {{ number_format((float) ($r['unit_price'] ?? 0), 2) }}
                                            </span>
                                        </div>

                                        <div class="small text-muted mt-1">
                                            {{ __('pos.total') }}:
                                            <strong>
                                                {{ number_format((float) ($r['qty'] ?? 0) * (float) ($r['unit_price'] ?? 0), 2) }}
                                            </strong>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="qty-btn"
                                            wire:click="decQty({{ $i }})">-</button>

                                        <input type="number" class="form-control form-control-sm"
                                            style="width: 90px; text-align:center" step="0.01" min="0.01"
                                            wire:model.lazy="rows.{{ $i }}.qty">

                                        <button type="button" class="qty-btn"
                                            wire:click="incQty({{ $i }})">+</button>

                                        <button class="btn-outline btn btn-sm" type="button"
                                            wire:click="removeRow({{ $i }})"
                                            title="{{ __('pos.delete') }}">
                                            <i class="mdi mdi-delete-outline text-danger"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="text-muted small text-center py-3">{{ __('pos.cart_empty') }}</div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </form>

        {{-- Preview Modal --}}
        <div class="modal fade" id="orderPreviewModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content" id="printArea">
                    <div class="modal-header">
                        <h6 class="modal-title">
                            <i class="fa-solid fa-receipt me-1"></i>{{ __('pos.order_preview') }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="{{ __('pos.close') }}"></button>
                    </div>

                    <div class="modal-body">
                        <div class="d-flex justify-content-between small">
                            <div>
                                <div class="fw-bold">{{ __('pos.invoice_sale') }}</div>
                                <div class="text-muted">{{ __('pos.date') }}: {{ $pos_date }}</div>
                                <div class="text-muted">
                                    {{ __('pos.warehouse') }}:
                                    @php
                                        $w = $warehouses->firstWhere('id', (int) $warehouse_id);
                                        if (!$w && $warehouse_id) {
                                            $w = \App\models\inventory\warehouse::select(['id', 'name'])->find(
                                                $warehouse_id,
                                            );
                                        }
                                        $wLabel = $w ? $this->warehouseLabel($w) : '';
                                    @endphp
                                    @if ($warehouse_id)
                                        {{ $wLabel !== '' ? $wLabel . ' — (#' . $warehouse_id . ')' : '(#' . $warehouse_id . ')' }}
                                    @else
                                        {{ trans_or('pos.services_only_invoice', 'فاتورة خدمات فقط (بدون مخزن)') }}
                                    @endif
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">{{ $pos_id ? '#' . $pos_id : __('pos.unsaved') }}</div>
                                @if (!empty($notes_ar))
                                    <div>{{ $notes_ar }}</div>
                                @endif
                            </div>
                        </div>

                        <hr class="my-2">

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('pos.product') }}</th>
                                        <th class="text-center">{{ __('pos.unit') }}</th>
                                        <th class="text-center">{{ __('pos.qty') }}</th>
                                        <th class="text-center">{{ __('pos.unit_price') }}</th>
                                        <th class="text-end">{{ __('pos.total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $r)
                                        @php
                                            if (($r['type'] ?? 'product') === 'service') {
                                                $pnameRow = $r['preview']['name'] ?? __('pos.service');
                                                $uomText = trans_or('pos.service_uom', 'خدمة');
                                                $codeRow = $r['preview']['code'] ?? null;
                                                $barRow = null;
                                            } else {
                                                $prodForRow = collect($products)->firstWhere(
                                                    'id',
                                                    $r['product_id'] ?? null,
                                                );
                                                $pnameRow =
                                                    $r['preview']['name'] ?? ($prodForRow ? $this->productName($prodForRow) : null);
                                                if (trim((string) $pnameRow) === '') {
                                                    $pnameRow =
                                                        $r['code'] ?? ($prodForRow->code ?? ($prodForRow->barcode ?? __('pos.product')));
                                                }

                                                $codeRow = $r['preview']['code'] ?? ($prodForRow->code ?? null);
                                                $barRow = $r['preview']['barcode'] ?? ($prodForRow->barcode ?? null);
                                                $uomText = $r['preview']['uom'] ?? ($r['uom_text'] ?? '—');
                                            }
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $pnameRow }}</div>
                                                @if ($codeRow || $barRow)
                                                    <div class="text-muted small">
                                                        @if ($codeRow)
                                                            {{ __('pos.code') }}: {{ $codeRow }}
                                                        @endif
                                                        @if ($codeRow && $barRow)
                                                            &nbsp;•&nbsp;
                                                        @endif
                                                        @if ($barRow)
                                                            {{ __('pos.barcode') }}: {{ $barRow }}
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {{ $uomText }}
                                            </td>
                                            <td class="text-center">{{ (float) ($r['qty'] ?? 0) }}</td>
                                            <td class="text-center">
                                                {{ number_format((float) ($r['unit_price'] ?? 0), 2) }}
                                            </td>
                                            <td class="text-end">
                                                {{ number_format((float) ($r['qty'] ?? 0) * (float) ($r['unit_price'] ?? 0), 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">{{ __('pos.subtotal') }}</th>
                                        <th class="text-end">{{ number_format((float) $subtotal, 2) }}</th>
                                    </tr>
                                    @if ($coupon_value > 0)
                                        <tr>
                                            <th colspan="4" class="text-end">{{ __('pos.coupon_discount') }}</th>
                                            <th class="text-end">-{{ number_format((float) $coupon_value, 2) }}</th>
                                        </tr>
                                    @endif
                                    @if ($offer_value > 0)
                                        <tr>
                                            <th colspan="4" class="text-end">{{ __('pos.offer_discount') }}</th>
                                            <th class="text-end">-{{ number_format((float) $offer_value, 2) }}</th>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th colspan="4" class="text-end">{{ __('pos.discount') }}</th>
                                        <th class="text-end">{{ number_format((float) $discount, 2) }}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-end">{{ __('pos.tax') }}</th>
                                        <th class="text-end">{{ number_format((float) $tax, 2) }}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-end">{{ __('pos.grand_total') }}</th>
                                        <th class="text-end">{{ number_format((float) $grand, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn-outline" data-bs-dismiss="modal">{{ __('pos.close') }}</button>
                        <button class="btn btn-primary" onclick="printOrder()">
                            <i class="fa-solid fa-print me-1"></i>{{ __('pos.print') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Scripts --}}
        <script>
            function focusBarcodeInput() {
                const bc = document.querySelector('input[wire\\:model\\.lazy="barcode"], input[wire\\:model="barcode"]');
                if (bc) {
                    bc.focus();
                    bc.select();
                }
            }

            function focusServiceSerial() {
                const el = document.getElementById('service-serial-input');
                if (el) {
                    el.focus();
                    el.select();
                }
            }

            document.addEventListener('livewire:load', function() {
                focusBarcodeInput();
            });

            window.addEventListener('focus-barcode', () => {
                focusBarcodeInput();
            });

            window.addEventListener('focus-service-serial', () => {
                focusServiceSerial();
            });

            window.addEventListener('pos-saved', () => {
                const modalEl = document.getElementById('orderPreviewModal');
                if (modalEl) {
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            });

            function printOrder() {
                const printContents = document.getElementById('printArea').innerHTML;
                const originalContent = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContent;
                location.reload();
            }
        </script>


    @cannot('pos.sales.manage')
        <div class="container mt-4">
            <div class="alert alert-warning shadow-sm rounded-3">
                <i class="mdi mdi-lock-outline me-2"></i>
                {{ trans_or('pos.no_permission_sales_manage', 'ليس لديك صلاحية لإجراء عمليات البيع من شاشة الكاشير.') }}
            </div>
        </div>
    @endcannot
</div>
