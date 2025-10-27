<div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css"/>

    <style>
        :root{--bg:#f7fafc;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e2e8f0;--radius:14px;--shadow:0 1px 3px rgba(0,0,0,.08);--sky:#0ea5e9}
        .section{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:14px;margin-bottom:12px}
        .section h6{font-weight:800;font-size:.95rem;margin:0 0 10px}
        .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
        @media(max-width:992px){.grid-4{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:768px){.grid-2,.grid-4{grid-template-columns:1fr}}
        .list-scroll{max-height:260px;overflow:auto;border:1px dashed var(--border);border-radius:12px;padding:8px;background:#fcfdff}
        .btn-ghost{background:#fff;border:1px solid var(--border);border-radius:10px;padding:.45rem .9rem}
        .btn-primary{background:#0ea5e9;border:none;color:#fff;border-radius:10px;padding:.5rem 1rem;font-weight:700}
        .help{font-size:.8rem;color:var(--muted)}
    </style>

    {{-- ===== Basic Info ===== --}}
    <div class="section">
        <h6><i class="mdi mdi-information-outline"></i> {{ __('pos.basic_info') }}</h6>
        <div class="grid-2">
            <div>
                <label class="form-label">{{ __('pos.warehouse_name_ar') }}</label>
                <input type="text" class="form-control" wire:model.defer="name.ar">
                @error('name.ar') <div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('pos.warehouse_name_en') }}</label>
                <input type="text" class="form-control" wire:model.defer="name.en">
                @error('name.en') <div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('pos.code') }}</label>
                <input type="text" class="form-control" wire:model.debounce.400ms="code">
                @error('code') <div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('pos.branch') }}</label>
                <select class="form-select" wire:model="branch_id">
                    <option value="">{{ __('pos.select') }}</option>
                    @foreach($branches as $b)
                        <option value="{{ data_get($b,'id') }}">{{ data_get($b,'label') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('pos.status') }}</label>
                <select class="form-select" wire:model="status">
                    <option value="active">{{ __('pos.active') }}</option>
                    <option value="inactive">{{ __('pos.inactive') }}</option>
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('pos.warehouse_type') }}</label>
                <select class="form-select" wire:model="warehouse_type">
                    <option value="main">{{ __('pos.main') }}</option>
                    <option value="sub">{{ __('pos.sub') }}</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ===== Address ===== --}}
    <div class="section">
        <h6><i class="mdi mdi-map-marker-outline"></i> {{ __('pos.address') }}</h6>
        <div class="grid-4">
            <div>
                <label class="form-label">{{ __('pos.country') }}</label>
                <select class="form-select" wire:model="country_id">
                    <option value="">{{ __('pos.select') }}</option>
                    @foreach($countries as $it)
                        <option value="{{ data_get($it,'id') }}">{{ data_get($it,'label') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('pos.governorate') }}</label>
                <select class="form-select" wire:model="governorate_id" @disabled(!$country_id)>
                    <option value="">{{ __('pos.select') }}</option>
                    @foreach($governorates as $it)
                        <option value="{{ data_get($it,'id') }}">{{ data_get($it,'label') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('pos.city') }}</label>
                <select class="form-select" wire:model="city_id" @disabled(!$governorate_id)>
                    <option value="">{{ __('pos.select') }}</option>
                    @foreach($cities as $it)
                        <option value="{{ data_get($it,'id') }}">{{ data_get($it,'label') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('pos.area') }}</label>
                <select class="form-select" wire:model="area_id" @disabled(!$city_id)>
                    <option value="">{{ __('pos.select') }}</option>
                    @foreach($areas as $it)
                        <option value="{{ data_get($it,'id') }}">{{ data_get($it,'label') }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <small class="help">{{ __('pos.hint_optional_if_columns_exist') ?? '' }}</small>
    </div>

    {{-- ===== Categories ===== --}}
    <div class="section">
        <h6><i class="mdi mdi-shape-outline"></i> {{ __('pos.categories') }}</h6>
        @php $allCatsSelected = collect($category_ids ?? [])->contains('__ALL__'); @endphp
        <div class="list-scroll">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="cat_all" value="__ALL__" wire:model="category_ids">
                <label class="form-check-label" for="cat_all">{{ __('pos.all_categories') }}</label>
            </div>
            <hr class="my-2">
            @foreach($categories as $cat)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="cat_{{ data_get($cat,'id') }}"
                           value="{{ data_get($cat,'id') }}" wire:model="category_ids" @disabled($allCatsSelected)>
                    <label class="form-check-label" for="cat_{{ data_get($cat,'id') }}">{{ data_get($cat,'label') }}</label>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ===== Products ===== --}}
    <div class="section">
        <h6><i class="mdi mdi-package-variant-closed"></i> {{ __('pos.products') }}</h6>
        @php
            $hasCategories = !empty($category_ids);
            $allProductsSelected = collect($product_ids ?? [])->contains('__ALL__');
        @endphp
        <div class="list-scroll">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="prod_all" value="__ALL__"
                       wire:model="product_ids" @disabled(!$hasCategories)>
                <label class="form-check-label" for="prod_all">
                    {{ collect($category_ids ?? [])->contains('__ALL__') ? __('pos.all_products') : __('pos.products_all_selected_categories') }}
                </label>
            </div>
            <hr class="my-2">
            @forelse($products as $p)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="prod_{{ data_get($p,'id') }}"
                           value="{{ data_get($p,'id') }}" wire:model="product_ids" @disabled(!$hasCategories || $allProductsSelected)>
                    <label class="form-check-label" for="prod_{{ data_get($p,'id') }}">
                        {{ data_get($p,'label') }} @if(data_get($p,'sku')) — {{ data_get($p,'sku') }} @endif
                        @if(data_get($p,'category_label')) <span class="text-muted small">({{ data_get($p,'category_label') }})</span> @endif
                    </label>
                </div>
            @empty
                <div class="text-muted small">{{ $hasCategories ? __('pos.no_products_in_category') : __('pos.select_category_first') }}</div>
            @endforelse
        </div>
    </div>

    {{-- ===== Managers ===== --}}
    <div class="section">
        <h6><i class="mdi mdi-account-multiple-outline"></i> {{ __('pos.warehouse_managers') }}</h6>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>{{ __('pos.user') }}</th>
                    <th class="text-center">{{ __('pos.assign') }}</th>
                    <th class="text-center">{{ __('pos.primary_keeper') }}</th>
                    <th class="text-center">{{ __('pos.issue') }}</th>
                    <th class="text-center">{{ __('pos.receive') }}</th>
                    <th class="text-center">{{ __('pos.adjust') }}</th>
                    <th class="text-center">{{ __('pos.report') }}</th>
                    <th class="text-center">{{ __('pos.status') }}</th>
                    <th>{{ __('pos.notes') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $u)
                    @php $uid=(int)$u->id; $on = data_get($managers[$uid]??[], 'assigned'); @endphp
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td class="text-center"><input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.assigned"></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.is_primary" @disabled(!$on)></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_issue" @disabled(!$on)></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_receive" @disabled(!$on)></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_adjust" @disabled(!$on)></td>
                        <td class="text-center"><input type="checkbox" class="form-check-input" wire:model="managers.{{ $uid }}.can_report" @disabled(!$on)></td>
                        <td class="text-center">
                            <select class="form-select form-select-sm" wire:model="managers.{{ $uid }}.status" @disabled(!$on)>
                                <option value="active">{{ __('pos.active') }}</option>
                                <option value="inactive">{{ __('pos.inactive') }}</option>
                            </select>
                        </td>
                        <td><input type="text" class="form-control form-control-sm" wire:model.defer="managers.{{ $uid }}.notes" @disabled(!$on)></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== Actions ===== --}}
    <div class="section" style="display:flex;gap:8px;justify-content:flex-end">
        <a href="{{ route('inventory.warehouses.index') }}" class="btn-ghost">
            <i class="mdi mdi-close"></i> {{ __('pos.btn_cancel') }}
        </a>
        <button class="btn-primary" wire:click="save">
            <i class="mdi mdi-content-save"></i> {{ __('pos.btn_save') }}
        </button>
    </div>
</div>
