<div class="page-wrap">
            @can('categories.view')

    {{-- ✅ Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🏷️ Page Header (عنوان مترجم) --}}
    <div class="card border-0 rounded-4 shadow-sm mb-3 stylish-card">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-1 fw-bold page-title-icon">
                    <i class="mdi mdi-shape-outline me-2"></i> {{ __('pos.nav_categories_sub') }}
                </h4>
                <div class="text-muted small">
                    {{ __('pos.categories_index_sub') }}
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('product.manage') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                    <i class="mdi mdi-arrow-left"></i> {{ __('pos.btn_back') }}
                </a>
                <a href="{{ route('categories.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                    <i class="mdi mdi-plus"></i> {{ __('pos.category_create_title') }}
                </a>
            </div>
        </div>
    </div>

    {{-- 🔹 Filters --}}
    <div class="card shadow-sm rounded-4 mb-2 stylish-card">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label mb-1">
                        <i class="mdi mdi-magnify"></i> {{ __('pos.search') }}
                    </label>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search"
                           placeholder="{{ __('pos.ph_search_category') }}">
                    <small class="text-muted">{{ __('pos.hint_search_category') }}</small>
                </div>

                <div class="col-md-3">
                    <label class="form-label mb-1">
                        <i class="mdi mdi-toggle-switch"></i> {{ __('pos.filter_status') }}
                    </label>
                    <select class="form-select" wire:model="status">
                        <option value="">{{ __('pos.all') }}</option>
                        <option value="active">{{ __('pos.status_active') }}</option>
                        <option value="inactive">{{ __('pos.status_inactive') }}</option>
                    </select>
                    <small class="text-muted">{{ __('pos.hint_status') }}</small>
                </div>

                <div class="col-md-4 text-end">
                    <button class="btn btn-light rounded-pill px-3 shadow-sm"
                            wire:click="$set('search','');$set('status','')">
                        <i class="mdi mdi-filter-remove-outline"></i> {{ __('pos.clear_filters') }}
                    </button>
                </div>
            </div>

            {{-- Filter chips summary --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 small text-muted filters-summary">
                <span><i class="mdi mdi-dots-grid me-1"></i>{{ __('pos.search') }}:</span>
                <span class="chip-light">{{ $search ?: '—' }}</span>

                <span class="ms-2">{{ __('pos.filter_status') }}:</span>
                <span class="chip-light">
                    {{ $status ? __($status=='active' ? 'pos.status_active' : 'pos.status_inactive') : __('pos.all') }}
                </span>

                <span class="ms-auto">
                    <span class="badge bg-primary-subtle text-primary rounded-pill">
                        <i class="mdi mdi-counter me-1"></i>{{ $rows->total() }}
                    </span>
                </span>
            </div>
        </div>
    </div>

    {{-- 🧾 Table --}}
    <div class="card shadow-sm rounded-4 stylish-card">
        <div class="table-responsive">
            <table class="table table-hover table-borderless align-middle mb-0 pretty-table">
                <thead class="table-light">
                    <tr>
                        <th class="w-1">#</th>
                        <th>{{ __('pos.name') }}</th>
                        <th>{{ __('pos.description') }}</th>
                        <th class="w-1">{{ __('pos.status') }}</th>
                        <th class="text-end w-1">{{ __('pos.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td class="text-muted">{{ $row->id }}</td>

                            <td class="text-truncate" title="{{ $row->getTranslation('name', app()->getLocale()) }}">
                                {{ $row->getTranslation('name', app()->getLocale()) }}
                            </td>

                            <td class="text-truncate" style="max-width: 420px;"
                                title="{{ $row->hasTranslation('description') ? $row->getTranslation('description', app()->getLocale()) : ($row->description ?? '-') }}">
                                {{ $row->hasTranslation('description') ? $row->getTranslation('description', app()->getLocale()) : ($row->description ?? '-') }}
                            </td>

                            <td>
                                <span class="badge status-pill {{ $row->status=='active' ? 'status-active' : 'status-inactive' }}">
                                    {{ $row->status=='active' ? __('pos.status_active') : __('pos.status_inactive') }}
                                </span>
                            </td>

                            <td class="text-end">
                                <div class="btn-group actions-group">
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill m-1"
                                            wire:click="toggleStatus({{ $row->id }})" data-bs-toggle="tooltip"
                                            title="{{ __('pos.toggle_status') }}">
                                        <i class="mdi mdi-toggle-switch"></i>
                                    </button>
                                    <a href="{{ route('categories.edit', $row->id) }}"
                                       class="btn btn-primary btn-sm rounded-pill m-1" data-bs-toggle="tooltip"
                                       title="{{ __('pos.btn_edit') }}">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>
                                    <button onclick="confirmDelete({{ $row->id }})"
                                            class="btn btn-danger btn-sm rounded-pill m-1" data-bs-toggle="tooltip"
                                            title="{{ __('pos.btn_delete') }}">
                                        <i class="mdi mdi-delete-outline"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="py-5 text-center text-muted">
                                    <i class="mdi mdi-shape-outline fs-1 d-block mb-2"></i>
                                    {{ __('pos.no_data') }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination footer --}}
        <div class="card-body d-flex justify-content-between align-items-center table-footer">
            <div class="small text-muted">
                <i class="mdi mdi-information-outline"></i>
                {{ $rows->firstItem() }}–{{ $rows->lastItem() }} / {{ $rows->total() }}
            </div>
            <div>
                {{ $rows->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
    @endcan
</div>

{{-- ✅ SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: '{{ __("pos.alert_title") }}',
            text: '{{ __("pos.alert_text") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#0d6efd',
            confirmButtonText: '{{ __("pos.alert_confirm") }}',
            cancelButtonText: '{{ __("pos.alert_cancel") }}'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.emit('deleteConfirmed', id);
                Swal.fire('{{ __("pos.deleted") }}', '{{ __("pos.msg_deleted_ok") }}', 'success');
            }
        })
    }

    // تفعيل الـ Tooltips إن وُجد Bootstrap
    document.addEventListener('DOMContentLoaded', () => {
        if (window.bootstrap) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
        }
    });
</script>

{{-- 🎨 Styles --}}
<style>
    .page-wrap{
        max-width:100%;
        padding:.25rem;
    }

    .page-title-icon{
        color:#1a5490;
        letter-spacing:.2px;
    }

    .stylish-card{
        border:1px solid rgba(15,23,42,.06);
        box-shadow:
            0 8px 24px rgba(15,23,42,.05),
            0 1px 1px rgba(15,23,42,.03);
    }

    .stylish-card .card-body{
        padding:14px 18px;
    }

    /* لابيل الفلاتر */
    .page-wrap .form-label{
        font-size:.85rem;
        font-weight:600;
        color:#334155;
    }

    .page-wrap .form-control,
    .page-wrap .form-select{
        border-radius:999px;
        font-size:.9rem;
    }
    .page-wrap .form-control:focus,
    .page-wrap .form-select:focus{
        border-color:#93c5fd;
        box-shadow:0 0 0 3px rgba(59,130,246,.15);
    }

    /* ملخص الفلاتر كـ chips */
    .filters-summary{
        border-top:1px dashed #e5e7eb;
        margin-top:1rem!important;
        padding-top:.4rem;
    }
    .chip-light{
        display:inline-flex;
        align-items:center;
        padding:.1rem .6rem;
        border-radius:999px;
        background:#f8fafc;
        border:1px solid #e5e7eb;
        font-size:.78rem;
        color:#475569;
    }

    /* جدول أنيق */
    .pretty-table thead th{
        position: sticky;
        top: 0;
        z-index: 1;
        background: #f9fafb;
        border-bottom: 1px solid rgba(148,163,184,.4);
        font-size:.78rem;
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:.04em;
        color:#6b7280;
    }

    .pretty-table tbody td{
        padding:.55rem .75rem;
        font-size:.9rem;
        vertical-align:middle;
    }

    .table-hover tbody tr:hover{
        background:rgba(26,84,144,.04);
    }

    .pretty-table tbody tr:nth-child(even){
        background:#fcfdff;
    }

    .w-1{ width:1%; white-space:nowrap; }

    /* Badges للحالة */
    .status-pill{
        border-radius:999px;
        padding:.22rem .7rem;
        font-size:.8rem;
        display:inline-flex;
        align-items:center;
        gap:.25rem;
    }
    .status-active{
        background:#dcfce7;
        color:#166534;
        border:1px solid #bbf7d0;
    }
    .status-inactive{
        background:#e5e7eb;
        color:#374151;
        border:1px solid #d1d5db;
    }

    /* أزرار الإجراءات */
    .actions-group .btn{
        min-width:32px;
        box-shadow:0 1px 2px rgba(15,23,42,.06);
    }

    /* فوتر الجدول */
    .table-footer{
        border-top:1px solid #e5e7eb;
        background:#f9fafb;
        border-radius:0 0 1.2rem 1.2rem;
    }

    @media (max-width: 768px){
        .page-wrap .card-body.d-flex.align-items-center.justify-content-between.flex-wrap.gap-2{
            flex-direction:column;
            align-items:flex-start;
            gap:.6rem;
        }
        .page-wrap .d-flex.gap-2{
            flex-wrap:wrap;
        }
    }
</style>
