<div class="row g-3 mb-4">


     {{-- بيانات الأصناف --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $pExists = \Illuminate\Support\Facades\Route::has($productsRoute ?? '');
            $pRoute  = $pExists ? route($productsRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $pRoute }}" class="sq-link {{ $pExists ? '' : 'is-disabled' }}"
           aria-label="{{ __('pos.nav_products_data') }}" style="--accent:#0d6efd"
           @unless($pExists) aria-disabled="true" tabindex="-1" @endunless>
            <div class="sq-card rounded-4">
                <div class="sq-card-body">
                    <div class="sq-icon-wrap">
                        <i class="mdi mdi-database-cog-outline"></i>
                    </div>
                    <div class="sq-title mt-2">{{ __('pos.nav_products_data') }}</div>
                    <div class="xsmall">{{ __('pos.nav_products_data_sub') }}</div>
                </div>
            </div>
        </a>
    </div>
    

    {{-- الأقسام --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $cExists = \Illuminate\Support\Facades\Route::has($categoriesRoute ?? '');
            $cRoute  = $cExists ? route($categoriesRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $cRoute }}" class="sq-link {{ $cExists ? '' : 'is-disabled' }}"
           aria-label="{{ __('pos.nav_categories') }}" style="--accent:#6f42c1"
           @unless($cExists) aria-disabled="true" tabindex="-1" @endunless>
            <div class="sq-card rounded-4">
                <div class="sq-card-body">
                    <div class="sq-icon-wrap">
                        <i class="mdi mdi-shape-outline"></i>
                    </div>
                    <div class="sq-title mt-2">{{ __('pos.nav_categories') }}</div>
                    <div class="xsmall">{{ __('pos.nav_categories_sub') }}</div>
                </div>
            </div>
        </a>
    </div>

   {{-- الوحدات --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $uExists = \Illuminate\Support\Facades\Route::has($unitsRoute ?? '');
            $uRoute  = $uExists ? route($unitsRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $uRoute }}" class="sq-link {{ $uExists ? '' : 'is-disabled' }}"
           aria-label="{{ __('pos.nav_units') }}" style="--accent:#1a5490"
           @unless($uExists) aria-disabled="true" tabindex="-1" @endunless>
            <div class="sq-card rounded-4">
                <div class="sq-card-body">
                    <div class="sq-icon-wrap">
                        <i class="mdi mdi-ruler-square"></i>
                    </div>
                    <div class="sq-title mt-2">{{ __('pos.nav_units') }}</div>
                    <div class="xsmall">{{ __('pos.nav_units_sub') }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- إعدادات عامة --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $sExists = \Illuminate\Support\Facades\Route::has($settingsRoute ?? '');
            $sRoute  = $sExists ? route($settingsRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $sRoute }}" class="sq-link {{ $sExists ? '' : 'is-disabled' }}"
           aria-label="{{ __('pos.nav_general_settings') }}" style="--accent:#20c997"
           @unless($sExists) aria-disabled="true" tabindex="-1" @endunless>
            <div class="sq-card rounded-4">
                <div class="sq-card-body">
                    <div class="sq-icon-wrap">
                        <i class="mdi mdi-cog-outline"></i>
                    </div>
                    <div class="sq-title mt-2">{{ __('pos.nav_general_settings') }}</div>
                    <div class="xsmall">{{ __('pos.nav_general_settings_sub') }}</div>
                </div>
            </div>
        </a>
    </div>
</div>

<style>
/* رابط الكارت */
.sq-link{
    display:block;
    text-decoration:none;
    outline:none;
    transition:transform .15s ease;
}
.sq-link.is-disabled{
    pointer-events:none;
    opacity:.55;
}

/* الكارت */
.sq-card{
    position: relative;
    background:#fff !important;
    border:1px solid #eef2f7 !important;
    border-radius:28px;
    width:100%;
    aspect-ratio:1/1;
    max-height:230px;
    min-height:170px;
    box-shadow:
        0 6px 18px rgba(16,24,40,.05),
        0 1px 1px rgba(16,24,40,.02);
    transition:
        transform .18s ease,
        box-shadow .18s ease,
        border-color .18s ease,
        background .18s ease;
}
.sq-card:hover{
    transform:translateY(-3px);
    box-shadow:
        0 12px 30px rgba(16,24,40,.09),
        0 3px 6px rgba(16,24,40,.03);
    border-color:rgba(13,110,253,.25);
    background:#fff !important;
}

/* دعم قديم بدون aspect-ratio */
@supports not (aspect-ratio:1/1){
    .sq-card::before{content:"";display:block;padding-top:100%;}
    .sq-card-body{position:absolute;inset:0;}
}

/* الجسم الداخلي */
.sq-card-body{
    position:absolute;
    inset:0;
    padding:20px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    gap:.4rem;
}

/* فقاعة الأيقونة */
.sq-icon-wrap{
    width:64px;
    height:64px;
    border-radius:18px;
    display:grid;
    place-items:center;
    background:linear-gradient(180deg,#f0f6ff 0%, #f7faff 100%);
    border:1px solid #e3ecff;
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.9),
        0 6px 18px rgba(13,110,253,.08);
    transition:
        background .2s ease,
        border-color .2s ease,
        transform .2s ease;
}
.sq-icon-wrap i{
    font-size:28px;
    color:var(--accent,#1a73e8);
}

/* عنوان ووصف */
.sq-title{
    font-weight:800;
    font-size:1.02rem;
    color:var(--accent,#0d6efd);
    letter-spacing:.18px;
    line-height:1.25;
}
.xsmall{
    font-size:.9rem;
    color:#98a2b3;
    margin-top:2px;
}

/* تأثير لون الأكسنت على الهوفر */
.sq-link:hover .sq-icon-wrap{
    border-color:var(--accent,#0d6efd);
    background:linear-gradient(180deg,#e7f0ff 0%, #f8fbff 100%);
    transform:translateY(-1px);
}
.sq-link:hover .sq-title{
    color:var(--accent,#0d6efd);
}

/* تركيز لوحة المفاتيح */
.sq-link:focus-visible .sq-card{
    outline:3px solid rgba(13,110,253,.25);
    outline-offset:3px;
    border-color:var(--accent,#0d6efd);
}

/* موبايل: قلّل الارتفاع شوية */
@media (max-width: 576px){
    .sq-card{
        aspect-ratio:4/3;
        max-height:none;
        min-height:160px;
    }
    .sq-card-body{
        padding:18px;
    }
}

/* وضع داكن: حافظ على الأبيض للكروت */
@media (prefers-color-scheme: dark){
    .sq-card{
        background:#fff !important;
        border-color:#eef2f7 !important;
    }
}
</style>
