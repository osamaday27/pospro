@extends('layouts.master')
@section('title','offers_title')
@section('content')
    @livewire('offers.show', ['offer' => $offer])
@endsection
