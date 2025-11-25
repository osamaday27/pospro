@extends('layouts.master')
@section('title', 'customer')
@section('content')
    <livewire:customer.manage :id="$id" />
@endsection
