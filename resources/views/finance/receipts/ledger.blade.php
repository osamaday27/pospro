@extends('layouts.master')

@section('title', __('pos.cashbox_ledger') ?? 'دفتر الخزينة')

@section('content')
    <div class="container-fluid px-3" dir="rtl">
        {{-- شريط عنوان بسيط --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4 class="mb-0">
                <i class="mdi mdi-safe me-2"></i>
                {{ __('pos.cashbox_ledger') ?? 'دفتر الخزينة' }}
            </h4>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                <i class="mdi mdi-arrow-left"></i> {{ __('pos.btn_back') ?? 'رجوع' }}
            </a>
        </div>

        {{-- مناداة كومبوننت Livewire --}}
        <livewire:finance-receipts.cashbox-ledger />
    </div>
@endsection
