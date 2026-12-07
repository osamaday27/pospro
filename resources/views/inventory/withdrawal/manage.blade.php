@extends('layouts.master')
@section('title', trans_or('pos.direct_withdraw.title', 'صرف من المخزن'))

@section('content')
   

    @livewire('inventory.direct-withdrawal.manage')
@endsection
