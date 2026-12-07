@extends('layouts.master')

@section('title', config('app.name'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="tile-icon mx-auto">
                        <i class="mdi mdi-hand-wave-outline"></i>
                    </div>
                    <h4 class="mb-2">{{ __('مرحباً') }}، {{ auth()->user()->name }}</h4>
                    <p class="text-muted mb-0">
                        {{ __('استخدم القائمة الجانبية للوصول إلى الشاشات المتاحة لصلاحياتك.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
