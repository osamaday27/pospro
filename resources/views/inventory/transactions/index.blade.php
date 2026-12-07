@extends('layouts.master')
@section('title', __('pos.stock_movements_title'))

@section('content')
<div class="page-wrap container-fluid px-3" dir="rtl">

    {{-- ====== عنوان الصفحة على شكل Hub Panel ====== --}}
    <style>
.hub-panel {
            background:#fff;
            border:1px solid var(--panel-border);
            border-radius:24px;
            padding:18px 18px 22px;
            box-shadow:var(--panel-shadow);
        }

        .hub-header {
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:10px;
        }

        .hub-heading {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .hub-heading-icon{
            width:44px;height:44px;border-radius:999px;
            display:flex;align-items:center;justify-content:center;
            background:linear-gradient(135deg,var(--accent), #198754);
            color:#fff;
            box-shadow:0 8px 18px rgba(25,113,255,.35);
        }

        .hub-heading-icon i{ font-size:22px; }

        .hub-title{
            font-weight:800;
            font-size:22px;
            margin:0;
        }

        .hub-sub{
            margin-top:4px;
            color:#94a3b8;
            font-size:.92rem;
        }

        .hub-chips{
            display:flex;
            align-items:center;
            gap:.4rem;
        }

        .hub-chip{
            display:inline-flex;
            align-items:center;
            gap:.3rem;
            padding:.22rem .7rem;
            border-radius:999px;
            background:#f8fafc;
            border:1px solid rgba(148,163,184,.45);
            font-size:.78rem;
            color:#475569;
        }

        .hub-chip i{
            font-size:.9rem;
            color:var(--accent);
        }

        /* ==== Tiles (مطابقة لهب الكروت الأخرى) ==== */
        .tile {
            background:#fff;
            border:1px solid var(--tile-border);
            border-radius:28px;
            padding:28px 24px;
            height:100%;
            position:relative;
            transition:transform .15s ease, box-shadow .15s ease, border-color .15s ease;
            box-shadow:
                0 6px 18px rgba(16,24,40,.05),
                0 1px 1px rgba(16,24,40,.02);
        }
        .tile:hover{
            transform:translateY(-2px);
            box-shadow:
                0 10px 28px rgba(16,24,40,.07),
                0 2px 4px rgba(16,24,40,.03);
            border-color:#dbe4ff;
        }
        .stretched-link{ position:absolute; inset:0; }

        .icon-bubble{
            width:64px; height:64px;
            border-radius:18px;
            display:grid; place-items:center;
            margin:0 auto 12px;
            background:linear-gradient(180deg,var(--accent-soft-1) 0%, #f7faff 100%);
            border:1px solid var(--accent-soft-2);
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.9),
                0 6px 18px rgba(13,110,253,.08);
        }
        .icon-bubble i{ font-size:28px; color:#1a73e8; }

        .tile-title{
            font-weight:800;
            font-size:1.05rem;
            color:#0d6efd;
            letter-spacing:.2px;
        }
        .tile-sub{
            margin-top:6px;
            color:#98a2b3;
            font-size:.9rem;
        }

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
                'route' => route('purchases.index'),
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
                'icon'  => 'mdi-plus-circle-outline',
                'route' => route('inventory.transaction.adjustmentplus.manage'),
            ],
            [
                'key'   => 'adjustment_minus',
                'icon'  => 'mdi-minus-circle-outline',
                'route' => route('inventory.transaction.adjustmentminus.manage'),
            ],
            [
                'key'   => 'writeoff',
                'icon'  => 'mdi-delete-alert-outline',
                'route' => route('inventory.transaction.writeoff.manage'),
            ],
        ];
        $cardsCount = count($cards);
    @endphp

    <div class="hub-panel">
        <div class="hub-header">
            <div>
                <div class="hub-heading">
                    <div class="hub-heading-icon">
                        <i class="mdi mdi-swap-horizontal"></i>
                    </div>
                    <div>
                        <h4 class="hub-title">{{ __('pos.stock_movements_title') }}</h4>
                        <div class="hub-sub">
                            {{ __('pos.stock_movements_subtitle') ?? __('pos.stock_movements_title') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="hub-chips d-none d-md-flex">
                <span class="hub-chip">
                    <i class="mdi mdi-apps"></i>
                    <span>{{ $cardsCount }}</span>
                    <span>{{ trans_or('pos.stock_movements_types_count', 'Types') }}</span>
                </span>
                <span class="hub-chip">
                    <i class="mdi mdi-shield-check-outline"></i>
                    <span>{{ trans_or('pos.stock_movements_secure', 'Controlled') }}</span>
                </span>
            </div>
        </div>

        <div class="row cards-grid mt-2">
            @foreach($cards as $c)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="tile text-center">
                        <div class="icon-bubble">
                            <i class="mdi {{ $c['icon'] }}"></i>
                        </div>
                        <div class="tile-title">{{ __('pos.stock_movement_types.'.$c['key']) }}</div>
                        <div class="tile-sub">{{ __('pos.stock_movement_desc.'.$c['key']) }}</div>
                        <a class="stretched-link"
                           href="{{ $c['route'] }}"
                           aria-label="{{ __('pos.stock_movement_types.'.$c['key']) }}">
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
