@extends('layouts.master')

@section('title', trans_or('pos.cashbox_ledger', 'دفتر الخزينة'))

@section('content')

        {{-- مناداة كومبوننت Livewire --}}
        <livewire:finance-receipts.cashbox-ledger />
@endsection
