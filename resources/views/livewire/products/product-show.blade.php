<div class="livewire-root">
<div class="container-fluid">

    @php
        $p = $product;
        $locale = app()->getLocale();

        $name = $locale === 'ar' ? ($p->name_ar ?: $p->name_en) : ($p->name_en ?: $p->name_ar);

        $statusLabel = $p->status === 'active' ? __('pos.status_active') : __('pos.status_inactive');
        $statusClass =
            $p->status === 'active'
                ? 'badge bg-success-subtle text-success'
                : 'badge bg-secondary-subtle text-secondary';

        $hasExpiryLabel = $p->has_expiry ? __('pos.yes') : __('pos.no');

        $units = $units ?? collect();
        $balances = $balances ?? collect();
        $totals = $totals ?? ['quantity' => 0, 'reserved' => 0, 'available' => 0, 'avg_cost' => 0];

        // دالة مساعدة للحصول على اسم الوحدة من خلال product_units.id
        $getUnitName = function ($productUnitId) use ($units, $locale) {
            if (!$productUnitId) {
                return '—';
            }

            $pu = $units->firstWhere('id', $productUnitId);

            if (!$pu || !$pu->unit) {
                return '—';
            }

            $u = $pu->unit;

            if ($locale === 'ar') {
                return $u->name_ar ?? ($u->name_en ?? ($u->name ?? '—'));
            }

            return $u->name_en ?? ($u->name_ar ?? ($u->name ?? '—'));
        };

        $storesCount = $balances->groupBy('store_id')->count();
    @endphp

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

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@500;700;800&display=swap');

.prod-hero {
            border-radius: 1.5rem;
            overflow: hidden;
            border: none;
            box-shadow: 0 12px 35px rgba(13, 110, 253, .22);
            margin-bottom: 1.25rem;
        }

        .prod-hero-bg {
            position: relative;
            background:
                radial-gradient(circle at 85% 10%, #2b7bff 0, transparent 55%),
                radial-gradient(circle at 0% 100%, #2275c3 0, transparent 55%),
                linear-gradient(135deg, var(--prod-blue-1), var(--prod-blue-2));
            color: #fff;
            padding: 1.4rem 1.8rem;
        }

        .prod-hero-bg::before,
        .prod-hero-bg::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            opacity: .18;
            pointer-events: none;
        }

        .prod-hero-bg::before {
            width: 260px;
            height: 260px;
            background: #fff;
            top: -90px;
            left: -70px;
        }

        .prod-hero-bg::after {
            width: 220px;
            height: 220px;
            background: #0dcaf0;
            bottom: -110px;
            right: -60px;
        }

        .prod-hero-main {
            position: relative;
            z-index: 1;
        }

        .prod-hero-title {
            font-family: "Cairo", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-weight: 800;
            letter-spacing: .03em;
        }

        .prod-hero-sub {
            opacity: .9;
            font-size: .9rem;
        }

        .prod-hero-icon {
            width: 60px;
            height: 60px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .16);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .prod-hero-icon i {
            font-size: 30px;
        }

        .prod-chip-bar {
            margin-top: 1.1rem;
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
        }

        .prod-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            border-radius: 999px;
            padding: .35rem 1.1rem;
            border: 1px solid var(--prod-chip-border);
            background: rgba(9, 28, 63, .08);
            color: #fff;
            font-size: .8rem;
            backdrop-filter: blur(6px);
        }

        .prod-chip i {
            font-size: 1rem;
        }

        .prod-card {
            border-radius: 1.25rem;
            border: 1px solid var(--prod-card-brd);
            box-shadow: 0 6px 18px rgba(15, 23, 42, .04);
        }

        .prod-section-title {
            font-weight: 600;
            font-size: .95rem;
            color: #0f172a;
        }

        .prod-meta-label {
            font-size: .8rem;
            color: #6b7280;
        }

        .prod-meta-value {
            font-size: .9rem;
            font-weight: 600;
            color: #111827;
        }

        .prod-barcode-card {
            border: 1px dashed #dde3ee;
            border-radius: 1.5rem;
            padding: 1.2rem 1rem;
            text-align: center;
            background: #fff;
        }

        .prod-barcode-svg {
            width: 100%;
            height: 70px;
        }

        .prod-barcode-text {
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
            .prod-hero-bg {
                padding: 1.2rem 1.1rem;
            }
        }
    </style>

    {{-- 🟦 هيدر تفاصيل المنتج --}}
    <div class="card prod-hero mb-4">
        <div class="card-body prod-hero-bg">
            <div
                class="prod-hero-main d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                <div class="d-flex align-items-start gap-3">
                    <div class="prod-hero-icon text-white">
                        <i class="mdi mdi-cube-outline"></i>
                    </div>
                    <div>
                        <h3 class="prod-hero-title mb-1">
                            {{ trans_or('pos.product_details_title', 'تفاصيل المنتج') }} – {{ $name }}
                        </h3>
                        <div class="prod-hero-sub mb-2">
                            {{ trans_or('pos.product_details_subtitle', 'عرض بطاقة تعريف كاملة للمنتج تشمل الكود، الباركود، التصنيف، الوحدات، المخزون، الصلاحية، والحالة.') }}
                        </div>

                        <div class="prod-chip-bar">
                            <span class="prod-chip">
                                <i class="mdi mdi-identifier"></i>
                                {{ __('pos.code') }}: <strong>{{ $p->code }}</strong>
                            </span>

                            @if ($p->barcode)
                                <span class="prod-chip">
                                    <i class="mdi mdi-barcode"></i>
                                    {{ __('pos.barcode') }}: <strong>{{ $p->barcode }}</strong>
                                </span>
                            @endif

                            <span class="prod-chip">
                                <i class="mdi mdi-circle-slice-8"></i>
                                {{ $statusLabel }}
                            </span>

                            <span class="prod-chip">
                                <i class="mdi mdi-timer-sand"></i>
                                {{ trans_or('pos.has_expiry', 'له صلاحية؟') }}:
                                <strong>{{ $hasExpiryLabel }}</strong>
                            </span>

                            <span class="prod-chip">
                                <i class="mdi mdi-warehouse"></i>
                                {{ trans_or('pos.total_available_qty', 'الرصيد المتاح بالمخزون') }}:
                                <strong>{{ number_format($totals['available'], 2) }}</strong>
                                @php $defUnitName = $getUnitName($p->default_unit_id); @endphp
                                @if ($defUnitName !== '—')
                                    <span>{{ $defUnitName }}</span>
                                @endif
                            </span>

                            <span class="prod-chip">
                                <i class="mdi mdi-store-outline"></i>
                                {{ trans_or('pos.stores_count', 'عدد المخازن') }}:
                                <strong>{{ $storesCount }}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column align-items-md-end gap-2">
                    <span class="small opacity-75">
                        {{ trans_or('pos.created_at', 'تاريخ الإنشاء') }}:
                        {{ optional($p->created_at)->format('Y-m-d H:i') }}
                    </span>
                    <span class="small opacity-75">
                        {{ trans_or('pos.updated_at', 'آخر تعديل') }}:
                        {{ optional($p->updated_at)->format('Y-m-d H:i') }}
                    </span>
                </div>

            </div>
        </div>
    </div>

    {{-- ===== المحتوى الرئيسى ===== --}}
    <div class="row g-3">

        {{-- العمود الأيسر: بيانات أساسية + الوصف --}}
        <div class="col-lg-7">
            <div class="card prod-card mb-3">
                <div class="card-header bg-light border-0">
                    <span class="prod-section-title">
                        <i class="mdi mdi-card-text-outline me-1"></i>
                        {{ trans_or('pos.product_basic_info', 'البيانات الأساسية') }}
                    </span>
                </div>
                
                <div class="card-body">

                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2">
                            <div class="prod-meta-label">{{ trans_or('pos.product_name_ar', 'الاسم بالعربية') }}</div>
                            <div class="prod-meta-value">{{ $p->name_ar ?: '—' }}</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="prod-meta-label">{{ trans_or('pos.product_name_en', 'الاسم بالإنجليزية') }}</div>
                            <div class="prod-meta-value">{{ $p->name_en ?: '—' }}</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="prod-meta-label">{{ trans_or('pos.product_description_ar', 'الوصف بالعربية') }}</div>
                        <div class="prod-meta-value">
                            {{ $p->description_ar ?: __('pos.no_value') }}
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="prod-meta-label">{{ trans_or('pos.product_description_en', 'الوصف بالإنجليزية') }}
                        </div>
                        <div class="prod-meta-value">
                            {{ $p->description_en ?: __('pos.no_value') }}
                        </div>
                    </div>
                <div>
                    -----------
                </div>
<div class="col-md-4">
    <div class="prod-meta-label">{{ trans_or('pos.image_path', 'صورة المنتج') }}</div>
    <div class="prod-meta-value">

        @if($p->image_path)
            <a href="{{ asset($p->image_path) }}" target="_blank"
               class="d-inline-block">
                <img src="{{ asset($p->image_path) }}"
                     alt="{{ $name }}"
                     class="img-thumbnail rounded-3 shadow-sm"
                     style="max-height: 120px; max-width: 100%; object-fit: cover;">
            </a>
            <div class="small text-muted mt-1">
                {{ trans_or('pos.view_image', 'اضغط على الصورة لعرضها بالحجم الكامل') }}
            </div>
        @else
            <div class="d-flex align-items-center gap-2 text-muted">
                <span class="avatar-sm d-inline-flex align-items-center justify-content-center rounded-circle bg-light">
                    <i class="mdi mdi-image-off-outline"></i>
                </span>
                <span>{{ trans_or('pos.no_image', 'لا توجد صورة مسجّلة لهذا المنتج.') }}</span>
            </div>
        @endif

    </div>
</div>

                </div>
            </div>

            {{-- الصلاحية --}}
            <div class="card prod-card">
                <div class="card-header bg-light border-0">
                    <span class="prod-section-title">
                        <i class="mdi mdi-calendar-clock-outline me-1"></i>
                        {{ trans_or('pos.product_expiry_info', 'بيانات الصلاحية') }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="prod-meta-label">{{ trans_or('pos.has_expiry', 'له صلاحية؟') }}</div>
                            <div class="prod-meta-value">{{ $hasExpiryLabel }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="prod-meta-label">{{ trans_or('pos.expiry_date', 'تاريخ انتهاء الصلاحية') }}</div>
                            <div class="prod-meta-value">
                                {{ $p->expiry_date ? \Carbon\Carbon::parse($p->expiry_date)->format('Y-m-d') : '—' }}
                            </div>
                        </div>

                    </div>
                </div>
                
            </div>

        </div>

        {{-- العمود الأيمن: التصنيف + الوحدات + الباركود --}}
        <div class="col-lg-5">


            {{-- الوحدات + الأسعار --}}
            <div class="card prod-card mb-3">
                <div class="card-header bg-light border-0">
                    <span class="prod-section-title">
                        <i class="mdi mdi-ruler-square me-1"></i>
                        {{ trans_or('pos.product_units_info', 'الوحدات والأسعار') }}
                    </span>
                </div>
                <div class="card-body">



                    <hr class="my-2">

                    {{-- جدول تفصيلي لكل الوحدات من product_units --}}
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-nowrap">{{ trans_or('pos.unit_level', 'المستوى') }}</th>
                                    <th class="text-nowrap">{{ trans_or('pos.unit_name', 'الوحدة') }}</th>
                                    <th class="text-nowrap text-center">
                                        {{ trans_or('pos.conversion_factor', 'معامل التحويل') }}</th>
                                    <th class="text-nowrap text-end">{{ trans_or('pos.cost_price', 'سعر التكلفة') }}</th>
                                    <th class="text-nowrap text-end">{{ trans_or('pos.sale_price', 'سعر البيع') }}</th>
                                    <th class="text-nowrap text-center">{{ trans_or('pos.is_default', 'افتراضية؟') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($units as $u)
                                    <tr>
                                        <td class="text-nowrap">
                                            @php
                                                $levelKey = 'pos.unit_level_' . $u->level;
                                            @endphp
                                            {{ __($levelKey) !== $levelKey ? __($levelKey) : enum_label($u->level) }}
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($u->unit)
                                                {{ $locale === 'ar'
                                                    ? $u->unit->name_ar ?? ($u->unit->name_en ?? $u->unit->name)
                                                    : $u->unit->name_en ?? ($u->unit->name_ar ?? $u->unit->name) }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{ $u->conversion_factor }}
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($u->cost_price, 2) }}
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($u->sale_price, 2) }}
                                        </td>
                                        <td class="text-center">
                                            @if ($u->is_default)
                                                <span class="badge bg-success-subtle text-success">
                                                    {{ __('pos.yes') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">
                                                    {{ __('pos.no') }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            {{ trans_or('pos.no_units_found', 'لا توجد وحدات معرفة لهذا المنتج.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            {{-- الباركود --}}
            <div class="card prod-card">
                <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                    <span class="prod-section-title">
                        <i class="mdi mdi-barcode-scan me-1"></i>
                        {{ trans_or('pos.barcode', 'الباركود') }}
                    </span>
                </div>
                <div class="card-body">
                    @if ($p->barcode)
                        <div class="prod-barcode-card">
                            <svg id="productBarcodeSvg" class="prod-barcode-svg"></svg>
                            <div class="prod-barcode-text mt-2">{{ $p->barcode }}</div>

                            <button type="button" class="btn btn-secondary rounded-pill px-4 shadow-sm btn-sm mt-3"
                                onclick="viewBarcode('{{ $p->barcode }}', '{{ e($name) }}')">
                                <i class="mdi mdi-eye-outline me-1"></i>
                                {{ trans_or('pos.view_barcode', 'عرض / طباعة الباركود') }}
                            </button>
                        </div>
                    @else
                        <span class="text-muted">
                            {{ trans_or('pos.no_barcode', 'لم يتم تسجيل باركود لهذا المنتج.') }}
                        </span>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- بطاقة أرصدة المخزون --}}
    <div class="card prod-card mt-3">
        <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
            <span class="prod-section-title">
                <i class="mdi mdi-warehouse me-1"></i>
                {{ trans_or('pos.product_stock_balances', 'أرصدة المخزون حسب المخازن والباتشات') }}
            </span>

            <div class="small text-muted">
                {{ trans_or('pos.total_quantity', 'إجمالي الرصيد') }}:
                <strong>{{ number_format($totals['quantity'], 2) }}</strong>
                |
                {{ trans_or('pos.total_reserved', 'إجمالي المحجوز') }}:
                <strong>{{ number_format($totals['reserved'], 2) }}</strong>
                |
                {{ trans_or('pos.total_available_qty', 'الرصيد المتاح') }}:
                <strong>{{ number_format($totals['available'], 2) }}</strong>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ trans_or('pos.store', 'المخزن') }}</th>
                            <th class="text-nowrap">{{ trans_or('pos.base_unit', 'الوحدة الأساسية') }}</th>
                            <th class="text-end text-nowrap">{{ trans_or('pos.quantity_base', 'الرصيد (أساسي)') }}</th>
                            <th class="text-end text-nowrap">{{ trans_or('pos.available_quantity', 'متاح') }}</th>
                            <th class="text-end text-nowrap">{{ trans_or('pos.average_cost', 'متوسط التكلفة') }}</th>
                            <th class="text-nowrap">{{ trans_or('pos.batch_no', 'رقم التشغيلة') }}</th>
                            <th class="text-nowrap">{{ trans_or('pos.expiry_date', 'تاريخ الصلاحية') }}</th>
                            <th class="text-nowrap">{{ trans_or('pos.last_movement_at', 'آخر حركة') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($balances as $row)
                            @php
                                $available = (float) $row->quantity - (float) $row->reserved_quantity;
                            @endphp
                            <tr>
                                <td>
                                    @php $s = $row->store; @endphp
                                    {{ $s
                                        ? ($locale === 'ar'
                                            ? $s->name_ar ?? ($s->name_en ?? ($s->name ?? '—'))
                                            : $s->name_en ?? ($s->name_ar ?? ($s->name ?? '—')))
                                        : '—' }}
                                </td>

                                <td class="text-nowrap">
                                    @if ($row->baseUnit)
                                        {{ $locale === 'ar'
                                            ? $row->baseUnit->name_ar ?? ($row->baseUnit->name_en ?? $row->baseUnit->name)
                                            : $row->baseUnit->name_en ?? ($row->baseUnit->name_ar ?? $row->baseUnit->name) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-end">
                                    {{ number_format($row->quantity, 2) }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($available, 2) }}
                                </td>
                                <td class="text-end">
                                    {{ number_format($row->average_cost, 2) }}
                                </td>
                                <td class="text-nowrap">
                                    {{ $row->batch_no ?: '—' }}
                                </td>
                                <td class="text-nowrap">
                                    {{ $row->expiry_date ? \Carbon\Carbon::parse($row->expiry_date)->format('Y-m-d') : '—' }}
                                </td>
                                <td class="text-nowrap">
                                    {{ $row->last_movement_at ? \Carbon\Carbon::parse($row->last_movement_at)->format('Y-m-d H:i') : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    {{ trans_or('pos.no_stock_balances', 'لا توجد أرصدة مخزون مسجلة لهذا المنتج.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal عام لعرض / طباعة الباركود --}}
    <div class="modal fade" id="barcodeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title">
                        {{ trans_or('pos.barcode_title', 'الباركود') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="{{ trans_or('pos.close', 'إغلاق') }}"></button>
                </div>
                <div class="modal-body pt-1">

                    <div id="barcodeLabel" class="text-center mb-2 fw-semibold small text-muted"></div>

                    <div class="barcode-card">
                        <svg id="barcodeSvg"></svg>
                        <div id="barcodeCode" class="barcode-text mt-2"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

{{-- JsBarcode + سكربتات --}}
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    // رسم الباركود داخل صفحة التفاصيل
    function renderProductBarcode() {
        const svg = document.getElementById('productBarcodeSvg');
        if (!svg) return;

        const code = @json($p->barcode);
        if (!code) return;

        try {
            JsBarcode(svg, code, {
                format: "CODE128",
                height: 70,
                lineColor: "#000",
                displayValue: false,
                margin: 0
            });
        } catch (e) {
            console.error(e);
        }
    }

    // عرض الباركود فى المودال
    function viewBarcode(code, label) {
        const lbl = document.getElementById('barcodeLabel');
        const codeEl = document.getElementById('barcodeCode');
        const svg = document.getElementById('barcodeSvg');

        lbl.textContent = label || '';
        codeEl.textContent = code || '';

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

    document.addEventListener('DOMContentLoaded', () => {
        renderProductBarcode();
    });

    document.addEventListener('livewire:load', () => {
        Livewire.hook('message.processed', () => {
            renderProductBarcode();
        });
    });
</script>
</div>
