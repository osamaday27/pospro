@extends('layouts.master')

@section('title') {{ __('pos.btn_new_warehouse') }} @stop

@section('content')
 
    @livewire('inventory.warehouses.create')
@endsection
