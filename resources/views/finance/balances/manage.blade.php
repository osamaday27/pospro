@extends('layouts.master')
@section('title', __('pos.cashbox_balance_manage') ?? 'إدارة رصيد الخزائن')

@section('content')
    @livewire('finance-balances.manage')
@endsection
