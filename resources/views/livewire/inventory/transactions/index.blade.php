@can('inventory.stock_trx.view')
<div class="container-fluid px-3">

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

    <style>
        :root{
            --brand:#1a5490; --bg:#f7fafc; --card:#ffffff; --muted:#6b7280; --border:#e5e7eb;
            --radius:16px; --radius-sm:12px; --shadow:0 1px 3px rgba(0,0,0,.06); --shadow-md:0 12px 30px rgba(26,84,144,.12);
        }
        /* ===== Hero Header ===== */
        .hero{
            position:relative; overflow:hidden; border-radius:var(--radius); background:linear-gradient(135deg, #1a5490, #2c6fb8);
            color:#fff; padding:26px 22px; box-shadow:var(--shadow-md);
        }
        .hero .title{font-weight:800; letter-spacing:.3px}
        .hero .subtitle{opacity:.95}
        .hero .shine{
            position:absolute; inset:-40% -10% auto auto; width:380px; height:380px; border-radius:50%;
            background:radial-gradient(closest-side, rgba(255,255,255,.24), rgba(255,255,255,0));
            filter: blur(6px); transform: rotate(25deg);
        }

        /* ===== Card / Table ===== */
        .stylish-card{border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow)}
        .filters-col{position:sticky; top:84px}
        .toolbar{display:flex; gap:.6rem; align-items:center; flex-wrap:wrap}
        .badge-chip{display:inline-flex; align-items:center; gap:.35rem; padding:.25rem .6rem; background:#f8fafc; border:1px solid var(--border); border-radius:999px; font-size:.8rem; color:#374151}
        .table thead th{background:#f8f9fc; white-space:nowrap}
        .table td,.table th{vertical-align:middle}

        /* ===== Status badges ===== */
        .status-badge{font-weight:700; border:1px solid transparent}
        .status-draft{background:#eef2ff;color:#3730a3;border-color:rgba(55,48,163,.18)}
        .status-posted{background:#eff6ff;color:#1e40af;border-color:rgba(30,64,175,.18)}
        .status-cancelled{background:#fef2f2;color:#991b1b;border-color:rgba(153,27,27,.18)}
    </style>

    {{-- ===== HERO ===== --}}
    <div class="hero mb-3">
        <div class="shine"></div>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div class="title h4 mb-1 text-white">
                    <i class="mdi mdi-swap-horizontal-bold me-2 text-white"></i>{{ __('pos.trx_index_title') }}
                </div>
                <div class="subtitle small">{{ __('pos.trx_index_subtitle') }}</div>
            </div>
            <div class="toolbar">

                @can('inventory.stock_trx.manage')
                    <a href="{{ route('inv.trx.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-plus-circle-outline me-1"></i>{{ __('pos.trx_new') }}
                    </a>
                @endcan

                <div class="badge-chip">
                    <i class="mdi mdi-view-list"></i>
                    <span class="d-none d-sm-inline">{{ __('pos.per_page') }}</span>
                    <select class="form-select form-select-sm border-0" style="width:auto;background:transparent" wire:model="perPage">
                        <option>10</option><option>20</option><option>30</option><option>50</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== CONTENT ===== --}}
    <div class="row g-3">
        {{-- Filters (Sticky Right / RTL-friendly) --}}
        <div class="col-lg-3 order-lg-2">
            <div class="stylish-card p-3 filters-col">
                <div class="fw-bold mb-2"><i class="mdi mdi-filter-variant me-1"></i>{{ __('pos.filters') }}</div>

                <label class="form-label small text-muted mb-1">{{ __('pos.search') }}</label>
                <input type="text" class="form-control mb-2" placeholder="{{ __('pos.search_ph_trx') }}" wire:model.debounce.400ms="search">

                <label class="form-label small text-muted mb-1">{{ __('pos.type') }}</label>
                <select class="form-select mb-2" wire:model="type">
                    <option value="">{{ __('pos.all') }}</option>
                    @foreach($stockTrxTypes as $code)
                        <option value="{{ $code }}">{{ __('pos.stock_trx_type.' . $code) !== 'pos.stock_trx_type.' . $code ? __('pos.stock_trx_type.' . $code) : strtoupper($code) }}</option>
                    @endforeach
                </select>

                <label class="form-label small text-muted mb-1">{{ __('pos.status') }}</label>
                <select class="form-select mb-2" wire:model="status">
                    <option value="">{{ __('pos.all') }}</option>
                    <option value="draft">{{ __('pos.status_draft') }}</option>
                    <option value="posted">{{ __('pos.status_posted') }}</option>
                    <option value="cancelled">{{ __('pos.status_cancelled') }}</option>
                </select>

                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">{{ __('pos.date_from') }}</label>
                        <input type="date" class="form-control" wire:model="date_from">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">{{ __('pos.date_to') }}</label>
                        <input type="date" class="form-control" wire:model="date_to">
                    </div>
                </div>

                <label class="form-label small text-muted mt-2 mb-1">{{ __('pos.warehouse_any') }}</label>
                <select class="form-select" wire:model="warehouse_id">
                    <option value="">{{ __('pos.all') }}</option>
                    @foreach($warehouses as $w)
                        <option value="{{ $w->id }}">
                            {{ is_string($w->name) && str_starts_with($w->name,'{')
                                ? (json_decode($w->name,true)[app()->getLocale()] ?? json_decode($w->name,true)['ar'] ?? $w->name)
                                : $w->name }}
                        </option>
                    @endforeach
                </select>

                <div class="d-grid mt-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill">{{ __('pos.reset_filters') }}</button>
                </div>
            </div>
        </div>

        {{-- List --}}
        <div class="col-lg-9 order-lg-1">
            <div class="stylish-card">
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width:130px">{{ __('pos.trx_no') }}</th>
                                    <th style="width:120px">{{ __('pos.trx_date') }}</th>
                                    <th style="width:180px">{{ __('pos.trx_type') }}</th>
                                    <th>{{ __('pos.from_warehouse') }}</th>
                                    <th>{{ __('pos.to_warehouse') }}</th>
                                    <th class="text-center" style="width:120px">{{ __('pos.status') }}</th>
                                    <th style="width:160px">{{ __('pos.user') }}</th>
                                    <th style="width:170px">{{ __('pos.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $r)
                                    @php
                                        $from = $r->warehouseFrom->name ?? '—';
                                        $to   = $r->warehouseTo->name ?? '—';
                                        if (is_string($from) && strlen($from) && $from[0]==='{') {
                                            $a=json_decode($from,true)?:[];
                                            $from=$a[app()->getLocale()]??$a['ar']??$a['en']??$from;
                                        }
                                        if (is_string($to)   && strlen($to)   && $to[0]==='{') {
                                            $a=json_decode($to,true)?:[];
                                            $to=$a[app()->getLocale()]??$a['ar']??$a['en']??$to;
                                        }
                                        $typeLabel = __('pos.stock_trx_type.' . ($r->type ?? ''));
                                        $typeLabel = $typeLabel === 'pos.stock_trx_type.' . ($r->type ?? '') ? ($r->type ?? '') : $typeLabel;
                                    @endphp
                                    <tr wire:key="trx-{{ $r->id }}">
                                        <td class="fw-semibold">{{ $r->trx_no }}</td>
                                        <td>{{ \Illuminate\Support\Carbon::parse($r->trx_date)->format('Y-m-d') }}</td>
                                        <td>{{ $typeLabel }}</td>
                                        <td>{{ $from }}</td>
                                        <td>{{ $to }}</td>
                                        <td class="text-center">
                                            @php $st = $r->status; @endphp
                                            <span class="badge status-badge status-{{ $st }}">{{ __("pos.status_{$st}") }}</span>
                                        </td>
                                        <td>{{ $r->user->name ?? '—' }}</td>
                                        <td>
                                            <div class="btn-group">
                                                @can('inventory.stock_trx.manage')
                                                    <a href="{{ route('inv.trx.edit', $r->id) }}"
                                                       class="btn btn-sm btn-outline-primary"
                                                       title="{{ __('pos.edit') }}">
                                                        <i class="mdi mdi-pencil-outline"></i>
                                                    </a>

                                                    <a href="{{ route('inv.trx.create') }}?copy={{ $r->id }}"
                                                       class="btn btn-sm btn-outline-secondary"
                                                       title="{{ __('pos.copy') }}">
                                                        <i class="mdi mdi-content-copy"></i>
                                                    </a>

                                                    <div class="btn-group">
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-dark dropdown-toggle"
                                                                data-bs-toggle="dropdown"
                                                                title="{{ __('pos.change_status') }}">
                                                            <i class="mdi mdi-flag-variant-outline"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item" href="#"
                                                                   wire:click.prevent="changeStatus({{ $r->id }}, 'draft')">
                                                                    {{ __('pos.status_draft') }}
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="#"
                                                                   wire:click.prevent="changeStatus({{ $r->id }}, 'posted')">
                                                                    {{ __('pos.status_posted') }}
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item text-danger" href="#"
                                                                   wire:click.prevent="changeStatus({{ $r->id }}, 'cancelled')">
                                                                    {{ __('pos.status_cancelled') }}
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>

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
                                        <td colspan="8" class="text-center text-muted py-4">{{ __('pos.no_data') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="p-3">
                    {{ $rows->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    @once
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function confirmDelete(id) {
                Swal.fire({
                    title: '{{ __("pos.swal_delete_title") }}',
                    text: '{{ __("pos.swal_delete_text") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#0d6efd',
                    confirmButtonText: '{{ __("pos.swal_confirm") }}',
                    cancelButtonText: '{{ __("pos.swal_cancel") }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emit('deleteConfirmed', id);
                        Swal.fire('{{ __("pos.swal_deleted") }}','{{ __("pos.swal_deleted_text") }}','success');
                    }
                })
            }
        </script>
    @endonce
</div>
@endcan

@cannot('inventory.stock_trx.view')
    <div class="container mt-4">
        <div class="alert alert-warning shadow-sm rounded-3">
            <i class="mdi mdi-lock-outline me-2"></i>
            {{ __('inventory.no_permission_trx') ?? 'ليس لديك صلاحية لعرض حركات المخزون.' }}
        </div>
    </div>
@endcannot
