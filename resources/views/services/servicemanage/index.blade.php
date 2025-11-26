@extends('layouts.master')

@section('title', 'إدارة الخدمات')

@section('content')
    <div class="container-fluid" dir="rtl">

        {{-- استدعاء كمبوننت Livewire الخاص بإدارة الخدمات --}}
        @livewire('services.service-manage')

    </div>
@endsection
