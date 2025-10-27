{{-- resources/views/livewire/inventory/warehouses/edit.blade.php --}}
<div>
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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css"/>

    <style>
        .list-scroll{max-height:240px;overflow:auto}
        .stylish-card{border:1px solid rgba(0,0,0,.06)}
        .help{font-size:.8rem;color:#6c757d}
    </style>

    <div class="card border-0 shadow-lg rounded-4 stylish-card mb-4">
        <div class="card-header bg-light fw-bold">
            <i class="mdi mdi-warehouse me-2"></i> {{ __('pos.edit_warehouse') }}
        </div>

        <div class="card-body p-4">
            {{-- مهم: كومبوننت Edit يحتوي public function save() --}}
            <form wire:submit.prevent="save" class="row g-3">

                {{-- الاسم عربي --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="mdi mdi-alphabetical"></i> {{ __('pos.warehouse_name_ar') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="name.ar" placeholder="{{ __('pos.ph_warehouse_name_ar') }}">
                    @error('name.ar') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الاسم إنجليزي --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="mdi mdi-alphabetical-variant"></i> {{ __('pos.warehouse_name_en') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="name.en" placeholder="{{ __('pos.ph_warehouse_name_en') }}">
                    @error('name.en') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الكود --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-pound-box"></i> {{ __('pos.code') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="code" placeholder="{{ __('pos.ph_code') }}">
                    @error('code') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الفرع --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-home-city-outline"></i> {{ __('pos.branch') }}</label>
                    <select class="form-select" wire:model="branch_id">
                        <option value="">{{ __('pos.select_branch') }}</option>
                        @foreach(($branches ?? []) as $b)
                            <option value="{{ data_get($b,'id') }}">{{ data_get($b,'name') ?? data_get($b,'label') }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الحالة --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('pos.status') }}</label>
                    <select class="form-select" wire:model="status">
                        <option value="active">{{ __('pos.active') }}</option>
                        <option value="inactive">{{ __('pos.inactive') }}</option>
                    </select>
                </div>

                {{-- النوع --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-office-building-outline"></i> {{ __('pos.warehouse_type') }}</label>
                    <select class="form-select" wire:model="warehouse_type">
                        <option value="main">{{ __('pos.main') }}</option>
                        <option value="sub">{{ __('pos.sub') }}</option>
                    </select>
                    @error('warehouse_type') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- العنوان: دولة ← محافظة ← مدينة ← منطقة --}}
                <div class="col-md-8">
                    <label class="form-label fw-bold"><i class="mdi mdi-map-marker-outline"></i> {{ __('pos.address') ?? 'العنوان' }}</label>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <select class="form-select" wire:model="country_id">
                                <option value="">{{ __('pos.country') }}</option>
                                @foreach(($countries ?? []) as $c)
                                    <option value="{{ data_get($c,'id') }}">{{ data_get($c,'name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" wire:model="governorate_id" @disabled(!$country_id)>
                                <option value="">{{ __('pos.governorate') }}</option>
                                @foreach(($governorates ?? []) as $g)
                                    <option value="{{ data_get($g,'id') }}">{{ data_get($g,'name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" wire:model="city_id" @disabled(!$governorate_id)>
                                <option value="">{{ __('pos.city') }}</option>
                                @foreach(($cities ?? []) as $ci)
                                    <option value="{{ data_get($ci,'id') }}">{{ data_get($ci,'name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" wire:model="area_id" @disabled(!$city_id)>
                                <option value="">{{ __('pos.area') }}</option>
                                @foreach(($areas ?? []) as $ar)
                                    <option value="{{ data_get($ar,'id') }}">{{ data_get($ar,'name') }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="help mt-2">{{ __('pos.address_help') ?? 'اختر الدولة أولاً لعرض المحافظات، ثم المدينة، ثم المنطقة.' }}</div>
                </div>

                {{-- الأقسام --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-shape-outline"></i> {{ __('pos.categories') }}</label>
                    @php $allCatsSelected = collect($category_ids ?? [])->contains('__ALL__'); @endphp
                    <div class="border rounded p-2 list-scroll">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="cat_all" value="__ALL__" wire:model="category_ids">
                            <label class="form-check-label" for="cat_all">{{ __('pos.all_categories') ?? 'كل الأقسام' }}</label>
                        </div>
                        <hr class="my-2">
                        @forelse(($categories ?? []) as $cat)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="cat_{{ data_get($cat,'id') }}"
                                       value="{{ data_get($cat,'id') }}" wire:model="category_ids" @disabled($allCatsSelected)>
                                <label class="form-check-label" for="cat_{{ data_get($cat,'id') }}">{{ data_get($cat,'label') }}</label>
                            </div>
                        @empty
                            <div class="text-muted small">{{ __('pos.no_data') }}</div>
                        @endforelse
                    </div>
                    @error('category_ids') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- المنتجات --}}
                <div class="col-md-8">
                    <label class="form-label fw-bold"><i class="mdi mdi-package-variant-closed"></i> {{ __('pos.products') }}</label>
                    @php
                        $hasCategories = !empty($category_ids);
                        $allProductsSelected = collect($product_ids ?? [])->contains('__ALL__');
                    @endphp
                    <div class="border rounded p-2 list-scroll">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="prod_all" value="__ALL__"
                                   wire:model="product_ids" @disabled(!$hasCategories)>
                            <label class="form-check-label" for="prod_all">
                                {{ collect($category_ids ?? [])->contains('__ALL__') ? __('pos.all_products') ?? 'كل المنتجات' : __('pos.products_all_selected_categories') }}
                            </label>
                        </div>
                        <hr class="my-2">
                        @forelse(($products ?? []) as $p)
                            @php $pid=data_get($p,'id'); @endphp
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="prod_{{ $pid }}"
                                       value="{{ $pid }}" wire:model="product_ids"
                                       @disabled(!$hasCategories || $allProductsSelected)>
                                <label class="form-check-label" for="prod_{{ $pid }}">
                                    {{ data_get($p,'label') }}
                                    @if(data_get($p,'sku')) — {{ data_get($p,'sku') }} @endif
                                    @if(data_get($p,'category_label')) <span class="text-muted small">({{ data_get($p,'category_label') }})</span> @endif
                                </label>
                            </div>
                        @empty
                            <div class="text-muted small">
                                {{ $hasCategories ? __('pos.no_products_in_category') : __('pos.select_category_first') }}
                            </div>
                        @endforelse
                    </div>
                    @error('product_ids') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- المسئولون / الصلاحيات --}}
                <div class="col-12">
                    <label class="form-label fw-bold"><i class="mdi mdi-account-multiple-outline"></i> {{ __('pos.warehouse_managers') ?? 'مسئولو المخزن' }}</label>
                    <div class="table-responsive border rounded">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('pos.user') ?? 'المستخدم' }}</th>
                                    <th class="text-center">{{ __('pos.assign') ?? 'تعيين' }}</th>
                                    <th class="text-center">{{ __('pos.primary_keeper') ?? 'أمين رئيسي' }}</th>
                                    <th class="text-center">{{ __('pos.issue') ?? 'صرف' }}</th>
                                    <th class="text-center">{{ __('pos.receive') ?? 'استلام' }}</th>
                                    <th class="text-center">{{ __('pos.adjust') ?? 'تسوية' }}</th>
                                    <th class="text-center">{{ __('pos.report') ?? 'تقارير' }}</th>
                                    <th class="text-center">{{ __('pos.status') }}</th>
                                    <th>{{ __('pos.notes') ?? 'ملاحظات' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(($users ?? []) as $u)
                                    @php $uid = (int)$u->id; $on = (bool) data_get($managers[$uid] ?? [], 'assigned', false); @endphp
                                    <tr>
                                        <td>{{ $u->name }}</td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.assigned">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.is_primary" @disabled(!$on)>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_issue" @disabled(!$on)>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_receive" @disabled(!$on)>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_adjust" @disabled(!$on)>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_report" @disabled(!$on)>
                                        </td>
                                        <td class="text-center">
                                            <select class="form-select form-select-sm" wire:model="managers.{{ $uid }}.status" @disabled(!$on)>
                                                <option value="active">{{ __('pos.active') }}</option>
                                                <option value="inactive">{{ __('pos.inactive') }}</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" wire:model.defer="managers.{{ $uid }}.notes" placeholder="{{ __('pos.notes') ?? 'ملاحظات' }}" @disabled(!$on)>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="text-center text-muted p-3">{{ __('pos.no_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- أزرار --}}
                <div class="col-12 text-end">
                    <a href="{{ route('inventory.warehouses.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-close"></i> {{ __('pos.btn_cancel') }}
                    </a>
                    <button class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="mdi mdi-content-save"></i> {{ __('pos.btn_update') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
