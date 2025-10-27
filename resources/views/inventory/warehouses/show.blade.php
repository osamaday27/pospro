@extends('layouts.master')

@section('title') {{ __('pos.inventory_warehouses_title') }} @stop

@section('content')
    {{-- مرّر المعرّف فقط --}}
<livewire:inventory.warehouses.show :warehouse="$warehouse" />
@endsection
