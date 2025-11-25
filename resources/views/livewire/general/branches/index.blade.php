<div class="page-wrap container-fluid px-3" dir="rtl">
        @can('settings.view')

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 small">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        .stylish-card{
            border:1px solid rgba(0,0,0,.06);
            border-radius:1.25rem;
            box-shadow:0 10px 25px rgba(15,23,42,.06);
        }
        .preview-chip{
            display:inline-flex;align-items:center;gap:.35rem;
            background:#f8f9fa;border:1px solid rgba(0,0,0,.06);
            border-radius:999px;padding:.25rem .6rem;font-size:.8rem;color:#6c757d
        }
        .page-title-wrap{
            border-radius:1.25rem;
            padding:.85rem 1.25rem;
            background:linear-gradient(120deg,#0d6efd0f,#1987540f);
            border:1px solid rgba(13,110,253,.12);
            margin-bottom:1rem;
        }
        .page-title-icon{
            width:40px;height:40px;border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            background:linear-gradient(135deg,#0d6efd,#198754);
            color:#fff;
            box-shadow:0 8px 18px rgba(13,110,253,.35);
        }
        .toolbar-card{
            border-radius:1.25rem;
            border:1px solid rgba(0,0,0,.04);
        }
        .toolbar-label{
            font-size:.8rem;
            font-weight:600;
            color:#64748b;
        }
        .table-header-sticky thead th{
            background:linear-gradient(90deg,#f8fafc,#eef2ff);
            font-size:.78rem;
            text-transform:uppercase;
            letter-spacing:.04em;
            border-bottom:1px solid rgba(148,163,184,.4) !important;
        }
        .table-header-sticky{
            margin-bottom:0;
        }
        .table-header-sticky tbody tr:hover{
            background:#f8fafc;
        }
        .badge-status-active{
            background:#dcfce7;
            color:#16a34a;
        }
        .badge-status-inactive{
            background:#e5e7eb;
            color:#4b5563;
        }
        .btn-pill-sm{
            border-radius:999px !important;
            padding-inline:0.9rem !important;
        }
    </style>

    {{-- ===== Page Title ===== --}}
    <div class="page-title-wrap d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <div class="page-title-icon">
                <i class="mdi mdi-office-building-outline mdi-20px"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold">
                    {{ __('branches.index_title') }}
                </h4>
                <div class="mt-1 small text-muted">
                    {{ __('branches.hint_search') }}
                </div>
            </div>
        </div>

        {{-- Preview chips (فلترة سريعة بشكل أنيق) --}}
        <div class="d-none d-md-flex align-items-center gap-2">
            @if($search)
                <span class="preview-chip">
                    <i class="mdi mdi-magnify"></i>
                    <span>{{ $search }}</span>
                </span>
            @endif

            @if($status !== '' && $status !== null)
                <span class="preview-chip">
                    <i class="mdi mdi-filter-outline"></i>
                    <span>
                        {{ $status == 1 ? __('branches.status_active') : __('branches.status_inactive') }}
                    </span>
                </span>
            @endif
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="card toolbar-card shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                {{-- Search --}}
                <div class="col-lg-3 col-md-6">
                    <label class="form-label mb-1 toolbar-label">
                        <i class="mdi mdi-magnify"></i> {{ __('branches.search') }}
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="mdi mdi-text-search-variant text-muted"></i>
                        </span>
                        <input type="text"
                               class="form-control border-start-0"
                               wire:model.debounce.400ms="search"
                               placeholder="{{ __('branches.ph_search') }}">
                    </div>
                    <small class="text-muted d-block mt-1">{{ __('branches.hint_search') }}</small>
                </div>

                {{-- Status filter --}}
                <div class="col-lg-3 col-md-6">
                    <label class="form-label mb-1 toolbar-label">
                        <i class="mdi mdi-toggle-switch"></i> {{ __('branches.filter_status') }}
                    </label>
                    <select class="form-select form-select-sm" wire:model="status">
                        <option value="">{{ __('branches.all') }}</option>
                        <option value="1">{{ __('branches.status_active') }}</option>
                        <option value="0">{{ __('branches.status_inactive') }}</option>
                    </select>
                </div>

                {{-- Per page --}}
                <div class="col-lg-2 col-md-4">
                    <label class="form-label mb-1 toolbar-label">
                        <i class="mdi mdi-format-list-numbered"></i> {{ __('branches.per_page') }}
                    </label>
                    <select class="form-select form-select-sm" wire:model="perPage">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                </div>

                {{-- New branch --}}
                <div class="col-lg-4 col-md-8 text-lg-end text-md-end text-start mt-2 mt-md-0">
                    <a href="{{ route('branches.create') }}"
                       class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-plus me-1"></i> {{ __('branches.btn_new_branch') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card rounded-4 shadow-sm stylish-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-header-sticky">
                <thead>
                    <tr>
                        <th style="width:80px">#</th>
                        <th>{{ __('branches.col_name') }}</th>
                        <th>{{ __('branches.col_address') }}</th>
                        <th style="width:110px">{{ __('branches.col_status') }}</th>
                        <th style="width:170px" class="text-end">{{ __('branches.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $r)
                        <tr>
                            <td class="text-muted small">#{{ $r->id }}</td>
                            <td class="fw-semibold">{{ $r->name }}</td>
                            <td>{{ $r->address }}</td>
                            <td>
                                @if($r->status)
                                    <span class="badge badge-status-active rounded-pill px-3 py-1">
                                        {{ __('branches.status_active') }}
                                    </span>
                                @else
                                    <span class="badge badge-status-inactive rounded-pill px-3 py-1">
                                        {{ __('branches.status_inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('branches.edit', $r->id) }}"
                                   class="btn btn-sm btn-outline-primary btn-pill-sm me-1">
                                    <i class="mdi mdi-pencil-outline me-1"></i>
                                    {{ __('branches.btn_edit') }}
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger btn-pill-sm"
                                        onclick="confirmDelete({{ $r->id }})">
                                    <i class="mdi mdi-trash-can-outline me-1"></i>
                                    {{ __('branches.btn_delete') }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="mdi mdi-database-off d-block mb-2" style="font-size:2rem"></i>
                                {{ __('branches.no_data') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                {{-- تقدر تسيبها فاضية أو تضيف ملخص لاحقاً --}}
            </div>
            <div>
                {{ $rows->links() }}
            </div>
        </div>
    </div>

    {{-- ✅ SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: @json(__('branches.sa_title')),
                text: @json(__('branches.sa_text')),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: @json(__('branches.sa_confirm')),
                cancelButtonText: @json(__('branches.sa_cancel'))
            }).then((result) => {
                if (result.isConfirmed) {
                    // ملاحظة: لازم الليسنر في الكومبوننت يكون اسمه 'deleteConfirmed'
                    Livewire.emit('deleteConfirmed', id);
                    Swal.fire(@json(__('branches.sa_done')), @json(__('branches.sa_done_text')), 'success');
                }
            });
        }
    </script>
    @endcan
</div>
