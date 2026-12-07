{{-- resources/views/finance/handovers.blade.php --}}
@extends('layouts.master')
@section('title', trans_or('pos.handover_title_index', 'استلام/تسليم الخزينة'))
@section('content')
    <livewire:finance-handovers.index />
@endsection
