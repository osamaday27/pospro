<div class="container-fluid px-3">
        @can('inventory.warehouses.manage')

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
            <strong>تحقق من الإدخالات:</strong>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        .stylish-card{border:1px solid rgba(0,0,0,.06)}
        .header-brand{background:linear-gradient(135deg,#1a5490 0%,#2a6fb9 100%);color:#fff;border-radius:16px;padding:1rem 1.25rem}
        .table thead th{background:#f8f9fc;white-space:nowrap}
        .table td,.table th{vertical-align:middle}
    </style>

    <div class="header-brand mb-3">
        <h5 class="mb-0 text-white"><i class="mdi mdi-swap-horizontal me-1"></i> تحويل بين المخازن</h5>
        <div class="small opacity-75">الرصيد يظهر بالوحدة الصغرى. الوحدة لتحديد طريقة إدخال الكمية.</div>
    </div>

    <div class="card rounded-4 shadow-sm stylish-card">
        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- التاريخ --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-calendar"></i> تاريخ الحركة</label>
                    <input type="date" class="form-control" wire:model="movement_date">
                    @error('movement_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- من مخزن --}}
                <div class="col-lg-4">
                    <label class="form-label mb-1"><i class="mdi mdi-warehouse"></i> من مخزن</label>
                    <input type="text" class="form-control mb-2" placeholder="ابحث باسم/كود المخزن..."
                           wire:model.debounce.300ms="fromSearch">
                    <select class="form-select" wire:model="from_warehouse_id">
                        <option value="">— اختر المخزن —</option>
                        @foreach ($fromOptions as $w)
                            <option value="{{ $w['id'] }}">{{ $w['label'] }}</option>
                        @endforeach
                    </select>
                    @error('from_warehouse_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- إلى مخزن --}}
                <div class="col-lg-4">
                    <label class="form-label mb-1"><i class="mdi mdi-warehouse"></i> إلى مخزن</label>
                    <input type="text" class="form-control mb-2" placeholder="ابحث باسم/كود المخزن..."
                           wire:model.debounce.300ms="toSearch">
                    <select class="form-select" wire:model="to_warehouse_id">
                        <option value="">— اختر المخزن —</option>
                        @foreach ($toOptions as $w)
                            <option value="{{ $w['id'] }}">{{ $w['label'] }}</option>
                        @endforeach
                    </select>
                    @error('to_warehouse_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- مرجع --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1">مرجع يدوي</label>
                    <input type="text" class="form-control" wire:model="manual_ref" placeholder="REF-TR-001">
                </div>

                {{-- تفاصيل --}}
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold"><i class="mdi mdi-format-list-bulleted"></i> تفاصيل الأصناف</div>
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
                            <th style="min-width:280px">المنتج (ابحث ثم اختر)</th>
                            <th style="min-width:180px">الوحدة (إدخال)</th>
                            <th style="width:160px" class="text-center">الرصيد (صغرى)</th>
                            <th style="min-width:160px">الكمية</th>
                            <th style="min-width:180px">Batch (اختياري)</th>
                            <th style="min-width:160px">الصلاحية</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($rows as $i => $row)
                            @php
                                $hasProduct = !empty($rows[$i]['product_id']);
                                $hasUnit    = !empty($rows[$i]['unit_id']);
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <button type="button" class="btn btn-light btn-sm"
                                            wire:click="removeRow({{ $i }})" title="حذف السطر">
                                        <i class="mdi mdi-trash-can-outline text-danger"></i>
                                    </button>
                                </td>

                                {{-- المنتج --}}
                                <td>
                                    <input type="text" class="form-control mb-2"
                                           placeholder="{{ $from_warehouse_id ? 'ابحث باسم/كود المنتج...' : 'اختر المخزن أولًا' }}"
                                           wire:model.debounce.300ms="rows.{{ $i }}.productSearch"
                                           {{ $from_warehouse_id ? '' : 'disabled' }}>
                                    <select class="form-select" wire:model="rows.{{ $i }}.product_id"
                                            wire:change="selectProductFromSelect({{ $i }})"
                                            {{ $from_warehouse_id ? '' : 'disabled' }}>
                                        <option value="">— اختر المنتج —</option>
                                        @foreach ($productOptions[$i] ?? [] as $p)
                                            <option value="{{ $p['id'] }}">{{ $p['label'] }}</option>
                                        @endforeach
                                    </select>
                                    @error("rows.$i.product_id") <small class="text-danger">{{ $message }}</small> @enderror
                                </td>

                                {{-- الوحدة (لتحديد طريقة إدخال الكمية) --}}
                                <td>
                                    <select class="form-select" wire:model="rows.{{ $i }}.unit_id"
                                            {{ $hasProduct ? '' : 'disabled' }}>
                                        <option value="">{{ $hasProduct ? 'اختر الوحدة' : 'اختر المنتج أولًا' }}</option>
                                        @foreach ($unitsOptions[$i] ?? [] as $u)
                                            <option value="{{ $u['id'] }}">{{ $u['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error("rows.$i.unit_id") <small class="text-danger">{{ $message }}</small> @enderror
                                    <div class="form-text">اختيار الوحدة يحدد طريقة إدخال الكمية فقط.</div>
                                </td>

                                {{-- الرصيد (صغرى) --}}
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        {{ number_format((float)($rows[$i]['onhand'] ?? 0), 4) }}
                                        @if(!empty($rows[$i]['small_unit']))
                                            <small class="text-muted">/ {{ $rows[$i]['small_unit'] }}</small>
                                        @endif
                                    </span>
                                </td>

                                {{-- الكمية: دروب داون + إدخال يدوي --}}
                                <td>
                                    <div class="d-flex gap-2">
                                        <select class="form-select"
                                                style="max-width: 150px"
                                                wire:model="rows.{{ $i }}.qty_select"
                                                {{ $hasUnit ? '' : 'disabled' }}>
                                            <option value="">— اختر الكمية —</option>
                                            @foreach (($qtyOptions[$i] ?? []) as $qv)
                                                <option value="{{ $qv }}">{{ $qv }}</option>
                                            @endforeach
                                            <option value="__custom">إدخال يدوي</option>
                                        </select>

                                        @if (($rows[$i]['qty_select'] ?? null) === '__custom')
                                            <input type="number" step="0.0001" class="form-control text-center"
                                                   wire:model.lazy="rows.{{ $i }}.qty_custom"
                                                   placeholder="0.0000">
                                        @endif
                                    </div>
                                    @error("rows.$i.qty") <small class="text-danger">{{ $message }}</small> @enderror
                                </td>

                                {{-- الباتش (اختياري) --}}
                                <td>
                                    <select class="form-select"
                                            wire:model="rows.{{ $i }}.batch_select"
                                            {{ $hasUnit ? '' : 'disabled' }}>
                                        <option value="">— بدون باتش محدد —</option>
                                        @foreach ($batchOptions[$i] ?? [] as $b)
                                            <option value="{{ $b['value'] }}">{{ $b['label'] }}</option>
                                        @endforeach
                                    </select>
                                    {{-- لا خطأ مطلوب هنا لأنّه اختياري --}}
                                </td>

                                {{-- الصلاحية (تُحدد تلقائيًا لو اخترت باتش موجود) --}}
                                <td>
                                    <input type="date" class="form-control"
                                           wire:model="rows.{{ $i }}.expiry_date" disabled>
                                    @if (!empty($rows[$i]['batch_select']))
                                        <div class="form-text">تم ضبطها من الباتش.</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i> حفظ
                    </button>
                    <a href="{{ route('inventory.transaction.transfer.manage') }}"
                       class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-refresh"></i> إعادة تحميل
                    </a>
                </div>

            </form>
        </div>
    </div>
    @endcan
</div>
