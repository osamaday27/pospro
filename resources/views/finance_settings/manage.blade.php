@extends('layouts.master')
@section('title', isset($id) ? __('pos.finset_subtitle') : __('pos.finset_subtitle'))
@section('content')
<div class="page-wrap">
  @if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
      <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  <livewire:finance-settings.manage :id="isset($id)?$id:null" />
</div>
@endsection
