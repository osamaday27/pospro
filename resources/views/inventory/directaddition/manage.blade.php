@extends('layouts.master')
@section('title', 'الإضافة المباشرة إلى المخزون')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-0">
                <i class="mdi mdi-database-plus me-2"></i> الإضافة المباشرة إلى المخزون
            </h4>
        </div>
    </div>
</div>

@livewire('inventory.direct-addition.manage') {{-- Livewire 2 --}}

@endsection
