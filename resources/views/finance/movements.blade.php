@extends('layouts.master')
@section('title', trans_or('pos.mov_title_index', 'حركات الخزائن'))
@section('content')
    <livewire:finance-movements.index />
@endsection
