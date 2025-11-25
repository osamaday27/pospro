@extends('layouts.master')

@section('title', 'كشف حساب المورد')

@section('content')
    @livewire('supplier.supplier-statement-report', ['supplierId' => $supplierId])
@endsection
