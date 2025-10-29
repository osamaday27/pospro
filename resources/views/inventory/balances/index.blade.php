@extends('layouts.master')
@section('title', 'رصيد المخزون')

@section('content')
    <style>
        :root {
            --brand: #1a5490;
            --brand-2: #165fac;
            --soft: #f7fafc;
            --card: #fff;
            --text: #0f172a;
            --muted: #6b7280;
            --border: #e6eaee;
        }

        .hero {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            color: #fff;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .08);
        }

        .hero:before,
        .hero:after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(36px);
            opacity: .18;
        }

        .hero:before {
            width: 220px;
            height: 220px;
            right: -60px;
            top: -60px;
            background: #fff
        }

        .hero:after {
            width: 180px;
            height: 180px;
            left: -50px;
            bottom: -50px;
            background: #d6ecff
        }

        .hero-title {
            font-weight: 800;
            letter-spacing: .2px;
            margin-bottom: 6px
        }

        .hero-sub {
            opacity: .92;
            margin-bottom: 14px
        }

        .hero .tools {
            display: flex;
            flex-wrap: wrap;
            gap: 8px
        }

        .hero .btn {
            border-radius: 999px;
            padding: .5rem 1.1rem
        }

        .kpis {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px
        }

        .kpi {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            padding: 8px 12px;
            border-radius: 14px;
            min-width: 170px
        }

        .kpi i {
            opacity: .9
        }

        .page-wrap {
            margin-top: 16px
        }
    </style>

    <div class="hero">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
            <div class="flex-grow-1">
                <div class="hero-title h3 text-white"><i class="mdi mdi-warehouse me-1"></i> رصيد المخزون</div>
                <div class="hero-sub small">
                    تتبّع الكميات حسب المخزن/الوحدة/الباتش والصلاحية مع الإجماليات بالوحدة الأساسية.
                </div>

                {{-- KPIs --}}
                <div class="kpis">
                    <div class="kpi"><i class="mdi mdi-format-list-numbered-rtl"></i>
                        <div>
                            <div class="small">عدد الصفوف</div>
                            <div id="kpi-rows"></div>
                        </div>
                    </div>
                    <div class="kpi"><i class="mdi mdi-counter"></i>
                        <div>
                            <div class="small">إجمالي الكمية</div>
                            <div id="kpi-qty"></div>
                        </div>
                    </div>
                    <div class="kpi"><i class="mdi mdi-scale-balance"></i>
                        <div>
                            <div class="small">إجمالي بالأساسية</div>
                            <div id="kpi-bu"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- أدوات الهيرو --}}
            <div class="tools">
                <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm"
                    onclick="Livewire.emit('balancesPrint')">
                    <i class="mdi mdi-printer"></i> طباعة
                </button>
                {{-- لو عندك تصدير إكسل فعّل الزر التالي --}}
                {{-- <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm" onclick="Livewire.emit('balancesExport')">
        <i class="mdi mdi-file-excel"></i> تصدير Excel
      </button> --}}
            </div>
        </div>
    </div>

    <div class="page-wrap">
        <livewire:inventory.balances.index />
    </div>
    <script>
        (function() {
            // دالة التحديث
            function updateKpis(totals) {
                const fmt = (n, d = 0) => (Number(n || 0)).toLocaleString(undefined, {
                    minimumFractionDigits: d,
                    maximumFractionDigits: d
                });
                const rows = document.getElementById('kpi-rows');
                const qty = document.getElementById('kpi-qty');
                const bu = document.getElementById('kpi-bu');
                if (rows) rows.textContent = fmt(totals.rows);
                if (qty) qty.textContent = fmt(totals.qty, 4);
                if (bu) bu.textContent = fmt(totals.qty_bu, 4);
            }

            // ✅ حدّث مباشرة بالقيم الحالية الممررة من السيرفر
            // تأكد إنك بتمرر $totals للـ view
            updateKpis(@json($totals ?? ['rows' => 0, 'qty' => 0, 'qty_bu' => 0]));

            // ✅ ربط الحدث مع Livewire (v2 و v3)
            function attachLivewireListener() {
                if (window.Livewire && typeof Livewire.on === 'function') {
                    Livewire.on('balances-kpis', updateKpis); // v2/v3
                    return true;
                }
                return false;
            }

            // حاول تربط الآن، ولو Livewire لسه محمّلش اربط عند init/load
            if (!attachLivewireListener()) {
                document.addEventListener('livewire:load', attachLivewireListener); // v2
                document.addEventListener('livewire:init', attachLivewireListener); // v3
            }
        })();
    </script>

@endsection
