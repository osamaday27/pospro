@extends('layouts.master')
@section('title', 'إتلاف مخزني')

@section('content')
<div class="container-fluid px-3">
    <div class="mb-3 header-brand rounded-4 p-3" style="background:linear-gradient(135deg,#1a5490 0%,#2a6fb9 100%);color:#fff;">
        <h5 class="mb-0"><i class="mdi mdi-delete-forever-outline me-1"></i> إتلاف</h5>
    </div>

    @livewire('inventory.writeoff.manage')
</div>
@endsection
