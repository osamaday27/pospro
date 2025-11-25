@php($loc = app()->getLocale())

<div class="supplier-show">
    

    {{-- 🎨 تنسيقات الهيدر الأزرق --}}
    <style>
        .supplier-hero {overflow:hidden;border-radius:1.25rem}
        .supplier-hero-bg{
            position:relative;
            background:linear-gradient(135deg,#0d6efd,#1a5490);
            color:#fff;
        }

        .supplier-hero-bg::before,
        .supplier-hero-bg::after{
            content:"";
            position:absolute;
            border-radius:50%;
            opacity:.15;
            pointer-events:none;
        }
        .supplier-hero-bg::before{
            width:260px;height:260px;
            background:#fff;
            top:-80px;right:-60px;
        }
        .supplier-hero-bg::after{
            width:220px;height:220px;
            background:#0dcaf0;
            bottom:-90px;left:-40px;
        }
        .supplier-hero-title{
            font-weight:800;
            letter-spacing:.03em;
        }
        .supplier-hero-sub{
            opacity:.9;
        }
        .supplier-stat-chip{
            background:rgba(255,255,255,.12);
            border-radius:999px;
            padding:.35rem .9rem;
            font-size:.85rem;
            backdrop-filter:blur(4px);
            border:1px solid rgba(255,255,255,.25);
            display:inline-flex;
            align-items:center;
            gap:.25rem;
        }
        .supplier-hero-icon{
            width:56px;height:56px;
            border-radius:18px;
            background:rgba(255,255,255,.15);
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .supplier-hero-icon i{
            font-size:28px;
        }
    </style>

    {{-- 🎯 هيدر صفحة المورد --}}
    <div class="card border-0 shadow-lg mb-4 supplier-hero">
        <div class="card-body supplier-hero-bg p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                <div class="d-flex align-items-start gap-3">
                    <div class="supplier-hero-icon text-white">
                        <i class="mdi mdi-truck-fast-outline"></i>
                    </div>
                    <div>
                        <h3 class="mb-1 supplier-hero-title text-primary">
                            {{ __('pos.supplier_show_title') }} – {{ $supplier->getTranslation('name', $loc) }}
                        </h3>
                        <div class="supplier-hero-sub small">
                            {{ __('pos.supplier_show_subtitle') }}
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="supplier-stat-chip">
                                <i class="mdi mdi-barcode"></i>
                                {{ __('pos.supplier_code') }}: {{ $supplier->code }}
                            </span>

                            <span class="supplier-stat-chip">
                                <i class="mdi mdi-shape-outline"></i>
                                {{ optional($supplier->category)?->getTranslation('name', $loc) ?? __('pos.category') }}
                            </span>

                            <span class="supplier-stat-chip">
                                <i class="mdi mdi-toggle-switch"></i>
                                {{ $supplier->status=='active' ? __('pos.status_active') : __('pos.status_inactive') }}
                            </span>

                            <span class="supplier-stat-chip">
                                <i class="mdi {{ $this->readyToBuy ? 'mdi-check-decagram' : 'mdi-alert' }}"></i>
                                {{ $this->readyToBuy ? __('pos.supplier_ready_to_buy') : __('pos.supplier_not_ready_to_buy') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="{{ route('suppliers.index') }}"
                       class="btn btn-light rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-arrow-left"></i> {{ __('pos.back_to_list') }}
                    </a>
                    <a href="{{ route('suppliers.edit', $supplier->id) }}"
                       class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-square-edit-outline"></i> {{ __('pos.btn_edit_supplier') }}
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- باقي محتوى صفحة العرض --}}
    <div class="row g-3">

        {{-- بيانات أساسية --}}
        <div class="col-lg-6">
            <div class="card shadow-sm rounded-4 h-100">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-card-account-details-outline"></i> {{ __('pos.supplier_basic_info') }}
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('pos.supplier_code') }}</dt>
                        <dd class="col-sm-8">{{ $supplier->code }}</dd>

                        <dt class="col-sm-4">{{ __('pos.supplier_name') }}</dt>
                        <dd class="col-sm-8">
                            {{ $supplier->getTranslation('name', $loc) ?? '-' }}
                        </dd>

                        <dt class="col-sm-4">{{ __('pos.category') }}</dt>
                        <dd class="col-sm-8">
                            {{ optional($supplier->category)?->getTranslation('name', $loc) ?? '-' }}
                        </dd>


                        <dt class="col-sm-4">{{ __('pos.commercial_register') }}</dt>
                        <dd class="col-sm-8">{{ $supplier->commercial_register ?? '-' }}</dd>

                        <dt class="col-sm-4">{{ __('pos.tax_number') }}</dt>
                        <dd class="col-sm-8">{{ $supplier->tax_number ?? '-' }}</dd>

                        <dt class="col-sm-4">{{ __('pos.status') }}</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $supplier->status=='active'?'bg-success':'bg-secondary' }}">
                                {{ $supplier->status=='active' ? __('pos.status_active') : __('pos.status_inactive') }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- الموقع الجغرافي --}}
        <div class="col-lg-6">
            <div class="card shadow-sm rounded-4 h-100">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-map-marker-radius"></i>
                    {{ __('pos.supplier_location_title') }}
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('pos.country') }}</dt>
                        <dd class="col-sm-8">{{ optional($supplier->country)->name ?? '-' }}</dd>

                        <dt class="col-sm-4">{{ __('pos.governorate') }}</dt>
                        <dd class="col-sm-8">{{ optional($supplier->governorate)->name ?? '-' }}</dd>

                        <dt class="col-sm-4">{{ __('pos.city') }}</dt>
                        <dd class="col-sm-8">{{ optional($supplier->city)->name ?? '-' }}</dd>

                        <dt class="col-sm-4">{{ __('pos.area') }}</dt>
                        <dd class="col-sm-8">{{ optional($supplier->area)->name ?? '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- عناوين التسليم --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-map"></i> {{ __('pos.supplier_addresses_title') }}
                </div>
                <div class="card-body">
                    @forelse($supplier->addresses ?? [] as $addr)
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong>
                                    {{ $addr->getTranslation('label', $loc) ?? '-' }}
                                    @if($addr->is_default)
                                        <span class="badge bg-info">{{ __('pos.supplier_address_default_badge') }}</span>
                                    @endif
                                </strong>
                                <small class="text-muted">#{{ $addr->id }}</small>
                            </div>
                            <div class="text-muted">
                                {{ $addr->getTranslation('address_line', $loc) ?? '-' }}
                            </div>
                            <div class="small mt-1">
                                {{ optional($addr->country)->name ?? '-' }} -
                                {{ optional($addr->governorate)->name ?? '-' }} -
                                {{ optional($addr->city)->name ?? '-' }} -
                                {{ optional($addr->area)->name ?? '-' }}
                                @if($addr->postal_code) • {{ $addr->postal_code }} @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">{{ __('pos.no_data') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- جهات الاتصال --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-account-multiple-outline"></i> {{ __('pos.supplier_contacts_title') }}
                </div>
                <div class="card-body">
                    @forelse($supplier->contacts ?? [] as $c)
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $c->getTranslation('name', $loc) ?? '-' }}</strong>
                                @if($c->is_primary)
                                    <span class="badge bg-primary">{{ __('pos.supplier_contact_primary_badge') }}</span>
                                @endif
                            </div>
                            <div class="small text-muted">
                                {{ $c->getTranslation('role', $loc) ?? '-' }}
                                • {{ $c->phone ?? '-' }} • {{ $c->email ?? '-' }}
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">{{ __('pos.no_data') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- وثائق الجودة --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-file-check-outline"></i> {{ __('pos.supplier_quality_docs_title') }}
                </div>
                <div class="card-body table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('pos.supplier_quality_type') }}</th>
                                <th>{{ __('pos.supplier_quality_number') }}</th>
                                <th>{{ __('pos.supplier_quality_issue_date') }}</th>
                                <th>{{ __('pos.supplier_quality_expiry_date') }}</th>
                                <th>{{ __('pos.supplier_quality_status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier->qualityDocs ?? [] as $d)
                                <tr>
                                    <td>{{ optional($d->type)?->getTranslation('name', $loc) ?? '-' }}</td>
                                    <td>{{ $d->number ?? '-' }}</td>
                                    <td>{{ optional($d->issue_date)?->format('Y-m-d') ?? '-' }}</td>
                                    <td>{{ optional($d->expiry_date)?->format('Y-m-d') ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $d->status=='valid'?'bg-success':'bg-danger' }}">
                                            {{ $d->status=='valid' ? __('pos.supplier_quality_status_valid') : __('pos.supplier_quality_status_expired') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted">{{ __('pos.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- العقود وبنود الأسعار --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-file-document-outline"></i> {{ __('pos.supplier_contracts_title') }}
                </div>
                <div class="card-body">
                    @forelse($supplier->contracts ?? [] as $c)
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>
                                        {{ __('pos.from_date') }}
                                        {{ optional($c->start_date)?->format('Y-m-d') ?? '-' }}
                                        {{ __('pos.to_date') }}
                                        {{ optional($c->end_date)?->format('Y-m-d') ?? '-' }}
                                    </strong>
                                    <span class="badge {{ $c->status=='active'?'bg-success':'bg-secondary' }}">
                                        {{ $c->status }}
                                    </span>
                                </div>
                               

                            @if(($c->products ?? collect())->count())
                                <div class="table-responsive mt-2">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>{{ __('pos.product_code') }}</th>
                                                <th>{{ __('pos.product_name') }}</th>
                                                <th>{{ __('pos.contract_price') }}</th>
                                                <th>{{ __('pos.min_qty') }}</th>
                                                <th>{{ __('pos.max_qty') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($c->products as $it)
                                                <tr>
                                                    <td>{{ $it->product_code ?? '-' }}</td>
                                                    <td>{{ $it->getTranslation('product_name', $loc) ?? '-' }}</td>
                                                    <td>{{ isset($it->price) ? number_format($it->price, 4) : '-' }}</td>
                                                    <td>{{ $it->min_qty ?? '-' }}</td>
                                                    <td>{{ $it->max_qty ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted">{{ __('pos.no_data') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- الخصومات --}}
        <div class="col-lg-6">
            <div class="card shadow-sm rounded-4 h-100">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-sale"></i> {{ __('pos.supplier_discounts_title') }}
                </div>
                <div class="card-body">
                    @forelse($supplier->discounts ?? [] as $d)
                        <div class="small mb-2">
                            [{{ $d->type ?? '-' }}]
                            % {{ $d->percentage ?? '-' }} |
                            {{ $d->amount ?? '-' }} |
                            {{ $d->from_qty ?? 0 }}–{{ $d->to_qty ?? '∞' }}
                            <span class="badge {{ $d->status=='active'?'bg-success':'bg-secondary' }}">
                                {{ $d->status ?? '-' }}
                            </span>
                        </div>
                    @empty
                        <div class="text-muted">{{ __('pos.no_data') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- الحظر --}}
        <div class="col-lg-6">
            <div class="card shadow-sm rounded-4 h-100">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-block-helper"></i> {{ __('pos.supplier_blacklist_title') }}
                </div>
                <div class="card-body">
                    @forelse($supplier->blacklists ?? [] as $b)
                        <div class="small mb-2">
                            {{ optional($b->start_date)?->format('Y-m-d') ?? '-' }} →
                            {{ optional($b->end_date)?->format('Y-m-d') ?? __('pos.open_ended') }}
                            <div class="text-muted">{{ $b->reason ?? '-' }}</div>
                        </div>
                    @empty
                        <div class="text-muted">{{ __('pos.no_data') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- التقييم --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-light fw-bold">
                    <i class="mdi mdi-clipboard-check-outline"></i> {{ __('pos.supplier_evaluation_title') }}
                </div>
                <div class="card-body">
                    @forelse($supplier->evaluations ?? [] as $e)
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong>
                                    {{ optional($e->period_start)?->format('Y-m-d') ?? '-' }} →
                                    {{ optional($e->period_end)?->format('Y-m-d') ?? '-' }}
                                </strong>
                                <span class="badge bg-info">
                                    {{ __('pos.supplier_total_score') }} {{ $e->total_score ?? 0 }}
                                </span>
                            </div>
                            @if(($e->scores ?? collect())->count())
                                <ul class="small mt-2 mb-0">
                                    @foreach($e->scores as $s)
                                        <li>
                                            {{ optional($s->criterion)?->getTranslation('name', $loc) ?? '-' }}
                                            — {{ $s->score ?? '-' }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted">{{ __('pos.no_data') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div> {{-- row --}}

</div> {{-- supplier-show --}}
