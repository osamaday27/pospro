@extends('layouts.master') 

@section('content')
  <livewire:inventory.warehouses.show :warehouse="$warehouse" />
@endsection