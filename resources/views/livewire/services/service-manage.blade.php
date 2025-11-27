<div>
@can('products.view')
    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3 rounded-pill px-4">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3 rounded-pill px-4">
            <i class="mdi mdi-alert-circle-outline me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- *********** نفس الستايلات كما أرسلت تماماً *********** --}}
    <style>
        /* (نفس كود الـ style الذي أرسلته بدون تغيير) */
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@500;700;800&display=swap');

        :root {
            --svc-blue-1: #0d6efd;
            --svc-blue-2: #1a57c8;
            --svc-chip-border: rgba(255, 255, 255, .45);
            --svc-card-brd: rgba(0, 0, 0, .05);
        }

        .svc-hero {
            border-radius: 1.5rem;
            overflow: hidden;
            border: none;
            box-shadow: 0 12px 35px rgba(13, 110, 253, .22);
            margin-bottom: 1.25rem;
        }

        .svc-hero-bg {
            position: relative;
            background:
                radial-gradient(circle at 85% 10%, #2b7bff 0, transparent 55%),
                radial-gradient(circle at 0% 100%, #2275c3 0, transparent 55%),
                linear-gradient(135deg, var(--svc-blue-1), var(--svc-blue-2));
            color: #fff;
            padding: 1.4rem 1.8rem;
        }

        .svc-hero-bg::before,
        .svc-hero-bg::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            opacity: .18;
            pointer-events: none;
        }

        .svc-hero-bg::before {
            width: 260px;
            height: 260px;
            background: #fff;
            top: -90px;
            left: -70px;
        }

        .svc-hero-bg::after {
            width: 220px;
            height: 220px;
            background: #0dcaf0;
            bottom: -110px;
            right: -60px;
        }

        .svc-hero-main {
            position: relative;
            z-index: 1;
        }

        .svc-hero-title {
            font-family: "Cairo", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-weight: 800;
            letter-spacing: .03em;
        }

        .svc-hero-sub {
            opacity: .9;
            font-size: .9rem;
        }

        .svc-hero-icon {
            width: 60px;
            height: 60px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .16);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .svc-hero-icon i {
            font-size: 30px;
        }

        .svc-chip-bar {
            margin-top: 1.1rem;
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
        }

        .svc-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            border-radius: 999px;
            padding: .35rem 1.1rem;
            border: 1px solid var(--svc-chip-border);
            background: rgba(9, 28, 63, .08);
            color: #fff;
            font-size: .8rem;
            backdrop-filter: blur(6px);
        }

        .svc-chip i {
            font-size: 1rem;
        }

        .svc-hero-btn {
            position: relative;
            z-index: 1;
        }

        .svc-card {
            border-radius: 1.25rem;
            border: 1px solid var(--svc-card-brd);
        }

        .svc-table thead th {
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 5;
            box-shadow: inset 0 -1px 0 rgba(0, 0, 0, .06);
        }

        .svc-table tbody tr:hover {
            background: #fbfcff;
        }

        .badge-soft {
            background: #f8f9fa;
            border: 1px solid rgba(0, 0, 0, .06);
            border-radius: 999px;
            padding: .25rem .7rem;
            font-size: .75rem;
        }

        .svc-section-title {
            font-weight: 600;
            font-size: .95rem;
        }

        .svc-barcode-card {
            border: 1px dashed #dde3ee;
            border-radius: 1.5rem;
            padding: 1.2rem 1rem;
            text-align: center;
            background: #fff;
        }

        .svc-barcode-svg {
            width: 100%;
            height: 70px;
        }

        .svc-barcode-text {
            font-size: .9rem;
            color: #495057;
            font-weight: 500;
        }

        .barcode-card {
            border: 1px dashed #d0d7e2;
            border-radius: 1.25rem;
            padding: .6rem .75rem .8rem;
            text-align: center;
            background: #fff;
        }

        .barcode-text {
            font-size: .8rem;
            color: #6c757d;
            margin-top: .3rem;
        }

        @media (max-width: 767.98px) {
            .svc-hero-bg {
                padding: 1.2rem 1.1rem;
            }
        }
    </style>

    {{-- 🟦 هيدر أنيق لإدارة الخدمات --}}
    <div class="card svc-hero">
        <div class="card-body svc-hero-bg">
            <div
                class="svc-hero-main d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                <div class="d-flex align-items-start gap-3 ">
                    <div>
                        <h3 class="svc-hero-title mb-1">
                            {{ __('pos.services_manage_title') }}
                        </h3>
                        <div class="svc-hero-sub">
                            {{ __('pos.services_manage_subtitle') }}
                        </div>

                        <div class="svc-chip-bar">
                            <span class="svc-chip">
                                <i class="mdi mdi-format-list-bulleted"></i>
                                {{ __('pos.services_total') }}:
                                <strong>{{ $stats['total'] ?? $services->total() }}</strong>
                            </span>

                            <span class="svc-chip">
                                <i class="mdi mdi-check-circle-outline"></i>
                                {{ __('pos.services_active') }}:
                                <strong>{{ $stats['active'] ?? 0 }}</strong>
                            </span>

                            <span class="svc-chip">
                                <i class="mdi mdi-pause-circle-outline"></i>
                                {{ __('pos.services_inactive') }}:
                                <strong>{{ $stats['inactive'] ?? 0 }}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="svc-hero-btn">
                    <button wire:click="createNew" class="btn btn-light rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-plus-circle-outline me-1"></i>
                        {{ __('pos.services_btn_new') }}
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div class="row g-3">

        {{-- 🎯 نموذج الإضافة / التعديل --}}
        <div class="col-lg-4">
            <div class="card svc-card shadow-sm h-100">
                <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
                    <span class="svc-section-title">
                        <i class="mdi mdi-form-select me-1"></i>
                        {{ $service_id ? __('pos.services_form_edit') : __('pos.services_form_create') }}
                    </span>
                    @if ($service_id)
                        <span class="badge bg-info-subtle text-info rounded-pill px-3">
                            <i class="mdi mdi-pencil-outline me-1"></i> #{{ $service_id }}
                        </span>
                    @endif
                </div>

                <div class="card-body">

                    {{-- كود الخدمة --}}
                    <div class="mb-2">
                        <label class="form-label">
                            {{ __('pos.service_code') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror"
                               wire:model.defer="code">
                        @error('code')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_code_hint') }}
                        </small>
                    </div>

                    {{-- الباركود --}}
                    <div class="mb-2">
                        <label class="form-label">
                            {{ __('pos.service_barcode') }}
                        </label>
                        <input type="text" class="form-control @error('barcode') is-invalid @enderror"
                               wire:model.defer="barcode">
                        @error('barcode')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_barcode_hint') }}
                        </small>
                    </div>

                    {{-- الاسم عربي --}}
                    <div class="mb-2">
                        <label class="form-label">
                            {{ __('pos.service_name_ar') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('name_ar') is-invalid @enderror"
                               wire:model.defer="name_ar">
                        @error('name_ar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_name_ar_hint') }}
                        </small>
                    </div>

                    {{-- الاسم إنجليزي --}}
                    <div class="mb-2">
                        <label class="form-label">
                            {{ __('pos.service_name_en') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('name_en') is-invalid @enderror"
                               wire:model.defer="name_en">
                        @error('name_en')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_name_en_hint') }}
                        </small>
                    </div>

                    {{-- الوصف عربي --}}
                    <div class="mb-2">
                        <label class="form-label">
                            {{ __('pos.service_description_ar') }}
                        </label>
                        <textarea rows="2" class="form-control @error('description_ar') is-invalid @enderror"
                                  wire:model.defer="description_ar"></textarea>
                        @error('description_ar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_description_ar_hint') }}
                        </small>
                    </div>

                    {{-- الوصف إنجليزي --}}
                    <div class="mb-2">
                        <label class="form-label">
                            {{ __('pos.service_description_en') }}
                        </label>
                        <textarea rows="2" class="form-control @error('description_en') is-invalid @enderror"
                                  wire:model.defer="description_en"></textarea>
                        @error('description_en')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_description_en_hint') }}
                        </small>
                    </div>

                    {{-- ⭐ سعر التكلفة --}}
                    <div class="mb-2">
                        <label class="form-label">
                            {{ __('pos.service_cost_price') ?? 'سعر التكلفة' }}
                        </label>
                        <input type="number" min="0" step="0.01"
                               class="form-control @error('cost_price') is-invalid @enderror"
                               wire:model.defer="cost_price">
                        @error('cost_price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_cost_price_hint') ?? 'تكلفة تقديم الخدمة (اختياري).' }}
                        </small>
                    </div>

                    {{-- ⭐ سعر البيع --}}
                    <div class="mb-3">
                        <label class="form-label">
                            {{ __('pos.service_sale_price') ?? 'سعر البيع' }}
                        </label>
                        <input type="number" min="0" step="0.01"
                               class="form-control @error('sale_price') is-invalid @enderror"
                               wire:model.defer="sale_price">
                        @error('sale_price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_sale_price_hint') ?? 'سعر بيع الخدمة الافتراضي.' }}
                        </small>
                    </div>

                    {{-- الحالة --}}
                    <div class="mb-3">
                        <label class="form-label">
                            {{ __('pos.service_status') }}
                        </label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                wire:model.defer="status">
                            <option value="active">{{ __('pos.status_active') }}</option>
                            <option value="inactive">{{ __('pos.status_inactive') }}</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ __('pos.service_status_hint') }}
                        </small>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3"
                            wire:click="resetForm">
                        {{ __('pos.services_btn_reset_form') }}
                    </button>
                    <button type="button" class="btn btn-success rounded-pill px-4"
                            wire:click="save">
                        <i class="mdi mdi-content-save-outline me-1"></i>
                        {{ __('pos.services_btn_save') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- 📋 جدول الخدمات --}}
        <div class="col-lg-8">
            <div class="card svc-card shadow-sm">
                <div class="card-header bg-white">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label mb-1">
                                <i class="mdi mdi-magnify"></i> {{ __('pos.search') }}
                            </label>
                            <input type="text" class="form-control"
                                   placeholder="{{ __('pos.services_search_ph') }}"
                                   wire:model.debounce.400ms="search">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1">
                                {{ __('pos.service_status') }}
                            </label>
                            <select class="form-select" wire:model="filter_status">
                                <option value="">{{ __('pos.all') }}</option>
                                <option value="active">{{ __('pos.status_active') }}</option>
                                <option value="inactive">{{ __('pos.status_inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-grid">
                            <label class="form-label mb-1">&nbsp;</label>
                            <button type="button" class="btn btn-light border rounded-pill"
                                    wire:click="$set('search','');$set('filter_status','')">
                                {{ __('pos.btn_reset_filters') }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table svc-table align-middle mb-0">
                        <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>{{ __('pos.service_code') }}</th>
                            <th>{{ __('pos.service_name') }}</th>
                            <th>{{ __('pos.service_barcode') }}</th>
                            <th class="text-end">{{ __('pos.service_cost_price') ?? 'سعر التكلفة' }}</th>  {{-- ⭐ --}}
                            <th class="text-end">{{ __('pos.service_sale_price') ?? 'سعر البيع' }}</th>   {{-- ⭐ --}}
                            <th>{{ __('pos.service_status') }}</th>
                            <th class="text-end" style="width:180px">{{ __('pos.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($services as $i => $srv)
                            <tr>
                                <td class="text-muted">{{ $services->firstItem() + $i }}</td>
                                <td><span class="badge-soft">{{ $srv->code }}</span></td>
                                <td class="fw-semibold">
                                    {{ app()->getLocale() === 'ar' ? $srv->name_ar : $srv->name_en }}
                                </td>
                                <td>
                                    @if ($srv->barcode)
                                        <div class="svc-barcode-card">
                                            <svg class="svc-barcode-svg js-svc-barcode"
                                                 data-code="{{ $srv->barcode }}"></svg>

                                            <div class="svc-barcode-text mt-2">
                                                {{ $srv->barcode }}
                                            </div>

                                            <button type="button"
                                                    class="btn btn-outline-primary btn-sm rounded-pill mt-2 barcode-btn"
                                                    onclick="viewBarcode('{{ $srv->barcode }}',
                                                        '{{ e(app()->getLocale() === 'ar' ? $srv->name_ar : $srv->name_en) }}')"
                                                    data-bs-toggle="tooltip"
                                                    title="{{ __('pos.view_barcode') ?? 'عرض الباركود' }}">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- ⭐ سعر التكلفة --}}
                                <td class="text-end">
                                    @if(!is_null($srv->cost_price))
                                        {{ number_format($srv->cost_price, 2) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- ⭐ سعر البيع --}}
                                <td class="text-end">
                                    @if(!is_null($srv->sale_price))
                                        {{ number_format($srv->sale_price, 2) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($srv->status === 'active')
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">
                                            {{ __('pos.status_active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">
                                            {{ __('pos.status_inactive') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-outline-primary btn-sm rounded-pill"
                                                wire:click="edit({{ $srv->id }})"
                                                title="{{ __('pos.edit') }}">
                                            <i class="mdi mdi-pencil-outline"></i>
                                        </button>
                                        <button class="btn btn-outline-warning btn-sm rounded-pill"
                                                wire:click="toggleStatus({{ $srv->id }})"
                                                title="{{ __('pos.toggle_status') }}">
                                            <i class="mdi mdi-toggle-switch-outline"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm rounded-pill"
                                                onclick="confirmDelete({{ $srv->id }})"
                                                title="{{ __('pos.delete') }}">
                                            <i class="mdi mdi-delete-outline"></i>
                                        </button>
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

                <div class="card-footer d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        {{ __('pos.pagination_showing') }}
                        {{ $services->firstItem() }}–{{ $services->lastItem() }}
                        {{ __('pos.pagination_of') }}
                        {{ $services->total() }}
                    </div>
                    {{ $services->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>

    {{-- المودال والـ JS نفس اللي عندك بالضبط بدون تغيير --}}
    {{-- ... (Modal + Scripts confirmDelete/renderTableBarcodes/viewBarcode/livewire hooks) ... --}}




{{-- ✅ SweetAlert2 + JsBarcode + Tooltips --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    // تأكيد الحذف
    function confirmDelete(id) {
        Swal.fire({
            title: '{{ __('pos.alert_title') ?? 'تحذير' }}',
            text: '{{ __('pos.alert_text') ?? 'هل أنت متأكد من الحذف؟ لا يمكن التراجع!' }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#0d6efd',
            confirmButtonText: '{{ __('pos.alert_confirm') ?? 'نعم، احذف' }}',
            cancelButtonText: '{{ __('pos.alert_cancel') ?? 'إلغاء' }}'
        }).then((r) => {
            if (r.isConfirmed) {
                Livewire.emit('deleteConfirmed', id);
                Swal.fire(
                    '{{ __('pos.deleted') ?? 'تم الحذف' }}',
                    '{{ __('pos.deleted_success') ?? 'تم الحذف بنجاح' }}',
                    'success'
                );
            }
        })
    }

    // رسم الباركود داخل الجدول
    function renderTableBarcodes() {
        document.querySelectorAll('svg.js-svc-barcode').forEach(function (el) {
            const code = el.getAttribute('data-code');
            if (!code || el.dataset.rendered) return;

            try {
                JsBarcode(el, code, {
                    format: "CODE128",
                    height: 60,
                    lineColor: "#000",
                    displayValue: false,
                    margin: 0
                });
                el.dataset.rendered = "1";
            } catch (e) {
                console.error(e);
            }
        });
    }

    // عرض الباركود فى المودال
    function viewBarcode(code, label) {
        document.getElementById('barcodeLabel').textContent = label || '';
        document.getElementById('barcodeCode').textContent = code || '';

        const svg = document.getElementById('barcodeSvg');
        while (svg.firstChild) svg.removeChild(svg.firstChild);

        try {
            JsBarcode(svg, code, {
                format: "CODE128",
                height: 80,
                lineColor: "#000",
                displayValue: false,
                margin: 0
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

    // تفعيل الـ Tooltips + رسم الباركود أول مرة
    document.addEventListener('DOMContentLoaded', () => {
        renderTableBarcodes();

        if (window.bootstrap && bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                new bootstrap.Tooltip(el);
            });
        }
    });

    // ضمان عمل الباركود والـ Tooltips بعد كل تحديث Livewire
    document.addEventListener('livewire:load', () => {
        Livewire.hook('message.processed', () => {
            renderTableBarcodes();

            if (window.bootstrap && bootstrap.Tooltip) {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                    if (!el._tooltip) {
                        el._tooltip = new bootstrap.Tooltip(el);
                    }
                });
            }
        });
    });
</script>
@endcan
</div>
