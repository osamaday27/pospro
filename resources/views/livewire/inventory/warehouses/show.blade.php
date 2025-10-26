<div>
    <style>
        :root {
            --bg: #f7fafc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --radius: 14px;
            --shadow: 0 1px 3px rgba(0, 0, 0, .08);
            --shadow-md: 0 6px 16px rgba(0, 0, 0, .08);
            --sky: #0ea5e9;
            --sky-600: #0284c7;
            --accent: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box
        }

        .hero {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            margin: 8px 0 16px;
            border: 1px solid var(--border);
            background: radial-gradient(800px 400px at 100% -20%, rgba(255, 255, 255, .35) 0%, transparent 70%),
                linear-gradient(135deg, var(--sky) 0%, var(--sky-600) 100%);
            color: #fff;
            box-shadow: var(--shadow-md)
        }

        .hero-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px
        }

        .hero-title {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .hero-title i {
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .25);
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center
        }

        .hero h1 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800
        }

        .hero-sub {
            opacity: .95;
            font-size: .85rem;
            margin-top: 2px
        }

        .badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            border-radius: 999px;
            padding: .35rem .7rem;
            font-size: .8rem;
            border: 1px solid rgba(255, 255, 255, .25);
            background: rgba(255, 255, 255, .15);
            backdrop-filter: blur(6px)
        }

        .chip.success {
            background: rgba(16, 185, 129, .18);
            border-color: rgba(16, 185, 129, .35)
        }

        .chip.danger {
            background: rgba(239, 68, 68, .18);
            border-color: rgba(239, 68, 68, .35)
        }

        .toolbar {
            display: flex;
            gap: 8px;
            flex-wrap: wrap
        }

        .btn-ghost {
            background: #fff;
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            padding: .45rem .8rem;
            font-weight: 600
        }

        .btn-ghost:hover {
            border-color: #dbeafe
        }

        .btn-primary {
            background: var(--sky);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: .5rem 1rem;
            font-weight: 700
        }

        .btn-primary:hover {
            background: var(--sky-600)
        }

        .section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 14px;
            margin-bottom: 12px
        }

        .section h6 {
            font-weight: 800;
            font-size: .95rem;
            margin: 0 0 10px
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px
        }

        @media(max-width:768px) {
            .meta-grid {
                grid-template-columns: 1fr
            }
        }

        .meta-item {
            border: 1px dashed var(--border);
            border-radius: 12px;
            padding: 10px;
            background: #fcfdff
        }

        .meta-item .label {
            font-size: .75rem;
            color: var(--muted)
        }

        .meta-item .value {
            font-weight: 800
        }

        .chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap
        }

        .chip-gray {
            padding: .4rem .75rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid var(--border);
            font-size: .8rem
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px
        }

        .product-card {
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: .18s
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: #dbeafe
        }

        .thumb {
            height: 160px;
            background: linear-gradient(135deg, #eef7ff, #e6f6ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #60a5fa;
            position: relative
        }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .cat-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: .2rem .5rem;
            font-size: .75rem;
            color: #475569
        }

        .p-body {
            padding: 10px
        }

        .p-title {
            font-weight: 800;
            margin-bottom: 4px
        }

        .p-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            color: #64748b;
            font-size: .8rem
        }

        .p-desc {
            margin-top: 6px;
            color: #334155;
            font-size: .86rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden
        }

        .empty {
            border: 1px dashed var(--border);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            color: #64748b
        }

        @media print {
            .toolbar {
                display: none
            }
        }
    </style>

    {{-- HERO --}}
    <div class="hero">
        <div class="hero-inner">
            <div class="hero-title">
                <i class="mdi mdi-warehouse"></i>
                <div>
                    <h1>{{ __('pos.wh.title_details') }}</h1>
                    <div class="hero-sub">
                        {{ $wh?->code }} • {{ $branchLabel ?? __('pos.wh.no_branch') }}
                    </div>
                </div>
            </div>
            <div class="badges">
                <span class="chip {{ ($wh?->status ?? 'active') === 'active' ? 'success' : 'danger' }}">
                    <i class="mdi mdi-circle-small"></i>
                    {{ ($wh?->status ?? 'active') === 'active' ? __('pos.active') : __('pos.inactive') }}
                </span>
                <span class="chip"><i
                        class="mdi mdi-office-building"></i>{{ $wh?->warehouse_type === 'sub' ? __('pos.sub') : __('pos.main') }}</span>
                <span class="chip"><i class="mdi mdi-shape-outline"></i>{{ $stats['categories'] }}
                    {{ __('pos.wh.sections') }}</span>
                <span class="chip"><i class="mdi mdi-package-variant-closed"></i>{{ $stats['products'] }}
                    {{ __('pos.wh.products') }}</span>
            </div>
        </div>
    </div>

    {{-- ACTIONS --}}
    <div class="section" style="display:flex;align-items:center;justify-content:space-between">
        <div class="toolbar">
            <a href="{{ route('inventory.warehouses.index') }}" class="btn-ghost">
                <i class="mdi mdi-arrow-left"></i> {{ __('pos.wh.btn_back') }}
            </a>
            <a href="{{ route('inventory.warehouses.edit', ['id' => $wh->id]) }}" class="btn-primary">
                <i class="mdi mdi-pencil-outline"></i> {{ __('pos.wh.btn_edit') }}
            </a>
            <button type="button" class="btn-ghost" onclick="window.print()">
                <i class="mdi mdi-printer-outline"></i> {{ __('pos.wh.btn_print') }}
            </button>
        </div>
        <div class="small text-muted">{{ __('pos.wh.last_update') }}:
            {{ optional($wh?->updated_at)->format('Y-m-d H:i') }}</div>
    </div>

    {{-- معلومات أساسية --}}
    <div class="section">
        <h6><i class="mdi mdi-information-outline me-1"></i>{{ __('pos.wh.block_info') }}</h6>

        <div class="meta-grid">

            <div class="meta-item" style="grid-column:1/-1">
                <div class="label">{{ __('pos.name') }}</div>
                <div class="value">{{ $nameArr['ar'] }}
                </div>
            </div>

            <div class="meta-item">
                <div class="label">{{ __('pos.wh.code') }}</div>
                <div class="value">{{ $wh?->code }}</div>
            </div>
            <div class="meta-item">
                <div class="label">{{ __('pos.wh.branch') }}</div>
                <div class="value">{{ $branchLabel ?? '—' }}</div>
            </div>

            <div class="meta-item" style="grid-column:1/-1">
                <div class="label">{{ __('pos.wh.address') }}</div>
                <div class="value">{{ $wh?->address ?: '—' }}</div>
            </div>
        </div>
    </div>

    {{-- المسئولون --}}
    <div class="section">
        <h6><i class="mdi mdi-account-multiple-outline me-1"></i>{{ __('pos.wh.block_managers') }}</h6>
        @if (!empty($managers))
            <div class="chips">
                @foreach ($managers as $m)
                    <span class="chip-gray"><i class="mdi mdi-account"></i>{{ $m['name'] }}</span>
                @endforeach
            </div>
        @else
            <div class="empty">{{ __('pos.wh.no_managers') }}</div>
        @endif
    </div>

    {{-- الأقسام --}}
    <div class="section">
        <h6><i class="mdi mdi-shape-outline me-1"></i>{{ __('pos.wh.block_categories') }}</h6>
        @if (!empty($categoryChips))
            <div class="chips">
                @foreach ($categoryChips as $c)
                    <span class="chip-gray"><i class="mdi mdi-shape"></i>{{ $c['label'] }}</span>
                @endforeach
            </div>
        @else
            <div class="empty">{{ __('pos.wh.no_categories') }}</div>
        @endif
    </div>

    {{-- المنتجات --}}
    <div class="section">
        <h6><i class="mdi mdi-package-variant-closed me-1"></i>{{ __('pos.wh.block_products') }}</h6>

        @if (!empty($products))
            <div class="products-grid">
                @foreach ($products as $p)
                    <div class="product-card">
                        <div class="thumb">
                            @if ($p['image_url'])
                                <img src="{{ $p['image_url'] }}" alt="{{ $p['name'] }}"
                                    onerror="this.style.display='none'">
                            @else
                                <i class="mdi mdi-image-off-outline" style="font-size:2rem"></i>
                            @endif
                            <span class="cat-badge">{{ $p['category'] }}</span>
                        </div>
                        <div class="p-body">
                            <div class="p-title">{{ $p['name'] }}</div>
                            <div class="p-meta">
                                @if ($p['sku'])
                                    <span><i class="mdi mdi-pound-box"></i> {{ $p['sku'] }}</span>
                                @endif
                                @if ($p['barcode'])
                                    <span><i class="mdi mdi-barcode"></i> {{ $p['barcode'] }}</span>
                                @endif
                            </div>
                            @if ($p['description'])
                                <div class="p-desc">{{ $p['description'] }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty">{{ __('pos.wh.no_products') }}</div>
        @endif
    </div>
</div>
