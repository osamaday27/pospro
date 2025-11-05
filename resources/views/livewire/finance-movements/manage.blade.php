{{-- resources/views/livewire/finance-movements/manage.blade.php --}}
<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        :root{ --blue1:#0e9ffd; --blue2:#1a6dff; --soft:rgba(0,0,0,.08); --muted:#6c757d; --chip:#f8f9fa; }
        .ribbon{background:linear-gradient(135deg,var(--blue1),var(--blue2)); color:#fff; border-radius:1.25rem; padding:.9rem 1rem; margin-bottom:1rem; display:flex; align-items:center; justify-content:space-between; box-shadow:0 6px 18px rgba(26,109,255,.15)}
        .pill{border-radius:999px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.2); color:#fff; padding:.45rem .9rem; font-weight:600}
        .pill:hover{background:rgba(255,255,255,.25); color:#fff}
        .card-soft{border:1px solid var(--soft); border-radius:1.25rem}
        .card-soft .card-header{background:#fff; border-bottom:1px solid var(--soft); border-top-left-radius:1.25rem; border-top-right-radius:1.25rem; font-weight:700; color:var(--muted)}
        .field-block{position:relative}
        .help{font-size:.8rem; color:var(--muted)}
        .divider{height:1px; background:var(--soft)}
        .preview-chip{display:inline-flex; align-items:center; gap:.35rem; background:var(--chip); border:1px solid var(--soft); border-radius:999px; padding:.25rem .6rem; font-size:.8rem; color:#607d8b; margin-top:.45rem}
        .input-wrap{position:relative}
        .input-wrap .leading{position:absolute; inset-inline-start:.9rem; top:50%; transform:translateY(-50%); color:#8aa0b6}
        .neo-field{padding-inline-start:2.4rem !important; border-radius:1rem !important; border:1px solid var(--soft) !important; height:44px}
        .neo-field:focus{border-color:#9ec5fe !important; box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        .neo-textarea{border-radius:1rem; border:1px solid var(--soft)}
        .neo-textarea:focus{border-color:#9ec5fe; box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        .soft-badge{font-size:.75rem}
    </style>

    {{-- Ribbon --}}
    <div class="ribbon">
        <div class="d-flex align-items-center gap-2">
            <i class="mdi mdi-cash-register"></i>
            <strong>{{ __('pos.mov_title_manage') ?? 'إدارة حركة خزينة' }}</strong>
            <span class="badge bg-light text-dark soft-badge">{{ $movement_id ? __('pos.editing') : __('pos.creating') }}</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('finance.movements') }}" class="pill">
                <i class="mdi mdi-format-list-bulleted"></i> {{ __('pos.btn_back') }}
            </a>
            <button form="mov-form" class="pill" type="submit">
                <i class="mdi mdi-content-save-outline"></i> {{ __('pos.btn_save') }}
            </button>
        </div>
    </div>

    <form wire:submit.prevent="save" id="mov-form" class="row g-3">
        <div class="col-12">
            <div class="card card-soft">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="mdi mdi-warehouse-cog me-1"></i>{{ __('pos.mov_title_manage') ?? 'إدارة حركة خزينة' }}</span>
                    <span class="text-muted small">{{ now()->format('d-m-Y') }}</span>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        {{-- الخزينة --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-safe me-1"></i>{{ __('pos.cashbox') ?? 'الخزينة' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-safe leading"></i>
                                <select class="form-select neo-field" wire:model.defer="finance_settings_id">
                                    <option value="">{{ __('pos.choose') ?? 'اختر...' }}</option>
                                    @foreach($cashboxes as $cb)
                                        @php
                                            $nm = $cb->getTranslation('name', app()->getLocale())
                                                 ?: $cb->getTranslation('name', app()->getLocale()==='ar'?'en':'ar');
                                        @endphp
                                        <option value="{{ $cb->id }}">{{ $nm }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="help">{{ __('pos.mov_help_cashbox') ?? 'اختر الخزينة.' }}</small>
                            @if($finance_settings_id)
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> #{{ $finance_settings_id }}</div>
                            @endif
                            @error('finance_settings_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- التاريخ --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-calendar me-1"></i>{{ __('pos.date') ?? 'التاريخ' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-calendar leading"></i>
                                <input type="date" class="form-control neo-field" wire:model.defer="movement_date">
                            </div>
                            <small class="help">{{ __('pos.mov_help_date') ?? 'تاريخ الحركة.' }}</small>
                            @if($movement_date)
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $movement_date }}</div>
                            @endif
                            @error('movement_date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- النوع --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-swap-horizontal me-1"></i>{{ __('pos.direction') ?? 'النوع' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-swap-horizontal leading"></i>
                                <select class="form-select neo-field" wire:model.defer="direction">
                                    <option value="in">{{ __('pos.mov_in') ?? 'قبض' }}</option>
                                    <option value="out">{{ __('pos.mov_out') ?? 'صرف' }}</option>
                                </select>
                            </div>
                            <small class="help">{{ __('pos.mov_help_direction') ?? 'حدد نوع الحركة.' }}</small>
                            @if($direction)
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $direction==='in' ? __('pos.mov_in') ?? 'قبض' : __('pos.mov_out') ?? 'صرف' }}</div>
                            @endif
                            @error('direction') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- المبلغ --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-cash me-1"></i>{{ __('pos.amount') ?? 'المبلغ' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-cash leading"></i>
                                <input type="number" step="0.01" min="0.01" class="form-control neo-field" wire:model.defer="amount" placeholder="0.00">
                            </div>
                            <small class="help">{{ __('pos.mov_help_amount') ?? 'أدخل المبلغ.' }}</small>
                            @if(filled($amount))
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ number_format((float)$amount,2) }}</div>
                            @endif
                            @error('amount') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- العملة: من جدول العملات، باستخدام label الجاهز --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-cash-multiple me-1"></i>{{ __('pos.currency') ?? 'العملة' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-cash-multiple leading"></i>
                                <select class="form-select neo-field" wire:model.defer="currency_id">
                                    <option value="">{{ __('pos.finset_ph_currency') }}</option>
                                    @foreach($currencies as $c)
                                        <option value="{{ $c['id'] }}">{{ $c['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="help">{{ __('pos.finset_help_currency') }}</small>
                            @if($currency_id)
                                @php $sel = collect($currencies)->firstWhere('id',(int)$currency_id); @endphp
                                <div class="preview-chip">
                                    <i class="mdi mdi-eye-outline"></i> {{ $sel['label'] ?? '—' }}
                                </div>
                            @endif
                            @error('currency_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- طريقة الدفع --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-credit-card-outline me-1"></i>{{ __('pos.method') ?? 'طريقة الدفع' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-credit-card-outline leading"></i>
                                <select class="form-select neo-field" wire:model.defer="method">
                                    <option value="cash">{{ __('pos.method_cash') ?? 'نقدي' }}</option>
                                    <option value="bank">{{ __('pos.method_bank') ?? 'بنكي' }}</option>
                                    <option value="pos">{{ __('pos.method_pos') ?? 'نقطة بيع' }}</option>
                                    <option value="transfer">{{ __('pos.method_transfer') ?? 'تحويل' }}</option>
                                </select>
                            </div>
                            <small class="help">{{ __('pos.mov_help_method') ?? 'اختر وسيلة الدفع.' }}</small>
                            @if($method)
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $method }}</div>
                            @endif
                            @error('method') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- مستند/مرجع/حالة --}}
                    <div class="row g-3">
                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-numeric me-1"></i>{{ __('pos.doc_no') ?? 'رقم المستند' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-numeric leading"></i>
                                <input type="text" class="form-control neo-field" wire:model.defer="doc_no" placeholder="CB-0001">
                            </div>
                            <small class="help">{{ __('pos.mov_help_docno') ?? 'يمكن تركه فارغًا ليُملأ لاحقًا.' }}</small>
                            @if(filled($doc_no))
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $doc_no }}</div>
                            @endif
                            @error('doc_no') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-link-variant me-1"></i>{{ __('pos.reference') ?? 'المرجع' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-link-variant leading"></i>
                                <input type="text" class="form-control neo-field" wire:model.defer="reference" placeholder="#PO-123 / #INV-7">
                            </div>
                            <small class="help">{{ __('pos.mov_help_reference') ?? 'مرجع خارجي اختياري.' }}</small>
                            @if(filled($reference))
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $reference }}</div>
                            @endif
                            @error('reference') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-lg-4 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-shield-check-outline me-1"></i>{{ __('pos.status') ?? 'الحالة' }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-shield-check-outline leading"></i>
                                <select class="form-select neo-field" wire:model.defer="status">
                                    <option value="draft">{{ __('pos.draft') ?? 'مسودة' }}</option>
                                    <option value="posted">{{ __('pos.posted') ?? 'مُرحّلة' }}</option>
                                    <option value="void">{{ __('pos.void') ?? 'ملغاة' }}</option>
                                </select>
                            </div>
                            <small class="help">{{ __('pos.mov_help_status') ?? 'اختر الحالة الحالية للحركة.' }}</small>
                            @if($status)
                                <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $status }}</div>
                            @endif
                            @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- ملاحظات --}}
                    <div class="row g-3">
                        <div class="col-12 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-note-text-outline me-1"></i>{{ __('pos.notes_ar') ?? 'ملاحظات (عربي)' }}</label>
                            <textarea rows="2" class="form-control neo-textarea" wire:model.defer="notes.ar" placeholder="{{ __('pos.finset_ph_notes_ar') }}"></textarea>
                            <small class="help">{{ __('pos.finset_help_notes') }}</small>
                            @if(filled($notes['ar'])) <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $notes['ar'] }}</div> @endif
                            @error('notes.ar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 field-block">
                            <label class="form-label fw-bold"><i class="mdi mdi-note-text-outline me-1"></i>{{ __('pos.notes_en') ?? 'Notes (EN)' }}</label>
                            <textarea rows="2" class="form-control neo-textarea" wire:model.defer="notes.en" placeholder="{{ __('pos.finset_ph_notes_en') }}"></textarea>
                            <small class="help">{{ __('pos.finset_help_notes') }}</small>
                            @if(filled($notes['en'])) <div class="preview-chip"><i class="mdi mdi-eye-outline"></i> {{ $notes['en'] }}</div> @endif
                            @error('notes.en') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('finance.movements') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-arrow-left"></i> {{ __('pos.btn_back') }}
                    </a>
                    <button class="btn btn-success rounded-pill px-4 shadow-sm" type="submit">
                        <i class="mdi mdi-content-save-outline"></i> {{ __('pos.btn_save') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
