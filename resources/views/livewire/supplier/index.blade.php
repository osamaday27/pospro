@can('suppliers.view')
<div class="supplier-index">

    {{-- ===== تنسيقات الصفحة ===== --}}
    <style>
        .k-card{border:1px solid rgba(0,0,0,.06);border-radius:1rem;box-shadow:0 8px 20px rgba(0,0,0,.04)}
        .k-header{gap:.5rem}
        .k-badge{background:#f8f9fa;border:1px solid rgba(0,0,0,.08);color:#495057}
        .table thead th{position:sticky;top:0;background:#f8f9fa;z-index:1}
        .table-hover tbody tr:hover{background:rgba(13,110,253,.03)}
        .td-actions{white-space:nowrap}
        .cell-muted{color:#6c757d}
        .fw-600{font-weight:600}

        /* 🎯 أزرار الأكشن الجديدة */
        .actions-group {
            display:inline-flex;
            gap:.25rem;
        }
        .action-btn{
            border-radius:999px;
            padding:.25rem .55rem;
            border:1px solid rgba(148,163,184,.7);
            background:#fff;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            transition:all .15s ease-in-out;
        }
        .action-btn i{
            font-size:16px;
            line-height:1;
        }
        .action-btn.view{border-color:rgba(59,130,246,.7);color:#1d4ed8}
        .action-btn.view:hover{background:#eff6ff}
        .action-btn.edit{border-color:rgba(37,99,235,.7);color:#1d4ed8}
        .action-btn.edit:hover{background:#e0edff}
        .action-btn.toggle{border-color:rgba(16,185,129,.7);color:#047857}
        .action-btn.toggle:hover{background:#ecfdf5}
        .action-btn.statement{border-color:rgba(8,145,178,.7);color:#0369a1}
        .action-btn.statement:hover{background:#e0f2fe}
        .action-btn.delete{border-color:rgba(239,68,68,.7);color:#b91c1c}
        .action-btn.delete:hover{background:#fef2f2}

        /* 🎯 هيدر نار للموردين */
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

    {{-- 🎯 هيدر الصفحة الاحترافي --}}
    <div class="card border-0 shadow-lg mb-4 supplier-hero">
        <div class="card-body supplier-hero-bg p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                <div class="d-flex align-items-start gap-3">
                    <div class="supplier-hero-icon text-white">
                        <i class="mdi mdi-truck-fast-outline"></i>
                    </div>
                    <div>
                        <h3 class="mb-1 supplier-hero-title text-primary">
                            {{ __('pos.supplier_list') }}
                        </h3>
                        <div class="supplier-hero-sub small">
                            إدارة شبكة الموردين – متابعة الكود، التصنيف، الحالة، وموقع المورد في لمح البصر.
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="supplier-stat-chip">
                                <i class="mdi mdi-account-multiple-outline me-1"></i>
                                {{ $suppliers->total() }} {{ __('pos.supplier_title') }}
                            </span>
                            <span class="supplier-stat-chip">
                                <i class="mdi mdi-check-circle-outline me-1"></i>
                                {{ __('pos.status_active') }}
                                : {{ $suppliers->where('status','active')->count() }}
                            </span>
                            <span class="supplier-stat-chip">
                                <i class="mdi mdi-tune-variant me-1"></i>
                                {{ __('pos.filter_category') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    @can('suppliers.create')
                        <a href="{{ route('suppliers.create') }}"
                           class="btn btn-light text-secondary rounded-pill px-4 shadow-sm">
                            <i class="mdi mdi-plus-circle-outline me-1"></i>
                            {{ __('pos.supplier_create') }}
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    {{-- تنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- شريط الفلاتر --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3 k-card">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label small mb-1">
                        <i class="mdi mdi-magnify text-primary me-1"></i>{{ __('pos.search_supplier') }}
                    </label>
                    <input type="text" wire:model.debounce.500ms="search" class="form-control" placeholder="{{ __('pos.search_supplier') }}">
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="form-label small mb-1">
                        <i class="mdi mdi-format-list-bulleted text-primary me-1"></i>{{ __('pos.filter_category') }}
                    </label>
                    <select wire:model="filter_category" class="form-select">
                        <option value="">{{ __('pos.filter_category') }}</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->getTranslation('name', app()->getLocale()) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="form-label small mb-1">
                        <i class="mdi mdi-map text-primary me-1"></i>{{ __('pos.filter_governorate') }}
                    </label>
                    <select wire:model="filter_governorate" class="form-select">
                        <option value="">{{ __('pos.filter_governorate') }}</option>
                        @foreach ($governorates as $g)
                            <option value="{{ $g->id }}">{{ $g->name ?? ($g->getTranslation('name','ar') ?? $g->getTranslation('name','en')) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="form-label small mb-1">
                        <i class="mdi mdi-home-city-outline text-primary me-1"></i>{{ __('pos.filter_city') }}
                    </label>
                    <select wire:model="filter_city" class="form-select" {{ !$filter_governorate ? 'disabled' : '' }}>
                        <option value="">{{ __('pos.filter_city') }}</option>
                        @foreach ($cities as $c)
                            <option value="{{ $c->id }}">{{ $c->name ?? ($c->getTranslation('name','ar') ?? $c->getTranslation('name','en')) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="form-label small mb-1">
                        <i class="mdi mdi-toggle-switch text-primary me-1"></i>{{ __('pos.filter_status') }}
                    </label>
                    <select wire:model="filter_status" class="form-select">
                        <option value="">{{ __('pos.filter_status') }}</option>
                        <option value="active">{{ __('pos.status_active') }}</option>
                        <option value="inactive">{{ __('pos.status_inactive') }}</option>
                    </select>
                </div>
                <div class="col-lg-1 col-md-12 d-grid">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                            wire:click="$set('search','');$set('filter_category','');$set('filter_governorate','');$set('filter_city','');$set('filter_status','')">
                        <i class="mdi mdi-broom"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- الجدول --}}
    <div class="card border-0 shadow-lg rounded-4 k-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px">#</th>
                            <th>{{ __('pos.supplier_code') }}</th>
                            <th>{{ __('pos.supplier_name') }}</th>
                            <th>{{ __('pos.category') }}</th>
                            <th>{{ __('pos.governorate') }}</th>
                            <th>{{ __('pos.city') }}</th>
                            <th>{{ __('pos.status') }}</th>
                            <th class="text-end td-actions" style="width:260px">{{ __('pos.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $row)
                            <tr>
                                <td class="cell-muted">#{{ $row->id }}</td>
                                <td class="fw-600">{{ $row->code }}</td>
                                <td>
                                    @can('suppliers.view')
                                        <a href="{{ route('suppliers.show', $row->id) }}" class="text-decoration-none fw-600">
                                            {{ $row->getTranslation('name', app()->getLocale()) }}
                                        </a>
                                    @else
                                        {{ $row->getTranslation('name', app()->getLocale()) }}
                                    @endcan
                                </td>
                                <td>{{ optional($row->category)?->getTranslation('name', app()->getLocale()) ?? '-' }}</td>
                                <td>{{ optional($row->governorate)->name ?? '-' }}</td>
                                <td>{{ optional($row->city)->name ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $row->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $row->status == 'active' ? __('pos.status_active') : __('pos.status_inactive') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="actions-group" role="group" aria-label="actions">

                                        @can('suppliers.view')
                                            {{-- 👁 عرض المورد --}}
                                            <a href="{{ route('suppliers.show', $row->id) }}"
                                               class="action-btn view"
                                               title="{{ __('pos.btn_show') }}">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </a>
                                        @endcan

                                           @can('suppliers.view')
                                            {{-- 📑 كشف حساب المورد --}}
                                            <a href="{{ route('supplier_statement_report.index', ['supplier_id' => $row->id]) }}"
                                               class="action-btn statement"
                                               title="{{ __('pos.supplier_statement_btn') ?? 'كشف حساب المورد' }}">
                                                <i class="mdi mdi-file-document-multiple-outline"></i>
                                            </a>
                                        @endcan

                                        @can('suppliers.edit')
                                            {{-- ✏ تعديل المورد --}}
                                            <a href="{{ route('suppliers.edit', $row->id) }}"
                                               class="action-btn edit"
                                               title="{{ __('pos.btn_edit') }}">
                                                <i class="mdi mdi-square-edit-outline"></i>
                                            </a>
                                        @endcan

                                        @can('suppliers.edit')
                                            {{-- 🔁 تفعيل / إيقاف --}}
                                            <button wire:click="toggleStatus({{ $row->id }})"
                                                    class="action-btn toggle"
                                                    type="button"
                                                    title="{{ __('pos.btn_toggle') }}">
                                                <i class="mdi mdi-toggle-switch"></i>
                                            </button>
                                        @endcan

                                     

                                        @can('suppliers.delete')
                                            {{-- 🗑 حذف --}}
                                            <button onclick="confirmDelete({{ $row->id }})"
                                                    class="action-btn delete"
                                                    type="button"
                                                    title="{{ __('pos.btn_delete') }}">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="text-center py-5">
                                        <i class="mdi mdi-package-variant-closed text-muted" style="font-size:48px"></i>
                                        <div class="mt-2 text-muted">{{ __('pos.no_data') }}</div>
                                        <div class="mt-3">
                                            @can('suppliers.create')
                                                <a href="{{ route('suppliers.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                                                    <i class="mdi mdi-plus"></i> {{ __('pos.supplier_create') }}
                                                </a>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center p-3">
                <small class="text-muted">
                    {{ $suppliers->firstItem() }}–{{ $suppliers->lastItem() }} / {{ $suppliers->total() }}
                </small>
                {{ $suppliers->links() }}
            </div>
        </div>
    </div>

    {{-- ✅ SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @can('suppliers.delete')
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
                        Swal.fire('تم الحذف!', '✅ تم الحذف بنجاح.', 'success');
                    }
                })
            }
        </script>
    @endcan

</div>
@else
    <div class="alert alert-warning rounded-3 shadow-sm">
        <i class="mdi mdi-lock-outline me-1"></i>
        {{ __('pos.no_permission_suppliers_view') ?? 'ليس لديك صلاحية لعرض قائمة الموردين.' }}
    </div>
@endcan
