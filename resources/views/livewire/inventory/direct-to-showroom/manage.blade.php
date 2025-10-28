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
    </style>

    <div class="card shadow-sm rounded-4 stylish-card mb-4">
        <div class="card-header bg-light fw-bold d-flex align-items-center justify-content-between">
            <div>
                <i class="mdi mdi-plus-circle-multiple-outline me-1"></i> {{ 'إضافة مباشرة للمخزن' }}
            </div>
        </div>

        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- التاريخ --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-calendar"></i> {{ __('pos.trx_date') ?? 'تاريخ الحركة' }}</label>
                    <input type="date" class="form-control" wire:model="movement_date">
                    <div class="preview-chip"><i class="mdi mdi-eye-outline"></i><span>{{ $movement_date }}</span></div>
                    @error('movement_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- المخزن --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-warehouse"></i> {{ __('pos.to_warehouse') ?? 'المخزن' }}</label>
                    <select class="form-select" wire:model="warehouse_id">
                        <option value="">{{ __('pos.choose') ?? 'اختر' }}</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- المورد (اختياري) --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-truck-delivery-outline"></i> {{ __('pos.supplier') ?? 'المورد' }} <span class="text-muted">(اختياري)</span></label>
                    <select class="form-select" wire:model="supplier_id">
                        <option value="">{{ __('pos.choose') ?? 'اختر' }}</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- مراجع واجهة فقط --}}
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-receipt-text-outline"></i> رقم الفاتورة (اختياري)</label>
                    <input type="text" class="form-control" wire:model.defer="invoice_no" placeholder="INV-001">
                    @error('invoice_no') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-lg-3">
                    <label class="form-label mb-1"><i class="mdi mdi-pound"></i> مرجع يدوي (اختياري)</label>
                    <input type="text" class="form-control" wire:model.defer="manual_ref" placeholder="REF-001">
                    @error('manual_ref') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- ملاحظات --}}
                <div class="col-12">
                    <label class="form-label mb-1"><i class="mdi mdi-note-text-outline"></i> {{ __('pos.notes') ?? 'ملاحظات' }}</label>
                    <textarea class="form-control" rows="2" wire:model="notes" placeholder='{"ar":"ملاحظة","en":"Note"}'></textarea>
                    @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- تفاصيل الأصناف --}}
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold"><i class="mdi mdi-format-list-bulleted"></i> {{ __('pos.trx_items_title') ?? 'تفاصيل الأصناف' }}</div>
                        <button type="button" class="btn btn-outline-primary rounded-pill px-3 shadow-sm" wire:click="addRow">
                            <i class="mdi mdi-plus"></i> {{ __('pos.add_row') ?? 'إضافة صف' }}
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th style="width:40px"></th>
                                    <th style="min-width:240px">{{ __('pos.product') ?? 'الصنف' }}</th>
                                    <th style="min-width:160px">{{ __('pos.unit') ?? 'الوحدة' }}</th>
                                    <th style="width:140px" class="text-center">{{ __('pos.qty') ?? 'الكمية' }}</th>
                                    <th style="min-width:140px">{{ __('pos.uom_text') ?? 'اسم الوحدة' }}</th>
                                    <th style="min-width:160px">{{ __('pos.expiry_date') ?? 'تاريخ الصلاحية' }}</th>
                                    <th style="min-width:160px">{{ __('pos.batch_no') ?? 'رقم الباتش' }}</th>
                                    <th style="min-width:180px">{{ __('pos.reason') ?? 'السبب' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $i => $row)
                                    @php
                                        $unitsForThis = $unitsOptions[$i] ?? $allUnits;
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-light btn-sm" onclick="confirmDeleteRow({{ $i }})" title="{{ __('pos.remove_row') ?? 'حذف الصف' }}">
                                                <i class="mdi mdi-trash-can-outline text-danger"></i>
                                            </button>
                                        </td>

                                        {{-- المنتج --}}
                                        <td>
                                            <select class="form-select"
                                                    wire:model="rows.{{ $i }}.product_id"
                                                    wire:change="refreshUnits({{ $i }})">
                                                <option value="">{{ __('pos.choose_product') ?? 'اختر الصنف' }}</option>
                                                @foreach($products as $p)
                                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                            @error("rows.$i.product_id") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>

                                        {{-- الوحدة (من units_matrix + unit_id للصنف) --}}
                                        <td>
                                            <select class="form-select"
                                                    wire:model="rows.{{ $i }}.unit_id">
                                                <option value="">{{ __('pos.choose_unit') ?? 'اختر الوحدة' }}</option>
                                                @foreach($unitsForThis as $u)
                                                    <option value="{{ $u['id'] }}">{{ $u['name'] }}</option>
                                                @endforeach
                                            </select>
                                            @error("rows.$i.unit_id") <small class="text-danger">{{ $message }}</small> @enderror
                                            <div class="form-text">{{ __('pos.hint_unit') ?? 'تظهر وحدات الصنف فقط' }}</div>
                                        </td>

                                        {{-- الكمية --}}
                                        <td>
                                            <input type="number" step="0.0001" class="form-control text-center"
                                                   wire:model.lazy="rows.{{ $i }}.qty" placeholder="0.0000">
                                            @error("rows.$i.qty") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>

                                        {{-- UOM (اسم الوحدة – يعبأ تلقائياً) --}}
                                        <td>
                                            <input type="text" class="form-control" wire:model.lazy="rows.{{ $i }}.uom" readonly>
                                            <div class="form-text">{{ __('pos.hint_uom_text') ?? 'يتم تعبئته من اسم الوحدة المختارة' }}</div>
                                        </td>

                                        {{-- صلاحية / باتش / سبب --}}
                                        <td>
                                            <input type="date" class="form-control" wire:model="rows.{{ $i }}.expiry_date">
                                            @error("rows.$i.expiry_date") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" wire:model.lazy="rows.{{ $i }}.batch_no" placeholder="BATCH-001">
                                            @error("rows.$i.batch_no") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" wire:model.lazy="rows.{{ $i }}.reason" placeholder="{{ __('pos.reason_ph') ?? 'سبب الإضافة' }}">
                                            @error("rows.$i.reason") <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-1"></span>
                        <i class="mdi mdi-content-save-outline"></i> {{ __('pos.save') ?? 'حفظ' }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
                            wire:click="$refresh" wire:loading.attr="disabled">
                        <i class="mdi mdi-refresh"></i> {{ __('pos.refresh') ?? 'تحديث' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeleteRow(i) {
            Swal.fire({
                title: 'تحذير',
                text: '⚠️ هل أنت متأكد من حذف هذا السطر؟ لا يمكن التراجع!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit('deleteConfirmed', i);
                    Swal.fire('تم الحذف!', '✅ تم حذف السطر بنجاح.', 'success');
                }
            })
        }
        document.addEventListener('livewire:load', () => {
            Livewire.on('deleteConfirmed', (i) => {
                @this.removeRow(i);
            });
        });
    </script>
</div>
