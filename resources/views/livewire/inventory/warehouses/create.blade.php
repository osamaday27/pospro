{{-- resources/views/livewire/inventory/warehouses/create.blade.php --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css"/>

<style>
    :root{
        --bg:#f7fafc;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e2e8f0;
        --radius:16px;--shadow:0 1px 3px rgba(0,0,0,.06);--shadow-md:0 8px 24px rgba(15,23,42,.06);
        --sky:#0ea5e9;--sky-600:#0284c7;--success:#16a34a;--danger:#ef4444
    }
    .page{max-width:none;width:100%}
    .hero{position:relative;border-radius:18px;overflow:hidden;margin:6px 0 12px;border:1px solid var(--border);
        background:radial-gradient(900px 420px at 120% -30%, rgba(255,255,255,.35) 0%, transparent 70%),
        linear-gradient(135deg,var(--sky) 0%,var(--sky-600) 100%);color:#fff;box-shadow:var(--shadow-md)}
    .hero-inner{display:flex;align-items:center;justify-content:space-between;padding:12px 16px}
    .hero-title{display:flex;align-items:center;gap:10px}
    .hero-title i{background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.25);width:40px;height:40px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center}
    .hero h1{margin:0;font-size:1.05rem;font-weight:900}
    .hero-sub{opacity:.95;font-size:.8rem;margin-top:2px}
    .btn-ghost{background:#fff;border:1px solid var(--border);color:#111827;border-radius:10px;padding:.45rem .9rem;font-weight:700}
    .btn-ghost:hover{border-color:#dbeafe;background:#f8fbff}
    .section{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:12px;margin-bottom:10px}
    .section h6{font-weight:900;font-size:.9rem;margin:0 0 10px;display:flex;align-items:center;gap:6px}
    .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
    .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
    .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
    @media(max-width:992px){.grid-4{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:768px){.grid-2,.grid-3,.grid-4{grid-template-columns:1fr}}
    .list-scroll{max-height:260px;overflow:auto;border:1px dashed var(--border);border-radius:12px;padding:8px;background:#fcfdff}
    .actions{display:flex;gap:8px;justify-content:flex-end}
    .btn-primary{background:var(--sky);color:#fff;border:none;border-radius:10px;padding:.5rem 1rem;font-weight:800}
    .btn-primary:hover{filter:brightness(.98)}
    .table-sm td,.table-sm th{padding:.45rem .5rem;vertical-align:middle}
    .muted{color:var(--muted);font-size:.8rem}
</style>

<div class="page">

    {{-- HERO --}}
    <div class="hero">
        <div class="hero-inner">
            <div class="hero-title">
                <i class="mdi mdi-warehouse"></i>
                <div>
                    <h1>{{ __('pos.btn_new_warehouse') }}</h1>
                    <div class="hero-sub">{{ __('pos.hint_warehouse_name') }}</div>
                </div>
            </div>
            <div>
                <a href="{{ route('inventory.warehouses.index') }}" class="btn-ghost">
                    <i class="mdi mdi-arrow-left"></i> {{ __('pos.wh.btn_back') }}
                </a>
            </div>
        </div>
    </div>

    {{-- FORM --}}
    <form wire:submit.prevent="save">

        {{-- بيانات أساسية --}}
        <div class="section">
            <h6><i class="mdi mdi-information-outline"></i> {{ __('pos.basic_info') }}</h6>
            <div class="grid-2">
                <div>
                    <label class="form-label">{{ __('pos.warehouse_name_ar') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="name.ar" placeholder="{{ __('pos.ph_warehouse_name_ar') }}">
                    @error('name.ar') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="form-label">{{ __('pos.warehouse_name_en') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="name.en" placeholder="{{ __('pos.ph_warehouse_name_en') }}">
                    @error('name.en') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="form-label">{{ __('pos.code') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="code" placeholder="{{ __('pos.ph_code') }}">
                    @error('code') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="form-label">{{ __('pos.branch') }}</label>
                    <select class="form-select" wire:model="branch_id">
                        <option value="">{{ __('pos.select_branch') }}</option>
                        @foreach(($branches ?? []) as $b)
                            <option value="{{ $b['id'] }}">{{ $b['label'] }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="text-danger small">{{ $message }}</div> @enderror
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
                    @error('warehouse_type') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- العنوان --}}
        <div class="section">
            <h6><i class="mdi mdi-map-marker-outline"></i> {{ __('pos.address') }}</h6>
            <div class="grid-4">
                <div>
                    <label class="form-label">{{ __('pos.country') }}</label>
                    <select class="form-select" wire:model="country_id">
                        <option value="">{{ __('pos.select') }}</option>
                        @foreach(($countries ?? []) as $c)
                            <option value="{{ $c['id'] }}">{{ $c['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">{{ __('pos.governorate') }}</label>
                    <select class="form-select" wire:model="governorate_id" @disabled(!$country_id)>
                        <option value="">{{ __('pos.select') }}</option>
                        @foreach(($governorates ?? []) as $g)
                            <option value="{{ $g['id'] }}">{{ $g['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">{{ __('pos.city') }}</label>
                    <select class="form-select" wire:model="city_id" @disabled(!$governorate_id)>
                        <option value="">{{ __('pos.select') }}</option>
                        @foreach(($cities ?? []) as $ci)
                            <option value="{{ $ci['id'] }}">{{ $ci['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">{{ __('pos.area') }}</label>
                    <select class="form-select" wire:model="area_id" @disabled(!$city_id)>
                        <option value="">{{ __('pos.select') }}</option>
                        @foreach(($areas ?? []) as $ar)
                            <option value="{{ $ar['id'] }}">{{ $ar['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="muted mt-2">{{ __('pos.hint_optional_if_columns_exist') ?? '' }}</div>
        </div>

        {{-- الأقسام --}}
        <div class="section">
            <h6><i class="mdi mdi-shape-outline"></i> {{ __('pos.categories') }}</h6>
            @php $allCatsSelected = collect($category_ids ?? [])->contains('__ALL__'); @endphp
            <div class="list-scroll">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="cat_all" value="__ALL__" wire:model="category_ids">
                    <label class="form-check-label" for="cat_all">{{ __('pos.all_categories') }}</label>
                </div>
                <hr class="my-2">
                @forelse(($categories ?? []) as $cat)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               id="cat_{{ $cat['id'] }}" value="{{ $cat['id'] }}"
                               wire:model="category_ids" @disabled($allCatsSelected)>
                        <label class="form-check-label" for="cat_{{ $cat['id'] }}">{{ $cat['label'] }}</label>
                    </div>
                @empty
                    <div class="text-muted small">{{ __('pos.no_data') }}</div>
                @endforelse
            </div>
        </div>

        {{-- المنتجات --}}
        <div class="section">
            <h6><i class="mdi mdi-package-variant-closed"></i> {{ __('pos.products') }}</h6>
            @php $hasCategories = !empty($category_ids); $allProductsSelected = collect($product_ids ?? [])->contains('__ALL__'); @endphp
            <div class="list-scroll">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="prod_all" value="__ALL__"
                           wire:model="product_ids" @disabled(!$hasCategories)>
                    <label class="form-check-label" for="prod_all">
                        {{ collect($category_ids ?? [])->contains('__ALL__') ? __('pos.all_products') : __('pos.products_all_selected_categories') }}
                    </label>
                </div>
                <hr class="my-2">
                @forelse(($products ?? []) as $p)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="prod_{{ $p['id'] }}"
                               value="{{ $p['id'] }}" wire:model="product_ids"
                               @disabled(!$hasCategories || $allProductsSelected)>
                        <label class="form-check-label" for="prod_{{ $p['id'] }}">
                            {{ $p['label'] }}
                            @if(!empty($p['sku'])) — {{ $p['sku'] }} @endif
                            @if(!empty($p['category_label'])) <span class="text-muted small">({{ $p['category_label'] }})</span> @endif
                        </label>
                    </div>
                @empty
                    <div class="text-muted small">
                        {{ $hasCategories ? __('pos.no_products_in_category') : __('pos.select_category_first') }}
                    </div>
                @endforelse
            </div>
        </div>

        {{-- المسئولون + صلاحياتهم --}}
        <div class="section">
            <h6><i class="mdi mdi-account-multiple-outline"></i> {{ __('pos.warehouse_managers') }}</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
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
                    @forelse(($users ?? []) as $u)
                        @php $uid = (int)$u->id; $on = data_get($managers[$uid] ?? [],'assigned'); @endphp
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input"
                                       wire:model="managers.{{ $uid }}.assigned">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input"
                                       wire:model="managers.{{ $uid }}.is_primary" @disabled(!$on)>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input"
                                       wire:model="managers.{{ $uid }}.can_issue" @disabled(!$on)>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input"
                                       wire:model="managers.{{ $uid }}.can_receive" @disabled(!$on)>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input"
                                       wire:model="managers.{{ $uid }}.can_adjust" @disabled(!$on)>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input"
                                       wire:model="managers.{{ $uid }}.can_report" @disabled(!$on)>
                            </td>
                            <td class="text-center">
                                <select class="form-select form-select-sm"
                                        wire:model="managers.{{ $uid }}.status" @disabled(!$on)>
                                    <option value="active">{{ __('pos.active') }}</option>
                                    <option value="inactive">{{ __('pos.inactive') }}</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       wire:model.defer="managers.{{ $uid }}.notes" @disabled(!$on)
                                       placeholder="{{ __('pos.notes') }}">
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted p-3">{{ __('pos.no_data') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- الأزرار --}}
        <div class="section actions">
            <a href="{{ route('inventory.warehouses.index') }}" class="btn-ghost">
                <i class="mdi mdi-close"></i> {{ __('pos.btn_cancel') }}
            </a>
            <button class="btn-primary">
                <i class="mdi mdi-content-save"></i> {{ __('pos.btn_save') }}
            </button>
        </div>
    </form>
</div>
