@extends('layouts.master')

@section('title')
    {{ __('pos.supplier_list') }}
@endsection

@section('content')
<div>
    @livewire('supplier.index')
</div>
@endsection
