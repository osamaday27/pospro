<div>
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

    {{-- (اختياري) أيقونات MDI لو مش محمّلة في لياوت المشروع --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css"/>

    <style>
        .stylish-card{border:1px solid rgba(0,0,0,.06)}
        .help{font-size:.8rem;color:#6c757d}
        .preview-box{background:#fff;border:1px dashed #dee2e6;border-radius:.5rem;padding:.5rem .75rem;margin-top:.4rem;color:#6c757d}
        .preview-chip{display:inline-flex;align-items:center;gap:.35rem;background:#f8f9fa;border:1px solid rgba(0,0,0,.06);border-radius:12px;padding:.35rem .6rem;font-size:.85rem;color:#6c757d}
        .list-scroll{max-height:260px;overflow:auto}
    </style>

    <div class="card border-0 shadow-lg rounded-4 stylish-card">
        <div class="card-header bg-light fw-bold">
            <i class="mdi mdi-warehouse me-2"></i> {{ __('pos.edit_warehouse') }}
        </div>

        <div class="card-body p-4">
            <form wire:submit.prevent="save" class="row g-3">

                {{-- الاسم (ع) --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="mdi mdi-alphabetical"></i> {{ __('pos.warehouse_name_ar') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="name.ar" placeholder="{{ __('pos.ph_warehouse_name_ar') }}">
                    <small class="help d-block">{{ __('pos.hint_warehouse_name') }}</small>
                    @error('name.ar') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الاسم (En) --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="mdi mdi-alphabetical-variant"></i> {{ __('pos.warehouse_name_en') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="name.en" placeholder="{{ __('pos.ph_warehouse_name_en') }}">
                    <small class="help d-block">{{ __('pos.hint_warehouse_name') }}</small>
                    @error('name.en') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الكود --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-pound-box"></i> {{ __('pos.code') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="code" placeholder="{{ __('pos.ph_code') }}">
                    <small class="help d-block">{{ __('pos.hint_unique_warehouse_code') }}</small>
                    @error('code') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الفرع --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-home-city-outline"></i> {{ __('pos.branch') }}</label>
                    <select class="form-select" wire:model="branch_id">
                        <option value="">{{ __('pos.select_branch') }}</option>
                        @foreach(($branches ?? []) as $b)
                            <option value="{{ data_get($b,'id') }}">{{ data_get($b,'label') }}</option>
                        @endforeach
                    </select>
                    <small class="help d-block">{{ __('pos.hint_select_branch') }}</small>
                    @php $selB = collect($branches ?? [])->firstWhere('id', $branch_id); @endphp
                    @if($branch_id) <div class="preview-box"><i class="mdi mdi-eye-outline me-1"></i>{{ data_get($selB,'label') }}</div> @endif
                    @error('branch_id') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الحالة --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('pos.status') }}</label>
                    <select class="form-select" wire:model="status">
                        <option value="active">{{ __('pos.active') }}</option>
                        <option value="inactive">{{ __('pos.inactive') }}</option>
                    </select>
                    @if($status)
                        <div class="preview-box"><i class="mdi mdi-eye-outline me-1"></i>
                            {{ $status === 'active' ? __('pos.active') : __('pos.inactive') }}
                        </div>
                    @endif
                </div>

                {{-- نوع المخزن --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-office-building-outline"></i> {{ __('pos.warehouse_type') }}</label>
                    <select class="form-select" wire:model="warehouse_type">
                        <option value="main">{{ __('pos.main') }}</option>
                        <option value="sub">{{ __('pos.sub') }}</option>
                    </select>
                    <small class="help d-block">{{ __('pos.hint_warehouse_type') }}</small>
                    @if($warehouse_type)
                        <div class="preview-box"><i class="mdi mdi-eye-outline me-1"></i>
                            {{ $warehouse_type === 'main' ? __('pos.main') : __('pos.sub') }}
                        </div>
                    @endif
                    @error('warehouse_type') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- المسئولون --}}
                <div class="col-md-8">
                    <label class="form-label fw-bold"><i class="mdi mdi-account-multiple-outline"></i> {{ __('pos.warehouse_managers') }}</label>
                    <div class="border rounded p-2 list-scroll">
                        @forelse(($users ?? []) as $u)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="mgr_{{ data_get($u,'id') }}"
                                       value="{{ data_get($u,'id') }}" wire:model="manager_ids">
                                <label class="form-check-label" for="mgr_{{ data_get($u,'id') }}">{{ data_get($u,'name') }}</label>
                            </div>
                        @empty
                            <div class="text-muted small">{{ __('pos.no_data') }}</div>
                        @endforelse
                    </div>
                    <small class="help d-block">{{ __('pos.hint_select_multiple_managers') }}</small>

                    @if(!empty($manager_ids))
                        <div class="preview-box mt-2">
                            @foreach(collect($users ?? [])->whereIn('id', (array)$manager_ids) as $sel)
                                <span class="preview-chip"><i class="mdi mdi-account"></i> {{ data_get($sel,'name') }}</span>
                            @endforeach
                        </div>
                    @endif
                    @error('manager_ids') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- العنوان --}}
                <div class="col-12">
                    <label class="form-label fw-bold"><i class="mdi mdi-map-marker-outline"></i> {{ __('pos.warehouse_address') }}</label>
                    <textarea class="form-control" rows="2" wire:model.debounce.500ms="address" placeholder="{{ __('pos.ph_warehouse_address') }}"></textarea>
                    <small class="help d-block">{{ __('pos.hint_address') }}</small>
                    @if(!empty($address)) <div class="preview-box"><i class="mdi mdi-eye-outline me-1"></i>{{ $address }}</div> @endif
                    @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الأقسام (متعدد + كل الأقسام) --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold"><i class="mdi mdi-shape-outline"></i> {{ __('pos.categories') }}</label>

                    @php
                        $allCatsSelected = collect($category_ids ?? [])->contains('__ALL__');
                    @endphp

                    <div class="border rounded p-2 list-scroll">
                        {{-- كل الأقسام --}}
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="cat_all" value="__ALL__" wire:model="category_ids">
                            <label class="form-check-label" for="cat_all">كل الأقسام</label>
                        </div>

                        <hr class="my-2">

                        {{-- الأقسام الفردية --}}
                        @forelse(($categories ?? []) as $cat)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="cat_{{ data_get($cat,'id') }}"
                                       value="{{ data_get($cat,'id') }}" wire:model="category_ids"
                                       @disabled($allCatsSelected)>
                                <label class="form-check-label" for="cat_{{ data_get($cat,'id') }}">
                                    {{ data_get($cat,'label') }}
                                </label>
                            </div>
                        @empty
                            <div class="text-muted small">{{ __('pos.no_data') }}</div>
                        @endforelse
                    </div>
                    <small class="help d-block">{{ __('pos.hint_select_category') }}</small>

                    @if(!empty($category_ids))
                        <div class="preview-box mt-2">
                            @if($allCatsSelected)
                                <span class="preview-chip"><i class="mdi mdi-check-all"></i> كل الأقسام</span>
                            @else
                                @foreach(collect($categories ?? [])->whereIn('id', (array)$category_ids) as $cc)
                                    <span class="preview-chip"><i class="mdi mdi-shape"></i> {{ data_get($cc,'label') }}</span>
                                @endforeach
                            @endif
                        </div>
                    @endif
                    @error('category_ids') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- المنتجات (متعدد + كل المنتجات) --}}
                <div class="col-md-8">
                    <label class="form-label fw-bold"><i class="mdi mdi-package-variant-closed"></i> {{ __('pos.products') }}</label>

                    @php
                        $hasCategories = !empty($category_ids);
                        $allProductsSelected = collect($product_ids ?? [])->contains('__ALL__');
                    @endphp

                    <div class="border rounded p-2 list-scroll">
                        {{-- كل المنتجات --}}
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="prod_all" value="__ALL__"
                                   wire:model="product_ids" @disabled(!$hasCategories)>
                            <label class="form-check-label" for="prod_all">
                                {{ collect($category_ids ?? [])->contains('__ALL__') ? 'كل المنتجات' : __('pos.products_all_selected_categories') }}
                            </label>
                        </div>

                        <hr class="my-2">

                        {{-- المنتجات الفردية --}}
                        @forelse(($products ?? []) as $p)
                            @php
                                $pid = data_get($p,'id');
                                $pl  = data_get($p,'label');
                                $ps  = data_get($p,'sku');
                                $cat = data_get($p,'category_label');
                            @endphp
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="prod_{{ $pid }}"
                                       value="{{ $pid }}" wire:model="product_ids"
                                       @disabled(!$hasCategories || $allProductsSelected)>
                                <label class="form-check-label" for="prod_{{ $pid }}">
                                    {{ $pl }} @if($ps) — {{ $ps }} @endif
                                    @if($cat) <span class="text-muted small">({{ $cat }})</span> @endif
                                </label>
                            </div>
                        @empty
                            <div class="text-muted small">
                                {{ $hasCategories ? __('pos.no_products_in_category') : __('pos.select_category_first') }}
                            </div>
                        @endforelse
                    </div>

                    <small class="help d-block">
                        {{ collect($category_ids ?? [])->contains('__ALL__')
                            ? 'تحديد «كل المنتجات» يعني جميع منتجات النظام.'
                            : __('pos.hint_products_all') }}
                    </small>

                    @if(!empty($product_ids))
                        <div class="preview-box mt-2">
                            @if($allProductsSelected)
                                <span class="preview-chip"><i class="mdi mdi-check-all"></i>
                                    {{ collect($category_ids ?? [])->contains('__ALL__') ? 'كل المنتجات' : __('pos.products_all_chip') }}
                                </span>
                            @else
                                @foreach(collect($products ?? [])->whereIn('id', (array)$product_ids) as $pp)
                                    <span class="preview-chip"><i class="mdi mdi-cube-outline"></i> {{ data_get($pp,'label') }}</span>
                                @endforeach
                            @endif
                        </div>
                    @endif
                    @error('product_ids') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- الأزرار --}}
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
