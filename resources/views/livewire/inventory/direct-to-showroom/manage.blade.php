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
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
            <strong>تحقق من الإدخالات:</strong>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        .stylish-card {
            border: 1px solid rgba(0, 0, 0, .06)
        }

        .header-brand {
            background: linear-gradient(135deg, #1a5490 0%, #2a6fb9 100%);
            color: #fff;
            border-radius: 16px;
            padding: 1rem 1.25rem
        }

        .table thead th {
            background: #f8f9fc;
            white-space: nowrap
        }

        .table td,
        .table th {
            vertical-align: middle
        }
    </style>

    <div class="header-brand mb-3">
        <h5 class="mb-0 text-white"><i class="mdi mdi-truck-delivery-outline me-1"></i> إضافة مباشرة للمخزن</h5>
        <div class="small opacity-75">اختر المخزن أولًا — لن تظهر المنتجات إلا المرتبطة بهذا المخزن.</div>
    </div>

    <div class="card rounded-4 shadow-sm stylish-card">
        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- التاريخ --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-calendar"></i> تاريخ الحركة</label>
                    <input type="date" class="form-control" wire:model="movement_date">
                    @error('movement_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- المخزن --}}
                <div class="col-lg-4" wire:ignore>
                    <label class="form-label mb-1"><i class="mdi mdi-warehouse"></i> المخزن</label>
                    <select class="form-select select2-warehouse" id="warehouseSelect">
                        <option value="">— اختر المخزن —</option>
                        @foreach ($warehouses as $w)
                            <option value="{{ $w->id }}">
                                {{ is_string($w->name) ? $w->name : $w->name['ar'] ?? ($w->name['en'] ?? $w->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>



                {{-- المورّد (اختياري) --}}
                <div class="col-lg-5">
                    <label class="form-label mb-1"><i class="mdi mdi-truck"></i> المورّد</label>
                    <select class="form-select" wire:model="supplier_id">
                        <option value="">— بدون مورّد —</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}">
                                {{ is_string($s->name) ? $s->name : $s->name['ar'] ?? ($s->name['en'] ?? $s->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- مرجع يدوي --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1">مرجع يدوي</label>
                    <input type="text" class="form-control" wire:model="manual_ref" placeholder="REF-001">
                </div>

                {{-- ملاحظات --}}
                <div class="col-12">
                    <label class="form-label mb-1"><i class="mdi mdi-note-text-outline"></i> ملاحظات</label>
                    <textarea class="form-control" rows="2" wire:model="notes" placeholder="ملاحظات إضافية"></textarea>
                </div>

                {{-- تفاصيل الأصناف --}}
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold">
                            <i class="mdi mdi-format-list-bulleted"></i> تفاصيل الأصناف
                        </div>

                        <button type="button" class="btn btn-outline-primary rounded-pill px-3 shadow-sm"
                            wire:click="addRow">
                            <i class="mdi mdi-plus"></i> إضافة صنف
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width:40px"></th>
                                <th style="min-width:260px">المنتج</th>
                                <th style="min-width:200px">الوحدة</th>
                                <th style="width:120px" class="text-center">الرصيد</th>
                                <th style="width:140px">الكمية</th>
                                <th style="min-width:160px">تاريخ الصلاحية</th>
                                <th style="min-width:160px">Batch</th>
                                <th style="min-width:180px">سبب/ملاحظة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $i => $row)
                                <tr>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-light btn-sm"
                                            wire:click="removeRow({{ $i }})" title="حذف السطر">
                                            <i class="mdi mdi-trash-can-outline text-danger"></i>
                                        </button>
                                    </td>
                                    <td wire:ignore>
                                        <select class="form-select select2-product" data-index="{{ $i }}"
                                            {{ !$warehouse_id ? 'disabled' : '' }}>
                                            <option value="">
                                                {{ $warehouse_id ? 'اختر المنتج' : 'اختر المخزن أولًا' }}</option>
                                            @foreach ($products as $p)
                                                @php
                                                    $pid = is_array($p) ? $p['id'] ?? null : $p->id ?? null;
                                                    if (is_array($p)) {
                                                        $nameArray = $p['name'] ?? [];
                                                        if (is_array($nameArray)) {
                                                            $pname =
                                                                $nameArray['ar'] ??
                                                                ($nameArray['en'] ??
                                                                    (array_values($nameArray)[0] ?? ''));
                                                        } else {
                                                            $pname = (string) $nameArray;
                                                        }
                                                    } else {
                                                        $pname = $p->name ?? '';
                                                    }
                                                @endphp

                                                <option value="{{ $pid }}">{{ $pname }}</option>
                                            @endforeach

                                        </select>
                                    </td>




                                    {{-- الوحدة --}}
                                    <td>
                                        <select class="form-select" wire:model="rows.{{ $i }}.unit_id"
                                            {{ empty($rows[$i]['product_id']) ? 'disabled' : '' }}>
                                            <option value="">
                                                {{ !empty($rows[$i]['product_id']) ? 'اختر الوحدة' : 'اختر المنتج أولًا' }}
                                            </option>
                                            @foreach ($unitsOptions[$i] ?? [] as $u)
                                                <option value="{{ $u['id'] }}">{{ $u['name'] }}</option>
                                            @endforeach
                                        </select>
                                        @error("rows.$i.unit_id")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                        <div class="form-text">لا تظهر هنا إلا الوحدات المعرفة لهذا المنتج.</div>
                                    </td>

                                    {{-- الرصيد (تعليمي) --}}
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">
                                            {{ number_format((float) ($rows[$i]['onhand'] ?? 0), 4) }}
                                        </span>
                                    </td>

                                    {{-- الكمية --}}
                                    <td>
                                        <input type="number" step="0.0001" class="form-control text-center"
                                            wire:model.lazy="rows.{{ $i }}.qty" placeholder="0.0000">
                                        @error("rows.$i.qty")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </td>

                                    <td><input type="date" class="form-control"
                                            wire:model="rows.{{ $i }}.expiry_date"></td>
                                    <td><input type="text" class="form-control"
                                            wire:model.lazy="rows.{{ $i }}.batch_no"
                                            placeholder="BATCH-001"></td>
                                    <td><input type="text" class="form-control"
                                            wire:model.lazy="rows.{{ $i }}.reason"
                                            placeholder="سبب (اختياري)"></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i> حفظ
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
                        wire:click="resetForm">
                        <i class="mdi mdi-refresh"></i> إعادة ضبط
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('livewire:load', function() {

    // 🏠 تهيئة Select2 للمخازن
    function initWarehouseSelect() {
        $('.select2-warehouse').select2({
            placeholder: "اختر المخزن",
            width: '100%'
        }).off('change').on('change', function() {
            const val = $(this).val();
            // ✅ استدعاء الدالة الصحيحة في Livewire
            @this.call('warehouseChanged', val);
        });
    }

    // 📦 تهيئة Select2 للمنتجات
    function initProductSelects() {
        $('.select2-product').select2({
            placeholder: "ابحث عن المنتج...",
            width: '100%'
        }).off('change').on('change', function() {
            const index = $(this).data('index');
            const val = $(this).val();
            @this.set(`rows.${index}.product_id`, val);
            @this.call('refreshUnits', index);
        });
    }

    // ▶️ أول تحميل
    initWarehouseSelect();
    initProductSelects();

    // ♻️ إعادة التهيئة بعد أي تحديث في DOM Livewire
    Livewire.hook('message.processed', () => {
        initWarehouseSelect();
        initProductSelects();
    });

    // 📢 عند تحديث المنتجات من السيرفر
    window.addEventListener('products-updated', () => {
        initProductSelects();
    });
});
</script>
