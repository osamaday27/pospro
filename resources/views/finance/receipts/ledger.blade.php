@extends('layouts.master')

@section('title', __('pos.cashbox_ledger') ?? 'دفتر الخزينة')

@section('content')

        {{-- مناداة كومبوننت Livewire --}}
        <livewire:finance-receipts.cashbox-ledger />
@endsection
