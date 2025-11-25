@extends('layouts.master')
@section('title', 'customer')

@section('content')
    <livewire:customer.show :customerId="$id" />
@endsection
