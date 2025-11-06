{{-- resources/views/livewire/finance-receipts/manage.blade.php --}}
<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        :root{--blue1:#0e9ffd;--blue2:#1a6dff;--chip:#f8f9fa;--soft:rgba(0,0,0,.06);--muted:#6c757d}
        .pos-ribbon{background:linear-gradient(135deg,var(--blue1),var(--blue2));border-radius:1.25rem;padding:.9rem 1rem;color:#fff;box-shadow:0 6px 18px rgba(26,109,255,.15);display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem}
        .pill-btn{border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;padding:.45rem .9rem;font-weight:600}
        .pill-btn:hover{background:rgba(255,255,255,.25);color:#fff}
        .stylish-card{border:1px solid var(--soft);border-radius:1.25rem}
        .card-header.soft{background:#fff;border-bottom:1px solid var(--soft)}
        .field-block label{font-weight:600}
        .help{font-size:.8rem;color:var(--muted)}
        .chip{display:inline-flex;align-items:center;gap:.35rem;background:var(--chip);border:1px solid var(--soft);border-radius:999px;padding:.25rem .6rem;font-size:.8rem;color:var(--muted);margin-top:.35rem}
        .soft-input,.soft-select,.soft-textarea{border:1px solid var(--soft);border-radius:.9rem}
        .soft-input:focus,.soft-select:focus,.soft-textarea:focus{border-color:#9ec5fe;box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        .divider{height:1px;background:var(--soft);width:100%}
        .soft-badge{font-size:.75rem}
    </style>

    <div class="pos-ribbon">
        <div class="fw-bold">
            <i class="mdi mdi-file-document-edit-outline me-1"></i>
            {{ $receipt_id ? __('pos.editing') ?? 'تعديل إيصال' : __('pos.creating') ?? 'إنشاء إيصال' }}
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('finance.receipts') }}" class="pill-btn"><i class="mdi mdi-format-list-bulleted"></i> {{ __('pos.btn_back') ?? 'رجوع' }}</a>
            <button form="receipt-form" type="submit" class="pill-btn"><i class="mdi mdi-content-save-outline"></i> {{ __('pos.btn_save') ?? 'حفظ' }}</button>
        </div>
    </div>

    <form wire:submit.prevent="save" id="receipt-form" class="row g-3">
        <div class="col-12">
            <div class="card stylish-card shadow-sm">
                <div class="card-header soft d-flex align-items-center justify-content-between">
                    <span class="fw-bold"><i class="mdi mdi-clipboard-text-outline me-1"></i>{{ __('pos.cashboxes_receipts') ?? 'إيصالات الخزينة' }}</span>
                    <span class="badge bg-secondary soft-badge">{{ now()->format('d-m-Y') }}</span>
                </div>

                <div class="card-body">
                    {{-- سطر 1: الخزينة + التاريخ + الطريقة + العملة --}}
                    <div class="row g-3">
                        <div class="col-xl-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-safe me-1"></i>{{ __('pos.cashbox') ?? 'الخزينة' }}</label>
                                <select class="form-select soft-select" wire:model="finance_settings_id">
                                    <option value="">{{ __('pos.choose') ?? 'اختر...' }}</option>
                                    @foreach($cashboxes as $cb)
                                        @php
                                            try{
                                                $n=$cb->getTranslation('name',app()->getLocale()) ?: $cb->getTranslation('name',app()->getLocale()==='ar'?'en':'ar');
                                            }catch(\Throwable $e){
                                                $n=is_array($cb->name)?($cb->name[app()->getLocale()]??reset($cb->name)):(string)($cb->name ?? '');
                                            }
                                        @endphp
                                        <option value="{{ $cb->id }}">{{ $n ?: ('#'.$cb->id) }} ({{ $cb->id }})</option>
                                    @endforeach
                                </select>
                                @error('finance_settings_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-xl-3">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-calendar me-1"></i>{{ __('pos.date') ?? 'التاريخ' }}</label>
                                <input type="date" class="form-control soft-input" wire:model.defer="receipt_date">
                                @error('receipt_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-xl-3">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-swap-horizontal me-1"></i>{{ __('pos.method') ?? 'الطريقة' }}</label>
                                <select class="form-select soft-select" wire:model.defer="method">
                                    <option value="cash">{{ __('pos.method_cash') ?? 'نقدي' }}</option>
                                    <option value="bank">{{ __('pos.method_bank') ?? 'بنك' }}</option>
                                    <option value="pos">{{ __('pos.method_pos') ?? 'POS' }}</option>
                                    <option value="transfer">{{ __('pos.method_transfer') ?? 'تحويل' }}</option>
                                </select>
                                @error('method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-xl-2">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-currency-usd me-1"></i>{{ __('pos.currency') ?? 'العملة' }}</label>
                                <select class="form-select soft-select" wire:model.defer="currency_id">
                                    <option value="">{{ __('pos.choose') ?? 'اختر...' }}</option>
                                    @foreach($currencies as $c)
                                        @php
                                            // دعم الكائن أو المصفوفة
                                            $cid   = is_array($c) ? ($c['id'] ?? null)    : ($c->id ?? null);
                                            $ccode = is_array($c) ? ($c['code'] ?? '')    : ($c->code ?? '');
                                            $csym  = is_array($c) ? ($c['symbol'] ?? '')  : ($c->symbol ?? '');
                                        @endphp
                                        @if(!is_null($cid))
                                            <option value="{{ $cid }}">{{ $ccode }} {{ $csym ? "($csym)" : '' }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- سطر 2: رقم/مرجع/إجمالي/مرتجع/صافي --}}
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-pound me-1"></i>{{ __('pos.doc_no') ?? 'رقم' }}</label>
                                <input type="text" class="form-control soft-input" wire:model.defer="doc_no" placeholder="RCPT-20251106-0001">
                                <small class="help">{{ __('pos.auto_if_empty') ?? 'يُولَّد تلقائيًا إذا تُرك فارغًا' }}</small>
                                @error('doc_no')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-link-variant me-1"></i>{{ __('pos.reference') ?? 'مرجع' }}</label>
                                <input type="text" class="form-control soft-input" wire:model.defer="reference" placeholder="INV-000123 / POS#...">
                                @error('reference')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-cash-multiple me-1"></i>{{ __('pos.amount_total') ?? 'الإجمالي' }}</label>
                                <input type="number" step="0.01" min="0.01" class="form-control soft-input" wire:model.defer="amount_total">
                                @error('amount_total')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-backup-restore me-1"></i>{{ __('pos.return_amount') ?? 'المرتجع' }}</label>
                                <input type="number" step="0.01" min="0" class="form-control soft-input" wire:model.defer="return_amount">
                                <small class="help">{{ __('pos.return_hint') ?? 'في حالة المرتجع' }}</small>
                                @error('return_amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        @php $net = (float)($amount_total ?: 0) - (float)($return_amount ?: 0); @endphp
                        <div class="col-md-2">
                            <label class="form-label d-block"><i class="mdi mdi-scale-balance me-1"></i>{{ __('pos.net_amount') ?? 'الصافي' }}</label>
                            <div class="chip" style="background:#fff"><i class="mdi mdi-eye-outline"></i>{{ number_format($net,2) }}</div>
                            @if(($return_amount ?? 0) > ($amount_total ?? 0))
                                <div class="text-danger small mt-1">{{ __('pos.return_gt_total') ?? 'المرتجع أكبر من الإجمالي' }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- سطر 3: الحالة + سبب الإلغاء + ملاحظات --}}
                    <div class="row g-3">
                        <div class="col-lg-3">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-shield-check-outline me-1"></i>{{ __('pos.status') ?? 'الحالة' }}</label>
                                <select class="form-select soft-select" wire:model="status">
                                    <option value="draft">{{ __('pos.draft') ?? 'مسودة' }}</option>
                                    <option value="posted">{{ __('pos.posted') ?? 'مُثبت' }}</option>
                                    <option value="returned">{{ __('pos.returned') ?? 'مرتجع' }}</option>
                                    <option value="canceled">{{ __('pos.canceled') ?? 'ملغي' }}</option>
                                </select>
                                @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        @if($status === 'canceled')
                            <div class="col-lg-9">
                                <div class="field-block">
                                    <label class="form-label"><i class="mdi mdi-note-alert-outline me-1"></i>{{ __('pos.cancel_reason') ?? 'سبب الإلغاء' }}</label>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control soft-input" wire:model.defer="cancel_reason.ar" placeholder="{{ __('pos.notes_ar') ?? 'عربي' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control soft-input" wire:model.defer="cancel_reason.en" placeholder="{{ __('pos.notes_en') ?? 'English' }}">
                                        </div>
                                    </div>
                                    @error('cancel_reason.ar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        @endif

                        <div class="col-12">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-note-text-outline me-1"></i>{{ __('pos.notes') ?? 'ملاحظات' }}</label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <textarea rows="2" class="form-control soft-textarea" wire:model.defer="notes.ar" placeholder="{{ __('pos.notes_ar') ?? 'ملاحظات (عربي)' }}"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <textarea rows="2" class="form-control soft-textarea" wire:model.defer="notes.en" placeholder="{{ __('pos.notes_en') ?? 'Notes (EN)' }}"></textarea>
                                    </div>
                                </div>
                                @error('notes.ar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                @error('notes.en')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('finance.receipts') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-arrow-left"></i>{{ __('pos.btn_back') ?? 'رجوع' }}
                    </a>
                    <button class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i>{{ __('pos.btn_save') ?? 'حفظ' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
