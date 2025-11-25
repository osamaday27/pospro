@extends('layouts.master')
@section('title', 'purchase')

@section('content')
    {{-- إدارة فاتورة شراء (تعديل) --}}
    @livewire('purchases.manage', ['id' => $id])
@endsection
