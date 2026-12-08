        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                @foreach (['logo-dark', 'logo-light'] as $logoVariant)
                    <a href="{{ route('home') }}" class="logo {{ $logoVariant }}">
                        <span class="logo-sm">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('app.name') }}" height="26">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ asset('assets/images/logo-wide.png') }}" alt="{{ config('app.name') }}"
                                class="sidebar-logo">
                        </span>
                    </a>
                @endforeach
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">{{ __('القائمة') }}</span></li>

                        {{-- لوحة التحكم --}}
                        @can('pos.reports.dashboard')
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (request()->routeIs('dashbord.*')) active @endif"
                                    href="{{ route('dashbord.index') }}">
                                    <i class="mdi mdi-view-dashboard-outline"></i>
                                    <span>{{ trans_or('pos.dashboard', 'لوحة التحكم') }}</span>
                                </a>
                            </li>
                        @endcan

                        {{-- العملاء --}}
                        @can('customers.view')
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (Str::startsWith(Route::currentRouteName(), 'customers.')) active @endif"
                                    href="{{ route('customers.index') }}">
                                    <i class="mdi mdi-account-group-outline"></i>
                                    <span data-key="t-customers">{{ __('pos.title_customers_index') }}</span>
                                </a>
                            </li>
                        @endcan

                        {{-- المورّدون --}}
                        @can('suppliers.view')
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (Str::startsWith(Route::currentRouteName(), 'suppliers.')) active @endif"
                                    href="{{ route('suppliers.index') }}">
                                    <i class="mdi mdi-truck-outline"></i>
                                    <span data-key="t-suppliers">{{ __('pos.supplier_title') }}</span>
                                </a>
                            </li>
                        @endcan

                        {{-- المنتجات --}}
                        @can('products.view')
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (Str::startsWith(Route::currentRouteName(), 'products.')) active @endif"
                                    href="{{ route('product.manage') }}">
                                    <i class="mdi mdi-cube-outline"></i>
                                    <span data-key="t-products">{{ __('pos.products_title') }}</span>
                                </a>
                            </li>
                        @endcan
                        {{-- الخدمات --}}
                        @can('products.view')
                            <li class="nav-item">
                                <a class="nav-link menu-link font
            @if (Str::startsWith(Route::currentRouteName(), 'services.')) active @endif"
                                    href="{{ route('services.manage.index') }}">
                                    <i class="mdi mdi-clipboard-pulse-outline"></i>
                                    <span data-key="t-services">
                                        {{ trans_or('pos.services_title', 'إدارة الخدمات') }}
                                    </span>
                                </a>
                            </li>
                        @endcan
                        {{-- إدارة المبيعات (POS) --}}
                        @can('pos.sales.view')
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (Str::startsWith(Route::currentRouteName(), 'pos.')) active @endif"
                                    href="{{ route('pos.create') }}">
                                    <i class="mdi mdi-point-of-sale"></i>
                                    <span data-key="t-pos">{{ trans_or('pos.sales_title', 'إدارة المبيعات') }}</span>
                                </a>
                            </li>
                        @endcan

                        {{-- المشتريات --}}
                        @can('purchases.view')
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (Str::startsWith(Route::currentRouteName(), 'purchases.')) active @endif"
                                    href="{{ route('purchases.index') }}">
                                    <i class="mdi mdi-cart-outline"></i>
                                    <span data-key="t-purchases">{{ trans_or('pos.purchases_title', 'المشتريات') }}</span>
                                </a>
                            </li>
                        @endcan

                        {{-- العروض والكوبونات --}}
                        @php
                            $promoOpen =
                                Str::startsWith(Route::currentRouteName(), 'offers.') ||
                                Str::startsWith(Route::currentRouteName(), 'coupons.');
                        @endphp
                        @canany(['offers.offers.view', 'offers.coupons.view'])
                            <li class="nav-item">
                                <a class="nav-link menu-link font {{ $promoOpen ? 'active' : '' }}" href="#sidebarpromos"
                                    data-bs-toggle="collapse" role="button"
                                    aria-expanded="{{ $promoOpen ? 'true' : 'false' }}" aria-controls="sidebarpromos">
                                    <i class="mdi mdi-ticket-percent-outline me-1"></i>
                                    <span data-key="t-promos">{{ __('pos.offers_title') }} &
                                        {{ __('pos.coupons_title') }}</span>
                                </a>
                                <div class="collapse menu-dropdown {{ $promoOpen ? 'show' : '' }}" id="sidebarpromos">
                                    <ul class="nav nav-sm flex-column">
                                        @can('offers.offers.view')
                                            <li class="nav-item">
                                                <a class="nav-link {{ Str::startsWith(Route::currentRouteName(), 'offers.') ? 'active' : '' }}"
                                                    href="{{ route('offers.index') }}">
                                                    {{ __('pos.offers_title') }}
                                                </a>
                                            </li>
                                        @endcan
                                        @can('offers.coupons.view')
                                            <li class="nav-item">
                                                <a class="nav-link {{ Str::startsWith(Route::currentRouteName(), 'coupons.') ? 'active' : '' }}"
                                                    href="{{ route('coupons.index') }}">
                                                    {{ __('pos.coupons_title') }}
                                                </a>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </li>
                        @endcanany

                        {{-- المخزون --}}
                        @canany(['inventory.warehouses.view', 'inventory.transactions.view', 'inventory.balances.view',
                            'inventory.alerts.view'])
                            <li class="nav-item">
                                <a class="nav-link menu-link font 
        @if (Str::startsWith(Route::currentRouteName(), 'inventory.')) active @endif"
                                    href="{{ route('inventory.manage') }}">
                                    <i class="mdi mdi-warehouse"></i>
                                    <span data-key="t-inventory">{{ trans_or('pos.inventory_title', 'المخزون') }}</span>
                                </a>
                            </li>
                        @endcanany

                        {{-- الخزائن --}}
                        @can('finance.dashboard.view')
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (Str::startsWith(Route::currentRouteName(), 'finance.')) active @endif"
                                    href="{{ route('finance.index') }}">
                                    <i class="mdi mdi-safe"></i>
                                    <span data-key="t-cashboxes">{{ __('pos.finance_title_index') }}</span>
                                </a>
                            </li>
                        @endcan


                        {{-- ================= USER MANAGEMENT & SECURITY ================= --}}

                        {{-- عنوان المجموعة --}}
                        @canany(['security.users.view', 'security.roles.view', 'security.manage'])
                            <li class="menu-title">
                                <i class="ri-more-fill"></i>
                                <span data-key="t-components">
                                    {{ trans('main_trans.user_management') }}
                                </span>
                            </li>

                            {{-- قائمة إدارة المستخدمين + الأدوار + لوحة الأمان --}}
                            <li class="nav-item">
                                <a class="nav-link menu-link font" href="#sidebarUserManagement" data-bs-toggle="collapse"
                                    role="button" aria-expanded="false" aria-controls="sidebarUserManagement">
                                    <i class="mdi mdi-account-lock-outline"></i>
                                    <span data-key="t-authentication">
                                        {{ trans('main_trans.user_management') }}
                                    </span>
                                </a>

                                <div class="collapse menu-dropdown" id="sidebarUserManagement">
                                    <ul class="nav nav-sm flex-column">

                                        {{-- 🔹 المستخدمون --}}
                                        @can('security.users.view')
                                            <li class="nav-item">
                                                <a href="{{ route('security.users.index') }}" class="nav-link">
                                                    <i class="ri-user-3-line me-1"></i>
                                                    <span>{{ trans('security.users_index_title') }}</span>
                                                </a>
                                            </li>
                                        @endcan

                                        {{-- 🔹 الأدوار والصلاحيات --}}
                                        @can('security.roles.view')
                                            <li class="nav-item">
                                                <a href="{{ route('security.roles.index') }}" class="nav-link">
                                                    <i class="ri-shield-user-line me-1"></i>
                                                    <span>{{ trans('security.roles_index_title') }}</span>
                                                </a>
                                            </li>
                                        @endcan

                                        {{-- 🔹 لوحة الأمان والصلاحيات --}}
                                        @can('security.manage')
                                            <li class="nav-item">
                                                <a href="{{ route('security.dashboard') }}" class="nav-link">
                                                    <i class="ri-lock-2-line me-1"></i>
                                                    <span>{{ trans('security.dashboard_title') }}</span>
                                                </a>
                                            </li>
                                        @endcan

                                    </ul>
                                </div>
                            </li>
                        @endcanany



                        <!--reports-->
                        @can('reports.view')
                            <li class="menu-title">
                                <i class="ri-more-fill"></i>
                                <span data-key="t-components">{{ trans('main_trans.reports') }}</span>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link menu-link font" href="#sidebarreports" data-bs-toggle="collapse"
                                    role="button" aria-expanded="false" aria-controls="sidebarreports">
                                    <i class="mdi mdi-book-search-outline"></i>
                                    <span data-key="t-authentication">{{ trans('main_trans.reports') }}</span>
                                </a>

                                <div class="collapse menu-dropdown" id="sidebarreports">
                                    <ul class="nav nav-sm flex-column">
                                        {{-- لوحة التقارير العامة للنظام --}}
                                        <li class="nav-item">
                                            <a href="{{ route('system_reports.index') }}" class="nav-link font">
                                                <i class="mdi mdi-view-dashboard-outline"></i>
                                                <span data-key="t-system-reports">
                                                    {{ trans_or('pos.reports_dashboard_title', 'لوحة التقارير العامة') }}
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endcan



                        <!--settings-->
                        @canany(['settings.view', 'settings.manage'])
                            <li class="menu-title"><i class="ri-more-fill"></i> <span
                                    data-key="t-components">{{ trans('main_trans.settings') }}</span></li>
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (request()->routeIs('settings.*', 'places_settings.*')) active @endif"
                                    href="{{ route('settings.index') }}">
                                    <i class="mdi mdi-cog-outline"></i> <span
                                        data-key="t-widgets">{{ trans('main_trans.settings') }}</span>
                                </a>
                            </li>
                        @endcanany

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>
