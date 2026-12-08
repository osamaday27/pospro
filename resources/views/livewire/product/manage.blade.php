<div class="livewire-root">
{{-- resources/views/pos/master_data_hub.blade.php مثلاً --}}


    {{-- 🔹 هيدر أزرق أنيق للقسم --}}
    <div class="hub-hero mb-4 rounded-4">
        <div class="hub-hero-inner">
            <div class="hub-hero-text">
                <div class="hub-hero-eyebrow">
                    <i class="mdi mdi-package-variant-closed me-1"></i>
                    <span>{{ trans_or('pos.master_data', 'البيانات الأساسية') }}</span>
                </div>
                <h2 class="hub-hero-title text-white">
                    إدارة المنتجات
                </h2>
                <p class="hub-hero-sub">
                    إدارة بيانات المنتجات، الأقسام، الوحدات، والإعدادات العامة من مكان واحد بشكل منظم وسريع.
                </p>
            </div>
            <div class="hub-hero-meta">
                <span class="hub-chip">
                    <i class="mdi mdi-dots-grid me-1"></i>
                    4 روابط رئيسية
                </span>
            </div>
        </div>
    </div>

    {{-- 🔹 شبكة الكروت --}}
    <div class="row g-3 mb-4">

        {{-- بيانات الأصناف --}}
        @can('products.view')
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
        @endcan

        {{-- الأقسام --}}
        @can('categories.view')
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
        @endcan

        {{-- الوحدات --}}
        @can('products.manage')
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
        @endcan

        {{-- إعدادات عامة --}}
        @can('products.manage')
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
        @endcan

        {{-- الخدمات (صيانة / تسطيب / ضمان) --}}
        @can('products.manage')
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ route($servicesRoute) }}" class="sq-link" aria-label="{{ trans_or('pos.services_title', 'الخدمات') }}"
                   style="--accent:#f59f00">
                    <div class="sq-card rounded-4">
                        <div class="sq-card-body">
                            <div class="sq-icon-wrap">
                                <i class="mdi mdi-tools"></i>
                            </div>
                            <div class="sq-title mt-2">{{ trans_or('pos.services_title', 'الخدمات') }}</div>
                            <div class="xsmall">{{ trans_or('pos.services_hub_sub', 'خدمات الصيانة والتسطيب والضمان') }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
    </div>

    <style>
        /* 🌊 هيدر أزرق موحّد للـ Hub */
        .hub-hero{
            position:relative;
            border-radius:1.5rem;
            overflow:hidden;
            border:1px solid rgba(255,255,255,.18);
            background:
                radial-gradient(700px 340px at 110% -20%, rgba(255,255,255,.32) 0%, transparent 65%),
                radial-gradient(520px 280px at -10% 120%, rgba(13,202,240,.24) 0%, transparent 60%),
                linear-gradient(135deg,#0d6efd 0%,#1a5490 100%);
            color:#fff;
            box-shadow:0 12px 30px rgba(15,23,42,.22);
        }
        .hub-hero::before,
        .hub-hero::after{
            content:"";
            position:absolute;
            border-radius:999px;
            pointer-events:none;
            opacity:.15;
        }
        .hub-hero::before{
            width:220px;height:220px;
            background:#fff;
            top:-70px;right:-40px;
        }
        .hub-hero::after{
            width:180px;height:180px;
            background:rgba(13,202,240,.85);
            bottom:-70px;left:-40px;
        }
        .hub-hero-inner{
            position:relative;
            z-index:1;
            padding:14px 18px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;
            flex-wrap:wrap;
        }
        .hub-hero-text{
            max-width:520px;
        }
        .hub-hero-eyebrow{
            display:inline-flex;
            align-items:center;
            gap:.25rem;
            padding:.15rem .6rem;
            border-radius:999px;
            background:rgba(15,23,42,.35);
            border:1px solid rgba(255,255,255,.28);
            font-size:.78rem;
            opacity:.95;
            margin-bottom:.25rem;
        }
        .hub-hero-title{
            margin:0;
            font-size:1.15rem;
            font-weight:800;
            letter-spacing:.03em;
        }
        .hub-hero-sub{
            margin:2px 0 0;
            font-size:.85rem;
            opacity:.96;
        }
        .hub-hero-meta{
            display:flex;
            align-items:center;
            gap:.5rem;
            flex-wrap:wrap;
        }
        .hub-chip{
            display:inline-flex;
            align-items:center;
            gap:.25rem;
            padding:.3rem .8rem;
            border-radius:999px;
            background:rgba(15,23,42,.35);
            border:1px solid rgba(255,255,255,.32);
            font-size:.8rem;
            backdrop-filter:blur(4px);
        }

        /* 🔳 رابط الكارت */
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

        @supports not (aspect-ratio:1/1){
            .sq-card::before{content:"";display:block;padding-top:100%;}
            .sq-card-body{position:absolute;inset:0;}
        }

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

        .sq-link:hover .sq-icon-wrap{
            border-color:var(--accent,#0d6efd);
            background:linear-gradient(180deg,#e7f0ff 0%, #f8fbff 100%);
            transform:translateY(-1px);
        }
        .sq-link:hover .sq-title{
            color:var(--accent,#0d6efd);
        }

        .sq-link:focus-visible .sq-card{
            outline:3px solid rgba(13,110,253,.25);
            outline-offset:3px;
            border-color:var(--accent,#0d6efd);
        }

        @media (max-width: 576px){
            .hub-hero-inner{
                align-items:flex-start;
            }
            .sq-card{
                aspect-ratio:4/3;
                max-height:none;
                min-height:160px;
            }
            .sq-card-body{
                padding:18px;
            }
        }

        @media (prefers-color-scheme: dark){
            .sq-card{
                background:#fff !important;
                border-color:#eef2f7 !important;
            }
        }
    </style>


@cannot('products.view')
    <div class="alert alert-warning rounded-3 shadow-sm">
        <i class="mdi mdi-lock-outline me-1"></i>
        {{ trans_or('pos.no_permission_masterdata', 'ليس لديك صلاحية لعرض شاشة المنتجات.') }}
    </div>
@endcannot
</div>
