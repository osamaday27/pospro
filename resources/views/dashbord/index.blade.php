@extends('layouts.master')

@section('title', __('pos.reports_dashboard_title'))

@section('content')
<div class="container-fluid px-3" style="direction: rtl; margin-bottom: 40px;">

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-check-double-line me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $locale = app()->getLocale();

        // Helper لقراءة الحقول المترجمة (name JSON أو Array أو نص عادي)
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

        // قراءة الأرقام بأمان
        $salesToday      = data_get($stats, 'sales_today', 0);
        $salesMonth      = data_get($stats, 'sales_month', 0);
        $salesCountToday = data_get($stats, 'sales_count_today', 0);
        $salesYtd        = data_get($stats, 'sales_ytd', $salesMonth ?: 0);
        $salesTargetYtd  = data_get($stats, 'sales_target_ytd', $salesYtd ?: 1);

        $salesVsTarget   = $salesTargetYtd > 0
                            ? round((($salesYtd - $salesTargetYtd) / $salesTargetYtd) * 100, 1)
                            : 0;
 // تأمين المتغيّرات اللي ممكن ما تكونش جاية من الكنترولر
    $latestSales     = $latestSales     ?? collect();
    $lowStock        = $lowStock        ?? collect();
    $latestCustomers = $latestCustomers ?? collect();
    $latestCoupons   = $latestCoupons   ?? collect();
    $latestOffers    = $latestOffers    ?? collect();
        $customersTotal  = data_get($stats, 'customers_total', 0);
        $customersActive = data_get($stats, 'customers_active', 0);
        $suppliersTotal  = data_get($stats, 'suppliers_total', 0);
        $productsTotal   = data_get($stats, 'products_total', 0);
        $warehousesTotal = data_get($stats, 'warehouses_total', 0);
        $activeOffers    = data_get($stats, 'active_offers', 0);
        $activeCoupons   = data_get($stats, 'active_coupons', 0);

        $totalPromos     = $activeOffers + $activeCoupons;

        // عدّادات دائرية (Gauge KPIs)
        $gaugeKpis = [
            [
                'title'   => __('pos.reports_dashboard_gauge_sales_today_title'),
                'value'   => number_format($salesToday, 2),
                'target'  => number_format($salesMonth, 2),
                'suffix'  => __('pos.reports_dashboard_gauge_sales_today_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_sales_today_target'),
                'progress'=> $salesMonth > 0 ? min(100, round($salesToday / max(1,$salesMonth) * 100)) : 0,
            ],
            [
                'title'   => __('pos.reports_dashboard_gauge_invoices_today_title'),
                'value'   => number_format($salesCountToday),
                'target'  => number_format(max($salesCountToday, 1) * 2),
                'suffix'  => __('pos.reports_dashboard_gauge_invoices_today_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_invoices_today_target'),
                'progress'=> min(100, round(($salesCountToday ?: 0) / max(1, $salesCountToday*2) * 100)),
            ],
            [
                'title'   => __('pos.reports_dashboard_gauge_active_customers_title'),
                'value'   => number_format($customersActive),
                'target'  => number_format($customersTotal ?: 1),
                'suffix'  => __('pos.reports_dashboard_gauge_active_customers_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_active_customers_target'),
                'progress'=> $customersTotal > 0 ? min(100, round($customersActive / max(1,$customersTotal) * 100)) : 0,
            ],
            [
                'title'   => __('pos.reports_dashboard_gauge_promos_title'),
                'value'   => number_format($totalPromos),
                'target'  => number_format($totalPromos ?: 1),
                'suffix'  => __('pos.reports_dashboard_gauge_promos_suffix'),
                'targetL' => __('pos.reports_dashboard_gauge_promos_target'),
                'progress'=> 100,
            ],
        ];
    @endphp

    {{-- ================== STYLE ================== --}}
    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #6b7280;
            --border: #e2e8f0;
            --radius: 18px;
            --shadow: 0 10px 24px rgba(15, 23, 42, .06);
            --sky: #1a5490;
            --sky-soft: #e0efff;
            --accent: #0ea5e9;
        }

        body {
            background-color: var(--bg);
        }

        .dash-hero {
            position: relative;
            background:
                radial-gradient(circle at 0% 0%, #22d3ee 0, rgba(34,211,238,0) 55%),
                radial-gradient(circle at 100% 0%, #38bdf8 0, rgba(56,189,248,0) 55%),
                linear-gradient(120deg, #2563eb, #1a5490);
            border-radius: 24px;
            padding: 18px 22px;
            color: #fff;
            box-shadow: var(--shadow);
            margin-bottom: 18px;
            overflow: hidden;
        }
        .dash-hero::after {
            content: "";
            position: absolute;
            inset-inline-end: -60px;
            top: -40px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(15, 23, 42, .15);
        }
        .dash-hero__title {
            position: relative;
            z-index: 1;
        }
        .dash-hero__title h1 {
            margin: 0;
            font-size: 1.7rem;
            font-weight: 800;
        }
        .dash-hero__title p {
            margin: 4px 0 0;
            font-size: .9rem;
            opacity: .95;
        }
        .dash-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.2rem 0.7rem;
            border-radius: 999px;
            background: rgba(15,23,42,.18);
            border: 1px solid rgba(255,255,255,.4);
            font-size: .78rem;
        }

        /* سطر الشبكات العامة */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }
        @media (max-width: 1200px) {
            .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 768px) {
            .grid-3 { grid-template-columns: 1fr; }
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        @media (max-width: 1200px) {
            .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 768px) {
            .grid-4 { grid-template-columns: 1fr; }
        }

        .panel-card {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 14px 16px 12px;
            position: relative;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 10px;
        }
        .panel-header h6 {
            margin: 0;
            font-size: .95rem;
            font-weight: 700;
            color: var(--text);
        }
        .panel-header small {
            color: var(--muted);
            font-size: .78rem;
        }

        /* donut (رسوم دائرية) */
        .donut-wrapper {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .donut {
            --size: 120px;
            width: var(--size);
            height: var(--size);
            border-radius: 50%;
            background:
                conic-gradient(
                    #10b981 0 25%,
                    #f59e0b 25% 45%,
                    #3b82f6 45% 70%,
                    #a855f7 70% 100%
                );
            position: relative;
            flex-shrink: 0;
        }
        .donut::after {
            content: "";
            position: absolute;
            inset: 19px;
            border-radius: 50%;
            background: #fff;
        }
        .donut-center {
            position: absolute;
            inset: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .donut-center strong {
            font-size: 1.1rem;
        }
        .donut-center span {
            font-size: .75rem;
            color: var(--muted);
        }
        .donut-legend {
            flex: 1;
            font-size: .78rem;
        }
        .legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .legend-left {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
        }

        /* عداد نصف دائري مثل gauge */
        .gauge-card {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 12px 14px 10px;
        }
        .gauge-title {
            font-size: .9rem;
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--text);
            text-align: center;
        }
        .gauge-subtitle {
            font-size: .75rem;
            color: var(--muted);
            text-align: center;
            margin-bottom: 4px;
        }
        .gauge-shell {
            position: relative;
            margin: 0 auto 6px auto;
            width: 140px;
            height: 70px;
            border-radius: 140px 140px 0 0;
            background: conic-gradient(
                from 180deg,
                #22c55e 0 60deg,
                #fbbf24 60deg 120deg,
                #ef4444 120deg 180deg
            );
            overflow: hidden;
        }
        .gauge-shell::after {
            content: "";
            position: absolute;
            inset: 10px 10px 0 10px;
            border-radius: 120px 120px 0 0;
            background: #fff;
        }
        .gauge-needle {
            position: absolute;
            bottom: -4px;
            left: 50%;
            width: 2px;
            height: 65%;
            background: #111827;
            transform-origin: bottom center;
        }
        .gauge-center-dot {
            position: absolute;
            bottom: 6px;
            left: 50%;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #111827;
            transform: translateX(-50%);
        }
        .gauge-value-text {
            text-align: center;
            font-weight: 800;
            margin-bottom: 4px;
        }
        .gauge-footer {
            font-size: .75rem;
            color: var(--muted);
            text-align: center;
        }

        /* mini bar/line chart (أسفل بعض الكروت) */
        .mini-chart {
            margin-top: 8px;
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
            opacity: .4;
            background:
                linear-gradient(135deg, rgba(56,189,248,.15), rgba(15,23,42,.05)),
                repeating-linear-gradient(
                    to top,
                    rgba(148,163,184,.4),
                    rgba(148,163,184,.4) 1px,
                    transparent 1px,
                    transparent 7px
                );
        }

        /* panel العادي للجداول */
        .panel-table {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 12px 14px;
            height: 100%;
        }
        .panel-table .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .panel-table .section-title h5 {
            font-size: .92rem;
            font-weight: 700;
            margin: 0;
        }
        .panel-table .section-title small {
            color: var(--muted);
            font-size: .76rem;
        }

        .table-sm th,
        .table-sm td {
            font-size: .78rem;
            vertical-align: middle;
        }

        .badge-soft {
            border-radius: 999px;
            font-size: .7rem;
            padding: 0.15rem 0.55rem;
        }
        .badge-soft-success {
            background: #ecfdf3;
            color: #16a34a;
        }
        .badge-soft-danger {
            background: #fef2f2;
            color: #b91c1c;
        }
        .badge-soft-warning {
            background: #fffbeb;
            color: #b45309;
        }
        .badge-soft-info {
            background: #e0f2fe;
            color: #0369a1;
        }
    </style>

    {{-- ================== HERO ================== --}}
    <div class="dash-hero">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div class="dash-hero__title">
                <h1>{{ __('pos.reports_dashboard_title') }}</h1>
                <p>{{ __('pos.reports_dashboard_subtitle') }}</p>
            </div>
            <div class="text-end" style="position: relative; z-index: 1;">
                <div class="mb-1">
                    <span class="dash-chip me-1">
                        <i class="ri-calendar-line"></i>
                        {{ __('pos.reports_dashboard_today_label') }}: {{ $today->format('Y-m-d') }}
                    </span>
                    <span class="dash-chip">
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

    {{-- ================== ROW 1: 3 DONUT CARDS ================== --}}
    <div class="grid-3">

        {{-- وضع العروض والكوبونات --}}
        <div class="panel-card">
            <div class="panel-header">
                <h6>{{ __('pos.reports_dashboard_promos_donut_title') }}</h6>
                <small>{{ __('pos.reports_dashboard_promos_donut_sub') }}</small>
            </div>
            <div class="donut-wrapper">
                <div class="donut">
                    <div class="donut-center">
                        <strong>{{ $totalPromos }}</strong>
                        <span>{{ __('pos.reports_dashboard_promos_donut_center') }}</span>
                    </div>
                </div>
                <div class="donut-legend">
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#10b981;"></span>
                            <span>{{ __('pos.reports_dashboard_active_offers') }}</span>
                        </div>
                        <span>{{ $activeOffers }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#3b82f6;"></span>
                            <span>{{ __('pos.reports_dashboard_active_coupons') }}</span>
                        </div>
                        <span>{{ $activeCoupons }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#f59e0b;"></span>
                            <span>{{ __('pos.reports_dashboard_promos_other') }}</span>
                        </div>
                        <span>—</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- توزيع الكيانات (عملاء/موردين/منتجات/مخازن) --}}
        <div class="panel-card">
            <div class="panel-header">
                <h6>{{ __('pos.reports_dashboard_entities_donut_title') }}</h6>
                <small>{{ __('pos.reports_dashboard_entities_donut_sub') }}</small>
            </div>
            <div class="donut-wrapper">
                <div class="donut">
                    <div class="donut-center">
                        <strong>{{ $customersTotal + $suppliersTotal + $productsTotal }}</strong>
                        <span>{{ __('pos.reports_dashboard_entities_total_label') }}</span>
                    </div>
                </div>
                <div class="donut-legend">
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#0ea5e9;"></span>
                            <span>{{ __('pos.reports_dashboard_snapshot_customers') }}</span>
                        </div>
                        <span>{{ $customersTotal }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#f97316;"></span>
                            <span>{{ __('pos.reports_dashboard_snapshot_suppliers') }}</span>
                        </div>
                        <span>{{ $suppliersTotal }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#22c55e;"></span>
                            <span>{{ __('pos.reports_dashboard_snapshot_products') }}</span>
                        </div>
                        <span>{{ $productsTotal }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#a855f7;"></span>
                            <span>{{ __('pos.reports_dashboard_warehouses_label') }}</span>
                        </div>
                        <span>{{ $warehousesTotal }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- مبيعات الفترة (اليوم/الشهر/السنة) --}}
        <div class="panel-card">
            <div class="panel-header">
                <h6>{{ __('pos.reports_dashboard_sales_period_title') }}</h6>
                <small>{{ __('pos.reports_dashboard_sales_period_sub') }}</small>
            </div>
            <div class="donut-wrapper">
                <div class="donut">
                    <div class="donut-center">
                        <strong>{{ number_format($salesToday, 0) }}</strong>
                        <span>{{ __('pos.reports_dashboard_sales_today_label') }}</span>
                    </div>
                </div>
                <div class="donut-legend">
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#3b82f6;"></span>
                            <span>{{ __('pos.reports_dashboard_sales_month_label') }}</span>
                        </div>
                        <span>{{ number_format($salesMonth, 0) }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#10b981;"></span>
                            <span>{{ __('pos.reports_dashboard_sales_ytd_title') }}</span>
                        </div>
                        <span>{{ number_format($salesYtd, 0) }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-left">
                            <span class="legend-dot" style="background:#f97316;"></span>
                            <span>{{ __('pos.reports_dashboard_volume_vs_target_title') }}</span>
                        </div>
                        <span>{{ $salesVsTarget }}%</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ================== ROW 2: 4 GAUGE CARDS ================== --}}
    <div class="grid-4">
        @foreach($gaugeKpis as $index => $g)
            @php
                // زاوية المؤشر حسب progress (من 0 إلى 100 → من 180° إلى 0°)
                $deg = 180 - (min(100,max(0,$g['progress'])) * 1.8);
            @endphp
            <div class="gauge-card">
                <div class="gauge-title">{{ $g['title'] }}</div>
                <div class="gauge-subtitle">{{ $g['suffix'] }}</div>
                <div class="gauge-shell">
                    <div class="gauge-needle" style="transform: translateX(-50%) rotate({{ $deg }}deg);"></div>
                    <div class="gauge-center-dot"></div>
                </div>
                <div class="gauge-value-text">{{ $g['value'] }}</div>
                <div class="gauge-footer">
                    {{ __('pos.reports_dashboard_gauge_target_label') }}:
                    {{ $g['target'] }} ({{ $g['targetL'] }})
                </div>
                <div class="mini-chart">
                    <div class="mini-chart-line"></div>
                    <div class="mini-chart-bars">
                        <span style="height:35%"></span>
                        <span style="height:65%"></span>
                        <span style="height:45%"></span>
                        <span style="height:75%"></span>
                        <span style="height:55%"></span>
                        <span style="height:70%"></span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ================== TABLES ROW 1: Latest sales + Low stock ================== --}}
    <div class="row g-3 mb-3">
        {{-- Latest Sales --}}
        <div class="col-xl-6">
            <div class="panel-table">
                <div class="section-title">
                    <h5>
                        <i class="mdi mdi-cash-register me-1"></i>
                        {{ __('pos.reports_dashboard_latest_sales_title') }}
                    </h5>
                    <small>{{ __('pos.reports_dashboard_latest_sales_sub', ['count' => $latestSales->count()]) }}</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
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
                                    $customer = $sale->customer;
                                    $customerName = $customer
                                        ? ($decodeName($customer->name ?? null)
                                            ?? $customer->code
                                            ?? '-')
                                        : '-';

                                    $warehouse = $sale->warehouse;
                                    $warehouseName = $warehouse
                                        ? ($decodeName($warehouse->name ?? null) ?? '#'.$warehouse->id)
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

        {{-- Low stock --}}
        <div class="col-xl-6">
            <div class="panel-table">
                <div class="section-title">
                    <h5>
                        <i class="mdi mdi-alert-circle-outline me-1 text-danger"></i>
                        {{ __('pos.reports_dashboard_low_stock_title') }}
                    </h5>
                    <small>{{ __('pos.reports_dashboard_low_stock_sub') }}</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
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
                                    $productName = $decodeName(
                                        $row->name
                                        ?? $row->name_ar
                                        ?? $row->name_en
                                    ) ?? ($row->product_code ?? '-');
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

    {{-- ================== TABLES ROW 2: Customers + Coupons + Offers ================== --}}
    <div class="row g-3">
        {{-- Latest customers --}}
        <div class="col-xl-4">
            <div class="panel-table">
                <div class="section-title">
                    <h5>
                        <i class="mdi mdi-account-clock-outline me-1"></i>
                        {{ __('pos.reports_dashboard_latest_customers_title') }}
                    </h5>
                    <small>{{ __('pos.reports_dashboard_latest_customers_sub', ['count' => $latestCustomers->count()]) }}</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('pos.reports_dashboard_col_name') }}</th>
                                <th>{{ __('pos.reports_dashboard_col_phone') }}</th>
                                <th>{{ __('pos.reports_dashboard_col_status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestCustomers as $c)
                                @php
                                    $cName = $decodeName($c->name ?? null) ?? $c->code;
                                    $isActive = $c->status === 'active';
                                    $statusText = $isActive
                                        ? __('pos.reports_dashboard_status_active')
                                        : __('pos.reports_dashboard_status_inactive');
                                @endphp
                                <tr>
                                    <td>{{ $cName }}</td>
                                    <td>{{ $c->mobile ?? $c->phone ?? '-' }}</td>
                                    <td>
                                        <span class="badge-soft {{ $isActive ? 'badge-soft-success' : 'badge-soft-warning' }}">
                                            {{ $statusText }}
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

        {{-- Coupons --}}
        <div class="col-xl-4">
            <div class="panel-table">
                <div class="section-title">
                    <h5>
                        <i class="mdi mdi-ticket-percent-outline me-1"></i>
                        {{ __('pos.reports_dashboard_coupons_title') }}
                    </h5>
                    <small>{{ __('pos.reports_dashboard_coupons_sub', ['count' => $latestCoupons->count()]) }}</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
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

        {{-- Offers --}}
        <div class="col-xl-4">
            <div class="panel-table">
                <div class="section-title">
                    <h5>
                        <i class="mdi mdi-gift-outline me-1"></i>
                        {{ __('pos.reports_dashboard_offers_title') }}
                    </h5>
                    <small>{{ __('pos.reports_dashboard_offers_sub', ['count' => $latestOffers->count()]) }}</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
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
@endsection
