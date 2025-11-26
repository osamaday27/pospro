@php
    $locale = app()->getLocale();
    $nameCurrent = $offer->getTranslation('name', $locale);
    $nameAr = $offer->getTranslation('name', 'ar');
    $nameEn = $offer->getTranslation('name', 'en');

    $descCurrent = $offer->getTranslation('description', $locale);
    $descAr = $offer->getTranslation('description', 'ar');
    $descEn = $offer->getTranslation('description', 'en');
@endphp

<div class="page-wrap">

    {{-- Flash Success/Errors --}}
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

    @can('offers.offers.view')

        <style>
            :root {
                --accent: #0d6efd;
                /* primary */
                --accent-2: #20c997;
                /* teal */
                --muted: #6c757d;
                --chip-bg: #f8f9fa;
                --card-brd: rgba(0, 0, 0, .06);
            }

            .page-head {
                position: sticky;
                top: 0;
                z-index: 15;
                background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%);
                border-radius: 1rem;
                padding: 1.25rem 1.25rem;
                color: #fff;
                box-shadow: 0 10px 30px rgba(13, 110, 253, .12);
                margin-bottom: 1rem;
            }

            .page-head .title {
                font-weight: 800;
                letter-spacing: .2px;
                font-family: "Poppins", "Cairo", system-ui, -apple-system, "Segoe UI", sans-serif;
            }

            .page-head .subtitle {
                opacity: .9;
                font-size: .9rem
            }

            .btn-glass {
                backdrop-filter: blur(6px);
                background: rgba(255, 255, 255, .15);
                color: #fff;
                border: 1px solid rgba(255, 255, 255, .25);
            }

            .btn-glass:hover {
                background: rgba(255, 255, 255, .25);
                color: #fff
            }

            .stylish-card {
                border: 1px solid var(--card-brd);
                border-radius: 1rem
            }

            .section-title {
                font-weight: 700;
                font-size: 1rem;
                color: #111;
                border-bottom: 1px dashed var(--card-brd);
                padding-bottom: .5rem;
                margin-bottom: .75rem
            }

            .preview-chip {
                display: inline-flex;
                align-items: center;
                gap: .35rem;
                background: var(--chip-bg);
                border: 1px solid var(--card-brd);
                border-radius: 999px;
                padding: .25rem .6rem;
                font-size: .8rem;
                color: var(--muted)
            }

            .help {
                font-size: .8rem;
                color: var(--muted)
            }

            .side-preview {
                position: sticky;
                top: 96px;
            }

            .badge-soft {
                border: 1px solid rgba(255, 255, 255, .35);
                background: rgba(255, 255, 255, .15);
                color: #fff
            }

            @media (max-width: 991.98px) {
                .page-head {
                    border-radius: .75rem;
                    padding: 1rem
                }

                .side-preview {
                    position: static;
                    margin-top: .5rem
                }
            }

            .scope-badges {
                max-height: 200px;
                overflow-y: auto;
            }

            .scope-badges .badge {
                margin-bottom: .25rem;
            }
        </style>

        {{-- ====== الهيدر بنفس الشكل ====== --}}
        <div class="page-head">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="title h4 mb-1 text-primary">
                        <i class="mdi mdi-sale-outline me-1"></i>
                        {{ __('pos.offer_show_title') ?? 'تفاصيل العرض' }}
                    </div>
                    <div class="subtitle">
                        {{ $nameCurrent }} &mdash; ({{ $offer->code }})
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @php
                        $state = [
                            'active' => ['cls' => 'bg-success-subtle text-success', 'ico' => 'check-circle-outline'],
                            'paused' => ['cls' => 'bg-warning-subtle text-warning', 'ico' => 'pause-circle-outline'],
                            'expired' => ['cls' => 'bg-danger-subtle text-danger', 'ico' => 'alert-circle-outline'],
                            'draft' => ['cls' => 'bg-secondary-subtle text-white', 'ico' => 'circle-outline'],
                        ][$offer->status] ?? ['cls' => 'bg-secondary-subtle text-white', 'ico' => 'circle-outline'];
                    @endphp

                    <span class="badge rounded-pill {{ $state['cls'] }} d-inline-flex align-items-center gap-1">
                        <i class="mdi mdi-{{ $state['ico'] }}"></i> {{ __('pos.status_' . $offer->status) }}
                    </span>

                    <span class="badge badge-soft rounded-pill">
                        <i class="mdi mdi-pound-box-outline"></i> {{ $offer->code }}
                    </span>

                    <a href="{{ route('offers.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-arrow-left"></i> {{ __('pos.back') }}
                    </a>

                    @can('offers.offers.manage')
                        @if (Route::has('offers.edit'))
                            <a href="{{ route('offers.edit', $offer->id) }}" class="btn btn-glass rounded-pill px-4">
                                <i class="mdi mdi-pencil-outline"></i> {{ __('pos.edit_offer') }}
                            </a>
                        @endif
                    @endcan
                </div>
            </div>
        </div>

        {{-- ====== المحتوى الرئيسي ====== --}}
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card rounded-4 shadow-sm stylish-card">
                    <div class="card-body">
                        <div class="row g-3">

                            {{-- الأسماء --}}
                            <div class="col-12">
                                <div class="section-title">
                                    <i class="mdi mdi-alphabetical-circle-outline me-1"></i> {{ __('pos.name') }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="mdi mdi-alphabetical"></i> {{ __('pos.name_ar') }}
                                </label>
                                <div class="border rounded-3 p-2 bg-light-subtle">
                                    {{ $nameAr ?: '—' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="mdi mdi-alphabetical-variant"></i> {{ __('pos.name_en') }}
                                </label>
                                <div class="border rounded-3 p-2 bg-light-subtle">
                                    {{ $nameEn ?: '—' }}
                                </div>
                            </div>

                            {{-- النوع والقيم --}}
                            <div class="col-12">
                                <div class="section-title">
                                    <i class="mdi mdi-tag-multiple-outline me-1"></i> {{ __('pos.type') }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('pos.type') }}</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-tag-outline"></i>
                                    {{ __('pos.type_' . $offer->type) }}
                                </div>
                                <small class="help">{{ $this->typeSummary }}</small>
                            </div>

                            @if (in_array($offer->type, ['percentage', 'fixed']))
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('pos.discount_value') }}</label>
                                    <div class="preview-chip">
                                        <i class="mdi mdi-cash"></i> {{ $offer->discount_value ?? 0 }}
                                    </div>
                                </div>
                            @elseif($offer->type === 'bxgy')
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">{{ __('pos.x_qty') }}</label>
                                    <div class="preview-chip">X = {{ $offer->x_qty ?? 0 }}</div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">{{ __('pos.y_qty') }}</label>
                                    <div class="preview-chip">Y = {{ $offer->y_qty ?? 0 }}</div>
                                </div>
                            @elseif($offer->type === 'bundle')
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('pos.bundle_price') }}</label>
                                    <div class="preview-chip">
                                        <i class="mdi mdi-currency-usd"></i> {{ $offer->bundle_price ?? 0 }}
                                    </div>
                                </div>
                            @endif

                            {{-- الإعدادات العامة --}}
                            <div class="col-12">
                                <div class="section-title">
                                    <i class="mdi mdi-tune-variant me-1"></i> {{ __('pos.settings') ?? 'الإعدادات' }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">{{ __('pos.priority') }}</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-sort-ascending"></i> {{ $offer->priority }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">{{ __('pos.stackable') }}</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-layers-triple-outline"></i>
                                    {{ $offer->is_stackable ? __('pos.yes') : __('pos.no') }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">{{ __('pos.status') }}</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-traffic-light"></i> {{ __('pos.status_' . $offer->status) }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Policy</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-shield-outline"></i> {{ $offer->policy }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">{{ __('pos.max_discount_per_order') }}</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-gauge"></i> {{ $offer->max_discount_per_order ?? 0 }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Sales Channel</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-store-outline"></i> {{ $offer->sales_channel ?: '—' }}
                                </div>
                            </div>

                            {{-- الفترة الزمنية --}}
                            <div class="col-12">
                                <div class="section-title">
                                    <i class="mdi mdi-calendar-range-outline me-1"></i> {{ __('pos.period') }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('pos.period') }}</label>
                                <div class="preview-chip mb-1">
                                    <i class="mdi mdi-calendar-range"></i>
                                    {{ optional($offer->start_at)->format('Y-m-d H:i') ?? '—' }}
                                    →
                                    {{ optional($offer->end_at)->format('Y-m-d H:i') ?? '—' }}
                                </div>
                                <small class="help">{{ __('pos.hint_period') }}</small>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">{{ __('pos.hours_from') }}</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-clock-outline"></i>
                                    {{ $offer->hours_from ?? '—' }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">{{ __('pos.hours_to') }}</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-clock-outline"></i>
                                    {{ $offer->hours_to ?? '—' }}
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold"><i class="mdi mdi-calendar-week-outline"></i> أيام
                                    الأسبوع</label>
                                <div class="preview-chip">
                                    <i class="mdi mdi-calendar-week"></i>
                                    @if (!$this->daysLabels)
                                        {{ __('pos.all') ?? 'كل الأيام' }}
                                    @else
                                        {{ $this->daysLabels }}
                                    @endif
                                </div>
                                <small class="help">اتركها فارغة يعني أن العرض يعمل كل أيام الأسبوع.</small>
                            </div>

                            {{-- النطاق --}}
                            <div class="col-12">
                                <div class="section-title">
                                    <i class="mdi mdi-crosshairs-gps me-1"></i> النطاق
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">الفروع</label>
                                <div class="scope-badges">
                                    @forelse($branches as $b)
                                        <span class="badge bg-light text-dark border me-1">
                                            <i class="mdi mdi-store-outline"></i> {{ $b->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted small">تطبق على كل الفروع.</span>
                                    @endforelse
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">المنتجات</label>
                                <div class="scope-badges">
                                    @forelse($products as $p)
                                        <span class="badge bg-light text-dark border me-1">
                                            <i class="mdi mdi-cube-outline"></i>
                                            {{ $locale === 'ar' ? $p->name_ar : $p->name_en }}
                                        </span>
                                    @empty
                                        <span class="text-muted small">تطبق على كل المنتجات (أو حسب الفئات).</span>
                                    @endforelse
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">الفئات</label>
                                <div class="scope-badges">
                                    @forelse($categories as $c)
                                        <span class="badge bg-light text-dark border me-1">
                                            <i class="mdi mdi-shape-outline"></i> {{ $c->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted small">تطبق على كل الفئات.</span>
                                    @endforelse
                                </div>
                            </div>

                            {{-- الوصف --}}
                            <div class="col-12">
                                <div class="section-title">
                                    <i class="mdi mdi-text-long me-1"></i> {{ __('pos.description') }}
                                </div>
                                <div class="border rounded-3 p-2 mb-2" style="min-height:80px; background:#fcfcfd">
                                    {{ $descCurrent ?: '—' }}
                                </div>

                                <details class="mt-1">
                                    <summary class="small text-muted" style="cursor:pointer">
                                        عرض الوصف باللغتين
                                    </summary>
                                    <div class="mt-2 small">
                                        <div class="mb-1"><strong>AR:</strong> {{ $descAr ?: '—' }}</div>
                                        <div><strong>EN:</strong> {{ $descEn ?: '—' }}</div>
                                    </div>
                                </details>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer d-flex gap-2">
                        <a href="{{ route('offers.index') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="mdi mdi-arrow-left"></i> {{ __('pos.back') }}
                        </a>

                        @can('offers.offers.manage')
                            @if (Route::has('offers.edit'))
                                <a href="{{ route('offers.edit', $offer->id) }}"
                                    class="btn btn-success rounded-pill px-4 shadow-sm">
                                    <i class="mdi mdi-pencil-outline"></i> {{ __('pos.edit_offer') }}
                                </a>
                            @endif
                        @endcan
                    </div>
                </div>
            </div>

            {{-- كارت ملخص جانبي --}}
            <div class="col-12 col-lg-4">
                <div class="card rounded-4 shadow-sm stylish-card side-preview">
                    <div class="card-header bg-light fw-bold">
                        <i class="mdi mdi-information-outline me-1"></i> ملخص العرض
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <span class="text-muted small">الاسم الحالي</span>
                            <div class="fw-semibold">{{ $nameCurrent ?: '—' }}</div>
                        </div>

                        <div class="mb-2">
                            <span class="text-muted small">{{ __('pos.type') }}</span>
                            <div class="preview-chip">
                                <i class="mdi mdi-tag-outline"></i> {{ __('pos.type_' . $offer->type) }}
                            </div>
                            <div class="small text-muted mt-1">{{ $this->typeSummary }}</div>
                        </div>

                        <div class="mb-2">
                            <span class="text-muted small">{{ __('pos.status') }}</span>
                            <div class="preview-chip">
                                <i class="mdi mdi-traffic-light"></i> {{ __('pos.status_' . $offer->status) }}
                            </div>
                        </div>

                        <div class="mb-2">
                            <span class="text-muted small">{{ __('pos.period') }}</span>
                            <div class="preview-chip">
                                <i class="mdi mdi-calendar-range"></i>
                                {{ optional($offer->start_at)->format('Y-m-d') ?? '—' }}
                                →
                                {{ optional($offer->end_at)->format('Y-m-d') ?? '—' }}
                            </div>
                        </div>

                        <div class="mb-2">
                            <span class="text-muted small">أيام العمل</span>
                            <div class="preview-chip">
                                <i class="mdi mdi-calendar-week"></i>
                                @if (!$this->daysLabels)
                                    {{ __('pos.all') ?? 'كل الأيام' }}
                                @else
                                    {{ $this->daysLabels }}
                                @endif
                            </div>
                        </div>

                        <div class="mb-2">
                            <span class="text-muted small">القناة</span>
                            <div class="preview-chip">
                                <i class="mdi mdi-store-outline"></i> {{ $offer->sales_channel ?: 'الكل' }}
                            </div>
                        </div>

                        <div class="mb-2">
                            <span class="text-muted small">النطاق</span>
                            <div class="preview-chip"><i class="mdi mdi-store-outline"></i> فروع:
                                {{ $branches->count() ?: 'الكل' }}</div>
                            <div class="preview-chip"><i class="mdi mdi-cube-outline"></i> منتجات:
                                {{ $products->count() ?: 'الكل' }}</div>
                            <div class="preview-chip"><i class="mdi mdi-shape-outline"></i> فئات:
                                {{ $categories->count() ?: 'الكل' }}</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    @endcan
</div>
