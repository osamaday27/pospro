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
            <i class="mdi mdi-alert-circle-outline me-2"></i>
            <strong>{{ __('pos.form_errors_title') }}</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $locale = app()->getLocale() ?: 'ar';
        // حلاّل بسيط لأي قيمة ممكن تكون JSON متعدد اللغات
        $resolveName = function($val) use ($locale) {
            if (is_string($val) && strlen($val) && $val[0]==='{') {
                $arr = json_decode($val, true) ?: [];
                return $arr[$locale] ?? $arr['ar'] ?? $arr['en'] ?? $val;
            }
            if (is_array($val)) {
                return $val[$locale] ?? $val['ar'] ?? $val['en'] ?? reset($val);
            }
            return $val;
        };
    @endphp

    <style>
        .stylish-card{border:1px solid rgba(0,0,0,.06)}
        .table thead th{background:#f8f9fc; white-space:nowrap}
        .table td,.table th{vertical-align:middle}
        .preview-chip{
            display:flex;align-items:center;gap:.5rem;background:#f8fafc;
            border:1px dashed rgba(0,0,0,.08);border-radius:12px;
            padding:.35rem .6rem;margin-top:.4rem;font-size:.85rem;color:#4b5563
        }
        .preview-chip i{opacity:.7}
        .hero{
            background: linear-gradient(135deg,#1a5490 0%,#2f6fb3 50%,#4a89cc 100%);
            color:#fff;border-radius:18px;padding:18px;margin-bottom:14px
        }
        .kpi-card{
            background:#fff;border:1px solid rgba(0,0,0,.06);border-radius:16px;
            box-shadow:0 8px 24px rgba(0,0,0,.05); padding:14px
        }
        .kpi-label{color:#6b7280;font-size:.8rem}
        .kpi-value{font-weight:800;font-size:1.25rem}
    </style>

    {{-- Hero Header --}}
    <div class="hero d-flex align-items-center justify-content-between">
        <div>
            <div class="fw-bold fs-5">
                <i class="mdi mdi-swap-horizontal-bold me-1"></i> {{ __('pos.trx_form_title') }}
            </div>
            <div class="small text-white-75">{{ __('pos.trx_index_subtitle') }}</div>
        </div>
       
    </div>

    <div class="card shadow-sm rounded-4 stylish-card mb-4">
        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- التاريخ --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-calendar"></i> {{ __('pos.trx_date') }}</label>
                    <input type="date" class="form-control" wire:model="trx_date">
                    <div class="preview-chip"><i class="mdi mdi-eye-outline"></i><span>{{ $trx_date }}</span></div>
                    @error('trx_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- النوع --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-shuffle-variant"></i> {{ __('pos.trx_type') }}</label>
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
                    <label class="form-label mb-1"><i class="mdi mdi-store-outline"></i> {{ __('pos.from_warehouse') }}</label>
                    <select class="form-select"
                            wire:model="warehouse_from_id"
                            @disabled(! in_array($type, ['out','transfer']))>
                        <option value="">{{ __('pos.choose') }}</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $resolveName($w->name) }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_from_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- مخزن الوجهة --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-warehouse"></i> {{ __('pos.to_warehouse') }}</label>
                    <select class="form-select"
                            wire:model="warehouse_to_id"
                            @disabled(! in_array($type, ['in','transfer','direct_add']))>
                        <option value="">{{ __('pos.choose') }}</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $resolveName($w->name) }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_to_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- ملاحظات --}}
                <div class="col-12">
                    <label class="form-label mb-1"><i class="mdi mdi-note-text-outline"></i> {{ __('pos.notes') }}</label>
                    <textarea class="form-control" rows="2" wire:model="notes" placeholder='{"ar":"ملاحظة","en":"Note"}'></textarea>
                </div>

                {{-- تفاصيل الحركة --}}
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold"><i class="mdi mdi-format-list-bulleted"></i> {{ __('pos.trx_items_title') }}</div>
                        <button type="button" class="btn btn-outline-primary rounded-pill px-3 shadow-sm" wire:click="addRow">
                            <i class="mdi mdi-plus"></i> {{ __('pos.add_row') }}
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th style="width:40px"></th>
                                    <th style="min-width:260px">{{ __('pos.product') }}</th>
                                    <th style="min-width:200px">{{ __('pos.unit') }}</th>
                                    <th style="width:120px" class="text-center">{{ __('pos.onhand') }}</th>
                                    <th style="width:140px">{{ __('pos.qty') }}</th>
                                    <th style="min-width:140px">{{ __('pos.uom_text') }}</th>
                                    <th style="min-width:160px">{{ __('pos.expiry_date') }}</th>
                                    <th style="min-width:160px">{{ __('pos.batch_no') }}</th>
                                    <th style="min-width:180px">{{ __('pos.reason') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $i => $row)
                                    @php
                                        $pid = (int)($row['product_id'] ?? 0);
                                        $unitsForThis = $pid ? ($unitsByProduct[$pid] ?? []) : [];
                                        // المخزن الفعّال (منطق يطابق الكومبوننت)
                                        $warehouseReady = in_array($type, ['out','transfer'])
                                            ? (int)$warehouse_from_id
                                            : (int)$warehouse_to_id;
                                    @endphp
                                    <tr wire:key="line-{{ $i }}">
                                        <td class="text-center">
                                            <button type="button" class="btn btn-light btn-sm" onclick="confirmDelete({{ $i }})" title="{{ __('pos.remove_row') }}">
                                                <i class="mdi mdi-trash-can-outline text-danger"></i>
                                            </button>
                                        </td>

                                  @php
    $locale = app()->getLocale() ?: 'ar';
    $resolveName = function($val) use ($locale) {
        if (is_string($val) && strlen($val) && $val[0]==='{') {
            $arr = json_decode($val, true) ?: [];
            return $arr[$locale] ?? $arr['ar'] ?? $arr['en'] ?? $val;
        }
        if (is_array($val)) return $val[$locale] ?? $val['ar'] ?? $val['en'] ?? reset($val);
        return $val;
    };
    // المخزن الفعّال (لازم تختار From لو النوع out/transfer، وتختار To لو in/direct_add/transfer)
    $warehouseReady = in_array($type, ['out','transfer']) ? (int)$warehouse_from_id : (int)$warehouse_to_id;
@endphp

{{-- المنتج --}}
<td>
    <select class="form-select"
            wire:model="rows.{{ $i }}.product_id"
            wire:change="refreshOnhand({{ $i }})"
            {{ !$warehouseReady ? 'disabled' : '' }}>
        <option value="">
            {{ $warehouseReady ? __('pos.choose_product') : __('pos.choose_warehouse_first') }}
        </option>
        @foreach($products as $p)
            @php
                $pname = $resolveName($p->name ?? ($p['name'] ?? ''));
                $psku  = isset($p->sku) ? $resolveName($p->sku) : (isset($p['sku']) ? $resolveName($p['sku']) : null);
                $pid   = is_object($p) ? $p->id : ($p['id'] ?? null);
            @endphp
            <option value="{{ $pid }}">{{ $pname }} @if($psku)[{{ $psku }}]@endif</option>
        @endforeach
    </select>
    @error("rows.$i.product_id") <small class="text-danger">{{ $message }}</small> @enderror
    <div class="form-text">
        @if(!$warehouseReady)
            {{ __('pos.choose_warehouse_first') }}
        @else
            {{ __('pos.hint_product') }}
        @endif
    </div>

    {{-- ملاحظة تشخيصية صغيرة: العدد الحالي --}}
    <div class="small text-muted mt-1">
        {{ __('pos.products_count') ?? 'عدد المنتجات المتاحة' }}: {{ $products?->count() ?? 0 }}
    </div>
</td>

                                        {{-- الوحدة (المقيدة بوحدات المنتج فقط) --}}
                                        <td>
                                            <select class="form-select"
                                                    wire:model="rows.{{ $i }}.unit_id"
                                                    wire:change="refreshOnhand({{ $i }})"
                                                    @disabled(!count($unitsForThis))>
                                                <option value="">{{ count($unitsForThis) ? __('pos.choose_unit') : __('pos.no_units_for_product') }}</option>
                                                @foreach($unitsForThis as $u)
                                                    <option value="{{ $u['id'] }}">{{ $u['name'] }}</option>
                                                @endforeach
                                            </select>
                                            @error("rows.$i.unit_id") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>

                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">{{ number_format((float)($row['onhand'] ?? 0), 4) }}</span>
                                        </td>

                                        <td>
                                            <input type="number" step="0.0001" class="form-control text-center"
                                                   wire:model.lazy="rows.{{ $i }}.qty" placeholder="0.0000">
                                            @error("rows.$i.qty") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>

                                        <td>
                                            <input type="text" class="form-control"
                                                   wire:model.lazy="rows.{{ $i }}.uom"
                                                   wire:change="refreshOnhand({{ $i }})"
                                                   placeholder="PCS / BOX">
                                        </td>

                                        <td>
                                            <input type="date" class="form-control" wire:model="rows.{{ $i }}.expiry_date">
                                            @error("rows.$i.expiry_date") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>

                                        <td>
                                            <input type="text" class="form-control" wire:model.lazy="rows.{{ $i }}.batch_no" placeholder="BATCH-001">
                                            @error("rows.$i.batch_no") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>

                                        <td>
                                            <input type="text" class="form-control" wire:model.lazy="rows.{{ $i }}.reason" placeholder="{{ __('pos.reason_ph') }}">
                                            @error("rows.$i.reason") <small class="text-danger">{{ $message }}</small> @enderror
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

    {{-- SweetAlert2 + KPI --}}
    @once
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // حذف صف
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
                        Swal.fire(
                            '{{ __('pos.swal_deleted', [], $locale) ?: 'تم الحذف!' }}',
                            '{{ __('pos.swal_deleted_text', [], $locale) ?: '✅ تم حذف السطر بنجاح.' }}',
                            'success'
                        );
                    }
                });
            }

            // KPI updater
            (function () {
              function updateKpis(totals) {
                const fmt = (n, d=0) => (Number(n||0)).toLocaleString(undefined,{minimumFractionDigits:d, maximumFractionDigits:d});
                const rows = document.getElementById('kpi-rows');
                const qty  = document.getElementById('kpi-qty');
                const bu   = document.getElementById('kpi-bu');
                if (rows) rows.textContent = fmt(totals.rows);
                if (qty)  qty.textContent  = fmt(totals.qty, 4);
                if (bu)   bu.textContent   = fmt(totals.qty_bu, 4);
              }

              // ابدأ بالقيم الحالية (لو المكوّن أرسل $totals)
              updateKpis(@json($totals ?? ['rows'=>0,'qty'=>0,'qty_bu'=>0]));

              function attach() {
                if (window.Livewire && typeof Livewire.on === 'function') {
                  Livewire.on('balances-kpis', updateKpis); // مكوّن يبث هذا الحدث مع القيم
                  return true;
                }
                return false;
              }
              if (!attach()) {
                document.addEventListener('livewire:load', attach);
                document.addEventListener('livewire:init', attach);
              }
            })();
        </script>
    @endonce
</div>
