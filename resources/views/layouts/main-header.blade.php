@php
    $flags = ['en' => 'assets/images/flags/us.svg', 'ar' => 'assets/images/flags/eg.svg'];
    $currentLocale = app()->getLocale();
@endphp

<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex align-items-center">
                <div class="navbar-brand-box horizontal-logo">
                    <a href="{{ route('home') }}" class="logo logo-dark">
                        <span class="logo-sm"><img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('app.name') }}" height="22"></span>
                        <span class="logo-lg"><img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('app.name') }}" height="40"></span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none"
                    id="topnav-hamburger-icon" aria-label="{{ __('القائمة') }}">
                    <span class="hamburger-icon"><span></span><span></span><span></span></span>
                </button>
            </div>

            <div class="d-flex align-items-center">
                {{-- اللغة --}}
                <div class="dropdown ms-1 topbar-head-dropdown header-item">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('اللغة') }}">
                        <img src="{{ asset($flags[$currentLocale] ?? $flags['ar']) }}" alt="" height="20" class="rounded">
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            <a class="dropdown-item notify-item language py-2 @if ($localeCode === $currentLocale) active @endif"
                                rel="alternate" hreflang="{{ $localeCode }}"
                                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                <img src="{{ asset($flags[$localeCode] ?? $flags['ar']) }}" alt="" class="me-2 rounded" height="18">
                                <span class="align-middle">{{ $properties['native'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- ملء الشاشة --}}
                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none"
                        data-toggle="fullscreen" aria-label="{{ __('ملء الشاشة') }}">
                        <i class="bx bx-fullscreen fs-22"></i>
                    </button>
                </div>

                {{-- المستخدم --}}
                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn shadow-none" id="page-header-user-dropdown"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <span class="avatar-xs rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-semibold user-name-text">{{ auth()->user()->name }}</span>
                                <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ auth()->user()->email }}</span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header">{{ __('مرحباً') }}، {{ auth()->user()->name }}</h6>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                <span class="align-middle">{{ __('تسجيل الخروج') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
