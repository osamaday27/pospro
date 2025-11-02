<div class="row g-3 mb-4">
    {{-- الوحدات --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $uExists = \Illuminate\Support\Facades\Route::has($unitsRoute ?? '');
            $uRoute  = $uExists ? route($unitsRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $uRoute }}" class="sq-link {{ $uExists ? '' : 'is-disabled' }}" aria-label="{{ __('pos.nav_units') }}" style="--accent:#1a5490" @unless($uExists) aria-disabled="true" tabindex="-1" @endunless>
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

    {{-- الأقسام --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $cExists = \Illuminate\Support\Facades\Route::has($categoriesRoute ?? '');
            $cRoute  = $cExists ? route($categoriesRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $cRoute }}" class="sq-link {{ $cExists ? '' : 'is-disabled' }}" aria-label="{{ __('pos.nav_categories') }}" style="--accent:#6f42c1" @unless($cExists) aria-disabled="true" tabindex="-1" @endunless>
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

    {{-- بيانات الأصناف --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $pExists = \Illuminate\Support\Facades\Route::has($productsRoute ?? '');
            $pRoute  = $pExists ? route($productsRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $pRoute }}" class="sq-link {{ $pExists ? '' : 'is-disabled' }}" aria-label="{{ __('pos.nav_products_data') }}" style="--accent:#0d6efd" @unless($pExists) aria-disabled="true" tabindex="-1" @endunless>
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

    {{-- إعدادات عامة --}}
    <div class="col-12 col-sm-6 col-xl-3">
        @php
            $sExists = \Illuminate\Support\Facades\Route::has($settingsRoute ?? '');
            $sRoute  = $sExists ? route($settingsRoute) : 'javascript:void(0)';
        @endphp
        <a href="{{ $sRoute }}" class="sq-link {{ $sExists ? '' : 'is-disabled' }}" aria-label="{{ __('pos.nav_general_settings') }}" style="--accent:#20c997" @unless($sExists) aria-disabled="true" tabindex="-1" @endunless>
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
.sq-link{ display:block; text-decoration:none; outline:none; }
.sq-link.is-disabled{ pointer-events:none; opacity:.6; }

/* الكارت: أبيض دائمًا + ظل لطيف + تمركز صحيح */
.sq-card{
  position: relative;                 /* مهم لتمركز المحتوى المطلق */
  background:#fff !important;         /* أبيض ثابت */
  border:1px solid #eef2f7 !important;
  border-radius:28px;
  width:100%;
  aspect-ratio:1/1;                   /* مربع */
  max-height:220px;
  min-height:170px;
  box-shadow:0 6px 18px rgba(16,24,40,.05), 0 1px 1px rgba(16,24,40,.02);
  transition:transform .15s ease, box-shadow .15s ease, border-color .15s ease;
}
.sq-card:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 28px rgba(16,24,40,.07), 0 2px 4px rgba(16,24,40,.03);
  background:#fff !important;         /* يبقى أبيض */
}

/* دعم قديم بدون aspect-ratio */
@supports not (aspect-ratio:1/1){
  .sq-card::before{content:"";display:block;padding-top:100%;}
  .sq-card-body{position:absolute;inset:0;}
}

/* الجسم الداخلي */
.sq-card-body{
  position:absolute; inset:0;         /* تمركز كامل داخل الكارت */
  padding:24px;
  display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;
}

/* فقاعة الأيقونة */
.sq-icon-wrap{
  width:64px; height:64px; border-radius:18px; display:grid; place-items:center;
  background:linear-gradient(180deg,#f0f6ff 0%, #f7faff 100%);
  border:1px solid #e3ecff;
  box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 6px 18px rgba(13,110,253,.08);
  transition: background .2s ease, border-color .2s ease, transform .2s ease;
}
.sq-icon-wrap i{ font-size:28px; color:#1a73e8; }

/* عنوان ووصف */
.sq-title{ font-weight:800; font-size:1.06rem; color:#0d6efd; letter-spacing:.2px; line-height:1.2; }
.xsmall{ font-size:.92rem; color:#98a2b3; margin-top:6px; }

/* تأثير لون الأكسنت على الهوفر */
.sq-link:hover .sq-icon-wrap{ border-color:var(--accent,#0d6efd); background:#eef5ff; }
.sq-link:hover .sq-title{ color:var(--accent,#0d6efd); }

/* تركيز لوحة المفاتيح */
.sq-link:focus-visible .sq-card{
  outline:3px solid rgba(13,110,253,.25); outline-offset:3px;
  border-color:var(--accent,#0d6efd);
}

/* وضع داكن: حافظ على الأبيض */
@media (prefers-color-scheme: dark){
  .sq-card{
    background:#fff !important;
    border-color:#eef2f7 !important;
  }
}
</style>
