{{-- لو عندك layout للطباعة استعمله، وإلا استخدم master عادي --}}
@extends('layouts.master')
@section('title', 'purchase print')

@section('content')
    @livewire('purchases.print-a4', ['purchaseId' => $id])
@endsection
