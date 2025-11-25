<div class="container-fluid">

    @can('customers.view')

    {{-- ✅ Alerts --}}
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

    @php
        $activeCount   = $customers->where('status','active')->count();
        $inactiveCount = $customers->where('status','inactive')->count();
    @endphp

    <style>
        .stylish-card{border:1px solid rgba(0,0,0,.06)}
        .badge-status{font-weight:700}
        .badge-status.active{background:#f0fdf4;color:#166534;border:1px solid rgba(22,101,52,.15)}
        .badge-status.inactive{background:#fef2f2;color:#991b1b;border:1px solid rgba(153,27,27,.15)}
        .toolbar{display:flex;gap:.5rem;align-items:center}
        .toolbar .btn{border-radius:9999px}
        .metric{border-radius:16px;border:1px solid rgba(0,0,0,.06);background:#fff;box-shadow:0 6px 18px rgba(13,110,253,.06)}
        .metric .v{font-size:1.25rem;font-weight:800}
        .metric .k{color:#6b7280}
        .table thead th{background:#f8f9fc;position:sticky;top:0;z-index:1}

        /* 🎯 هيدر أزرق احترافي (نفس تصميم الموردين) */
        .customers-hero {overflow:hidden;border-radius:1.25rem}
        .customers-hero-bg{
            position:relative;
            background:linear-gradient(135deg,#0d6efd,#1a5490);
            color:#fff;
        }
        .customers-hero-bg::before,
        .customers-hero-bg::after{
            content:"";
            position:absolute;
            border-radius:50%;
            opacity:.15;
            pointer-events:none;
        }
        .customers-hero-bg::before{
            width:260px;height:260px;
            background:#fff;
            top:-80px;right:-60px;
        }
        .customers-hero-bg::after{
            width:220px;height:220px;
            background:#0dcaf0;
            bottom:-90px;left:-40px;
        }
        .customers-hero-title{
            font-weight:800;
            letter-spacing:.03em;
        }
        .customers-hero-sub{
            opacity:.9;
        }
        .customers-stat-chip{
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
        .customers-hero-icon{
            width:56px;height:56px;
            border-radius:18px;
            background:rgba(255,255,255,.15);
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .customers-hero-icon i{
            font-size:28px;
        }
    </style>

    {{-- 🎯 الهيدر الأزرق للعملاء --}}
    <div class="card border-0 shadow-lg mb-4 customers-hero">
        <div class="card-body customers-hero-bg p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                <div class="d-flex align-items-start gap-3">
                    <div class="customers-hero-icon text-white">
                        <i class="mdi mdi-account-group-outline"></i>
                    </div>
                    <div>
                        <h3 class="mb-1 customers-hero-title text-white">
                            {{ __('pos.customers_index_title') }}
                        </h3>
                        <div class="customers-hero-sub small">
                            لوحة تحكم عملاء نقطة البيع – كود العميل، بيانات الاتصال، الدولة والحالة، في شاشة واحدة أنيقة.
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="customers-stat-chip">
                                <i class="mdi mdi-eye-outline"></i>
                                {{ __('pos.records_showing') ?? 'Showing' }}: {{ $customers->count() }}
                            </span>
                            <span class="customers-stat-chip">
                                <i class="mdi mdi-database-outline"></i>
                                {{ __('pos.records_total') ?? 'Total' }}: {{ $customers->total() }}
                            </span>
                            <span class="customers-stat-chip">
                                <i class="mdi mdi-check-circle-outline"></i>
                                {{ __('pos.status_active') }}: {{ $activeCount }}
                            </span>
                            <span class="customers-stat-chip">
                                <i class="mdi mdi-close-circle-outline"></i>
                                {{ __('pos.status_inactive') }}: {{ $inactiveCount }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 align-items-stretch">

                    @can('customers.manage')
                        <a href="{{ route('customers.create') }}" class="btn btn-light text-secondary rounded-pill px-4 shadow-sm">
                            <i class="mdi mdi-plus-circle-outline me-1"></i> {{ __('pos.customers_new') }}
                        </a>
                    @endcan

                    <div class="d-flex align-items-center bg-white bg-opacity-10 rounded-pill px-3 py-1 gap-2">
                        <div class="text-light small">{{ __('pos.per_page') }}</div>
                        <select class="form-select form-select-sm border-0 bg-transparent text-black"
                                style="width:auto" wire:model="perPage">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- 🔹 الكارت الرئيسي: الميتريكس + الفلاتر + الجدول --}}
    <div class="card shadow-sm rounded-4 stylish-card mb-4">
        <div class="card-body">

            {{-- Top metrics --}}
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <div class="metric p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="k">{{ __('pos.records_showing') ?? 'Showing' }}</div>
                            <div class="v">{{ $customers->count() }}</div>
                        </div>
                        <i class="mdi mdi-eye-outline fs-2 text-secondary"></i>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="k">{{ __('pos.records_total') ?? 'Total' }}</div>
                            <div class="v">{{ $customers->total() }}</div>
                        </div>
                        <i class="mdi mdi-database-outline fs-2 text-secondary"></i>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="metric p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="k">{{ __('pos.updated_at') }}</div>
                            <div class="v">{{ now()->format('Y-m-d H:i') }}</div>
                        </div>
                        <i class="mdi mdi-update fs-2 text-secondary"></i>
                    </div>
                </div>
            </div>

            {{-- Filters --}}
            <div class="row g-2 mb-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">{{ __('pos.search') }}</label>
                    <input type="text" class="form-control" placeholder="{{ __('pos.customers_search_ph') }}"
                           wire:model.debounce.400ms="search">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">{{ __('pos.status') }}</label>
                    <select class="form-select" wire:model="status">
                        <option value="">{{ __('pos.status_all') ?? __('pos.all') }}</option>
                        <option value="active">{{ __('pos.status_active') }}</option>
                        <option value="inactive">{{ __('pos.status_inactive') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">{{ __('pos.date_from') }}</label>
                    <input type="date" class="form-control" wire:model="date_from">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">{{ __('pos.date_to') }}</label>
                    <input type="date" class="form-control" wire:model="date_to">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-primary w-100" wire:click="$refresh">
                        <i class="mdi mdi-filter-outline"></i> {{ __('pos.refresh') }}
                    </button>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th style="width:120px">{{ __('pos.code') }}</th>
                            <th>{{ __('pos.name') ?? __('pos.name_ar') }}</th>
                            <th style="width:150px">{{ __('pos.phone') }}</th>
                            <th style="width:220px">{{ __('pos.email') }}</th>
                            <th style="width:120px">{{ __('pos.country') }}</th>
                            <th class="text-center" style="width:110px">{{ __('pos.status') }}</th>
                            <th style="width:170px">{{ __('pos.created_at') }}</th>
                            <th style="width:260px">{{ __('pos.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $r)
                            @php
                                $loc = app()->getLocale();
                                $nm  = is_array($r->name)
                                    ? ($r->name[$loc] ?? ($r->name['ar'] ?? $r->name['en'] ?? ''))
                                    : $r->name;
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $r->code }}</td>
                                <td>{{ $nm }}</td>
                                <td>{{ $r->phone ?: '—' }}</td>
                                <td>{{ $r->email ?: '—' }}</td>
                                <td>{{ $r->country ?: '—' }}</td>
                                <td class="text-center">
                                    <span class="badge badge-status {{ $r->status }}">
                                        {{ __('pos.status_'.$r->status) }}
                                    </span>
                                </td>
                                <td>{{ $r->created_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div class="btn-group">

                                        @can('customers.view')
                                            {{-- 👁 عرض بيانات العميل --}}
                                            <a href="{{ route('customers.show', $r->id) }}"
                                               class="btn btn-sm btn-outline-info"
                                               title="{{ __('pos.show') }}">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </a>
                                        @endcan

                                        @can('customers.view')
                                            {{-- 📅 جدول الزيارات --}}
                                            <a href="{{ route('customer_visits.index', $r->id) }}"
                                               class="btn btn-sm btn-outline-warning"
                                               title="جدول الزيارات">
                                                <i class="mdi mdi-calendar-clock"></i>
                                            </a>
                                        @endcan

                                        @can('customers.manage')
                                            <a href="{{ route('customers.edit', $r->id) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="{{ __('pos.edit') }}">
                                                <i class="mdi mdi-pencil-outline"></i>
                                            </a>
                                        @endcan

                                        @can('customers.manage')
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary"
                                                    wire:click="toggle({{ $r->id }})"
                                                    title="{{ __('pos.change_status') }}">
                                                <i class="mdi mdi-swap-horizontal"></i>
                                            </button>
                                        @endcan

                                        @can('customers.manage')
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="confirmDelete({{ $r->id }})"
                                                    title="{{ __('pos.delete') }}">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    {{ __('pos.no_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $customers->links() }}
            </div>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id){
            Swal.fire({
                title: '{{ __("pos.confirm_delete_title") }}',
                text: '{{ __("pos.confirm_delete_text") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: '{{ __("pos.confirm") }}',
                cancelButtonText: '{{ __("pos.cancel") }}'
            }).then((r)=>{
                if(r.isConfirmed){
                    Livewire.emit('deleteConfirmed', id);
                    Swal.fire('{{ __("pos.deleted") }}','{{ __("pos.deleted_ok") }}','success');
                }
            });
        }
    </script>

    @endcan
</div>
