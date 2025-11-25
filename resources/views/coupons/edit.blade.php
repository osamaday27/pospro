@extends('layouts.master')
@section('title', 'coupon')
@section('content')
    @livewire('coupons.manage', ['coupon' => $coupon])
@endsection
