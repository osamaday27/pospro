<div>
        @can('finance.settings.manage')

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

    <style>
        :root{
            --blue1:#0e9ffd; --blue2:#1a6dff;
            --soft-border:rgba(0,0,0,.08);
            --muted:#6c757d; --chip:#f8f9fa;
        }

        /* Ribbon */
        .pos-ribbon{
            background:linear-gradient(135deg,var(--blue1),var(--blue2));
            border-radius:1.25rem; padding:.9rem 1rem; color:#fff;
            box-shadow:0 6px 18px rgba(26,109,255,.15);
            display:flex; align-items:center; justify-content:space-between; gap:.75rem; margin-bottom:1rem;
        }
        .pos-ribbon .title{font-weight:700; letter-spacing:.3px; display:flex; align-items:center; gap:.5rem}
        .pill-btn{border-radius:999px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.2);
            color:#fff; padding:.45rem .9rem; font-weight:600; backdrop-filter:blur(2px)}
        .pill-btn:hover{background:rgba(255,255,255,.25); color:#fff}
        .pill-badge{border-radius:999px; background:#fff; color:var(--blue2); padding:.35rem .8rem; font-weight:700; box-shadow:0 2px 8px rgba(0,0,0,.08)}

        /* Card */
        .stylish-card{border:1px solid var(--soft-border); border-radius:1.25rem}
        .card-header.soft{background:#fff; border-bottom:1px solid var(--soft-border);
            border-top-left-radius:1.25rem; border-top-right-radius:1.25rem; padding:.85rem 1rem; font-weight:700; color:var(--muted)}
        .soft-badge{font-size:.75rem}
        .divider{height:1px; background:var(--soft-border)}

        /* --- Pro input style --- */
        .field-block{position:relative}
        .field-block .form-label{font-weight:700; color:#34495e}
        .input-wrap{position:relative}
        .input-wrap .leading{
            position:absolute; inset-inline-start:.9rem; top:50%; transform:translateY(-50%);
            font-size:1.05rem; color:#8aa0b6; pointer-events:none;
        }
        .neo-field{padding-inline-start:2.4rem !important; border-radius:1rem !important;
            border:1px solid var(--soft-border) !important; transition:.15s ease; height:44px}
        .neo-field:focus{border-color:#9ec5fe !important; box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        select.neo-field{background-position: right .9rem center}
        textarea.neo-field{height:auto; padding-top:.75rem; padding-bottom:.75rem}

        .help{font-size:.8rem; color:var(--muted)}
        .preview-chip{
            display:inline-flex; align-items:center; gap:.35rem; background:var(--chip);
            border:1px solid var(--soft-border); border-radius:999px; padding:.25rem .6rem;
            font-size:.8rem; color:#607d8b; margin-top:.45rem
        }

        .table thead th{white-space:nowrap}
        .table td,.table th{vertical-align:middle}
    </style>

    {{-- Header Ribbon --}}
    <div class="pos-ribbon">
        <div class="title">
            <i class="mdi mdi-cash-register"></i>
            {{ __('pos.finset_title') }}
            <span class="pill-badge">{{ now()->format('d-m-Y') }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('finance_settings.index') }}" class="pill-btn">
                <i class="mdi mdi-format-list-bulleted"></i> {{ __('pos.btn_back') }}
            </a>
            <button form="finset-form" class="pill-btn" type="submit">
                <i class="mdi mdi-content-save-outline"></i> {{ __('pos.btn_save') }}
            </button>
        </div>
    </div>

    {{-- Form --}}
    <form wire:submit.prevent="save" id="finset-form" class="row g-3">
        <div class="col-12">
            <div class="card rounded-4 shadow-sm stylish-card">
                <div class="card-header soft d-flex align-items-center justify-content-between">
                    <span><i class="mdi mdi-warehouse-cog me-1"></i> {{ $settings_id ? __('pos.editing') : __('pos.creating') }}</span>
                    <span class="badge bg-secondary soft-badge">{{ __('pos.finset_subtitle') }}</span>
                </div>

                <div class="card-body">
                    {{-- الاسم AR/EN --}}
                    <div class="row g-3">
                        <div class="col-lg-6 field-block">
                            <label class="form-label"><i class="mdi mdi-alphabetical-variant me-1"></i> {{ __('pos.finset_name_ar') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-form-textbox leading"></i>
                                <input type="text" class="form-control neo-field" wire:model.defer="name.ar" placeholder="{{ __('pos.finset_ph_name_ar') }}">
                            </div>
                            {{-- يظهر البوكس فقط لو في قيمة --}}
                            @if(!empty($name['ar']))
                                <div class="preview-chip mt-1">
                                    <i class="mdi mdi-eye-outline"></i> {{ $name['ar'] }}
                                </div>
                            @endif
                            @error('name.ar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_name_ar') }}</small>
                        </div>

                        <div class="col-lg-6 field-block">
                            <label class="form-label"><i class="mdi mdi-alphabetical-variant me-1"></i> {{ __('pos.finset_name_en') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-form-textbox leading"></i>
                                <input type="text" class="form-control neo-field" wire:model.defer="name.en" placeholder="{{ __('pos.finset_ph_name_en') }}">
                            </div>
                            @if(!empty($name['en']))
                                <div class="preview-chip mt-1"><i class="mdi mdi-eye-outline"></i> {{ $name['en'] }}</div>
                            @endif
                            @error('name.en') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_name_en') }}</small>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- إعدادات أساسية --}}
                    <div class="row g-3">
                        {{-- نوع الخزينة --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label"><i class="mdi mdi-home-group me-1"></i> {{ __('pos.finset_cashbox_type') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-home-edit leading"></i>
                                <select class="form-select neo-field" wire:model.defer="cashbox_type">
                                    <option value="main">{{ __('pos.finset_cashbox_type_main') }}</option>
                                    <option value="sub">{{ __('pos.finset_cashbox_type_sub') }}</option>
                                </select>
                            </div>
                            @if(!empty($cashbox_type))
                                <div class="preview-chip mt-1">
                                    <i class="mdi mdi-eye-outline"></i>
                                    {{ $cashbox_type === 'main' ? __('pos.finset_cashbox_type_main') : __('pos.finset_cashbox_type_sub') }}
                                </div>
                            @endif
                            @error('cashbox_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_cashbox_type') }}</small>
                        </div>

                        {{-- العملة --}}
                        <div class="col-lg-4 field-block">
                            <label class="form-label"><i class="mdi mdi-cash-multiple me-1"></i> {{ __('pos.finset_currency') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-cash leading"></i>
                                <select class="form-select neo-field" wire:model.lazy="currency_id">
                                    <option value="">{{ __('pos.finset_ph_currency') }}</option>
                                    @foreach ($currencies as $c)
                                        <option value="{{ $c['id'] }}">{{ $c['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if(!empty($currency_id))
                                <div class="preview-chip mt-1"><i class="mdi mdi-cash-multiple"></i> {{ $this->currencyPreview }}</div>
                            @endif
                            @error('currency_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_currency') }}</small>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- مفاتيح التحكم --}}
                    <div class="row g-3">
                        <div class="col-lg-3 field-block">
                            <label class="form-label d-block"><i class="mdi mdi-toggle-switch me-1"></i> {{ __('pos.finset_is_available') }}</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="isAvailable" wire:model.defer="is_available">
                                <label class="form-check-label" for="isAvailable">{{ $is_available ? __('pos.yes') : __('pos.no') }}</label>
                            </div>
                            @if(!is_null($is_available))
                                <div class="preview-chip mt-1"><i class="mdi mdi-eye-outline"></i> {{ $is_available ? __('pos.enabled') : __('pos.disabled') }}</div>
                            @endif
                            @error('is_available') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-lg-3 field-block">
                            <label class="form-label d-block"><i class="mdi mdi-minus-circle-outline me-1"></i> {{ __('pos.finset_allow_negative_stock') }}</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="negStock" wire:model.defer="allow_negative_stock">
                                <label class="form-check-label" for="negStock">{{ $allow_negative_stock ? __('pos.yes') : __('pos.no') }}</label>
                            </div>
                            @if(!is_null($allow_negative_stock))
                                <div class="preview-chip mt-1"><i class="mdi mdi-eye-outline"></i> {{ $allow_negative_stock ? __('pos.enabled') : __('pos.disabled') }}</div>
                            @endif
                            @error('allow_negative_stock') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-lg-3 field-block">
                            <label class="form-label"><i class="mdi mdi-timer-sand-empty me-1"></i> {{ __('pos.finset_return_window_days') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-calendar-range leading"></i>
                                <input type="number" min="0" class="form-control neo-field" wire:model.defer="return_window_days" placeholder="0">
                            </div>
                            @if(isset($return_window_days) && $return_window_days!=='')
                                <div class="preview-chip mt-1"><i class="mdi mdi-calendar-clock"></i> {{ $return_window_days }}</div>
                            @endif
                            @error('return_window_days') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_return_window_days') }}</small>
                        </div>

                        <div class="col-lg-3 field-block">
                            <label class="form-label d-block"><i class="mdi mdi-shield-check-outline me-1"></i> {{ __('pos.finset_require_return_approval') }}</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="reqApproval" wire:model.defer="require_return_approval">
                                <label class="form-check-label" for="reqApproval">{{ $require_return_approval ? __('pos.yes') : __('pos.no') }}</label>
                            </div>
                            @if(!is_null($require_return_approval))
                                <div class="preview-chip mt-1"><i class="mdi mdi-eye-outline"></i> {{ $require_return_approval ? __('pos.enabled') : __('pos.disabled') }}</div>
                            @endif
                            @error('require_return_approval') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-lg-3 field-block">
                            <label class="form-label"><i class="mdi mdi-currency-usd me-1"></i> {{ __('pos.finset_approval_over_amount') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-cash leading"></i>
                                <input type="number" min="0" step="0.01" class="form-control neo-field" wire:model.defer="approval_over_amount" placeholder="0.00">
                            </div>
                            @if($approval_over_amount !== null && $approval_over_amount!=='')
                                <div class="preview-chip mt-1"><i class="mdi mdi-cash"></i> {{ number_format((float)$approval_over_amount, 2, '.', '') }}</div>
                            @endif
                            @error('approval_over_amount') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_approval_over_amount') }}</small>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- ترقيم الارتجاع --}}
                    <div class="row g-3">
                        <div class="col-lg-4 field-block">
                            <label class="form-label"><i class="mdi mdi-format-letter-matches me-1"></i> {{ __('pos.finset_receipt_prefix') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-format-letter-matches leading"></i>
                                <input type="text" class="form-control neo-field" wire:model.defer="receipt_prefix" placeholder="RET">
                            </div>
                            @if(!empty($receipt_prefix))
                                <div class="preview-chip mt-1"><i class="mdi mdi-eye-outline"></i> {{ $receipt_prefix }}</div>
                            @endif
                            @error('receipt_prefix') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_receipt_prefix') }}</small>
                        </div>

                        <div class="col-lg-4 field-block">
                            <label class="form-label"><i class="mdi mdi-numeric me-1"></i> {{ __('pos.finset_next_return_number') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-numeric leading"></i>
                                <input type="number" min="1" class="form-control neo-field" wire:model.defer="next_return_number" placeholder="1">
                            </div>
                            @if(isset($next_return_number) && $next_return_number!=='')
                                <div class="preview-chip mt-1"><i class="mdi mdi-numeric"></i> {{ $next_return_number }}</div>
                            @endif
                            @error('next_return_number') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_next_return_number') }}</small>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- ملاحظات --}}
                    <div class="row g-3">
                        <div class="col-12 field-block">
                            <label class="form-label"><i class="mdi mdi-note-text-outline me-1"></i> {{ __('pos.finset_notes_ar') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-note-text leading"></i>
                                <textarea class="form-control neo-field" rows="2" wire:model.defer="notes.ar" placeholder="{{ __('pos.finset_ph_notes_ar') }}"></textarea>
                            </div>
                            @if(!empty($notes['ar']))
                                <div class="preview-chip mt-1"><i class="mdi mdi-eye-outline"></i> {{ Str::limit($notes['ar'], 80) }}</div>
                            @endif
                            @error('notes.ar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="help d-block mt-1">{{ __('pos.finset_help_notes') }}</small>
                        </div>

                        <div class="col-12 field-block">
                            <label class="form-label"><i class="mdi mdi-note-text-outline me-1"></i> {{ __('pos.finset_notes_en') }}</label>
                            <div class="input-wrap">
                                <i class="mdi mdi-note-text leading"></i>
                                <textarea class="form-control neo-field" rows="2" wire:model.defer="notes.en" placeholder="{{ __('pos.finset_ph_notes_en') }}"></textarea>
                            </div>
                            @if(!empty($notes['en']))
                                <div class="preview-chip mt-1"><i class="mdi mdi-eye-outline"></i> {{ Str::limit($notes['en'], 80) }}</div>
                            @endif
                            @error('notes.en') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    {{-- حدود المستخدمين --}}
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="section-title"><i class="mdi mdi-account-cog-outline me-1"></i> {{ __('pos.finset_user_limits_section') }}</div>
                        <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm" wire:click="addUserLimit">
                            <i class="mdi mdi-plus"></i> {{ __('pos.btn_add_row') }}
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:210px">{{ __('pos.finset_ul_user') }}</th>
                                    <th style="width:160px">{{ __('pos.finset_ul_daily_count') }}</th>
                                    <th style="width:180px">{{ __('pos.finset_ul_daily_amount') }}</th>
                                    <th style="width:160px">{{ __('pos.finset_ul_require_supervisor') }}</th>
                                    <th style="width:120px">{{ __('pos.finset_ul_active') }}</th>
                                    <th class="text-end" style="width:100px">{{ __('pos.col_actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($userLimits as $idx => $ul)
                                    <tr>
                                        <td>
                                            <div class="input-wrap">
                                                <i class="mdi mdi-account leading"></i>
                                                <select class="form-select neo-field" wire:model.defer="userLimits.{{ $idx }}.user_id">
                                                    <option value="">{{ __('pos.finset_ul_ph_user') }}</option>
                                                    @foreach ($users as $u)
                                                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @php $sel = collect($users)->firstWhere('id', (int)($ul['user_id'] ?? 0)); @endphp
                                            @if(!empty($sel))
                                                <div class="preview-chip mt-1"><i class="mdi mdi-account-outline"></i> {{ $sel->name }}</div>
                                            @endif
                                            @error("userLimits.$idx.user_id") <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                        </td>

                                        <td>
                                            <div class="input-wrap">
                                                <i class="mdi mdi-counter leading"></i>
                                                <input type="number" min="0" class="form-control neo-field" wire:model.defer="userLimits.{{ $idx }}.daily_count_limit" placeholder="0">
                                            </div>
                                            @if(isset($ul['daily_count_limit']) && $ul['daily_count_limit']!=='')
                                                <div class="preview-chip mt-1"><i class="mdi mdi-counter"></i> {{ $ul['daily_count_limit'] }}</div>
                                            @endif
                                            @error("userLimits.$idx.daily_count_limit") <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                        </td>

                                        <td>
                                            <div class="input-wrap">
                                                <i class="mdi mdi-cash leading"></i>
                                                <input type="number" min="0" step="0.01" class="form-control neo-field" wire:model.defer="userLimits.{{ $idx }}.daily_amount_limit" placeholder="0.00">
                                            </div>
                                            @if(isset($ul['daily_amount_limit']) && $ul['daily_amount_limit']!=='')
                                                <div class="preview-chip mt-1"><i class="mdi mdi-cash"></i> {{ number_format((float)($ul['daily_amount_limit'] ?? 0), 2, '.', '') }}</div>
                                            @endif
                                            @error("userLimits.$idx.daily_amount_limit") <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                        </td>

                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" wire:model.defer="userLimits.{{ $idx }}.require_supervisor" id="sup{{ $idx }}">
                                                <label class="form-check-label" for="sup{{ $idx }}">{{ $ul['require_supervisor'] ?? false ? __('pos.yes') : __('pos.no') }}</label>
                                            </div>
                                            @if(isset($ul['require_supervisor']))
                                                <div class="preview-chip mt-1"><i class="mdi mdi-shield-account-outline"></i> {{ $ul['require_supervisor'] ? __('pos.yes') : __('pos.no') }}</div>
                                            @endif
                                            @error("userLimits.$idx.require_supervisor") <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                        </td>

                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" wire:model.defer="userLimits.{{ $idx }}.active" id="act{{ $idx }}">
                                                <label class="form-check-label" for="act{{ $idx }}">{{ $ul['active'] ?? true ? __('pos.enabled') : __('pos.disabled') }}</label>
                                            </div>
                                            @if(isset($ul['active']))
                                                <div class="preview-chip mt-1"><i class="mdi mdi-power"></i> {{ $ul['active'] ? __('pos.enabled') : __('pos.disabled') }}</div>
                                            @endif
                                            @error("userLimits.$idx.active") <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                        </td>

                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" onclick="confirmRemoveLimit({{ $idx }})">
                                                <i class="mdi mdi-trash-can-outline"></i> {{ __('pos.btn_remove_row') }}
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            <i class="mdi mdi-information-outline me-1"></i>{{ __('pos.finset_ul_no_rows') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('finance_settings.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-arrow-left"></i> {{ __('pos.btn_back') }}
                    </a>
                    <button class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i> {{ __('pos.btn_save') }}
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- SweetAlert2: حذف صف حد المستخدم --}}
    <script>
        function confirmRemoveLimit(idx) {
            Swal.fire({
                title: '{{ __('pos.alert_title') }}',
                text: '{{ __('pos.alert_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: '{{ __('pos.alert_confirm') }}',
                cancelButtonText: '{{ __('pos.alert_cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.find('{{ $_instance->id }}').call('removeUserLimit', idx);
                    Swal.fire('{{ __('pos.alert_deleted_title') }}', '{{ __('pos.alert_deleted_text') }}', 'success');
                }
            })
        }
    </script>
    @endcan
</div>
