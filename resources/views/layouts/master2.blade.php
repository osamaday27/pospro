@php($isRtl = app()->getLocale() === 'ar')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    <script src="{{ asset('assets/js/layout.js') }}"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset($isRtl ? 'assets/css/bootstrap-rtl.min.css' : 'assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset($isRtl ? 'assets/css/app-rtl.min.css' : 'assets/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ asset($isRtl ? 'assets/css/custom-rtl.min.css' : 'assets/css/custom.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/pospro-theme.css') }}?v={{ filemtime(public_path('assets/css/pospro-theme.css')) }}" rel="stylesheet">
    @yield('css')
</head>

<body class="main-body">
    @yield('content')
    @include('layouts.footer-scripts_login')
</body>

</html>
