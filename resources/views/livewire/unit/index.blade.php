<div class="livewire-root">
<div class="page-wrap">
    {{-- ✅ Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3 soft-alert">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🏷️ Header --}}
    <div class="card rounded-4 border-0 shadow-sm mb-3 units-hero-card">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon d-inline-flex align-items-center justify-content-center">
                    <i class="mdi mdi-ruler-square"></i>
                </div>
                <div>
                    <h4 class="mb-1 fw-bold hero-title">
                        {{ trans_or('units.index_title', 'إدارة الوحدات') }}
                    </h4>
                    <div class="text-muted small">
                        {{ trans_or('units.index_subtitle', 'تعريف وتعديل وحذف الوحدات') }}
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('units.create') }}"
                   class="btn btn-success rounded-pill px-4 shadow-sm btn-add-unit">
                    <i class="mdi mdi-plus"></i>
                    {{ trans_or('units.btn_new', 'وحدة جديدة') }}
                </a>
            </div>
        </div>
    </div>

    {{-- 🔍 Filters --}}
    <div class="card shadow-sm rounded-4 mb-3 stylish-card">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                {{-- الحالة --}}
                <div class="col-md-5">
                    <label class="form-label mb-1 fw-semibold">
                        <i class="mdi mdi-toggle-switch"></i>
                        {{ trans_or('units.filter_status', 'الحالة') }}
                    </label>
                    <select class="form-select form-select-sm rounded-pill soft-input" wire:model="status">
                        <option value="">{{ trans_or('units.all', 'الكل') }}</option>
                        <option value="active">{{ trans_or('units.status_active', 'نشطة') }}</option>
                        <option value="inactive">{{ trans_or('units.status_inactive', 'غير نشطة') }}</option>
                    </select>
                    <small class="text-muted d-block mt-1">
                        {{ trans_or('units.status_hint', 'اختر لعرض الوحدات النشطة فقط أو غير النشطة') }}
                    </small>
                </div>

                {{-- عدد الصفوف --}}
                <div class="col-md-3">
                    <label class="form-label mb-1 fw-semibold">
                        <i class="mdi mdi-format-list-numbered"></i>
                        {{ trans_or('units.per_page', 'لكل صفحة') }}
                    </label>
                    <select class="form-select form-select-sm rounded-pill soft-input" wire:model="perPage">
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <small class="text-muted d-block mt-1">
                        {{ trans_or('units.per_page_hint', 'اختر عدد عرض الوحدات') }}
                    </small>
                </div>

                {{-- زر مسح الفلاتر --}}
                <div class="col-md-4 text-md-end">
                    <button type="button"
                            class="btn btn-outline-secondary rounded-pill px-4 shadow-sm btn-clear-filters"
                            wire:click="resetFilters">
                        <i class="mdi mdi-filter-remove-outline"></i>
                        {{ trans_or('units.clear_filters', 'مسح الفلاتر') }}
                    </button>
                </div>
            </div>

            {{-- ملخص الفلاتر --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3  text-muted filters-summary">
                <div class="d-flex align-items-center gap-2">
                    <span class="chip-label">
                        <i class="mdi mdi-filter-outline me-1"></i>
                        {{ trans_or('units.filter_status', 'الحالة') }}:
                    </span>
                    <span class="chip-value">
                        @if($status === 'active')
                            {{ trans_or('units.status_active', 'نشطة') }}
                        @elseif($status === 'inactive')
                            {{ trans_or('units.status_inactive', 'غير نشطة') }}
                        @else
                            {{ trans_or('units.all', 'الكل') }}
                        @endif
                    </span>
                </div>

                <span class="ms-auto">
                    <span class="badge bg-primary-subtle text-success rounded-pill px-3 py-2 total-badge">
                        <i class="mdi mdi-counter me-1"></i>
                        {{ $units->total() }}
                    </span>
                </span>
            </div>
        </div>
    </div>

    {{-- 🧾 Table --}}
    <div class="card shadow-sm rounded-4 stylish-card">
        <div class="table-responsive">
            <table class="table table-hover table-borderless align-middle mb-0 pretty-table">
                <thead class="table-light sticky-header">
                    <tr>
                        <th class="w-1 text-muted small">#</th>
                        <th class="small">{{ trans_or('units.col_name', 'الاسم') }}</th>
                        <th class="small">{{ trans_or('units.col_status', 'الحالة') }}</th>
                        <th class="text-end w-1 small">{{ trans_or('units.col_actions', 'إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $locale = app()->getLocale(); @endphp

                    @forelse($units as $u)
                        @php
                            $name = is_array($u->name)
                                ? ($u->name[$locale] ?? ($u->name['ar'] ?? ($u->name['en'] ?? '')))
                                : $u->name;
                        @endphp
                        <tr class="row-unit">
                            <td class="text-muted small fw-600">{{ $u->id }}</td>

                            {{-- الاسم --}}
                            <td class="text-truncate" style="max-width: 260px;" title="{{ $name }}">
                                <span class="fw-semibold">{{ $name }}</span>
                            </td>

                            {{-- الحالة --}}
                            <td>
                                <span class="badge rounded-pill px-3 py-2 status-pill
                                    {{ $u->status === 'active'
                                        ? 'status-pill-active'
                                        : 'status-pill-inactive' }}">
                                    {{ $u->status === 'active'
                                        ? trans_or('units.status_active', 'نشطة')
                                        : trans_or('units.status_inactive', 'غير نشطة') }}
                                </span>
                            </td>

                            {{-- الإجراءات --}}
                            <td class="text-end">
                                <div class="btn-group btn-group-sm gap-1">
                                    <button class="btn btn-outline-secondary rounded-pill action-btn"
                                            wire:click="toggleStatus({{ $u->id }})"
                                            data-bs-toggle="tooltip"
                                            title="{{ trans_or('units.toggle_status', 'تغيير الحالة') }}">
                                        <i class="mdi mdi-toggle-switch"></i>
                                    </button>

                                    <a href="{{ route('units.edit', $u->id) }}"
                                       class="btn btn-primary rounded-pill action-btn"
                                       data-bs-toggle="tooltip"
                                       title="{{ trans_or('units.btn_edit', 'تعديل') }}">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>

                                    <button type="button"
                                            onclick="confirmUnitDelete({{ $u->id }})"
                                            class="btn btn-danger rounded-pill action-btn"
                                            data-bs-toggle="tooltip"
                                            title="{{ trans_or('units.btn_delete', 'حذف') }}">
                                        <i class="mdi mdi-delete-outline"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="py-5 text-center text-muted">
                                    <i class="mdi mdi-ruler-square fs-1 d-block mb-2"></i>
                                    {{ trans_or('units.no_data', 'لا توجد وحدات مسجلة حالياً') }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($units->count())
            <div class="card-body d-flex justify-content-between align-items-center small text-muted">
                <div>
                    <i class="mdi mdi-information-outline me-1"></i>
                    {{ $units->firstItem() }}–{{ $units->lastItem() }} / {{ $units->total() }}
                </div>
                <div class="pagination-wrap">
                    {{ $units->onEachSide(1)->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

{{-- ✅ SweetAlert2 --}}
<script>
    function confirmUnitDelete(id) {
        Swal.fire({
            title: '{{ __("units.alert_title") ?? "تحذير" }}',
            text: '{{ __("units.alert_text") ?? "هل أنت متأكد من حذف هذه الوحدة؟ لا يمكن التراجع عن هذا الإجراء" }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#0d6efd',
            confirmButtonText: '{{ __("units.alert_confirm") ?? "نعم، احذف" }}',
            cancelButtonText: '{{ __("units.alert_cancel") ?? "إلغاء" }}'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.emit('deleteConfirmed', id);
                Swal.fire(
                    '{{ __("units.deleted") ?? "تم الحذف" }}',
                    '{{ __("units.msg_deleted_ok") ?? "تم حذف الوحدة بنجاح" }}',
                    'success'
                );
            }
        })
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.bootstrap) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
        }
    });
</script>

<style>
    .soft-alert{
        border-radius: 999px;
        border: 1px solid rgba(25,135,84,.18);
        background: linear-gradient(90deg,#e7f9f0,#f5fff9);
    }

    .units-hero-card{
        background: radial-gradient(circle at top right, #e3f2ff 0, #f9fbff 35%, #ffffff 100%);
    }

    .hero-icon{
        width: 52px;
        height: 52px;
        border-radius: 18px;
        background: linear-gradient(135deg,#0d6efd1a,#0d6efd21);
        color:#0d6efd;
        font-size: 26px;
        box-shadow: 0 8px 18px rgba(13,110,253,.12);
    }

    .hero-title{
        letter-spacing:.2px;
    }

    .btn-add-unit{
        font-weight:600;
    }

    .stylish-card{
        border:1px solid rgba(15,23,42,.06);
        background:#ffffff;
    }

    .soft-input{
        border-radius:999px;
        border-color:rgba(148,163,184,.5);
        font-size:.875rem;
    }
    .soft-input:focus{
        border-color:#0d6efd;
        box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
    }

    .filters-summary .chip-label{
        font-weight:600;
    }
    .filters-summary .chip-value{
        border-radius:999px;
        background:#f3f4f6;
        padding:.15rem .75rem;
    }

    .total-badge{
        font-weight:600;
        box-shadow:0 4px 12px rgba(13,110,253,.18);
    }

    .pretty-table thead.sticky-header th{
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8fafc;
        border-bottom: 1px solid rgba(148,163,184,.35);
    }

    .pretty-table tbody tr.row-unit:hover{
        background: rgba(13,110,253,.03);
    }

    .w-1{ width:1%; white-space:nowrap; }

    .status-pill{
        font-size:.78rem;
        border:1px solid transparent;
    }
    .status-pill-active{
        background:#d1e7dd !important;
        color:#0f5132 !important;
        border-color:#a3cfbb;
    }
    .status-pill-inactive{
        background:#e2e3e5 !important;
        color:#41464b !important;
        border-color:#c4c8cb;
    }

    .action-btn{
        min-width: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .pagination-wrap nav > div > span,
    .pagination-wrap nav ul{
        margin-bottom:0;
    }

    @media (max-width: 767.98px){
        .pagination-wrap{
            width:100%;
            display:flex;
            justify-content:center;
            margin-top:.5rem;
        }
    }
</style>
</div>
