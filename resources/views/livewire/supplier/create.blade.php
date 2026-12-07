@can('suppliers.create')
<div class="supplier-create">

    {{-- ✅ رأس الصفحة الصغير --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0">
            <i class="mdi mdi-account-plus-outline me-1 text-primary"></i>
            {{ __('pos.supplier_create') }}
        </h4>
        @can('suppliers.view')
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary rounded-pill px-3">
                <i class="mdi mdi-arrow-left"></i> {{ __('pos.btn_back') }}
            </a>
        @endcan
    </div>

    {{-- ✅ بطاقة الإدخال --}}
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- كود المورد --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-identifier me-1 text-primary"></i> {{ __('pos.supplier_code') }}
                    </label>
                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                           wire:model.defer="code" placeholder="{{ __('pos.ph_code') }}">
                    <small class="text-muted d-block">{{ __('pos.desc_code') }}</small>
                    @if (!empty($code))
                        <div class="preview-box mt-1 p-2 border rounded bg-light">{{ $code }}</div>
                    @endif
                    @error('code')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- الاسم AR --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-alphabetical me-1 text-primary"></i> {{ __('pos.name_ar') }}
                    </label>
                    <input type="text" class="form-control @error('name.ar') is-invalid @enderror"
                           wire:model.defer="name.ar" placeholder="{{ __('pos.ph_name_ar') }}">
                    <small class="text-muted d-block">{{ __('pos.desc_name_ar') }}</small>
                    @if (!empty($name['ar']))
                        <div class="preview-box mt-1 p-2 border rounded bg-light">{{ $name['ar'] }}</div>
                    @endif
                    @error('name.ar')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- الاسم EN --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-alphabetical-variant me-1 text-primary"></i> {{ __('pos.name_en') }}
                    </label>
                    <input type="text" class="form-control @error('name.en') is-invalid @enderror"
                           wire:model.defer="name.en" placeholder="{{ __('pos.ph_name_en') }}">
                    <small class="text-muted d-block">{{ __('pos.desc_name_en') }}</small>
                    @if (!empty($name['en']))
                        <div class="preview-box mt-1 p-2 border rounded bg-light">{{ $name['en'] }}</div>
                    @endif
                    @error('name.en')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- السجل التجاري / الرقم الضريبي --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-briefcase me-1 text-primary"></i> {{ __('pos.commercial_register') }}
                    </label>
                    <input type="text" class="form-control" wire:model.defer="commercial_register"
                           placeholder="{{ __('pos.ph_cr') }}">
                    <small class="text-muted d-block">{{ __('pos.desc_cr') }}</small>
                    @if (!empty($commercial_register))
                        <div class="preview-box mt-1 p-2 border rounded bg-light">{{ $commercial_register }}</div>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-receipt-text-outline me-1 text-primary"></i> {{ __('pos.tax_number') }}
                    </label>
                    <input type="text" class="form-control" wire:model.defer="tax_number"
                           placeholder="{{ __('pos.ph_tax') }}">
                    <small class="text-muted d-block">{{ __('pos.desc_tax') }}</small>
                    @if (!empty($tax_number))
                        <div class="preview-box mt-1 p-2 border rounded bg-light">{{ $tax_number }}</div>
                    @endif
                </div>

                {{-- التصنيف --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-format-list-bulleted me-1 text-primary"></i> {{ __('pos.category') }}
                    </label>
                    <select class="form-select @error('category_id') is-invalid @enderror"
                            wire:model="category_id">
                        <option value="">{{ __('pos.ph_category') }}</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">
                                {{ app()->getLocale() == 'ar' ? $cat->getTranslation('name', 'ar') : $cat->getTranslation('name', 'en') }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block">{{ __('pos.desc_category') }}</small>
                    @error('category_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- الجغرافيا: دولة / محافظة / مدينة / منطقة --}}
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-earth me-1 text-primary"></i> {{ __('pos.country') }}
                    </label>
                    <select class="form-select @error('country_id') is-invalid @enderror" wire:model="country_id">
                        <option value="">{{ __('pos.ph_country') }}</option>
                        @foreach ($country as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->name ?? ($c->getTranslation('name', 'ar') ?? $c->getTranslation('name', 'en')) }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block">{{ __('pos.desc_country') }}</small>
                    @error('country_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-map me-1 text-primary"></i> {{ __('pos.governorate') }}
                    </label>
                    <select class="form-select @error('governorate_id') is-invalid @enderror"
                            wire:model="governorate_id">
                        <option value="">{{ __('pos.ph_governorate') }}</option>
                        @foreach ($governorates as $g)
                            <option value="{{ $g->id }}">
                                {{ $g->name ?? ($g->getTranslation('name', 'ar') ?? $g->getTranslation('name', 'en')) }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block">{{ __('pos.desc_governorate') }}</small>
                    @error('governorate_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-home-city-outline me-1 text-primary"></i> {{ __('pos.city') }}
                    </label>
                    <select class="form-select @error('city_id') is-invalid @enderror" wire:model="city_id"
                            {{ empty($governorate_id) ? 'disabled' : '' }}>
                        <option value="">{{ __('pos.ph_city') }}</option>
                        @foreach ($cities as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->name ?? ($c->getTranslation('name', 'ar') ?? $c->getTranslation('name', 'en')) }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block">{{ __('pos.desc_city') }}</small>
                    @error('city_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-map-marker-outline me-1 text-primary"></i> {{ __('pos.area') }}
                    </label>
                    <select class="form-select @error('area_id') is-invalid @enderror" wire:model="area_id"
                            {{ empty($city_id) ? 'disabled' : '' }}>
                        <option value="">{{ __('pos.ph_area') }}</option>
                        @foreach ($areas as $a)
                            <option value="{{ $a->id }}">
                                {{ $a->name ?? ($a->getTranslation('name', 'ar') ?? $a->getTranslation('name', 'en')) }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block">{{ __('pos.desc_area') }}</small>
                    @error('area_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- الحالة --}}
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="mdi mdi-toggle-switch me-1 text-primary"></i> {{ __('pos.status') }}
                    </label>
                    <select class="form-select @error('status') is-invalid @enderror" wire:model="status">
                        <option value="active">{{ __('pos.status_active') }}</option>
                        <option value="inactive">{{ __('pos.status_inactive') }}</option>
                    </select>
                    <small class="text-muted d-block">{{ __('pos.desc_status') }}</small>
                    @error('status')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ===================== 🆕 عناوين المورد ===================== --}}
                <div class="col-12 mt-4">
                    <h5 class="fw-bold mb-2">
                        <i class="mdi mdi-map me-1 text-primary"></i> {{ __('pos.supplier_addresses_title') }}
                    </h5>
                    <small class="text-muted d-block mb-2">
                        {{ __('pos.supplier_addresses_hint') }}
                    </small>

                    @foreach ($addresses as $index => $addr)
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>
                                    {{ __('pos.supplier_address_item_title', ['number' => $index + 1]) }}
                                </strong>
                                @if(count($addresses) > 1)
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                            wire:click="removeAddressRow({{ $index }})">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                @endif
                            </div>

                            <div class="row g-2">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_address_label_ar') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="addresses.{{ $index }}.label_ar">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_address_label_en') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="addresses.{{ $index }}.label_en">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_address_address_ar') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="addresses.{{ $index }}.address_ar">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_address_address_en') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="addresses.{{ $index }}.address_en">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_address_postal_code') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="addresses.{{ $index }}.postal_code">
                                </div>

                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               wire:model.defer="addresses.{{ $index }}.is_default"
                                               id="addr_default_{{ $index }}">
                                        <label class="form-check-label small" for="addr_default_{{ $index }}">
                                            {{ __('pos.supplier_address_default_checkbox') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill"
                            wire:click="addAddressRow">
                        <i class="mdi mdi-plus"></i> {{ __('pos.supplier_addresses_add_button') }}
                    </button>
                </div>

                {{-- ===================== 🆕 جهات الاتصال ===================== --}}
                <div class="col-12 mt-4">
                    <h5 class="fw-bold mb-2">
                        <i class="mdi mdi-account-multiple-outline me-1 text-primary"></i> {{ __('pos.supplier_contacts_title') }}
                    </h5>
                    <small class="text-muted d-block mb-2">
                        {{ __('pos.supplier_contacts_hint') }}
                    </small>

                    @foreach ($contacts as $index => $c)
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>
                                    {{ __('pos.supplier_contact_item_title', ['number' => $index + 1]) }}
                                </strong>
                                @if(count($contacts) > 1)
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                            wire:click="removeContactRow({{ $index }})">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                @endif
                            </div>

                            <div class="row g-2">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_contact_name_ar') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="contacts.{{ $index }}.name_ar">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_contact_name_en') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="contacts.{{ $index }}.name_en">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_contact_role_ar') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="contacts.{{ $index }}.role_ar">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_contact_role_en') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="contacts.{{ $index }}.role_en">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_contact_phone') }}</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="contacts.{{ $index }}.phone">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">{{ __('pos.supplier_contact_email') }}</label>
                                    <input type="email" class="form-control"
                                           wire:model.defer="contacts.{{ $index }}.email">
                                </div>

                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               wire:model.defer="contacts.{{ $index }}.is_primary"
                                               id="contact_primary_{{ $index }}">
                                        <label class="form-check-label small" for="contact_primary_{{ $index }}">
                                            {{ __('pos.supplier_contact_is_primary') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill"
                            wire:click="addContactRow">
                        <i class="mdi mdi-plus"></i> {{ __('pos.supplier_contact_add_button') }}
                    </button>
                </div>

                {{-- أزرار العمليات --}}
                <div class="col-12 d-flex gap-2 mt-3">
                    <button class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save-outline"></i> {{ __('pos.btn_save') }}
                    </button>
                    @can('suppliers.view')
                        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="mdi mdi-arrow-left"></i> {{ __('pos.btn_back') }}
                        </a>
                    @endcan
                </div>

                @if ($status === 'inactive')
                    <div class="alert alert-warning rounded-3 shadow-sm mt-3">
                        <i class="mdi mdi-alert-outline"></i> {{ __('pos.warn_inactive_supplier') }}
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@else
    <div class="alert alert-warning rounded-3 shadow-sm">
        <i class="mdi mdi-lock-outline me-1"></i>
        {{ trans_or('pos.no_permission_suppliers_create', 'ليس لديك صلاحية لإنشاء مورد جديد.') }}
    </div>
@endcan
