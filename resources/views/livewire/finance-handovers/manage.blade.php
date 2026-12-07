<div>
        @can('finance.handovers.manage')
    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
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
            <i class="mdi mdi-handshake-outline me-1"></i>{{ trans_or('pos.handover_title_manage', 'إدارة استلام/تسليم الخزينة') }}
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('finance.handovers') }}" class="pill-btn">
                <i class="mdi mdi-format-list-bulleted"></i> {{ trans_or('pos.btn_back', 'رجوع') }}
            </a>
            <button form="handover-form" type="submit" class="pill-btn">
                <i class="mdi mdi-content-save-outline"></i> {{ trans_or('pos.btn_save', 'حفظ') }}
            </button>
        </div>
    </div>

    <form wire:submit.prevent="save" id="handover-form" class="row g-3">
        <div class="col-12">
            <div class="card stylish-card shadow-sm">
                <div class="card-header soft d-flex align-items-center justify-content-between">
                    <span class="fw-bold"><i class="mdi mdi-cash-register me-1"></i>{{ $handover_id ? __('pos.editing') : __('pos.creating') }}</span>
                    <span class="badge bg-secondary soft-badge">{{ now()->format('d-m-Y') }}</span>
                </div>

                <div class="card-body">
                    {{-- من ← إلى + التاريخ --}}
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-5">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-safe me-1"></i>{{ trans_or('pos.from_cashbox', 'من خزنة') }}</label>
                                <select class="form-select soft-select" wire:model="from_finance_settings_id">
                                    <option value="">{{ trans_or('pos.choose', 'اختر...') }}</option>
                                    @foreach($cashboxes as $cb)
                                        @php
                                            try{ $n=$cb->getTranslation('name',app()->getLocale()) ?: $cb->getTranslation('name',app()->getLocale()==='ar'?'en':'ar'); }
                                            catch(\Throwable $e){ $n=is_array($cb->name)?($cb->name[app()->getLocale()]??reset($cb->name)):($cb->name??''); }
                                        @endphp
                                        <option value="{{ $cb->id }}" @if($cb->id==$to_finance_settings_id) disabled @endif>{{ $n ?: ('#'.$cb->id) }} ({{ $cb->id }})</option>
                                    @endforeach
                                </select>
                                <small class="help">{{ trans_or('pos.help_from_cashbox', 'اختر الخزينة المرسِلة.') }}</small>
                                @error('from_finance_settings_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-lg-2 d-grid">
                            <button type="button" class="btn btn-outline-secondary rounded-pill" wire:click="swapCashboxes">
                                <i class="mdi mdi-swap-horizontal-circle-outline me-1"></i>{{ trans_or('pos.swap', 'تبديل') }}
                            </button>
                        </div>

                        <div class="col-lg-5">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-safe-square-outline me-1"></i>{{ trans_or('pos.to_cashbox', 'إلى خزنة') }}</label>
                                <select class="form-select soft-select" wire:model="to_finance_settings_id">
                                    <option value="">{{ trans_or('pos.choose', 'اختر...') }}</option>
                                    @foreach($cashboxes as $cb)
                                        @php
                                            try{ $n=$cb->getTranslation('name',app()->getLocale()) ?: $cb->getTranslation('name',app()->getLocale()==='ar'?'en':'ar'); }
                                            catch(\Throwable $e){ $n=is_array($cb->name)?($cb->name[app()->getLocale()]??reset($cb->name)):($cb->name??''); }
                                        @endphp
                                        <option value="{{ $cb->id }}" @if($cb->id==$from_finance_settings_id) disabled @endif>{{ $n ?: ('#'.$cb->id) }} ({{ $cb->id }})</option>
                                    @endforeach
                                </select>
                                <small class="help">{{ trans_or('pos.help_to_cashbox', 'اختر الخزينة المستلِمة.') }}</small>
                                @error('to_finance_settings_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-lg-4 mt-2">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-calendar-check-outline me-1"></i>{{ trans_or('pos.handover_date', 'تاريخ التسليم') }}</label>
                                <input type="date" class="form-control soft-input" wire:model.defer="handover_date">
                                <small class="help">{{ trans_or('pos.help_handover_date', 'تاريخ فقط (الافتراضي: اليوم).') }}</small>
                                @error('handover_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- الرصيد/المتوقع/المحصّل/الفرق --}}
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-safe-square me-1"></i>{{ trans_or('pos.cashbox_balance', 'رصيد الخزينة الحالي (حسب "من")') }}</label>
                                <input type="text" class="form-control soft-input" value="{{ number_format($ownBalance ?? 0,2) }}" readonly>
                                <small class="help">{{ trans_or('pos.handover_help_balance', 'الرقم محسوب من الإيصالات والتحويلات.') }}</small>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-cash-multiple me-1"></i>{{ trans_or('pos.amount_expected', 'المبلغ المتوقَّع') }}</label>
                                <input type="number" step="0.01" min="0" class="form-control soft-input" wire:model.debounce.300ms="amount_expected">
                                <small class="help">{{ trans_or('pos.handover_help_expected', 'يمكن تعديله يدوياً—يُملأ تلقائيًا من رصيد الخزنة.') }}</small>
                                @error('amount_expected')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-cash me-1"></i>{{ trans_or('pos.amount_counted', 'المبلغ المُحصّل') }}</label>
                                <input type="number" step="0.01" min="0" class="form-control soft-input" wire:model.debounce.300ms="amount_counted" placeholder="0.00">
                                <small class="help">{{ trans_or('pos.handover_help_counted', 'المبلغ الفعلي المُسلّم.') }}</small>
                                @error('amount_counted')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label d-block"><i class="mdi mdi-scale-balance me-1"></i>{{ trans_or('pos.difference', 'الفرق') }}</label>
                            @php $diff = (float)($difference ?? 0); @endphp
                            <div class="chip" style="background:#fff">
                                <i class="mdi mdi-eye-outline"></i>
                                <span class="badge {{ $diff==0?'bg-success':($diff>0?'bg-primary':'bg-danger') }}">
                                    {{ number_format($difference ?? 0, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- الحالة + المستخدمون --}}
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-shield-check-outline me-1"></i>{{ trans_or('pos.status', 'الحالة') }}</label>
                                <select class="form-select soft-select" wire:model.defer="status">
                                    <option value="draft">{{ trans_or('pos.draft', 'مسودة') }}</option>
                                    <option value="submitted">{{ trans_or('pos.submitted', 'مُرسلة') }}</option>
                                    <option value="received">{{ trans_or('pos.received', 'مستلمة') }}</option>
                                    <option value="rejected">{{ trans_or('pos.rejected', 'مرفوضة') }}</option>
                                </select>
                                @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-account-arrow-right-outline me-1"></i>{{ trans_or('pos.delivered_by', 'قام بالتسليم') }}</label>
                                <select class="form-select soft-select" wire:model.defer="delivered_by">
                                    <option value="">{{ trans_or('pos.choose', 'اختر...') }}</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->id }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-account-arrow-left-outline me-1"></i>{{ trans_or('pos.received_by', 'المُستلم') }}</label>
                                <select class="form-select soft-select" wire:model.defer="received_by">
                                    <option value="">{{ trans_or('pos.choose', 'اختر...') }}</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->id }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- رقم + ملاحظات --}}
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-numeric me-1"></i>{{ trans_or('pos.doc_no', 'رقم') }}</label>
                                <input type="text" class="form-control soft-input" wire:model.defer="doc_no" placeholder="HND-00001">
                                @error('doc_no')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-note-text-outline me-1"></i>{{ trans_or('pos.notes_ar', 'ملاحظات (عربي)') }}</label>
                                <textarea rows="2" class="form-control soft-textarea" wire:model.defer="notes.ar"></textarea>
                                @error('notes.ar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="field-block">
                                <label class="form-label"><i class="mdi mdi-note-text-outline me-1"></i>{{ trans_or('pos.notes_en', 'Notes (EN)') }}</label>
                                <textarea rows="2" class="form-control soft-textarea" wire:model.defer="notes.en"></textarea>
                                @error('notes.en')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('finance.handovers') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-arrow-left"></i>{{ trans_or('pos.btn_back', 'رجوع') }}
                    </a>
                    <button class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i>{{ trans_or('pos.btn_save', 'حفظ') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
    @endcan
</div>
