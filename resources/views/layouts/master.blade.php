@php($isRtl = app()->getLocale() === 'ar')
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" data-layout="vertical" data-topbar="light"
    data-sidebar="light" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="{{ __('نظام إدارة المبيعات') }}">
    @include('layouts.head')
    @livewireStyles
</head>

<body>
    <div id="layout-wrapper">
        @include('layouts.main-header')
        @include('layouts.main-sidebar')

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            @include('layouts.footer')
        </div>
    </div>

    <button type="button" onclick="topFunction()" class="btn btn-primary btn-icon" id="back-to-top"
        aria-label="{{ __('Back to top') }}">
        <i class="ri-arrow-up-line"></i>
    </button>

    @include('layouts.javascript')
    @livewireScripts
    <script src="{{ asset('assets/js/pospro-ui.js') }}?v={{ filemtime(public_path('assets/js/pospro-ui.js')) }}"></script>
    @stack('scripts')
</body>

</html>
