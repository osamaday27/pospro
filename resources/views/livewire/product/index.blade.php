<div class="livewire-root">
{{-- resources/views/livewire/products/index.blade.php مثلاً --}}

    <div class="page-wrap">

        {{-- ✅ Alerts --}}
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
                <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- 🏷️ Header --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h3 class="mb-1 fw-bold">
                    <i class="mdi mdi-package-variant-closed me-2"></i> {{ trans_or('pos.products_title', 'إدارة المنتجات') }}
                </h3>
                <div class="text-muted small">{{ trans_or('pos.products_management_sub', 'بحث، تصفية، تعديل، وحذف المنتجات') }}
                </div>
            </div>
            <div class="d-flex gap-2">

                {{-- زر الأقسام بالصلاحية --}}
                @can('categories.view')
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-primary rounded-pill px-3 shadow-sm">
                        <i class="mdi mdi-shape-outline"></i> {{ trans_or('pos.category_title', 'الأقسام') }}
                    </a>
                @endcan

                {{-- زر منتج جديد بالصلاحية --}}
                @can('products.manage')
                    <a href="{{ route('product.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-plus"></i> {{ trans_or('pos.btn_new_product', 'منتج جديد') }}
                    </a>
                @endcan
            </div>
        </div>

        {{-- 🔎 Filters --}}
        <div class="card shadow-sm rounded-4 mb-2">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3">
                        <label class="form-label mb-1">
                            <i class="mdi mdi-magnify"></i> {{ trans_or('pos.search', 'بحث') }}
                        </label>
                        <input type="text" class="form-control" wire:model.debounce.400ms="search"
                            placeholder="{{ trans_or('pos.ph_search_code_barcode_name', 'ابحث بـ الكود/الباركود/الاسم') }}">
                        <small
                            class="text-muted">{{ trans_or('pos.hint_search_products', 'اكتب جزء من الكود أو الاسم') }}</small>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label mb-1">
                            <i class="mdi mdi-shape-outline"></i> {{ trans_or('pos.filter_category', 'القسم') }}
                        </label>
                        <select class="form-select" wire:model="category_id">
                            <option value="">{{ trans_or('pos.all', 'الكل') }}</option>
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}">
                                    {{ method_exists($c, 'getTranslation') ? $c->getTranslation('name', app()->getLocale()) : $c->name ?? ($c->name_ar ?? $c->name_en) }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ 'يقوم بتصفية المنتجات حسب القسم' }}</small>

                    </div>

                    <div class="col-lg-2">
                        <label class="form-label mb-1">
                            <i class="mdi mdi-weight-kilogram"></i> {{ trans_or('pos.filter_unit', 'الوحدة') }}
                        </label>
                        <select class="form-select" wire:model="unit_id">
                            <option value="">{{ trans_or('pos.all', 'الكل') }}</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}">
                                    {{ method_exists($u, 'getTranslation') ? $u->getTranslation('name', app()->getLocale()) : $u->name ?? ($u->name_ar ?? $u->name_en) }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ 'يقوم بتصفية المنتجات حسب الوحدة' }}</small>

                    </div>

                    <div class="col-lg-2">
                        <label class="form-label mb-1">
                            <i class="mdi mdi-toggle-switch"></i> {{ trans_or('pos.filter_status', 'الحالة') }}
                        </label>
                        <select class="form-select" wire:model="status">
                            <option value="">{{ trans_or('pos.all', 'الكل') }}</option>
                            <option value="active">{{ trans_or('pos.status_active', 'نشط') }}</option>
                            <option value="inactive">{{ trans_or('pos.status_inactive', 'غير نشط') }}</option>
                        </select>
                        <small class="text-muted">{{ 'يقوم بتصفية المنتجات حسب الحالة' }}</small>

                    </div>

                    <div class="col-lg-2 text-end">
                        <button class="btn btn-light rounded-pill px-3 shadow-sm"
                            wire:click="$set('search','');$set('status','');$set('category_id','');$set('unit_id','')">
                            <i class="mdi mdi-filter-remove-outline"></i> {{ trans_or('pos.clear_filters', 'مسح الفلاتر') }}
                        </button>
                    </div>
                </div>

                {{-- Summary --}}
                <div class="d-flex align-items-center mt-3 small text-muted filters-summary">
                    <i class="mdi mdi-dots-grid me-1"></i>
                    <span>{{ trans_or('pos.search', 'بحث') }}:</span>
                    <span class="chip-light ms-1">{{ $search ?: '—' }}</span>
                    <span class="ms-3">{{ trans_or('pos.filter_status', 'الحالة') }}:</span>
                    <span class="chip-light ms-1">
                        {{ $status ? __($status == 'active' ? 'pos.status_active' : 'pos.status_inactive') : __('pos.all') }}
                    </span>
                    <span class="ms-auto">
                        <span class="badge bg-primary-subtle text-primary rounded-pill">
                            <i class="mdi mdi-counter me-1"></i>{{ $rows->total() }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        {{-- ✅ Bulk actions bar: زر طباعة الباركود --}}
        <div class="d-flex justify-content-between align-items-center mb-2 bulk-bar">
            <div class="small text-muted">
                @if (!empty($selected))
                    <i class="mdi mdi-check-all me-1"></i>
                    <strong>{{ count($selected) }}</strong> {{ trans_or('pos.selected_rows', 'سجل/سجلات محددة') }}
                @endif
            </div>
            <div class="d-flex gap-2">
                @if (!empty($selected))
                    <button class="btn btn-outline-secondary rounded-pill px-3"
                        wire:click="$set('selected', []); $set('select_all_current_page', false)">
                        <i class="mdi mdi-close"></i> {{ trans_or('pos.clear_selection', 'إلغاء التحديد') }}
                    </button>
                @endif

                {{-- زر الطباعة (بصلاحية منفصلة) --}}
                @can('products.manage')
                    <button class="btn btn-primary rounded-pill px-3" wire:click="goPrintSelected"
                        {{ empty($selected) ? 'disabled' : '' }}>
                        <i class="mdi mdi-printer"></i> {{ trans_or('pos.print_selected', 'طباعة الباركود') }}
                    </button>
                @endcan
            </div>
        </div>

        {{-- 🧾 Table --}}
        <div class="card shadow-sm rounded-4">
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle mb-0 pretty-table">
                    <thead class="table-light">
                        <tr>
                            {{-- تحديد الصفحة الحالية --}}
                            <th class="w-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll"
                                        wire:click="toggleSelectAllCurrentPage" @checked($select_all_current_page)>
                                </div>
                            </th>

                            <th class="sticky-col">#</th>
                            <th>{{ trans_or('pos.image', 'الصورة') }}</th>
                            <th>{{ trans_or('pos.code', 'الكود') }}</th>
                            <th>{{ trans_or('pos.barcode', 'الباركود') }}</th>
                            <th>{{ trans_or('pos.name', 'الاسم') }}</th>
                            <th>{{ trans_or('pos.category', 'القسم') }}</th>
                            <th>{{ trans_or('pos.status', 'الحالة') }}</th>
                            <th class="text-end">{{ trans_or('pos.actions', 'إجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $locale = app()->getLocale(); @endphp
                        @forelse($rows as $row)
                            @php
                                $prodName =
                                    $locale === 'ar'
                                        ? ($row->name_ar ?:
                                        $row->name_en ?? '')
                                        : ($row->name_en ?:
                                        $row->name_ar ?? '');
                                $img = $row->image_path ? asset(ltrim($row->image_path, '/')) : null;
                            @endphp
                            <tr>
                                {{-- checkbox + qty --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="checkbox" class="form-check-input" value="{{ $row->id }}"
                                            wire:model="selected">
                                        @if (in_array($row->id, $selected))
                                            <input type="number" min="1" class="form-control form-control-sm"
                                                style="width:80px" wire:model.lazy="qty.{{ $row->id }}"
                                                placeholder="1" title="{{ trans_or('pos.print_qty', 'كمية الطباعة') }}">
                                        @endif
                                    </div>
                                </td>

                                <td class="sticky-col text-muted">{{ $row->id }}</td>

                                {{-- الصورة --}}
                                <td>
                                    @if ($img)
                                        <img src="{{ $img }}" alt=""
                                            class="rounded-3 border product-thumb">
                                    @else
                                        <div
                                            class="rounded-3 border bg-light d-inline-flex align-items-center justify-content-center product-thumb">
                                            <i class="mdi mdi-image-off-outline text-muted"></i>
                                        </div>
                                    @endif
                                </td>

                                <td class="font-monospace fw-600">{{ $row->code }}</td>

                                {{-- Barcode --}}
                                <td>
                                    @if ($row->barcode)
                                        <div class="barcode-card text-center">
                                            @if (class_exists('\DNS1D'))
                                                {!! DNS1D::getBarcodeHTML($row->barcode, 'C128', 1.6, 38) !!}
                                            @endif
                                            <div class="small text-muted mt-1">{{ $row->barcode }}</div>
                                            <button class="btn btn-outline-primary btn-xs rounded-pill mt-1"
                                                onclick="viewBarcode('{{ $row->barcode }}','{{ addslashes($prodName) }}')"
                                                data-bs-toggle="tooltip" title="{{ trans_or('pos.view', 'عرض') }}">
                                                <i class="mdi mdi-eye"></i>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- الاسم --}}
                                <td class="text-truncate" style="max-width: 260px;" title="{{ $prodName }}">
                                    {{ $prodName }}
                                </td>

                                {{-- القسم --}}
                                <td class="text-truncate" style="max-width: 220px;">
                                    {{ optional($row->department)->getTranslation('name', $locale) ?? (optional($row->department)->name ?? (optional($row->department)->name_ar ?? (optional($row->department)->name_en ?? '—'))) }}
                                </td>

                                {{-- الحالة --}}
                                <td>
                                    <span
                                        class="badge rounded-pill px-3 {{ $row->status == 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $row->status == 'active' ? trans_or('pos.status_active', 'نشط') : trans_or('pos.status_inactive', 'غير نشط') }}
                                    </span>
                                </td>

                                {{-- الإجراءات --}}
                                <td class="text-end">
                                    <div>
                                        @can('products.manage')
                                            <a href="{{ route('product.show', $row->id) }}"
                                                class="btn btn-outline-info btn-sm rounded-pill">
                                                <i class="mdi mdi-eye-outline"></i> {{ trans_or('pos.show_details', 'تفاصيل') }}
                                            </a>


                                            <button class="btn btn-outline-secondary btn-sm rounded-pill m-1"
                                                wire:click="toggleStatus({{ $row->id }})" data-bs-toggle="tooltip"
                                                title="{{ trans_or('pos.toggle_status', 'تغيير الحالة') }}">
                                                <i class="mdi mdi-toggle-switch"></i>
                                            </button>
                                            <a href="{{ route('product.edit', $row->id) }}"
                                                class="btn btn-primary btn-sm rounded-pill m-1" data-bs-toggle="tooltip"
                                                title="{{ trans_or('pos.btn_edit', 'تعديل') }}">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            <button onclick="confirmDelete({{ $row->id }})"
                                                class="btn btn-danger btn-sm rounded-pill m-1" data-bs-toggle="tooltip"
                                                title="{{ trans_or('pos.btn_delete', 'حذف') }}">
                                                <i class="mdi mdi-delete-outline"></i>
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="py-5 text-center text-muted">
                                        <i class="mdi mdi-package-variant-closed fs-1 d-block mb-2"></i>
                                        {{ trans_or('pos.no_data', 'لا توجد بيانات') }}
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-body d-flex justify-content-between align-items-center table-footer">
                <div class="small text-muted">
                    <i class="mdi mdi-information-outline"></i>
                    {{ $rows->firstItem() }}–{{ $rows->lastItem() }} / {{ $rows->total() }}
                </div>
                <div>{{ $rows->onEachSide(1)->links() }}</div>
            </div>
        </div>
    </div>

    {{-- ✅ Modal لعرض الباركود --}}
    <div class="modal fade" id="barcodeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-sm">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="mdi mdi-barcode me-2"></i> {{ trans_or('pos.barcode', 'الباركود') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="{{ trans_or('pos.close', 'إغلاق') }}"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="barcodeLabel" class="fw-600 mb-2"></div>
                    <svg id="barcodeSvg"></svg>
                    <div id="barcodeCode" class="small text-muted mt-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">
                        <i class="mdi mdi-close"></i> {{ trans_or('pos.close', 'إغلاق') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ SweetAlert2 + JsBarcode + Tooltips --}}
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '{{ trans_or('pos.alert_title', 'تحذير') }}',
                text: '{{ trans_or('pos.alert_text', 'هل أنت متأكد من الحذف؟ لا يمكن التراجع!') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: '{{ trans_or('pos.alert_confirm', 'نعم، احذف') }}',
                cancelButtonText: '{{ trans_or('pos.alert_cancel', 'إلغاء') }}'
            }).then((r) => {
                if (r.isConfirmed) {
                    Livewire.emit('deleteConfirmed', id);
                    Swal.fire('{{ trans_or('pos.deleted', 'تم الحذف') }}',
                        '{{ trans_or('pos.deleted_success', 'تم الحذف بنجاح') }}', 'success');
                }
            })
        }

        function viewBarcode(code, label) {
            document.getElementById('barcodeLabel').textContent = label || '';
            document.getElementById('barcodeCode').textContent = code || '';
            const svg = document.getElementById('barcodeSvg');
            while (svg.firstChild) svg.removeChild(svg.firstChild);
            try {
                JsBarcode(svg, code, {
                    format: "CODE128",
                    height: 80,
                    fontSize: 14,
                    displayValue: false
                });
            } catch (e) {
                console.error(e);
            }
            const modalEl = document.getElementById('barcodeModal');
            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                modalEl.style.display = 'block';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.bootstrap) {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
            }
        });
    </script>

    <style>
        .page-wrap {
            max-width: 100%;
            padding: .25rem;
        }

        .page-wrap h3 {
            color: #1a5490;
            letter-spacing: .2px;
        }

        .page-wrap .card {
            border: 1px solid #e5e7eb;
            box-shadow:
                0 6px 18px rgba(15, 23, 42, .05),
                0 1px 1px rgba(15, 23, 42, .02);
        }

        .page-wrap .card .card-body {
            padding: 14px 18px;
        }

        .page-wrap .form-label {
            font-size: .85rem;
            font-weight: 600;
            color: #334155;
        }

        .page-wrap .form-control,
        .page-wrap .form-select {
            border-radius: 999px;
            font-size: .9rem;
        }

        .page-wrap .form-control:focus,
        .page-wrap .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .15);
        }

        .filters-summary {
            border-top: 1px dashed #e5e7eb;
            margin-top: 1rem !important;
            padding-top: .5rem;
        }

        .chip-light {
            display: inline-flex;
            align-items: center;
            padding: .1rem .55rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            font-size: .78rem;
            color: #475569;
        }

        .bulk-bar {
            padding-inline: .25rem;
        }

        .product-thumb {
            width: 42px;
            height: 42px;
            object-fit: cover;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .08);
        }

        .pretty-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f9fafb;
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }

        .pretty-table tbody td {
            padding: .55rem .75rem;
            font-size: .9rem;
            vertical-align: middle;
        }

        .sticky-col {
            position: sticky;
            left: 0;
            background: #fff;
            box-shadow: 4px 0 6px -4px rgba(15, 23, 42, .08);
        }

        .table-hover tbody tr:hover {
            background: rgba(26, 84, 144, .04);
        }

        .pretty-table tbody tr:nth-child(even) {
            background: #fcfdff;
        }

        .fw-600 {
            font-weight: 600;
        }

        .w-1 {
            width: 1%;
            white-space: nowrap;
        }

        .barcode-card {
            border: 1px dashed rgba(148, 163, 184, .7);
            background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
            border-radius: .9rem;
            padding: .35rem .5rem .35rem;
            min-width: 150px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .08);
        }

        .btn-xs {
            padding: .15rem .55rem;
            font-size: .75rem;
        }

        .bg-success-subtle {
            background: #d1e7dd !important;
            color: #0f5132 !important;
            border-radius: 999px;
        }

        .bg-secondary-subtle {
            background: #e2e3e5 !important;
            color: #41464b !important;
            border-radius: 999px;
        }

        .actions-group .btn {
            min-width: 32px;
        }

        .table-footer {
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
            border-radius: 0 0 1.2rem 1.2rem;
        }

        @media (max-width: 768px) {
            .page-wrap .d-flex.align-items-center.justify-content-between.mb-3 {
                flex-direction: column;
                align-items: flex-start;
                gap: .5rem;
            }

            .page-wrap .d-flex.gap-2 {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
            }
        }
    </style>

@cannot('products.view')
    <div class="container mt-4">
        <div class="alert alert-warning shadow-sm rounded-3">
            <i class="mdi mdi-lock-outline me-2"></i>
            {{ trans_or('pos.no_permission_products_view', 'ليس لديك صلاحية لعرض إدارة المنتجات.') }}
        </div>
    </div>
@endcannot
</div>
