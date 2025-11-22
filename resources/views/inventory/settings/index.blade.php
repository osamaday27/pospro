@extends('layouts.master')

@section('title') {{ __('pos.inventory_settings_title') }} @stop

@section('content')


  @livewire('inventory.settings.index')
@endsection
