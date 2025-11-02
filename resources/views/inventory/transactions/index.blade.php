@extends('layouts.master')
@section('title', __('pos.stock_movements_title'))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-0"><i class="mdi mdi-swap-horizontal me-2"></i> {{ __('pos.stock_movements_title') }}</h4>
        </div>
    </div>
</div>

<style>
    /* ==== Tiles (مطابقة للشكل في الصورة) ==== */
    .tile {
        background:#fff;
        border:1px solid #eef2f7;
        border-radius:28px;
        padding:28px 24px;
        height:100%;
        position:relative;
        transition:transform .15s ease, box-shadow .15s ease;
        box-shadow:
            0 6px 18px rgba(16,24,40,.05),
            0 1px 1px rgba(16,24,40,.02);
    }
    .tile:hover{
        transform:translateY(-2px);
        box-shadow:
            0 10px 28px rgba(16,24,40,.07),
            0 2px 4px rgba(16,24,40,.03);
    }
    .stretched-link{ position:absolute; inset:0; }

    .icon-bubble{
        width:64px; height:64px;
        border-radius:18px;
        display:grid; place-items:center;
        margin:0 auto 12px;
        background:linear-gradient(180deg,#f0f6ff 0%, #f7faff 100%);
        border:1px solid #e3ecff;
        box-shadow:
            inset 0 1px 0 rgba(255,255,255,.9),
            0 6px 18px rgba(13,110,253,.08);
    }
    .icon-bubble i{ font-size:28px; color:#1a73e8; }

    .tile-title{
        font-weight:800;
        font-size:1.05rem;
        color:#0d6efd; /* أزرق العنوان */
        letter-spacing:.2px;
    }
    .tile-sub{
        margin-top:6px;
        color:#98a2b3; /* رمادي خفيف مثل الصورة */
        font-size:.9rem;
    }

    /* مسافات بين الكروت مثل الصورة */
    .cards-grid{ row-gap:18px; }
</style>

@php
$cards = [
    [
        'key'   => 'direct_addition',
        'icon'  => 'mdi-database-plus',
        'route' => route('inventory.transaction.directaddition.manage'),
    ],
    [
        'key'   => 'normal_addition',
        'icon'  => 'mdi-plus-box-outline',
        'route' => route('inventory.transaction.normaladdition.manage'),
    ],
    [
        'key'   => 'withdrawal',
        'icon'  => 'mdi-tray-arrow-up',
        'route' => route('inventory.transaction.withdrawal.manage'),
    ],
    [
        'key'   => 'transfer',
        'icon'  => 'mdi-swap-horizontal',
        'route' => route('inventory.transaction.transfer.manage'),
    ],
    [
        'key'   => 'return',
        'icon'  => 'mdi-backup-restore',
        'route' => route('inventory.transaction.return.manage'),
    ],
    [
        'key'   => 'adjustment_plus',
        'icon'  => 'mdi-database-plus-outline',
        'route' => route('inventory.transaction.adjustmentplus.manage'),
    ],
    [
        'key'   => 'adjustment_minus',
        'icon'  => 'mdi-database-minus',
        'route' => route('inventory.transaction.adjustmentminus.manage'),
    ],
    [
        'key'   => 'writeoff',
        'icon'  => 'mdi-delete-forever',
        'route' => route('inventory.transaction.writeoff.manage'),
    ],
];
@endphp

<div class="row cards-grid">
@foreach($cards as $c)
    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="tile text-center">
            <div class="icon-bubble">
                <i class="mdi {{ $c['icon'] }}"></i>
            </div>
            <div class="tile-title">{{ __('pos.stock_movement_types.'.$c['key']) }}</div>
            <div class="tile-sub">{{ __('pos.stock_movement_desc.'.$c['key']) }}</div>
            <a class="stretched-link" href="{{ $c['route'] }}" aria-label="{{ __('pos.stock_movement_types.'.$c['key']) }}"></a>
        </div>
    </div>
@endforeach
</div>
@endsection
