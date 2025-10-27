@extends('layouts.master')

@section('title') {{ __('pos.inventory_warehouses_title') }} @stop

@section('content')
   

  <livewire:inventory.warehouses.edit :id="$id" />
@endsection
