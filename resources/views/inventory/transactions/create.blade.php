@extends('layouts.master')

@section('title') {{ __('pos.inventory_transactions_create') }} @stop

@section('content')
    <div class="wtpi"></div>


    <div class="container-fluid px-3">
        @livewire('inventory.transactions.manage')
    </div>
    </div>
@endsection


<style>
    /* White background layer behind everything */
    .wtpi {
        position: fixed;
        /* يغطي الشاشة كلها */
        inset: 0;
        /* top/right/bottom/left: 0 */
        background: #fff;
        /* أبيض صافي */
        z-index: -1;
        /* خلف كل المحتوى */
    }
</style>
