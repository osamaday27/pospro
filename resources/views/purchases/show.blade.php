@extends('layouts.master')
@section('title', 'purchase')

@section('content')
    <div class="container-fluid">
        {{-- عرض بيانات الفاتورة --}}
        @livewire('purchases.show', ['purchaseId' => $id])

        {{-- جزء سداد الفاتورة --}}
        @livewire('purchases.pay-invoice', ['purchaseId' => $id], key('pay-'.$id))
    </div>
@endsection
