@extends('layouts.master')

@section('title') {{ __('pos.inventory_counts_title') }} @stop

@section('content')


  @livewire('inventory.counts.index')
@endsection
