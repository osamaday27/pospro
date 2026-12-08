<title>@yield('title', config('app.name'))</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">

{{-- إعدادات القالب (يجب أن تُحمّل قبل الـ CSS لتجنّب وميض التخطيط) --}}
<script src="{{ asset('assets/js/layout.js') }}"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

<link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
{{-- Font Awesome 6: مستخدمة في شاشات المبيعات (fa-solid / fa-regular) ولم تكن محمّلة فكانت الأيقونات لا تظهر --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" crossorigin="anonymous" referrerpolicy="no-referrer">
@if (app()->getLocale() === 'ar')
    <link href="{{ asset('assets/css/bootstrap-rtl.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app-rtl.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/custom-rtl.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/book-rtl.css') }}" rel="stylesheet">
@else
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/book.css') }}" rel="stylesheet">
@endif
<link href="{{ asset('assets/plugins/notify/css/notifIt.css') }}" rel="stylesheet">
<link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">

{{-- طبقة التصميم الموحّدة للمشروع (ألوان / مسافات / مكوّنات) — تُحمّل أخيراً لتتغلّب على القالب --}}
<link href="{{ asset('assets/css/pospro-theme.css') }}?v={{ filemtime(public_path('assets/css/pospro-theme.css')) }}" rel="stylesheet">

@yield('css')
