@extends('layouts.master')
@section('title',"عرض تفاصيل المنتج")

@section('content')
    {{-- نمرر المعرّف القادم من الكنترولر إلى لايفواير --}}
@livewire('products.product-show', ['productId' => $id])
@endsection
