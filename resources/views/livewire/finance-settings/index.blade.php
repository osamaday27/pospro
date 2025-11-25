{{-- resources/views/livewire/finance_settings/index.blade.php --}}
@canany(['finance.settings.view','finance.settings.manage'])
<div>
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
        :root {
            --blue1: #0e9ffd;
            --blue2: #1a6dff;
            --soft-border: rgba(0, 0, 0, .06);
            --muted: #6c757d;
            --chip: #f8f9fa;
        }
        .pos-ribbon{background:linear-gradient(135deg,var(--blue1),var(--blue2));border-radius:1.25rem;padding:.9rem 1rem;color:#fff;box-shadow:0 6px 18px rgba(26,109,255,.15);display:flex;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1rem}
        .pos-ribbon .title{font-weight:700;letter-spacing:.3px;display:flex;align-items:center;gap:.5rem}
        .pill-btn{border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;padding:.45rem .9rem;font-weight:600;backdrop-filter:blur(2px)}
        .pill-btn:hover{background:rgba(255,255,255,.25);color:#fff}
        .pill-badge{border-radius:999px;background:#fff;color:var(--blue2);padding:.35rem .8rem;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.08)}
        .stylish-card{border:1px solid var(--soft-border);border-radius:1.25rem}
        .card-header.soft{background:#fff;border-bottom:1px solid var(--soft-border);border-top-left-radius:1.25rem;border-top-right-radius:1.25rem;padding:.85rem 1rem;font-weight:700;color:var(--muted)}
        .filters .form-label{font-weight:600}
        .soft-input,.soft-select{border:1px solid var(--soft-border);border-radius:.9rem}
        .soft-input:focus,.soft-select:focus{border-color:#9ec5fe;box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        .table td,.table th{vertical-align:middle}
        .soft-badge{font-size:.75rem}
    </style>

    {{-- الشريط العلوي --}}
    <div class="pos-ribbon">
        <div class="title">
            <i class="mdi mdi-warehouse-cog"></i>
            {{ __('pos.finset_title') }}
            <span class="pill-badge">{{ now()->format('d-m-Y') }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('finance.settings.manage')
                <a href="{{ route('finance_settings.create') }}" class="pill-btn">
                    <i class="mdi mdi-plus"></i> {{ __('pos.btn_new') }}
                </a>
            @endcan
            <button type="button" class="pill-btn" wire:click="$refresh">
                <i class="mdi mdi-refresh"></i> {{ __('pos.reload') ?? 'تحديث' }}
            </button>
        </div>
    </div>

    <div class="card rounded-4 shadow-sm stylish-card">
        <div class="card-header soft d-flex align-items-center justify-content-between">
            <span><i class="mdi mdi-view-list-outline me-1"></i> {{ __('pos.listing') ?? 'عرض الإعدادات' }}</span>
        </div>

        <div class="card-body">
            {{-- Filters --}}
            <div class="row g-2 filters mb-3">
                <div class="col-lg-3">
                    <label class="form-label"><i class="mdi mdi-magnify me-1"></i>{{ __('pos.search') ?? 'بحث' }}</label>
                    <input type="text" class="form-control soft-input" placeholder="{{ __('pos.search') ?? 'بحث...' }}" wire:model.debounce.500ms="q">
                </div>

                <div class="col-lg-2">
                    <label class="form-label">{{ __('pos.finset_cashbox_type') }}</label>
                    <select class="form-select soft-select" wire:model="type">
                        <option value="all">{{ __('pos.all') }}</option>
                        <option value="main">{{ __('pos.finset_cashbox_type_main') }}</option>
                        <option value="sub">{{ __('pos.finset_cashbox_type_sub') }}</option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">{{ __('pos.finset_is_available') }}</label>
                    <select class="form-select soft-select" wire:model="available">
                        <option value="all">{{ __('pos.all') }}</option>
                        <option value="1">{{ __('pos.enabled') }}</option>
                        <option value="0">{{ __('pos.disabled') }}</option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">{{ __('pos.trashed') ?? 'المحذوف' }}</label>
                    <select class="form-select soft-select" wire:model="trashed">
                        <option value="active">{{ __('pos.active_only') ?? 'النشطة فقط' }}</option>
                        <option value="with">{{ __('pos.with_trashed') ?? 'مع المحذوف' }}</option>
                        <option value="only">{{ __('pos.only_trashed') ?? 'المحذوف فقط' }}</option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">{{ __('pos.per_page') ?? 'لكل صفحة' }}</label>
                    <select class="form-select soft-select" wire:model="perPage">
                        <option>10</option>
                        <option>15</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                </div>

                <div class="col-lg-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100 rounded-pill" wire:click="clearFilters">
                        <i class="mdi mdi-broom"></i>
                    </button>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px">
                                <a href="#" wire:click.prevent="setSort('id')" class="text-decoration-none">
                                    # @if ($sortField === 'id')
                                        <i class="mdi mdi-chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="#" wire:click.prevent="setSort('name')" class="text-decoration-none">
                                    {{ __('pos.finset_name_ar') }} / {{ __('pos.finset_name_en') }}
                                    @if ($sortField === 'name')
                                        <i class="mdi mdi-chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th style="width:160px">{{ __('pos.finset_currency') }}</th>
                            <th style="width:140px">{{ __('pos.finset_cashbox_type') }}</th>
                            <th style="width:160px">{{ __('pos.finset_is_available') }}</th>
                            <th style="width:140px">{{ __('pos.finset_return_window_days') }}</th>
                            <th style="width:160px">{{ __('pos.finset_next_return_number') }}</th>
                            <th style="width:180px">
                                <a href="#" wire:click.prevent="setSort('updated_at')" class="text-decoration-none">
                                    {{ __('Updated') ?? 'آخر تحديث' }}
                                    @if ($sortField === 'updated_at')
                                        <i class="mdi mdi-chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th class="text-end" style="width:160px">{{ __('pos.col_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            @php
                                $locale = app()->getLocale();
                                $displayName = $row->getTranslation('name', $locale)
                                    ?: ($locale === 'ar' ? $row->getTranslation('name', 'en') : $row->getTranslation('name', 'ar'));
                                $curCode = optional($row->currency)->code ?? '';
                                $curSymbol = optional($row->currency)->symbol ?? '';
                                $currencyLabel = $curCode ? $curCode . ($curSymbol ? " ($curSymbol)" : '') : ($row->currency_id ?? '—');
                            @endphp
                            <tr @if ($row->trashed()) class="table-danger" @endif wire:key="row-{{ $row->id }}">
                                <td>{{ $row->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $displayName }}</div>
                                    <div class="text-muted small">
                                        <span class="me-2"><i class="mdi mdi-format-letter-matches"></i> {{ $row->receipt_prefix }}</span>
                                    </div>
                                </td>
                                <td>{{ $currencyLabel }}</td>
                                <td>
                                    <span class="badge {{ $row->cashbox_type === 'main' ? 'bg-primary' : 'bg-info' }} soft-badge">
                                        {{ $row->cashbox_type === 'main' ? __('pos.finset_cashbox_type_main') : __('pos.finset_cashbox_type_sub') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $row->is_available ? 'bg-success' : 'bg-secondary' }} soft-badge">
                                            {{ $row->is_available ? __('pos.enabled') : __('pos.disabled') }}
                                        </span>
                                        @can('finance.settings.manage')
                                            @if (!$row->trashed())
                                                <button class="btn btn-sm btn-outline-success rounded-pill"
                                                        wire:click="toggleStatus({{ $row->id }})"
                                                        title="{{ __('pos.toggle') ?? 'تبديل' }}">
                                                    <i class="mdi mdi-toggle-switch"></i>
                                                </button>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                                <td>{{ $row->return_window_days }}</td>
                                <td>{{ $row->next_return_number }}</td>
                                <td>{{ $row->updated_at?->format('Y-m-d H:i') }}</td>
                                <td class="text-end">
                                    @can('finance.settings.manage')
                                        <div class="btn-group">
                                            @if ($row->trashed())
                                                <button class="btn btn-sm btn-outline-secondary rounded-pill"
                                                        wire:click="restore({{ $row->id }})">
                                                    <i class="mdi mdi-restore"></i>
                                                </button>
                                            @else
                                                <a href="{{ route('finance_settings.edit', $row->id) }}"
                                                   class="btn btn-sm btn-outline-primary rounded-pill">
                                                    <i class="mdi mdi-pencil-outline"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger rounded-pill"
                                                        onclick="confirmDelete({{ $row->id }})">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="mdi mdi-information-outline me-1"></i> {{ __('pos.no_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    @if($rows->count())
                        {{ __('pos.pagination_info', ['from' => $rows->firstItem(), 'to' => $rows->lastItem(), 'total' => $rows->total()]) }}
                    @else
                        {{ __('pos.pagination_info', ['from' => 0, 'to' => 0, 'total' => 0]) }}
                    @endif
                </div>
                <div>
                    {{ $rows->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'تحذير',
                text: '⚠️ هل أنت متأكد أنك تريد حذف هذا الإجراء لا يمكن التراجع عنه!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: 'نعم، احذفها',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit('deleteConfirmed', id);
                    Swal.fire('تم الحذف!', '✅ تم الحذف  بنجاح.', 'success');
                }
            })
        }
    </script>
</div>
@else
    <div class="alert alert-danger rounded-4 shadow-sm">
        <i class="mdi mdi-lock-outline me-1"></i>
        {{ __('pos.not_authorized') ?? 'ليست لديك صلاحية لاستعراض إعدادات الخزائن.' }}
    </div>
@endcanany
