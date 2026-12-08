@php
    $loc = app()->getLocale();
    $purchases = $supplier->purchases ?? collect();
@endphp

<div class="supplier-show">
    @can('suppliers.view')

        {{-- 🎨 تنسيقات الهيدر الأزرق --}}
        <style>
            .supplier-hero {
                overflow: hidden;
                border-radius: 1.25rem
            }

            .supplier-hero-bg {
                position: relative;
                background: linear-gradient(135deg, #0d6efd, #1a5490);
                color: #fff;
            }

            .supplier-hero-bg::before,
            .supplier-hero-bg::after {
                content: "";
                position: absolute;
                border-radius: 50%;
                opacity: .15;
                pointer-events: none;
            }

            .supplier-hero-bg::before {
                width: 260px;
                height: 260px;
                background: #fff;
                top: -80px;
                right: -60px;
            }

            .supplier-hero-bg::after {
                width: 220px;
                height: 220px;
                background: #0dcaf0;
                bottom: -90px;
                left: -40px;
            }

            .supplier-hero-title {
                font-weight: 800;
                letter-spacing: .03em;
            }

            .supplier-hero-sub {
                opacity: .9;
            }

            .supplier-stat-chip {
                background: rgba(255, 255, 255, .12);
                border-radius: 999px;
                padding: .35rem .9rem;
                font-size: .85rem;
                backdrop-filter: blur(4px);
                border: 1px solid rgba(255, 255, 255, .25);
                display: inline-flex;
                align-items: center;
                gap: .25rem;
            }

            .supplier-hero-icon {
                width: 56px;
                height: 56px;
                border-radius: 18px;
                background: rgba(255, 255, 255, .15);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .supplier-hero-icon i {
                font-size: 28px;
            }
        </style>

        {{-- 🎯 هيدر صفحة المورد --}}
        <div class="card border-0 shadow-lg mb-4 supplier-hero">
            <div class="card-body supplier-hero-bg p-3 p-md-4">
                <div
                    class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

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
                                    {{ $supplier->status == 'active' ? __('pos.status_active') : __('pos.status_inactive') }}
                                </span>

                                <span class="supplier-stat-chip">
                                    <i class="mdi {{ $this->readyToBuy ? 'mdi-check-decagram' : 'mdi-alert' }}"></i>
                                    {{ $this->readyToBuy ? __('pos.supplier_ready_to_buy') : __('pos.supplier_not_ready_to_buy') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        @can('suppliers.view')
                            <a href="{{ route('suppliers.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm">
                                <i class="mdi mdi-arrow-left"></i> {{ __('pos.back_to_list') }}
                            </a>
                        @endcan
                        @can('suppliers.edit')
                            <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                class="btn btn-success rounded-pill px-4 shadow-sm">
                                <i class="mdi mdi-square-edit-outline"></i> {{ __('pos.btn_edit_supplier') }}
                            </a>
                        @endcan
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
                                <span class="badge {{ $supplier->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $supplier->status == 'active' ? __('pos.status_active') : __('pos.status_inactive') }}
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
                                        @if ($addr->is_default)
                                            <span
                                                class="badge bg-info">{{ __('pos.supplier_address_default_badge') }}</span>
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
                                    @if ($addr->postal_code)
                                        • {{ $addr->postal_code }}
                                    @endif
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
                                    @if ($c->is_primary)
                                        <span
                                            class="badge bg-primary">{{ __('pos.supplier_contact_primary_badge') }}</span>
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


            {{-- 🔽 فواتير المشتريات الخاصة بالمورد --}}
            <div>
                <div class="col-12">
                    <div class="card shadow-sm rounded-4">
                        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
                            <div>
                                <i class="mdi mdi-file-document-multiple-outline"></i>
                                فواتير المشتريات الخاصة بالمورد
                            </div>
                            <span class="badge bg-primary-subtle text-secondary fw-semibold">
                                إجمالي الفواتير: {{ $purchases->count() }}
                            </span>
                        </div>

                        <div class="card-body p-0">
                            @if ($purchases->isEmpty())
                                <div class="text-muted text-center py-4">
                                    لا توجد فواتير مسجلة لهذا المورد حتى الآن.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 80px">#</th>
                                                <th style="width: 140px">رقم الفاتورة</th>
                                                <th style="width: 130px">تاريخ الفاتورة</th>
                                                <th>المخزن</th>
                                                <th style="width: 120px">الحالة</th>
                                                <th style="width: 140px" class="text-end">الإجمالي</th>
                                                <th style="width: 160px" class="text-end">تاريخ التسجيل</th>
                                                <th style="width: 110px" class="text-end">إجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($purchases as $idx => $p)
                                                @php
                                                    $status = $p->status ?? 'draft';
                                                    $badgeClass = match ($status) {
                                                        'approved' => 'bg-info-subtle text-info',
                                                        'posted' => 'bg-success-subtle text-success',
                                                        'cancelled' => 'bg-danger-subtle text-danger',
                                                        default => 'bg-secondary-subtle text-secondary',
                                                    };
                                                @endphp
                                                <tr>
                                                    <td class="text-muted">#{{ $idx + 1 }}</td>
                                                    <td class="fw-semibold">{{ $p->purchase_no ?? $p->id }}</td>
                                                    <td>{{ $p->purchase_date ?? '-' }}</td>
                                                    <td>{{ optional($p->warehouse)->name ?? '-' }}</td>
                                                    <td>
                                                        <span class="badge rounded-pill {{ $badgeClass }}">
                                                            {{ enum_label($status) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end fw-semibold">
                                                        {{ number_format((float) ($p->grand_total ?? 0), 2) }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{ optional($p->created_at)->format('Y-m-d H:i') ?? '-' }}
                                                    </td>
                                                    <td class="text-end">
                                                        @can('purchases.view')
                                                            <a href="{{ route('purchases.show', $p->id) }}"
                                                                class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                                <i class="mdi mdi-eye-outline"></i>
                                                            </a>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    </div> {{-- /supplier-show --}}
