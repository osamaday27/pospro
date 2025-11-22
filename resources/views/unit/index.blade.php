<div class="page-wrap">

    {{-- ✅ Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🏷️ Page Header --}}
    <div class="card border-0 rounded-4 shadow-sm mb-3 stylish-card">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-1 fw-bold">
                    <i class="mdi mdi-ruler-square me-2"></i> {{ __('units.index_title') }}
                </h4>
                <div class="text-muted small">
                    {{ __('units.index_subtitle') }}
                </div>
            </div>
            <div class="d-flex gap-2">
                @if (Route::has('units.create'))
                    <a href="{{ route('units.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-plus"></i> {{ __('units.btn_new') }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- 🔹 Filters (من غير search) --}}
    <div class="card shadow-sm rounded-4 mb-2 stylish-card">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                {{-- فلتر الحالة --}}
                <div class="col-md-4">
                    <label class="form-label mb-1">
                        <i class="mdi mdi-toggle-switch"></i> {{ __('units.filter_status') }}
                    </label>
                    <select class="form-select" wire:model="status">
                        <option value="">{{ __('units.all') }}</option>
                        <option value="active">{{ __('units.status_active') }}</option>
                        <option value="inactive">{{ __('units.status_inactive') }}</option>
                    </select>
                    <small class="text-muted">{{ __('units.status_hint') }}</small>
                </div>

                <div class="col-md-8 text-end">
                    <button type="button"
                            class="btn btn-light rounded-pill px-3 shadow-sm"
                            wire:click="resetFilters">
                        <i class="mdi mdi-filter-remove-outline"></i> {{ __('units.btn_clear_filters') }}
                    </button>
                </div>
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
                        <th>{{ __('units.col_name') }}</th>
                        <th>{{ __('units.col_description') }}</th>
                        <th class="w-1">{{ __('units.col_status') }}</th>
                        <th class="text-end w-1">{{ __('units.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $locale = app()->getLocale(); @endphp

                    @forelse($units as $u)
                        <tr>
                            <td class="text-muted">{{ $u->id }}</td>

                            {{-- الاسم متعدد اللغات --}}
                            <td class="text-truncate"
                                title="{{ $u->getTranslation('name', $locale) }}">
                                {{ $u->getTranslation('name', $locale) }}
                            </td>

                            {{-- الوصف --}}
                            <td class="text-truncate" style="max-width: 420px;"
                                title="{{ $u->hasTranslation('description')
                                            ? $u->getTranslation('description', $locale)
                                            : ($u->description ?? '-') }}">
                                {{ $u->hasTranslation('description')
                                    ? $u->getTranslation('description', $locale)
                                    : ($u->description ?? '-') }}
                            </td>

                            {{-- الحالة --}}
                            <td>
                                <span class="badge rounded-pill px-3
                                    {{ $u->status === 'active'
                                        ? 'bg-success-subtle text-success'
                                        : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $u->status === 'active'
                                        ? __('units.status_active')
                                        : __('units.status_inactive') }}
                                </span>
                            </td>

                            {{-- الإجراءات --}}
                            <td class="text-end">
                                <div class="btn-group">
                                    {{-- Toggle status --}}
                                    <button type="button"
                                            class="btn btn-outline-secondary btn-sm rounded-pill m-1"
                                            wire:click="toggleStatus({{ $u->id }})"
                                            data-bs-toggle="tooltip"
                                            title="{{ __('units.toggle_status') }}">
                                        <i class="mdi mdi-toggle-switch"></i>
                                    </button>

                                    {{-- Edit --}}
                                    @if (Route::has('units.edit'))
                                        <a href="{{ route('units.edit', $u->id) }}"
                                           class="btn btn-primary btn-sm rounded-pill m-1"
                                           data-bs-toggle="tooltip"
                                           title="{{ __('units.btn_edit') }}">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                    @endif

                                    {{-- Delete --}}
                                    <button type="button"
                                            onclick="confirmUnitDelete({{ $u->id }})"
                                            class="btn btn-danger btn-sm rounded-pill m-1"
                                            data-bs-toggle="tooltip"
                                            title="{{ __('units.btn_delete') }}">
                                        <i class="mdi mdi-delete-outline"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="py-5 text-center text-muted">
                                    <i class="mdi mdi-ruler-square fs-1 d-block mb-2"></i>
                                    {{ __('units.no_data') }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                <i class="mdi mdi-information-outline"></i>
                @if($units->total())
                    {{ $units->firstItem() }}–{{ $units->lastItem() }} / {{ $units->total() }}
                @else
                    0 / 0
                @endif
            </div>
            <div>
                {{ $units->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmUnitDelete(id) {
        Swal.fire({
            title: '{{ __("units.alert_title") }}',
            text: '{{ __("units.alert_text") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#0d6efd',
            confirmButtonText: '{{ __("units.alert_confirm") }}',
            cancelButtonText: '{{ __("units.alert_cancel") }}'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.emit('deleteConfirmed', id);
                Swal.fire(
                    '{{ __("units.deleted") }}',
                    '{{ __("units.msg_deleted_ok") }}',
                    'success'
                );
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.bootstrap) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
        }
    });
</script>

<style>
    .stylish-card{ border:1px solid rgba(0,0,0,.06); }

    .pretty-table thead th{
        position: sticky;
        top: 0;
        z-index: 1;
        background: var(--bs-light, #f8f9fa);
        border-bottom: 1px solid rgba(0,0,0,.06);
    }

    .table-hover tbody tr:hover{
        background: rgba(13,110,253,.03);
    }

    .w-1{ width: 1%; white-space: nowrap; }

    .bg-success-subtle{ background:#d1e7dd !important; color:#0f5132 !important; }
    .bg-secondary-subtle{ background:#e2e3e5 !important; color:#41464b !important; }
</style>
