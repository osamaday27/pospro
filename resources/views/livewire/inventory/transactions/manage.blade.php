<div class="container-fluid">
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
            <i class="mdi mdi-alert-circle-outline me-2"></i><strong>{{ __('pos.form_errors_title') }}</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $locale = app()->getLocale() ?: 'ar';
        $resolveName = function ($val) use ($locale) {
            if (is_string($val) && strlen($val) && $val[0] === '{') {
                $arr = json_decode($val, true) ?: [];
                return $arr[$locale] ?? ($arr['ar'] ?? ($arr['en'] ?? $val));
            }
            if (is_array($val)) {
                return $val[$locale] ?? ($val['ar'] ?? ($val['en'] ?? reset($val)));
            }
            return $val;
        };
    @endphp

    <style>
        .stylish-card {
            border: 1px solid rgba(0, 0, 0, .06)
        }

        .table thead th {
            background: #f8f9fc;
            white-space: nowrap
        }

        .table td,
        .table th {
            vertical-align: middle
        }

        .hero {
            background: linear-gradient(135deg, #1a5490 0%, #2f6fb3 50%, #4a89cc 100%);
            color: #fff;
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 14px
        }
    </style>

    {{-- Hero --}}
    <div class="hero d-flex align-items-center justify-content-between">
        <div>
            <div class="fw-bold fs-5"><i class="mdi mdi-swap-horizontal-bold me-1"></i> {{ __('pos.trx_form_title') }}
            </div>
            <div class="small text-white-50">{{ __('pos.trx_index_subtitle') }}</div>
        </div>
    </div>

    <div class="card rounded-4 shadow-sm stylish-card mb-4">
        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- التاريخ --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-calendar"></i> {{ __('pos.trx_date') }}</label>
                    <input type="date" class="form-control" wire:model="trx_date">
                    @error('trx_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- النوع --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-shuffle-variant"></i>
                        {{ __('pos.trx_type') }}</label>
                    <select class="form-select" wire:model="type">
                        <option value="in">{{ __('pos.trx_type_in') }}</option>
                        <option value="out">{{ __('pos.trx_type_out') }}</option>
                        <option value="transfer">{{ __('pos.trx_type_transfer') }}</option>
                        <option value="direct_add">{{ __('pos.trx_type_direct_add') }}</option>
                    </select>
                    <div class="form-text">{{ __('pos.hint_trx_type') }}</div>
                </div>

                {{-- مخزن المصدر --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-store-outline"></i>
                        {{ __('pos.from_warehouse') }}</label>
                    <select class="form-select" wire:model="warehouse_from_id" @disabled(!in_array($type, ['out', 'transfer']))>
                        <option value="">{{ __('pos.choose') }}</option>
                        @foreach ($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $resolveName($w->name) }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_from_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- مخزن الوجهة --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-warehouse"></i>
                        {{ __('pos.to_warehouse') }}</label>
                    <select class="form-select" wire:model="warehouse_to_id" @disabled(!in_array($type, ['in', 'transfer', 'direct_add']))>
                        <option value="">{{ __('pos.choose') }}</option>
                        @foreach ($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $resolveName($w->name) }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_to_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- ملاحظات --}}
                <div class="col-12">
                    <label class="form-label mb-1"><i class="mdi mdi-note-text-outline"></i>
                        {{ __('pos.notes') }}</label>
                    <textarea class="form-control" rows="2" wire:model="notes" placeholder='{"ar":"ملاحظة","en":"Note"}'></textarea>
                </div>

                {{-- تفاصيل الحركة --}}
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold"><i class="mdi mdi-format-list-bulleted"></i>
                            {{ __('pos.trx_items_title') }}</div>
                        <button type="button" class="btn btn-outline-primary rounded-pill px-3 shadow-sm"
                            wire:click="addRow">
                            <i class="mdi mdi-plus"></i> {{ __('pos.add_row') }}
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th style="width:40px"></th>
                                    <th style="min-width:240px">{{ __('pos.product') }}</th>
                                    <th style="min-width:180px">{{ __('pos.unit') }}</th>
                                    <th style="min-width:220px">{{ __('pos.batch_no') }}</th>
                                    <th style="width:120px" class="text-center">{{ __('pos.onhand') }}</th>
                                    <th style="width:140px">{{ __('pos.qty') }}</th>
                                    <th style="min-width:130px">{{ __('pos.uom_text') }}</th>
                                    <th style="min-width:140px">{{ __('pos.expiry_date') }}</th>
                                    <th style="min-width:160px">{{ __('pos.reason') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $i => $row)
                                    @php
                                        $pid = (int) ($row['product_id'] ?? 0);
                                        $unitsForThis = $pid ? $unitsByProduct[$pid] ?? [] : [];
                                        $batchesForThis = $pid ? $batchesByProduct[$pid] ?? [] : [];
                                        $warehouseReady = in_array($type, ['out', 'transfer'])
                                            ? (int) $warehouse_from_id
                                            : (int) $warehouse_to_id;
                                    @endphp
                                    <tr wire:key="line-{{ $i }}">
                                        <td class="text-center">
                                            <button type="button" class="btn btn-light btn-sm"
                                                onclick="confirmDelete({{ $i }})"
                                                title="{{ __('pos.remove_row') }}">
                                                <i class="mdi mdi-trash-can-outline text-danger"></i>
                                            </button>
                                        </td>

                                        {{-- المنتج --}}
                                        <td>
                                            <select class="form-select"
                                                wire:model="rows.{{ $i }}.product_id"
                                                wire:change="refreshOnhand({{ $i }})"
                                                {{ !$warehouseReady ? 'disabled' : '' }}>
                                                <option value="">
                                                    {{ $warehouseReady ? __('pos.choose_product') : __('pos.choose_warehouse_first') }}
                                                </option>
                                                @foreach ($products as $p)
                                                    <option value="{{ $p->id }}">{{ $resolveName($p->name) }}
                                                        @if (!empty($p->sku))
                                                            [{{ $resolveName($p->sku) }}]
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error("rows.$i.product_id")
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </td>

                                        {{-- الوحدة --}}
                                        <td>
                                            <select class="form-select" wire:model="rows.{{ $i }}.unit_id"
                                                wire:change="refreshOnhand({{ $i }})"
                                                @disabled(!count($unitsForThis))>
                                                <option value="">
                                                    {{ count($unitsForThis) ? __('pos.choose_unit') : __('pos.no_units_for_product') }}
                                                </option>
                                                @foreach ($unitsForThis as $u)
                                                    <option value="{{ $u['id'] }}">{{ $u['name'] }}</option>
                                                @endforeach
                                            </select>
                                            <div class="form-text">{{ __('pos.uom_text') }}: {{ $row['uom'] ?: '—' }}
                                            </div>
                                            @error("rows.$i.unit_id")
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </td>

                                        {{-- رقم التشغيلة/الدفعة --}}
                                        <td>
                                            @if (in_array($type, ['out', 'transfer']))
                                                <select class="form-select"
                                                    wire:model="rows.{{ $i }}.batch_no"
                                                    wire:change="refreshOnhand({{ $i }})"
                                                    @disabled(!count($batchesForThis))>
                                                    <option value="">
                                                        {{ count($batchesForThis) ? __('pos.choose_batch') : __('pos.no_batches') }}
                                                    </option>
                                                    @foreach ($batchesForThis as $b)
                                                        <option value="{{ $b['batch_no'] }}">
                                                            {{ $b['batch_no'] }}
                                                            @if (!empty($b['expire_date']))
                                                                —
                                                                {{ \Illuminate\Support\Carbon::parse($b['expire_date'])->format('Y-m-d') }}
                                                            @endif
                                                            — {{ number_format($b['qty'], 4) }} {{ $b['uom'] ?? '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @php
                                                    $sel = null;
                                                    foreach ($batchesForThis as $bb) {
                                                        if (($row['batch_no'] ?? null) === $bb['batch_no']) {
                                                            $sel = $bb;
                                                            break;
                                                        }
                                                    }
                                                @endphp
                                                @if ($sel && !empty($sel['expire_date']))
                                                    <div class="form-text">{{ __('pos.expiry_date') }}:
                                                        {{ \Illuminate\Support\Carbon::parse($sel['expire_date'])->format('Y-m-d') }}
                                                    </div>
                                                @endif
                                            @else
                                                {{-- للتوريد/إضافة مباشرة: إدخال اختياري --}}
                                                <div class="row g-2">
                                                    <div class="col">
                                                        <input type="text" class="form-control"
                                                            placeholder="{{ __('pos.batch_no') }}"
                                                            wire:model.lazy="rows.{{ $i }}.batch_no">
                                                    </div>
                                                    <div class="col">
                                                        <input type="date" class="form-control"
                                                            wire:model="rows.{{ $i }}.expiry_date">
                                                    </div>
                                                </div>
                                            @endif
                                        </td>

                                        {{-- الرصيد الحالي (مفلتر بالتشغيلة) --}}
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

                                        {{-- UOM النصي --}}
                                        <td>
                                            <input type="text" class="form-control"
                                                wire:model.lazy="rows.{{ $i }}.uom"
                                                wire:change="refreshOnhand({{ $i }})"
                                                placeholder="PCS / BOX">
                                        </td>

                                        {{-- تاريخ الصلاحية --}}
                                        <td>
                                            <input type="date" class="form-control"
                                                wire:model="rows.{{ $i }}.expiry_date">
                                            @error("rows.$i.expiry_date")
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </td>

                                        {{-- السبب --}}
                                        <td>
                                            <input type="text" class="form-control"
                                                wire:model.lazy="rows.{{ $i }}.reason"
                                                placeholder="{{ __('pos.reason_ph') }}">
                                            @error("rows.$i.reason")
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i> {{ __('pos.save') }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
                        wire:click="$refresh">
                        <i class="mdi mdi-refresh"></i> {{ __('pos.refresh') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    @once
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function confirmDelete(index) {
                Swal.fire({
                    title: '{{ __('pos.swal_delete_title', [], $locale) ?: 'تحذير' }}',
                    text: '{{ __('pos.swal_delete_text', [], $locale) ?: '⚠️ هل تريد حذف هذا السطر؟ لا يمكن التراجع!' }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#0d6efd',
                    confirmButtonText: '{{ __('pos.swal_confirm', [], $locale) ?: 'نعم، احذف' }}',
                    cancelButtonText: '{{ __('pos.swal_cancel', [], $locale) ?: 'إلغاء' }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emit('deleteConfirmed', index);
                        Swal.fire('تم الحذف', '✅ تم حذف السطر بنجاح.', 'success');
                    }
                });
            }
        </script>
    @endonce
</div>
