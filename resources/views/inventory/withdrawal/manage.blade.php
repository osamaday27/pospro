@extends('layouts.master')
@section('title', __('pos.direct_withdraw.title') ?? 'صرف من المخزن')

@section('content')
   

    @livewire('inventory.direct-withdrawal.manage')
@endsection
