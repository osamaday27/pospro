@extends('layouts.master')

@section('title', __('pos.reports_dashboard_title'))

@section('content')
@can('reports.view')
<div style="direction: rtl; margin-bottom: 30px;">

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-check-double-line me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $locale = app()->getLocale();

        // Helper لقراءة الاسم المترجم (JSON/Array/String)
        $decodeName = function ($value) use ($locale) {
            if (!$value) return null;

            if (is_array($value)) {
                return $value[$locale] ?? reset($value);
            }

            if (is_string($value)) {
                $json = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                    return $json[$locale] ?? reset($json);
                }
            }

            return $value;
        };

        // أرقام أساسية
        $salesToday      = data_get($stats, 'sales_today', 0);
        $salesMonth      = data_get($stats, 'sales_month', 0);
        $salesCountToday = data_get($stats, 'sales_count_today', 0);
        $salesYtd        = data_get($stats, 'sales_ytd', $salesMonth ?: 0);
        $salesTargetYtd  = data_get($stats, 'sales_target_ytd', $salesYtd ?: 1);

        $salesVsTarget   = $salesTargetYtd > 0
                            ? round((($salesYtd - $salesTargetYtd) / $salesTargetYtd) * 100, 1)
                            : 0;

        $customersTotal  = data_get($stats, 'customers_total', 0);
        $customersActive = data_get($stats, 'customers_active', 0);
        $suppliersTotal  = data_get($stats, 'suppliers_total', 0);
        $productsTotal   = data_get($stats, 'products_total', 0);
        $warehousesTotal = data_get($stats, 'warehouses_total', 0);
        $activeOffers    = data_get($stats, 'active_offers', 0);
        $activeCoupons   = data_get($stats, 'active_coupons', 0);

        $totalPromos     = max(1, $activeOffers + $activeCoupons);
        $promosProgress  = min(100, round(($activeOffers / $totalPromos) * 100));

        // GAUGE KPIs
        $gaugeKpis = [
            [
                'title'   => __('pos.reports_dashboard_gauge_sales_today_title'),
                'value'   => number_format($salesToday, 2),
                'target'  => number_format($salesMonth, 2),
                'suffix'  => __('pos.reports_dashboard_gauge_sales_today_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_sales_today_target'),
                'progress'=> $salesMonth > 0 ? min(100, round($salesToday / $salesMonth * 100)) : 0,
            ],
            [
                'title'   => __('pos.reports_dashboard_gauge_invoices_today_title'),
                'value'   => number_format($salesCountToday),
                'target'  => number_format(max($salesCountToday, 1) * 2),
                'suffix'  => __('pos.reports_dashboard_gauge_invoices_today_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_invoices_today_target'),
                'progress'=> min(100,  round(($salesCountToday ?: 0) / max(1, $salesCountToday*2) * 100)),
            ],
            [
                'title'   => __('pos.reports_dashboard_gauge_active_customers_title'),
                'value'   => number_format($customersActive),
                'target'  => number_format($customersTotal ?: 1),
                'suffix'  => __('pos.reports_dashboard_gauge_active_customers_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_active_customers_target'),
                'progress'=> $customersTotal > 0 ? min(100, round($customersActive / $customersTotal * 100)) : 0,
            ],
            [
                'title'   => __('pos.reports_dashboard_gauge_promos_title'),
                'value'   => number_format($activeOffers + $activeCoupons),
                'target'  => number_format(($activeOffers + $activeCoupons) ?: 1),
                'suffix'  => __('pos.reports_dashboard_gauge_promos_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_promos_target'),
                'progress'=> 100,
            ],
        ];
    @endphp

    {{-- ===== STYLE ===== --}}
    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #6b7280;
            --border: #e2e8f0;
            --radius: 18px;
            --shadow: 0 8px 20px rgba(15, 23, 42, .06);
            --sky: #1a5490;
        }

        body {
            background-color: var(--bg);
        }

        /* HERO */
        .hero-report {
            position: relative;
            background:
                radial-gradient(circle at 10% 20%, #22d3ee 0, rgba(34,211,238,0) 60%),
                radial-gradient(circle at 90% -10%, #38bdf8 0, rgba(56,189,248,0) 55%),
                linear-gradient(135deg, #2563eb, #1a5490);
            border-radius: 24px;
            padding: 18px 22px;
            color: #fff;
            box-shadow: var(--shadow);
            margin-bottom: 18px;
            overflow: hidden;
        }

        .hero-report::after {
            content: "";
            position: absolute;
            inset-inline-end: -40px;
            bottom: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(15, 23, 42, .14);
        }

        .hero-report__title h1 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 800;
        }

        .hero-report__title p {
            margin: 4px 0 0;
            font-size: .9rem;
            opacity: .95;
        }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background: rgba(15,23,42,.18);
            border: 1px solid rgba(255,255,255,.38);
            font-size: .78rem;
            margin-inline-start: .35rem;
        }

        /* ===== TOP GRADIENT CARDS (مستوحاة من الشكل الثاني) ===== */
        .top-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .top-kpi-card {
            border-radius: 18px;
            padding: 14px 14px 10px;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .top-kpi-card::after {
            content: "";
            position: absolute;
            inset-inline-end: -40px;
            bottom: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
        }

        .top-kpi-card.teal    { background: linear-gradient(135deg, #0f766e, #14b8a6); }
        .top-kpi-card.cyan    { background: linear-gradient(135deg, #0284c7, #0ea5e9); }
        .top-kpi-card.orange  { background: linear-gradient(135deg, #ea580c, #f97316); }
        .top-kpi-card.red     { background: linear-gradient(135deg, #b91c1c, #f97373); }

        .top-kpi-title {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            opacity: .9;
        }

        .top-kpi-main {
            font-size: 1.7rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .top-kpi-sub {
            font-size: .8rem;
            opacity: .95;
        }

        .top-kpi-meta {
            font-size: .75rem;
            margin-top: 4px;
        }

        .top-kpi-meta i {
            font-size: .9rem;
        }

        /* tiny background line (sparkline إحساس) */
        .tiny-line {
            position: absolute;
            inset-inline-start: 0;
            inset-inline-end: 0;
            bottom: 0;
            height: 38px;
            opacity: .25;
            background:
                linear-gradient(180deg, rgba(15,23,42,0) 0%, rgba(15,23,42,.2) 100%),
                repeating-linear-gradient(
                    to right,
                    rgba(248,250,252,.7),
                    rgba(248,250,252,.7) 2px,
                    transparent 2px,
                    transparent 6px
                );
        }

        /* سبيدومتر داخل الكارت الرابع */
        .speed-gauge-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 4px;
        }

        .speed-gauge {
            --value: 60;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background:
                conic-gradient(
                    rgba(248,250,252,.15) 0deg,
                    rgba(248,250,252,.8) calc(var(--value) * 1.8deg),
                    rgba(15,23,42,.2) 0deg
                );
            position: relative;
        }

        .speed-gauge::after {
            content: "";
            position: absolute;
            inset: 16px;
            border-radius: 50%;
            background: rgba(15,23,42,.18);
        }

        .speed-gauge-value {
            position: absolute;
            inset: 26px;
            border-radius: 50%;
            background: rgba(15,23,42,.75);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 800;
        }

        .speed-gauge-label {
            font-size: .7rem;
            text-align: center;
            margin-top: 3px;
            opacity: .9;
        }

        /* ===== ANALYTICS ROW (مستوحى من الشكل الأول) ===== */
        .analytics-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .analytics-card {
            background: var(--card);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 14px 14px 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .analytics-title {
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .03em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .analytics-main-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text);
        }

        .analytics-sub {
            font-size: .78rem;
            color: var(--muted);
        }

        .analytics-variance {
            font-size: .78rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .analytics-variance.up   { color: #16a34a; }
        .analytics-variance.down { color: #b91c1c; }

        .mini-chart {
            margin-top: 6px;
            height: 70px;
            border-radius: 10px;
            background: linear-gradient(180deg, #eff6ff, #dbeafe);
            position: relative;
            overflow: hidden;
        }

        .mini-chart-bars {
            position: absolute;
            inset: 8px 8px 10px;
            display: flex;
            gap: 4px;
            align-items: flex-end;
        }

        .mini-chart-bars span {
            flex: 1;
            border-radius: 999px 999px 2px 2px;
            background: linear-gradient(180deg, #1d4ed8, #1a5490);
            opacity: .9;
        }

        .mini-chart-line {
            position: absolute;
            inset: 0;
            opacity: .65;
            background:
                linear-gradient(135deg, rgba(56,189,248,.1), rgba(15,23,42,.02)),
                repeating-linear-gradient(
                    to top,
                    rgba(148,163,184,.4),
                    rgba(148,163,184,.4) 1px,
                    transparent 1px,
                    transparent 7px
                );
        }

        /* ===== GAUGE ROW (دوائر) ===== */
        .gauge-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .gauge-card {
            background: var(--card);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 12px 12px 10px;
            text-align: center;
        }

        .gauge-title {
            font-size: .86rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .gauge-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 6px;
        }

        .gauge {
            --size: 110px;
            --thickness: 12px;
            --value: 50;
            width: var(--size);
            height: var(--size);
            border-radius: 50%;
            background:
                conic-gradient(
                    #1a5490 calc(var(--value) * 1%),
                    #e5e7eb 0
                );
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .gauge::after {
            content: "";
            width: calc(var(--size) - var(--thickness) * 2);
            height: calc(var(--size) - var(--thickness) * 2);
            border-radius: 50%;
            background: #ffffff;
        }

        .gauge-value {
            position: absolute;
            font-size: 1rem;
            font-weight: 800;
            color: var(--text);
        }

        .gauge-footer {
            font-size: .75rem;
            color: var(--muted);
        }

        /* ===== PANELS & PROFESSIONAL TABLE STYLE ===== */
        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .section-title h5 {
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
        }

        .panel {
            background: var(--card);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 12px 14px;
            height: 100%;
        }

        /* حاوية الجدول الاحترافي */
        .pro-table {
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }

        .pro-table table {
            margin-bottom: 0;
        }

        .pro-table thead tr {
            background: linear-gradient(90deg, #1a5490, #2563eb);
            color: #f9fafb;
        }

        .pro-table thead th {
            border-bottom: none !important;
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .03em;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .pro-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .pro-table tbody tr:hover {
            background-color: #eef2ff;
        }

        .pro-table tbody td {
            font-size: .78rem;
            vertical-align: middle;
        }

        .badge-soft {
            border-radius: 999px;
            font-size: .7rem;
            padding: 0.15rem 0.5rem;
        }

        .badge-soft-success { background: #ecfdf3; color: #16a34a; }
        .badge-soft-danger  { background: #fef2f2; color: #b91c1c; }
        .badge-soft-warning { background: #fffbeb; color: #b45309; }
        .badge-soft-info    { background: #e0f2fe; color: #0369a1; }
    </style>

    {{-- ===== HERO ===== --}}
    <div class="hero-report mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div class="hero-report__title">
                <h1>{{ __('pos.reports_dashboard_title') }}</h1>
                <p>{{ __('pos.reports_dashboard_subtitle') }}</p>
            </div>
            <div class="text-end">
                <div class="mb-1">
                    <span class="hero-chip">
                        <i class="ri-calendar-line"></i>
                        {{ __('pos.reports_dashboard_today_label') }}: {{ $today->format('Y-m-d') }}
                    </span>
                    <span class="hero-chip">
                        <i class="ri-calendar-event-line"></i>
                        {{ __('pos.reports_dashboard_month_range_label') }}:
                        {{ $monthStart->format('Y-m-d') }} → {{ $monthEnd->format('Y-m-d') }}
                    </span>
                </div>
                <div class="small">
                    <a href="{{ route('pos.index') }}" class="text-white text-decoration-underline">
                        {{ __('pos.reports_dashboard_go_to_pos') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== ROW 1: FOUR TOP GRADIENT CARDS ===== --}}
    <div class="top-kpi-grid">

        {{-- إجمالي المبيعات YTD --}}
        <div class="top-kpi-card teal">
            <div class="top-kpi-title">{{ __('pos.reports_dashboard_sales_ytd_title') }}</div>
            <div class="d-flex justify-content-between align-items-end mt-1">
                <div>
                    <div class="top-kpi-main">{{ number_format($salesYtd, 2) }}</div>
                    <div class="top-kpi-sub">
                        {{ __('pos.reports_dashboard_sales_ytd_sub') }}
                    </div>
                </div>
                <div class="text-end top-kpi-meta">
                    <div>{{ __('pos.reports_dashboard_sales_ytd_month') }}</div>
                    <div class="fw-semibold">{{ number_format($salesMonth, 2) }}</div>
                </div>
            </div>
            <div class="tiny-line"></div>
        </div>

        {{-- عدد فواتير اليوم --}}
        <div class="top-kpi-card cyan">
            <div class="top-kpi-title">{{ __('pos.reports_dashboard_gauge_invoices_today_title') }}</div>
            <div class="d-flex justify-content-between align-items-end mt-1">
                <div>
                    <div class="top-kpi-main">{{ number_format($salesCountToday) }}</div>
                    <div class="top-kpi-sub">
                        {{ __('pos.reports_dashboard_gauge_invoices_today_suffix') }}
                    </div>
                </div>
                <div class="text-end top-kpi-meta">
                    <div>{{ __('pos.reports_dashboard_gauge_invoices_today_target') }}</div>
                    <div class="fw-semibold">
                        {{ number_format(max($salesCountToday,1)*2) }}
                    </div>
                </div>
            </div>
            <div class="tiny-line"></div>
        </div>

        {{-- Snapshot للكيانات --}}
        <div class="top-kpi-card orange">
            <div class="top-kpi-title">{{ __('pos.reports_dashboard_snapshot_title') }}</div>
            <div class="d-flex justify-content-between align-items-end mt-1">
                <div>
                    <div class="top-kpi-main">
                        {{ number_format($customersTotal + $suppliersTotal + $productsTotal) }}
                    </div>
                    <div class="top-kpi-sub">
                        {{ __('pos.reports_dashboard_snapshot_sub') }}
                    </div>
                </div>
                <div class="text-end top-kpi-meta">
                    <div class="mb-1">
                        <span class="badge-soft badge-soft-info">
                            {{ __('pos.reports_dashboard_snapshot_customers') }}: {{ $customersTotal }}
                        </span>
                    </div>
                    <div class="mb-1">
                        <span class="badge-soft badge-soft-warning">
                            {{ __('pos.reports_dashboard_snapshot_suppliers') }}: {{ $suppliersTotal }}
                        </span>
                    </div>
                    <div>
                        <span class="badge-soft badge-soft-success">
                            {{ __('pos.reports_dashboard_snapshot_products') }}: {{ $productsTotal }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="tiny-line"></div>
        </div>

        {{-- Sales KPI كسبيدومتر --}}
        <div class="top-kpi-card red">
            <div class="top-kpi-title">{{ __('pos.reports_dashboard_volume_vs_target_title') }}</div>
            <div class="d-flex justify-content-between align-items-start mt-1">
                <div>
                    <div class="top-kpi-main">{{ number_format($salesYtd, 2) }}</div>
                    <div class="top-kpi-sub">
                        {{ __('pos.reports_dashboard_volume_vs_target_sub') }}
                    </div>
                    @php $isUp = $salesVsTarget >= 0; @endphp
                    <div class="top-kpi-meta">
                        <span class="{{ $isUp ? 'text-success' : 'text-warning' }}">
                            <i class="{{ $isUp ? 'ri-arrow-up-s-line' : 'ri-arrow-down-s-line' }}"></i>
                            {{ $salesVsTarget }}%
                        </span>
                        <span class="ms-1">
                            {{ __('pos.reports_dashboard_volume_vs_target_var') }}
                        </span>
                    </div>
                </div>
                <div class="speed-gauge-wrap">
                    <div class="speed-gauge" style="--value: {{ max(0, min(100, $salesVsTarget + 50)) }};">
                        <div class="speed-gauge-value">
                            {{ number_format($salesToday, 0) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="speed-gauge-label">
                {{ __('pos.reports_dashboard_gauge_sales_today_suffix') }}
            </div>
        </div>
    </div>

    {{-- ===== ROW 2: ANALYTICS CARDS (mini charts) ===== --}}
   
       
    {{-- ===== ROW 3: CIRCULAR GAUGES ===== --}}
    <div class="gauge-row">
        @foreach($gaugeKpis as $g)
            <div class="gauge-card">
                <div class="gauge-title">{{ $g['title'] }}</div>
                <div class="gauge-wrapper">
                    <div class="gauge" style="--value: {{ $g['progress'] }};">
                        <div class="gauge-value">{{ $g['value'] }}</div>
                    </div>
                </div>
                <div class="gauge-footer">
                    {{ $g['suffix'] }}<br>
                    <span class="text-muted">
                        {{ __('pos.reports_dashboard_gauge_target_label') }}:
                        {{ $g['target'] }} ({{ $g['targetL'] }})
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ===== TABLES ROW 1: SALES + LOW STOCK ===== --}}
    <div class="row g-3 mb-3">
        {{-- Latest Sales --}}
        <div class="col-xl-6">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-cash-register me-1"></i>{{ __('pos.reports_dashboard_latest_sales_title') }}</h5>
                    <small>{{ __('pos.reports_dashboard_latest_sales_sub', ['count' => $latestSales->count()]) }}</small>
                </div>
                <div class="pro-table">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>{{ __('pos.reports_dashboard_col_number') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_date') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_customer') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_store') }}</th>
                                    <th class="text-end">{{ __('pos.reports_dashboard_col_total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestSales as $sale)
                                    @php
                                        $customer      = $sale->customer;
                                        $customerName  = $customer
                                            ? ($decodeName($customer->name ?? null) ?? $customer->code ?? '-')
                                            : '-';

                                        $warehouse     = $sale->warehouse;
                                        $warehouseName = $warehouse
                                            ? ($decodeName($warehouse->name ?? null) ?? ('#'.$warehouse->id))
                                            : '-';
                                    @endphp
                                    <tr>
                                        <td>{{ $sale->pos_no ?? ('POS-'.$sale->id) }}</td>
                                        <td>{{ $sale->pos_date }}</td>
                                        <td>{{ $customerName }}</td>
                                        <td>{{ $warehouseName }}</td>
                                        <td class="text-end">{{ number_format($sale->grand_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            {{ __('pos.reports_dashboard_latest_sales_empty') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low stock --}}
        <div class="col-xl-6">
            <div class="panel">
                <div class="section-title">
                    <h5>
                        <i class="mdi mdi-alert-circle-outline me-1 text-danger"></i>
                        {{ __('pos.reports_dashboard_low_stock_title') }}
                    </h5>
                    <small>{{ __('pos.reports_dashboard_low_stock_sub') }}</small>
                </div>
                <div class="pro-table">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>{{ __('pos.reports_dashboard_col_product') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_store') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_batch') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_expiry') }}</th>
                                    <th class="text-end">{{ __('pos.reports_dashboard_col_qty') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStock as $row)
                                    @php
                                        $productName = $decodeName($row->name ?? $row->name_ar ?? $row->name_en ?? null)
                                                    ?? ($row->product_code ?? '-');
                                    @endphp
                                    <tr>
                                        <td>{{ $productName }}</td>
                                        <td>{{ $decodeName($row->warehouse_name ?? $row->store_name ?? null) ?? '-' }}</td>
                                        <td>{{ $row->batch_no ?? '-' }}</td>
                                        <td>{{ $row->expiry_date ?? '-' }}</td>
                                        <td class="text-end">
                                            <span class="badge-soft badge-soft-danger">
                                                {{ rtrim(rtrim(number_format($row->quantity, 2), '0'), '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            {{ __('pos.reports_dashboard_low_stock_empty') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== TABLES ROW 2: CUSTOMERS + COUPONS + OFFERS ===== --}}
    <div class="row g-3">
        {{-- Latest customers --}}
        <div class="col-xl-4">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-account-clock-outline me-1"></i>{{ __('pos.reports_dashboard_latest_customers_title') }}</h5>
                    <small>{{ __('pos.reports_dashboard_latest_customers_sub', ['count' => $latestCustomers->count()]) }}</small>
                </div>
                <div class="pro-table">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('pos.reports_dashboard_col_name') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_phone') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestCustomers as $c)
                                    @php
                                        $cName     = $decodeName($c->name ?? null) ?? $c->code;
                                        $isActive  = $c->status === 'active';
                                        $statusTxt = $isActive
                                            ? __('pos.reports_dashboard_status_active')
                                            : __('pos.reports_dashboard_status_inactive');
                                    @endphp
                                    <tr>
                                        <td>{{ $cName }}</td>
                                        <td>{{ $c->mobile ?? $c->phone ?? '-' }}</td>
                                        <td>
                                            <span class="badge-soft {{ $isActive ? 'badge-soft-success' : 'badge-soft-warning' }}">
                                                {{ $statusTxt }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            {{ __('pos.reports_dashboard_latest_customers_empty') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Coupons --}}
        <div class="col-xl-4">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-ticket-percent-outline me-1"></i>{{ __('pos.reports_dashboard_coupons_title') }}</h5>
                    <small>{{ __('pos.reports_dashboard_coupons_sub', ['count' => $latestCoupons->count()]) }}</small>
                </div>
                <div class="pro-table">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('pos.reports_dashboard_col_code') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_type') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_value') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestCoupons as $cp)
                                    @php
                                        $typeText = $cp->type === 'percentage'
                                            ? __('pos.pm_discount_percentage')
                                            : __('pos.pm_discount_fixed');

                                        switch ($cp->status) {
                                            case 'active':
                                                $badgeClass = 'badge-soft-success';
                                                $statusText = __('pos.reports_dashboard_status_active');
                                                break;
                                            case 'paused':
                                                $badgeClass = 'badge-soft-warning';
                                                $statusText = __('pos.reports_dashboard_status_paused');
                                                break;
                                            default:
                                                $badgeClass = 'badge-soft-danger';
                                                $statusText = __('pos.reports_dashboard_status_expired');
                                                break;
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $cp->code }}</td>
                                        <td>{{ $typeText }}</td>
                                        <td>{{ number_format($cp->discount_value, 2) }}</td>
                                        <td>
                                            <span class="badge-soft {{ $badgeClass }}">{{ $statusText }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            {{ __('pos.reports_dashboard_coupons_empty') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Offers --}}
        <div class="col-xl-4">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-gift-outline me-1"></i>{{ __('pos.reports_dashboard_offers_title') }}</h5>
                    <small>{{ __('pos.reports_dashboard_offers_sub', ['count' => $latestOffers->count()]) }}</small>
                </div>
                <div class="pro-table">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('pos.reports_dashboard_col_code') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_type') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_value') }}</th>
                                    <th>{{ __('pos.reports_dashboard_col_status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestOffers as $off)
                                    @php
                                        $offerType = $off->type;

                                        switch ($off->status) {
                                            case 'active':
                                                $badgeClass = 'badge-soft-success';
                                                $statusText = __('pos.reports_dashboard_status_active');
                                                break;
                                            case 'paused':
                                                $badgeClass = 'badge-soft-warning';
                                                $statusText = __('pos.reports_dashboard_status_paused');
                                                break;
                                            default:
                                                $badgeClass = 'badge-soft-danger';
                                                $statusText = __('pos.reports_dashboard_status_expired');
                                                break;
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $off->code }}</td>
                                        <td>{{ $offerType }}</td>
                                        <td>{{ number_format($off->discount_value, 2) }}</td>
                                        <td>
                                            <span class="badge-soft {{ $badgeClass }}">{{ $statusText }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            {{ __('pos.reports_dashboard_offers_empty') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@else
<div class="alert alert-danger mt-3">
    {{ __('pos.permission_denied_reports_view') ?? 'لا تملك صلاحية عرض داشبورد التقارير.' }}
</div>
@endcan
@endsection
