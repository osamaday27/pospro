@extends('layouts.master')
@section('title')
    {{ trans('main_trans.title') }}
@stop

@section('content')
    @can('settings.view')
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font">{{ trans('settings_trans.settings') }}</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a href="javascript: void(0);">{{ trans('settings_trans.settings') }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ trans('settings_trans.system_settings') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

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
                font-size: .9rem;
            }

            .hub-chips {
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

            /* 🔷 الكروت مربعة ومتساوية + الأيقونات في المنتصف */
            .tile {
                position: relative;
                background: #fff;
                border: 1px solid var(--tile-border);
                border-radius: 22px;
                padding: 18px 18px 14px;
                height: 100%;
                box-shadow: var(--tile-shadow);
                transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: space-between;
                text-align: center;
            }

            .tile:hover {
                transform: translateY(-2px);
                box-shadow: var(--tile-hover);
                border-color: #dbe4ff;
            }

            .tile-icon {
                width: 80px;
                height: 80px;
                border-radius: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(180deg, var(--accent-soft-1), #fff);
                border: 1px solid var(--accent-soft-2);
                box-shadow:
                    inset 0 1px 0 rgba(255, 255, 255, .9),
                    0 6px 18px rgba(25, 113, 255, .08);
                margin: 0 auto 10px;
                /* ✅ الأيقونة في المنتصف أفقياً */
            }

            .tile-icon i {
                font-size: 28px;
                color: var(--accent);
            }

            .tile-title {
                margin: .6rem 0 .15rem;
                font-weight: 800;
                font-size: 1.05rem;
                color: var(--accent);
            }

            .tile-sub {
                color: var(--title-muted);
                font-size: .9rem;
                margin-bottom: .75rem;
            }

            .tile-actions {
                margin-top: auto;
                /* يخلي الزر في آخر الكارت مع الحفاظ على التساوي */
            }

            .tile-actions .btn {
                border-radius: 999px;
                padding-inline: 1rem;
                font-weight: 700;
            }

            @media (max-width: 768px) {
                .hub-header {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 6px;
                }
            }
        </style>

        <div class="row">
            <div class="col-12">
                <div class="hub-panel">

                    {{-- Header --}}
                    <div class="hub-header">

                        <div>
                            <div class="hub-heading">
                                <div class="hub-heading-icon">
                                    <i class="mdi mdi-cog-outline"></i>
                                </div>
                                <div>
                                    <h4 class="hub-title">{{ trans('settings_trans.system_settings') }}</h4>
                                    <div class="hub-sub">
                                        {{ trans('settings_trans.settings') }} –
                                        {{ trans('settings_trans.Go_to_settings_now') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="hub-chips d-none d-md-flex">
                            <span class="hub-chip">
                                <i class="mdi mdi-tune-variant"></i>
                                <span>{{ __('الإعدادات الأساسية') }}</span>
                            </span>
                        </div>
                    </div>

                    {{-- Tiles --}}
                    <div class="row g-3 mt-2">
                        @can('settings.manage')
                            {{-- إعدادات الأماكن --}}
                            <div class="col-xxl-4 col-lg-4 col-md-6">
                                <div class="tile h-100">
                                    <div>
                                        <div class="tile-icon">
                                            <i class="mdi mdi-map-marker-radius-outline"></i>
                                        </div>
                                        <div class="tile-title">
                                            {{ trans('settings_trans.Place_settings') }}
                                        </div>
                                        <div class="tile-sub">
                                            {{ trans('settings_trans.system_settings') }}
                                        </div>
                                    </div>
                                    <div class="tile-actions">
                                        <a href="{{ url('/' . ($page = 'places_settings')) }}" class="btn btn-primary">
                                            <i class="mdi mdi-arrow-right-bold-circle-outline me-1"></i>
                                            {{ trans('settings_trans.Go_to_settings_now') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endcan
                        @can('settings.manage')
                            {{-- إعدادات العملات --}}
                            <div class="col-xxl-4 col-lg-4 col-md-6">
                                <div class="tile h-100">
                                    <div>
                                        <div class="tile-icon">
                                            {{-- 🔁 أيقونة جديدة للعملات --}}
                                            <i class="mdi mdi-cash-multiple"></i>
                                        </div>
                                        <div class="tile-title">
                                            {{ trans('settings_trans.currency_settings') }}
                                        </div>
                                        <div class="tile-sub">
                                            {{ __('إدارة العملات والعملة الافتراضية') }}
                                        </div>
                                    </div>
                                    <div class="tile-actions">
                                        <a href="{{ url('/' . ($page = 'currencies')) }}" class="btn btn-primary">
                                            <i class="mdi mdi-arrow-right-bold-circle-outline me-1"></i>
                                            {{ trans('settings_trans.Go_to_settings_now') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endcan
                        @can('settings.manage')
                            {{-- إعدادات الوحدات --}}
                            <div class="col-xxl-4 col-lg-4 col-md-6">
                                <div class="tile h-100">
                                    <div>
                                        <div class="tile-icon">
                                            <i class="mdi mdi-ruler-square-compass"></i>
                                        </div>
                                        <div class="tile-title">
                                            {{ trans('settings_trans.units_settings') }}
                                        </div>
                                        <div class="tile-sub">
                                            {{ __('إدارة وحدات القياس وربطها بالأصناف') }}
                                        </div>
                                    </div>
                                    <div class="tile-actions">
                                        <a href="{{ route('units.index') }}" class="btn btn-primary">
                                            <i class="mdi mdi-arrow-right-bold-circle-outline me-1"></i>
                                            {{ trans('settings_trans.Go_to_settings_now') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endcan
                        @can('settings.manage')
                            {{-- إعدادات الفروع --}}
                            <div class="col-xxl-4 col-lg-4 col-md-6">
                                <div class="tile h-100">
                                    <div>
                                        <div class="tile-icon">
                                            <i class="mdi mdi-store-outline"></i>
                                        </div>
                                        <div class="tile-title">
                                            {{ trans('settings_trans.branches_settings') }}
                                        </div>
                                        <div class="tile-sub">
                                            {{ __('إدارة الفروع والمخازن') }}
                                        </div>
                                    </div>
                                    <div class="tile-actions">
                                        <a href="{{ route('branches.index') }}" class="btn btn-primary">
                                            <i class="mdi mdi-arrow-right-bold-circle-outline me-1"></i>
                                            {{ trans('settings_trans.Go_to_settings_now') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endcan

                        {{-- لو حبيت ترجع الجنسيات/إعدادات عامة بعدين، تقدر تضيف نفس الـ tile هنا بنفس الشكل --}}
                        {{--
                    <div class="col-xxl-4 col-lg-4 col-md-6">
                        <div class="tile h-100">
                            <div>
                                <div class="tile-icon">
                                    <i class="mdi mdi-earth"></i>
                                </div>
                                <div class="tile-title">
                                    {{ trans('settings_trans.nationalities_settings') }}
                                </div>
                                <div class="tile-sub">
                                    {{ __('إدارة الجنسيات والبلدان') }}
                                </div>
                            </div>
                            <div class="tile-actions">
                                <a href="{{ url('/' . $page='nationalities_settings') }}" class="btn btn-primary">
                                    <i class="mdi mdi-arrow-right-bold-circle-outline me-1"></i>
                                    {{ trans('settings_trans.Go_to_settings_now') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    --}}

                    </div>
                </div>
            </div>
        </div>
    @endcan
@endsection
