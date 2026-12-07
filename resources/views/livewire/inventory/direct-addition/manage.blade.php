<div class="container-fluid px-3">
    @can('inventory.warehouses.manage')
    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn btn-close" data-bs-dismiss="alert"
                aria-label="{{ __('pos.common.close') }}"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
            <strong>{{ __('pos.common.form_errors_title') }}</strong>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn btn-close" data-bs-dismiss="alert"
                aria-label="{{ __('pos.common.close') }}"></button>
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

        .muted {
            color: #98a2b3
        }

        .batch-clear {
            position: absolute;
            inset-inline-end: 8px;
            top: 8px
        }
    </style>

    <div class="header-brand mb-3">
        <h5 class="mb-0 text-white">
            <i class="mdi mdi-database-plus me-1"></i> {{ $pageTitle ?: __('pos.direct_add.title') }}
        </h5>
        @unless ($pageTitle)
            <div class="small opacity-75">{{ __('pos.direct_add.subtitle') }}</div>
        @endunless
    </div>

    <div class="card rounded-4 shadow-sm stylish-card">
        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- التاريخ --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1">
                        <i class="mdi mdi-calendar"></i> {{ __('pos.direct_add.movement_date') }}
                    </label>
                    <input type="date" class="form-control" wire:model="movement_date"
                        aria-label="{{ __('pos.direct_add.movement_date') }}">
                    @error('movement_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- المخزن: حقل بحث + قائمة --}}
                <div class="col-lg-5">
                    <label class="form-label mb-1">
                        <i class="mdi mdi-warehouse"></i> {{ __('pos.direct_add.warehouse') }}
                    </label>
                    <input type="text" class="form-control mb-2"
                        placeholder="{{ __('pos.direct_add.search_warehouse_placeholder') }}"
                        wire:model.debounce.300ms="warehouseSearch"
                        aria-label="{{ __('pos.direct_add.search_warehouse_placeholder') }}">
                    <select class="form-select" wire:model="warehouse_id" wire:change="selectWarehouseFromSelect"
                        aria-label="{{ __('pos.direct_add.warehouse') }}">
                        <option value="">{{ __('pos.direct_add.select_warehouse') }}</option>
                        @foreach ($warehouseOptions as $w)
                            <option value="{{ $w['id'] }}">{{ $w['label'] }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- المورد --}}
                <div class="col-lg-4">
                    <label class="form-label mb-1">
                        <i class="mdi mdi-truck"></i> {{ __('pos.direct_add.supplier') }}
                    </label>
                    <select class="form-select" wire:model="supplier_id"
                        aria-label="{{ __('pos.direct_add.supplier') }}">
                        <option value="">{{ __('pos.direct_add.no_supplier') }}</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s['id'] }}">{{ $s['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- مرجع يدوي --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1">{{ __('pos.direct_add.manual_ref') }}</label>
                    <input type="text" class="form-control" wire:model="manual_ref"
                        placeholder="{{ __('pos.direct_add.manual_ref_placeholder') }}"
                        aria-label="{{ __('pos.direct_add.manual_ref') }}">
                </div>

                {{-- ملاحظات --}}
                <div class="col-12">
                    <label class="form-label mb-1">
                        <i class="mdi mdi-note-text-outline"></i> {{ __('pos.direct_add.notes') }}
                    </label>
                    <textarea class="form-control" rows="2" wire:model="notes"
                        placeholder="{{ __('pos.direct_add.notes_placeholder') }}" aria-label="{{ __('pos.direct_add.notes') }}"></textarea>
                </div>

                {{-- تفاصيل الأصناف --}}
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold">
                            <i class="mdi mdi-format-list-bulleted"></i> {{ __('pos.direct_add.lines_title') }}
                        </div>
                        <button type="button" class="btn btn-outline-primary rounded-pill px-3 shadow-sm"
                            wire:click="addRow">
                            <i class="mdi mdi-plus"></i> {{ __('pos.direct_add.add_line') }}
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width:40px"></th>
                                <th style="min-width:280px">{{ __('pos.direct_add.col_product') }}</th>
                                <th style="min-width:200px">{{ __('pos.direct_add.col_unit') }}</th>
                                <th style="width:120px" class="text-center">{{ __('pos.direct_add.col_onhand') }}</th>
                                <th style="width:140px">{{ __('pos.direct_add.col_qty') }}</th>
                                <th style="min-width:160px">{{ __('pos.direct_add.col_expiry') }}</th>
                                <th style="min-width:200px">{{ __('pos.direct_add.col_batch') }}</th>
                                <th style="min-width:180px">{{ __('pos.direct_add.col_reason') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $i => $row)
                                <tr>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-light btn-sm"
                                            wire:click="removeRow({{ $i }})"
                                            title="{{ __('pos.direct_add.remove_line') }}"
                                            aria-label="{{ __('pos.direct_add.remove_line') }}">
                                            <i class="mdi mdi-trash-can-outline text-danger"></i>
                                        </button>
                                    </td>

                                    {{-- المنتج: بحث + قائمة --}}
                                    <td>
                                        <input type="text" class="form-control mb-2"
                                            placeholder="{{ $warehouse_id ? __('pos.direct_add.search_product_placeholder') : __('pos.direct_add.select_warehouse_first') }}"
                                            wire:model.debounce.300ms="rows.{{ $i }}.productSearch"
                                            {{ $warehouse_id ? '' : 'disabled' }}
                                            aria-label="{{ __('pos.direct_add.search_product_placeholder') }}">
                                        <select class="form-select" wire:model="rows.{{ $i }}.product_id"
                                            wire:change="selectProductFromSelect({{ $i }})"
                                            {{ $warehouse_id ? '' : 'disabled' }}
                                            aria-label="{{ __('pos.direct_add.col_product') }}">
                                            <option value="">{{ __('pos.direct_add.select_product') }}</option>
                                            @foreach ($productOptions[$i] ?? [] as $p)
                                                <option value="{{ $p['id'] }}">{{ $p['label'] }}</option>
                                            @endforeach
                                        </select>
                                        @error("rows.$i.product_id")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </td>

                                    {{-- الوحدة --}}
                                    <td>
                                        <select class="form-select" wire:model="rows.{{ $i }}.unit_id"
                                            aria-label="{{ __('pos.direct_add.col_unit') }}">
                                            <option value="">
                                                {{ !empty($rows[$i]['product_id']) ? __('pos.direct_add.select_unit') : __('pos.direct_add.select_product_first') }}
                                            </option>
                                            @foreach ($unitsOptions[$i] ?? [] as $u)
                                                <option value="{{ $u['id'] }}">{{ $u['name'] }}</option>
                                            @endforeach
                                        </select>
                                        @error("rows.$i.unit_id")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                        <div class="form-text">{{ __('pos.direct_add.units_hint') }}</div>
                                    </td>

                                    {{-- الرصيد --}}
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">
                                            {{ number_format((float) ($rows[$i]['onhand'] ?? 0), 4) }}
                                        </span>
                                    </td>

                                    {{-- الكمية --}}
                                    <td>
                                        <input type="number" step="0.0001" class="form-control text-center"
                                            wire:model.lazy="rows.{{ $i }}.qty"
                                            placeholder="{{ __('pos.direct_add.qty_placeholder') }}"
                                            aria-label="{{ __('pos.direct_add.col_qty') }}">
                                        @error("rows.$i.qty")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </td>

                                    {{-- الصلاحية --}}
                                    @php
                                        $selectedBatch = $rows[$i]['batch_no'] ?? null;
                                        $knownBatch = collect($batchOptions[$i] ?? [])->firstWhere(
                                            'value',
                                            $selectedBatch,
                                        );
                                    @endphp
                                    <td>
                                        <input type="date" class="form-control"
                                            wire:model="rows.{{ $i }}.expiry_date"
                                            {{ $knownBatch ? 'disabled' : '' }}>
                                        @if ($knownBatch)
                                            <div class="form-text">{{ __('pos.direct_add.expiry_locked_from_batch') }}
                                            </div>
                                        @endif

                                    </td>

                                    {{-- الباتش --}}
                                    @php
                                        $selectedKey = $rows[$i]['batch_select'] ?? null; // __NEW__ أو قيمة باتش موجود
                                        $knownBatch =
                                            $selectedKey && $selectedKey !== '__NEW__'
                                                ? collect($batchOptions[$i] ?? [])->firstWhere('value', $selectedKey)
                                                : null;
                                    @endphp
                                    <td>
                                        <div class="position-relative">
                                            <select class="form-select"
                                                wire:model="rows.{{ $i }}.batch_select"
                                                {{ empty($rows[$i]['product_id']) || empty($rows[$i]['unit_id']) ? 'disabled' : '' }}
                                                aria-label="{{ __('pos.direct_add.col_batch') }}">
                                                <option value="__NEW__">{{ __('pos.direct_add.new_batch') }}</option>
                                                @foreach ($batchOptions[$i] ?? [] as $b)
                                                    <option value="{{ $b['value'] }}">{{ $b['label'] }}</option>
                                                @endforeach
                                            </select>

                                            @if (!empty($rows[$i]['batch_select']) && $rows[$i]['batch_select'] !== '__NEW__')
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-secondary batch-clear"
                                                    wire:click="$set('rows.{{ $i }}.batch_select','__NEW__')"
                                                    title="{{ __('pos.direct_add.clear_selection') }}"
                                                    aria-label="{{ __('pos.direct_add.clear_selection') }}">×</button>
                                            @endif
                                        </div>

                                        {{-- لو اختار "باتش جديد" افتح حقل الإدخال --}}
                                        @if (
                                            ($rows[$i]['batch_select'] ?? null) === '__NEW__' &&
                                                !empty($rows[$i]['product_id']) &&
                                                !empty($rows[$i]['unit_id']))
                                            <input type="text" class="form-control mt-2"
                                                wire:model.lazy="rows.{{ $i }}.batch_no" maxlength="190"
                                                placeholder="{{ __('pos.direct_add.enter_new_batch_placeholder') }}"
                                                aria-label="{{ __('pos.direct_add.enter_new_batch_placeholder') }}">
                                            <div class="form-text">{{ __('pos.direct_add.new_batch_hint') }}</div>
                                        @endif

                                        <div class="form-text">{{ __('pos.direct_add.batch_hint') }}</div>
                                    </td>

                                    {{-- السبب --}}
                                    <td>
                                        <input type="text" class="form-control"
                                            wire:model.lazy="rows.{{ $i }}.reason"
                                            placeholder="{{ __('pos.direct_add.reason_placeholder') }}"
                                            aria-label="{{ __('pos.direct_add.col_reason') }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i> {{ __('pos.common.save') }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
                        wire:click="resetForm">
                        <i class="mdi mdi-refresh"></i> {{ __('pos.common.reset') }}
                    </button>
                </div>

            </form>
        </div>
    </div>
    @endcan
</div>
