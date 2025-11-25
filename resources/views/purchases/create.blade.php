@extends('layouts.master')
@section('title', 'purchase')

@section('content')
    {{-- إدارة فاتورة شراء (إنشاء جديد) --}}
    @livewire('purchases.manage')
@endsection
