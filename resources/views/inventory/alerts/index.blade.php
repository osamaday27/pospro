@extends('layouts.master')

@section('title') {{ __('pos.inventory_alerts_title') }} @stop

@section('content')


  @livewire('inventory.alerts.index')
@endsection
