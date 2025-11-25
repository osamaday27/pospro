{{-- resources/views/finance/index.blade.php --}}
@extends('layouts.master')

@section('title', __('pos.cashboxes_hub_title'))

@section('content')
    @canany([
        'finance.settings.view', 
        'finance.movements.view', 
        'finance.balances.view', 
        'finance.handovers.view', 
        'finance.receipts.view'
    ])
        <div class="page-wrap container-fluid px-3" dir="rtl">

            {{-- Alerts --}}
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
                    <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
                    <i class="mdi mdi-alert-circle-outline me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <style>
                :root {
                    --panel-border: #eef2ff;
                    --panel-shadow: 0 12px 36px rgba(17, 24, 39, .06);
                    --tile-border: #eef2ff;
                    --tile-shadow: 0 10px 26px rgba(17, 24, 39, .06);
                    --tile-hover: 0 14px 40px rgba(17, 24, 39, .10);
                    --accent: #1971ff;
                    --accent-soft-1: #f2f7ff;
                    --accent-soft-2: #e9f1ff;
                    --title-muted: #8a9ab5;
                }

                .hub-panel {
                    background: #fff;
                    border: 1px solid var(--panel-border);
                    border-radius: 24px;
                    padding: 18px 18px 22px;
                    box-shadow: var(--panel-shadow);
                }

                .hub-header {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    margin-bottom: 8px;
                }

                .hub-heading {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }

                .hub-heading-icon {
                    width: 44px;
                    height: 44px;
                    border-radius: 999px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: linear-gradient(135deg, var(--accent), #198754);
                    color: #fff;
                    box-shadow: 0 8px 18px rgba(25, 113, 255, .35);
                }

                .hub-heading-icon i {
                    font-size: 22px;
                }

                .hub-title {
                    font-weight: 800;
                    font-size: 22px;
                    margin: 0;
                }

                .hub-sub {
                    margin-top: 4px;
                    color: #94a3b8;
                    font-size: .92rem;
                }

                .hub-stats {
                    display: flex;
                    align-items: center;
                    gap: .4rem;
                }

                .hub-chip {
                    display: inline-flex;
                    align-items: center;
                    gap: .3rem;
                    padding: .22rem .7rem;
                    border-radius: 999px;
                    background: #f8fafc;
                    border: 1px solid rgba(148, 163, 184, .45);
                    font-size: .78rem;
                    color: #475569;
                }

                .hub-chip i {
                    font-size: .9rem;
                    color: var(--accent);
                }

                .tile {
                    position: relative;
                    background: #fff;
                    border: 1px solid var(--tile-border);
                    border-radius: 24px;
                    padding: 18px 18px 14px;
                    box-shadow: var(--tile-shadow);
                    transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
                }

                .tile:hover {
                    transform: translateY(-2px);
                    box-shadow: var(--tile-hover);
                    border-color: #dbe4ff;
                }

                .tile-icon {
                    width: 62px;
                    height: 62px;
                    border-radius: 18px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: linear-gradient(180deg, var(--accent-soft-1), #fff);
                    border: 1px solid var(--accent-soft-2);
                    box-shadow:
                        inset 0 1px 0 rgba(255, 255, 255, .9),
                        0 6px 18px rgba(25, 113, 255, .08);
                }

                .tile-icon i {
                    font-size: 28px;
                    color: var(--accent);
                }

                .tile-title {
                    margin: .85rem 0 .2rem;
                    font-weight: 800;
                    font-size: 1.08rem;
                    color: var(--accent);
                    text-decoration: none;
                    display: inline-block;
                }

                .tile-open {
                    color: var(--title-muted);
                    font-size: .95rem;
                }

                .stretched-link::after {
                    position: absolute;
                    inset: 0;
                    content: "";
                }
            </style>

            <div class="hub-panel">
                <div class="hub-header">
                    <div>
                        <div class="hub-heading">
                            <div class="hub-heading-icon">
                                <i class="mdi mdi-cash-register"></i>
                            </div>
                            <div>
                                <h4 class="hub-title">{{ __('pos.cashboxes_hub_title') }}</h4>
                                <div class="hub-sub">{{ __('pos.cashboxes_hub_subtitle') }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Chips --}}
                    <div class="hub-stats d-none d-md-flex">
                        <span class="hub-chip">
                            <i class="mdi mdi-apps"></i>
                            <span>5</span>
                            <span>{{ __('pos.cashboxes_hub_modules') ?? 'Modules' }}</span>
                        </span>
                        <span class="hub-chip">
                            <i class="mdi mdi-shield-check-outline"></i>
                            <span>{{ __('pos.cashboxes_hub_secure') ?? 'Secured' }}</span>
                        </span>
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    {{-- 0) إعدادات الخزائن --}}
                    @can('finance.settings.view')
                        <div class="col-xxl-3 col-lg-4 col-md-6">
                            <div class="tile h-100">
                                <div class="tile-icon mb-2">
                                    <i class="mdi mdi-cog-outline"></i>
                                </div>
                                <a href="{{ route('finance_settings.index') }}" class="tile-title stretched-link">
                                    {{ __('pos.cashboxes_settings') }}
                                </a>
                                <div class="tile-open">{{ __('pos.open') }}</div>
                            </div>
                        </div>
                    @endcan

                    {{-- 1) حركات الخزائن --}}
                    @can('finance.movements.view')
                        <div class="col-xxl-3 col-lg-4 col-md-6">
                            <div class="tile h-100">
                                <div class="tile-icon mb-2">
                                    <i class="mdi mdi-swap-horizontal-bold"></i>
                                </div>
                                <a href="{{ route('finance.movements') }}" class="tile-title stretched-link">
                                    {{ __('pos.cashboxes_movements') }}
                                </a>
                                <div class="tile-open">{{ __('pos.open') }}</div>
                            </div>
                        </div>
                    @endcan

                    {{-- 2) رصيد الخزائن --}}
                    @can('finance.balances.view')
                        <div class="col-xxl-3 col-lg-4 col-md-6">
                            <div class="tile h-100">
                                <div class="tile-icon mb-2">
                                    <i class="mdi mdi-safe-square-outline"></i>
                                </div>
                                <a href="{{ route('finance.balances.manage') }}" class="tile-title stretched-link">
                                    {{ __('pos.cashboxes_balances') }}
                                </a>
                                <div class="tile-open">{{ __('pos.open') }}</div>
                            </div>
                        </div>
                    @endcan

                    {{-- 3) استلام/تسليم الخزينة --}}
                    @can('finance.handovers.view')
                        <div class="col-xxl-3 col-lg-4 col-md-6">
                            <div class="tile h-100">
                                <div class="tile-icon mb-2">
                                    <i class="mdi mdi-handshake-outline"></i>
                                </div>
                                <a href="{{ route('finance.handovers') }}" class="tile-title stretched-link">
                                    {{ __('pos.cashboxes_shifts') }}
                                </a>
                                <div class="tile-open">{{ __('pos.open') }}</div>
                            </div>
                        </div>
                    @endcan

                    {{-- 4) الإيصالات --}}
                    @can('finance.receipts.view')
                        <div class="col-xxl-3 col-lg-4 col-md-6">
                            <div class="tile h-100">
                                <div class="tile-icon mb-2">
                                    <i class="mdi mdi-clipboard-text-outline"></i>
                                </div>
                                <a href="{{ route('finance.receipts.manage') }}" class="tile-title stretched-link">
                                    {{ __('pos.cashboxes_receipts') }}
                                </a>
                                <div class="tile-open">{{ __('pos.open') }}</div>
                            </div>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    @else
        <div class="container py-5">
            <div class="alert alert-danger text-center rounded-4 shadow-sm">
                <i class="mdi mdi-lock-alert-outline me-2"></i>
                {{ __('pos.no_finance_permission') ?? 'لا تملك أي صلاحيات للوصول إلى موديول الخزائن.' }}
            </div>
        </div>
    @endcanany
@endsection
