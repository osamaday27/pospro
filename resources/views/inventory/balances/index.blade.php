@extends('layouts.master')
@section('title', 'رصيد المخزون')

@section('content')
    <style>
        :root{
            --brand:#1a5490; --brand-2:#165fac; --soft:#f7fafc; --card:#fff;
            --text:#0f172a; --muted:#00050c; --border:#e6eaee;
        }
        .hero{
            position:relative; overflow:hidden; border-radius:16px;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            color:#fff; padding:24px;
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.25);
        }
        .hero:before,.hero:after{content:""; position:absolute; border-radius:50%; filter:blur(38px); opacity:.18}
        .hero:before{width:260px;height:260px; right:-70px; top:-70px; background:#fff}
        .hero:after {width:210px;height:210px; left:-60px; bottom:-60px; background:#e3f2ff}
        .hero-title{font-weight:800; letter-spacing:.2px;color:white;}
        .hero-sub{opacity:.9}
        .hero .btn{border-radius:999px}
        .kpi-mini{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.12);
                  border:1px solid rgba(255, 255, 255, 0.18); padding:8px 12px;border-radius:14px}
        .kpi-mini i{opacity:.9}
        .page-wrap{margin-top:16px}
    </style>

    <div class="hero mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="hero-title h3 mb-1"><i class="mdi mdi-warehouse me-1"></i> رصيد المخزون</div>
                <div class="hero-sub small">تتبّع الكميات حسب المخزن/الوحدة/الباتش والصلاحية مع الإجماليات بالوحدة الأساسية.</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm"
                        onclick="Livewire.emit('balancesPrint')">
                    <i class="mdi mdi-printer"></i> طباعة
                </button>
                               
            </div>
        </div>
    </div>

    <div class="page-wrap">
        <livewire:inventory.balances.index />
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('balances-kpis', totals => {
                const fmt = (n, d=0) => (Number(n||0)).toLocaleString(undefined,{minimumFractionDigits:d,maximumFractionDigits:d});
                document.getElementById('kpi-rows').textContent = fmt(totals.rows);
                document.getElementById('kpi-qty').textContent  = fmt(totals.qty, 4);
                document.getElementById('kpi-bu').textContent   = fmt(totals.qty_bu, 4);
            });
        });
    </script>
@endsection
