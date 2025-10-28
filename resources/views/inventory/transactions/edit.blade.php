{{-- resources/views/inventory/transactions/edit.blade.php --}}
@extends('layouts.master')
@section('title', __('pos.trx_edit_title'))
@section('content')
  <div class="wtpi"></div>


    <div class="container-fluid px-3">
    @livewire('inventory.transactions.edit', ['id' => $id])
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