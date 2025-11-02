<div class="inventory-manage">

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-alert-circle-outline me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h3 class="mb-1 fw-bold">
                <i class="mdi mdi-view-grid-outline me-2"></i> {{ __('inventory.manage_title') }}
            </h3>
            <div class="text-muted small">{{ __('inventory.manage_subtitle') }}</div>
        </div>
    </div>

    @php
        $stockBalanceCard = [
            'key'   => 'stock_balance',
            'icon'  => 'mdi-clipboard-list-outline',
            'route' => 'inv.balance',
        ];

       

        if (!isset($modules) || !is_array($modules)) {
            $modules = [];
        }

        // ضمّن بطاقات افتراضية إذا غير موجودة
        $keys = collect($modules)->pluck('key')->all();
        if (!in_array('stock_balance', $keys, true)) $modules[] = $stockBalanceCard;
    @endphp

    {{-- Modules Grid --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="row g-4">
                @foreach($modules as $m)
                    @php
                        $exists = \Illuminate\Support\Facades\Route::has($m['route'] ?? '');
                        $href   = $exists ? route($m['route']) : 'javascript:void(0)';
                    @endphp

                    <div class="col-12 col-md-6 col-xl-3">
                        <a href="{{ $href }}"
                           class="hub-card {{ $exists ? '' : 'is-disabled' }}"
                           @unless($exists) aria-disabled="true" tabindex="-1" title="{{ __('inventory.route_missing') }}" @endunless>
                            <div class="hub-card__icon">
                                <i class="mdi {{ $m['icon'] ?? 'mdi-view-grid-outline' }}"></i>
                            </div>
                            <div class="hub-card__title">
                                {{ __('inventory.module_'.($m['key'] ?? 'unknown')) }}
                            </div>
                            <div class="hub-card__subtitle">
                                {{ $exists ? __('inventory.open') : __('inventory.soon') }}
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Styles — مطابق للصورة --}}
<style>
/* الحاوية */
.inventory-manage { padding: .25rem; }

/* الكارت */
.hub-card{
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    text-align:center; gap:10px;
    width:100%; min-height:180px; padding:28px 24px;
    background:#fff; border-radius:28px;
    border:1px solid #eef2f7;
    text-decoration:none;
    transition:transform .15s ease, box-shadow .15s ease, border-color .15s;
    box-shadow:
        0 6px 18px rgba(16,24,40,.05),
        0 1px 1px rgba(16,24,40,.02);
}
.hub-card:hover{
    transform:translateY(-2px);
    box-shadow:
        0 10px 28px rgba(16,24,40,.07),
        0 2px 4px rgba(16,24,40,.03);
    border-color:#e7eefc;
}

/* فقاعة الأيقونة */
.hub-card__icon{
    width:64px; height:64px; border-radius:18px;
    display:grid; place-items:center; margin:0 auto 12px;
    background:linear-gradient(180deg,#f0f6ff 0%, #f7faff 100%);
    border:1px solid #e3ecff;
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.9),
        0 6px 18px rgba(13,110,253,.08);
}
.hub-card__icon i{ font-size:28px; color:#0d6efd; }

/* العنوان والشرح */
.hub-card__title{
    font-weight:800; font-size:1.06rem;
    color:#0d6efd; letter-spacing:.2px; line-height:1.2;
}
.hub-card__subtitle{
    margin-top:6px;
    color:#98a2b3; font-size:.92rem;
}

/* الحالة المعطلة */
.hub-card.is-disabled{
    opacity:.60; pointer-events:none;
    filter:grayscale(.1);
}

/* تحسين الوصول عبر لوحة المفاتيح */
.hub-card:focus-visible{
    outline:3px solid rgba(13,110,253,.35);
    outline-offset:3px;
    border-color:#bcd2ff;
}
</style>
