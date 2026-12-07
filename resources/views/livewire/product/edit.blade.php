{{-- resources/views/livewire/product/edit.blade.php --}}
<div class="page-wrap">
            @can('products.manage')

    {{-- alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-alert-outline me-2"></i>
            <strong>{{ trans_or('pos.form_errors_title', 'تحقق من الإدخالات:') }}</strong>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- header --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h4 class="mb-1 fw-bold"><i class="mdi mdi-pencil-outline me-2"></i>
                {{ trans_or('pos.product_edit_title', 'تعديل المنتج') }}</h4>
            <div class="text-muted small">
                {{ trans_or('pos.product_edit_sub', 'حدّث البيانات الأساسية، الوحدات، والإعدادات') }}</div>
        </div>
        <a href="{{ route('product.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="mdi mdi-arrow-left"></i> {{ trans_or('pos.btn_back', 'رجوع') }}
        </a>
    </div>

    {{-- fancy header --}}
    <div class="basic-head rounded-4 p-3 p-lg-4 mb-3 shadow-sm position-relative overflow-hidden">
        <div class="d-flex align-items-center gap-3">
            <div class="head-icon d-flex align-items-center justify-content-center rounded-4">
                <i class="mdi mdi-clipboard-text-outline"></i>
            </div>

            <div class="flex-grow-1">
                <h5 class="mb-1 fw-bold">{{ trans_or('pos.basic_info_title', 'البيانات الأساسية') }}</h5>
                <div class="text-muted small">
                    {{ trans_or('pos.product_create_sub', 'أدخل اسم المنتج، الكود، الباركود، والوصف — مع دعم عربي/إنجليزي') }}
                </div>
            </div>

            <span
                class="badge rounded-pill px-3 py-2 d-none d-sm-inline-flex
                {{ ($status ?? 'active') === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                <i class="mdi mdi-toggle-switch-outline me-1"></i>
                {{ ($status ?? 'active') === 'active' ? __('pos.status_active') ?? 'نشط' : trans_or('pos.status_inactive', 'غير نشط') }}
            </span>
        </div>

        <div class="d-flex gap-2 mt-3 small steps-wrap">
            <div class="step active">
                <span class="dot"></span><span
                    class="label">{{ trans_or('pos.basic_info_title', 'البيانات الأساسية') }}</span>
            </div>
            <div class="sep"></div>
            <div class="step">
                <span class="dot"></span><span
                    class="label">{{ trans_or('pos.units_matrix', 'بيانات الوحدات') }}</span>
            </div>
            <div class="sep"></div>
            <div class="step">
                <span class="dot"></span><span class="label">{{ trans_or('pos.expiry_settings', 'الصلاحية') }}</span>
            </div>
        </div>

        <span class="bg-bubble one"></span>
        <span class="bg-bubble two"></span>
    </div>

    @php
        // قيم مختارة للوحدات
        $selLarge = $units_matrix['large']['unit_id'] ?? null;
        $selMedium = $units_matrix['medium']['unit_id'] ?? null;
        $selSmall = $units_matrix['small']['unit_id'] ?? null;

        // التصفية: الكبيرة = الكل، المتوسطة تستبعد الكبيرة، الصغيرة تستبعد الكبيرة والمتوسطة
        $optsLarge = $units;
        $optsMedium = $units->when($selLarge, fn($q) => $q->where('id', '!=', $selLarge));
        $optsSmall = $units
            ->when($selLarge, fn($q) => $q->where('id', '!=', $selLarge))
            ->when($selMedium, fn($q) => $q->where('id', '!=', $selMedium));
    @endphp

    <form wire:submit.prevent="save" class="row g-3">

        {{-- صورة المنتج --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div>
                        @if ($image)
                            <img src="{{ $image->temporaryUrl() }}" class="rounded border" width="88"
                                height="88" style="object-fit:cover">
                        @elseif($image_path)
                            <img src="{{ asset(ltrim($image_path, '/')) }}" class="rounded border" width="88"
                                height="88" style="object-fit:cover">
                        @else
                            <div class="rounded border bg-light d-flex align-items-center justify-content-center"
                                style="width:88px;height:88px">
                                <i class="mdi mdi-image-outline text-muted fs-2"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <label class="form-label mb-1">{{ trans_or('pos.product_image', 'صورة المنتج') }}</label>
                        <input type="file" class="form-control" wire:model="image" accept="image/*">
                        <small
                            class="text-muted d-block mb-1">{{ trans_or('pos.hint_product_image', 'PNG/JPG/WEBP حتى 2MB') }}</small>

                        @if ($image || $image_path)
                            <div class="preview-box">
                                <i class="mdi mdi-image-outline"></i>
                                <span>
                                    @if ($image)
                                        {{ trans_or('pos.preview_selected_file', 'تم تحديد ملف للصورة') }}
                                    @elseif($image_path)
                                        {{ trans_or('pos.preview_existing_image', 'صورة محفوظة مسبقًا') }}
                                    @endif
                                </span>
                            </div>
                        @endif
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-danger rounded-pill"
                            wire:click="$set('image', null)">
                            <i class="mdi mdi-close"></i> {{ trans_or('pos.remove', 'إزالة') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- البيانات الأساسية (4 أعمدة) --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-body">
                    <div class="row g-3 row-cols-1 row-cols-lg-4">

                        {{-- code --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.code', 'كود الصنف') }}</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror"
                                wire:model.debounce.400ms="code"
                                placeholder="{{ trans_or('pos.ph_code', 'مثال: PRD-0001') }}">
                            <small
                                class="text-muted d-block mb-1">{{ trans_or('pos.hint_code', 'يُستخدم كمعرّف داخلي فريد') }}</small>
                            @error('code')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                            @if (!empty($code))
                                <div class="preview-box"><i
                                        class="mdi mdi-tag-outline"></i><span>{{ $code }}</span></div>
                            @endif
                        </div>

                        {{-- barcode --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.barcode', 'الباركود') }}</label>
                            <input type="text" class="form-control @error('barcode') is-invalid @enderror"
                                wire:model.debounce.400ms="barcode"
                                placeholder="{{ trans_or('pos.ph_barcode', 'مثال: 6221234567890') }}">
                            <small
                                class="text-muted d-block mb-1">{{ trans_or('pos.hint_barcode', 'اختياري — لو متاح على الصنف') }}</small>
                            @error('barcode')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                            @if (!empty($barcode))
                                <div class="preview-box"><i
                                        class="mdi mdi-barcode"></i><span>{{ $barcode }}</span></div>
                            @endif
                        </div>

                        {{-- name ar --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.name_ar', 'الاسم (عربي)') }}</label>
                            <input type="text" class="form-control @error('name_ar') is-invalid @enderror"
                                wire:model.debounce.400ms="name_ar"
                                placeholder="{{ trans_or('pos.ph_name_ar', 'ادخل الاسم بالعربية') }}">
                            @error('name_ar')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                            @if (!empty($name_ar))
                                <div class="preview-box"><i
                                        class="mdi mdi-alphabet-arabic"></i><span>{{ $name_ar }}</span></div>
                            @endif
                        </div>

                        {{-- name en --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.name_en', 'الاسم (إنجليزي)') }}</label>
                            <input type="text" class="form-control @error('name_en') is-invalid @enderror"
                                wire:model.debounce.400ms="name_en"
                                placeholder="{{ trans_or('pos.ph_name_en', 'Enter English name') }}">
                            @error('name_en')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                            @if (!empty($name_en))
                                <div class="preview-box"><i
                                        class="mdi mdi-alphabet-latin"></i><span>{{ $name_en }}</span></div>
                            @endif
                        </div>
                    </div>

                    <div class="row g-3 mt-1 row-cols-1 row-cols-lg-4">
                        {{-- description ar --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.description_ar', 'الوصف (عربي)') }}</label>
                            <textarea class="form-control" rows="2" wire:model.debounce.400ms="description_ar"
                                placeholder="{{ trans_or('pos.ph_description_ar', 'وصف مختصر بالعربية') }}"></textarea>
                        </div>

                        {{-- description en --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.description_en', 'الوصف (إنجليزي)') }}</label>
                            <textarea class="form-control" rows="2" wire:model.debounce.400ms="description_en"
                                placeholder="{{ trans_or('pos.ph_description_en', 'Short English description') }}"></textarea>
                        </div>

                        {{-- category --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.category', 'القسم') }}</label>
                            <select class="form-select @error('category_id') is-invalid @enderror"
                                wire:model="category_id">
                                <option value="">{{ trans_or('pos.choose', 'اختر') }}</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}">
                                        {{ $c->getTranslation('name', app()->getLocale()) }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- supplier --}}
                        <div class="col">
                            <label class="form-label">{{ trans_or('pos.supplier', 'المورّد') }}</label>
                            <select class="form-select @error('supplier_id') is-invalid @enderror"
                                wire:model="supplier_id">
                                <option value="">{{ trans_or('pos.choose', 'اختر') }}</option>
                                @foreach ($suppliers as $s)
                                    <option value="{{ $s->id }}">
                                        {{ $s->getTranslation('name', app()->getLocale()) }}</option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-12 col-lg-3">
                            <label class="form-label">{{ trans_or('pos.status', 'الحالة') }}</label>
                            <select class="form-select @error('status') is-invalid @enderror" wire:model="status">
                                <option value="active">{{ trans_or('pos.status_active', 'نشط') }}</option>
                                <option value="inactive">{{ trans_or('pos.status_inactive', 'غير نشط') }}</option>
                            </select>
                            @error('status')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- جدول الوحدات (كبيرة/متوسطة/صغيرة) --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="mdi mdi-ruler me-1"></i>
                        {{ trans_or('pos.units_matrix', 'بيانات الوحدات') }}</h6>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ trans_or('pos.field', 'الحقل') }}</th>
                                    <th>{{ trans_or('pos.large', 'الوحدة الكبيرة') }}</th>
                                    <th>{{ trans_or('pos.medium', 'الوحدة المتوسطة') }}</th>
                                    <th>{{ trans_or('pos.small', 'الوحدة الصغيرة') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                {{-- unit_id --}}
                                <tr>
                                    <td class="text-muted">{{ trans_or('pos.unit', 'الوحدة') }}</td>

                                    <td>
                                        <select
                                            class="form-select @error('units_matrix.large.unit_id') is-invalid @enderror"
                                            wire:model="units_matrix.large.unit_id">
                                            <option value="">{{ trans_or('pos.choose', 'اختر') }}</option>
                                            @foreach ($optsLarge as $u)
                                                <option value="{{ $u->id }}">
                                                    {{ $u->getTranslation('name', app()->getLocale()) }}</option>
                                            @endforeach
                                        </select>
                                        @error('units_matrix.large.unit_id')
                                            <div class="text-danger small mb-1">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td>
                                        <select
                                            class="form-select @error('units_matrix.medium.unit_id') is-invalid @enderror"
                                            wire:model="units_matrix.medium.unit_id">
                                            <option value="">{{ trans_or('pos.choose', 'اختر') }}</option>
                                            @foreach ($optsMedium as $u)
                                                <option value="{{ $u->id }}">
                                                    {{ $u->getTranslation('name', app()->getLocale()) }}</option>
                                            @endforeach
                                        </select>
                                        @error('units_matrix.medium.unit_id')
                                            <div class="text-danger small mb-1">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td>
                                        <select
                                            class="form-select @error('units_matrix.small.unit_id') is-invalid @enderror"
                                            wire:model="units_matrix.small.unit_id">
                                            <option value="">{{ trans_or('pos.choose', 'اختر') }}</option>
                                            @foreach ($optsSmall as $u)
                                                <option value="{{ $u->id }}">
                                                    {{ $u->getTranslation('name', app()->getLocale()) }}</option>
                                            @endforeach
                                        </select>
                                        @error('units_matrix.small.unit_id')
                                            <div class="text-danger small mb-1">{{ $message }}</div>
                                        @enderror
                                    </td>
                                </tr>

                                {{-- cost_price --}}
                                <tr>
                                    <td class="text-muted">{{ trans_or('pos.cost_price', 'سعر التكلفة') }}</td>
                                    @foreach (['large', 'medium', 'small'] as $lvl)
                                        <td>
                                            <input type="number" step="0.0001" class="form-control"
                                                wire:model.debounce.400ms="units_matrix.{{ $lvl }}.cost_price"
                                                placeholder="0.00">
                                        </td>
                                    @endforeach
                                </tr>

                                {{-- sale_price --}}
                                <tr>
                                    <td class="text-muted">{{ trans_or('pos.sale_price', 'سعر البيع') }}</td>
                                    @foreach (['large', 'medium', 'small'] as $lvl)
                                        <td>
                                            <input type="number" step="0.0001" class="form-control"
                                                wire:model.debounce.400ms="units_matrix.{{ $lvl }}.sale_price"
                                                placeholder="0.00">
                                        </td>
                                    @endforeach
                                </tr>

                                {{-- conversion_factor --}}
                                <tr>
                                    <td class="text-muted">{{ trans_or('pos.conv_factor', 'معامل التحويل') }}</td>
                                    @foreach (['large', 'medium', 'small'] as $lvl)
                                        <td>
                                            <input type="number" step="0.0001"
                                                class="form-control @error('units_matrix.' . $lvl . '.conversion_factor') is-invalid @enderror"
                                                wire:model.debounce.400ms="units_matrix.{{ $lvl }}.conversion_factor"
                                                placeholder="1">
                                            <small
                                                class="text-muted d-block mb-1">{{ trans_or('pos.hint_factor', 'عدد الوحدات الأصغر التي تكوّن هذه الوحدة') }}</small>
                                            @error('units_matrix.' . $lvl . '.conversion_factor')
                                                <div class="text-danger small mb-1">{{ $message }}</div>
                                            @enderror
                                        </td>
                                    @endforeach
                                </tr>

                                {{-- is_default --}}
                                <tr>
                                    <td class="text-muted">{{ trans_or('pos.is_default', 'افتراضي؟') }}</td>
                                    @foreach (['large', 'medium', 'small'] as $lvl)
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input"
                                                wire:model="units_matrix.{{ $lvl }}.is_default">
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- إعدادات الوحدات --}}
                    <div class="row g-3 mt-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">{{ trans_or('pos.sale_unit', 'وحدة البيع') }}</label>
                            <select class="form-select @error('sale_unit_level') is-invalid @enderror"
                                wire:model="sale_unit_level">
                                <option value="large" @disabled(empty($selLarge))>{{ trans_or('pos.large', 'الكبيرة') }}
                                </option>
                                <option value="medium" @disabled(empty($selMedium))>
                                    {{ trans_or('pos.medium', 'المتوسطة') }}</option>
                                <option value="small" @disabled(empty($selSmall))>{{ trans_or('pos.small', 'الصغيرة') }}
                                </option>
                            </select>
                            @error('sale_unit_level')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">{{ trans_or('pos.purchase_unit', 'وحدة الشراء') }}</label>
                            <select class="form-select @error('purchase_unit_level') is-invalid @enderror"
                                wire:model="purchase_unit_level">
                                <option value="large" @disabled(empty($selLarge))>{{ trans_or('pos.large', 'الكبيرة') }}
                                </option>
                                <option value="medium" @disabled(empty($selMedium))>
                                    {{ trans_or('pos.medium', 'المتوسطة') }}</option>
                                <option value="small" @disabled(empty($selSmall))>{{ trans_or('pos.small', 'الصغيرة') }}
                                </option>
                            </select>
                            @error('purchase_unit_level')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                        </div>

                        @error('sale_purchase_mismatch')
                            <div class="col-12">
                                <div class="alert alert-warning py-2 px-3 mb-0">
                                    <i class="mdi mdi-alert-outline me-1"></i>{{ $message }}
                                </div>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- صلاحية الصنف --}}
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="mdi mdi-timer-outline me-1"></i>
                        {{ trans_or('pos.expiry_settings', 'صلاحية الصنف') }}</h6>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="expirySwitch" wire:model="has_expiry">
                        <label class="form-check-label"
                            for="expirySwitch">{{ trans_or('pos.has_expiry', 'له صلاحية؟') }}</label>
                    </div>

                    @if ($has_expiry)
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label">{{ trans_or('pos.expiry_date', 'تاريخ الانتهاء') }}</label>
                                <input type="date" class="form-control @error('expiry_date') is-invalid @enderror"
                                    wire:model="expiry_date" min="{{ now()->toDateString() }}">
                                <small
                                    class="text-muted d-block mb-1">{{ trans_or('pos.hint_expiry_date', 'اختر تاريخ الانتهاء الافتراضي') }}</small>
                                @error('expiry_date')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                                @if (!empty($expiry_date))
                                    <div class="preview-box mt-2">
                                        <i class="mdi mdi-calendar"></i>
                                        <span>{{ $expiry_date }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>


        {{-- أزرار --}}
        <div class="col-12 d-flex justify-content-end gap-2">
            <a href="{{ route('product.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm">
                <i class="mdi mdi-close"></i> {{ trans_or('pos.btn_cancel', 'إلغاء') }}
            </a>
            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="mdi mdi-content-save-edit-outline"></i> {{ trans_or('pos.btn_save_changes', 'حفظ التعديلات') }}
            </button>
        </div>
    </form>
    @endcan
</div>

{{-- styles --}}
<style>
    .preview-box {
        margin-top: .35rem;
        border: 1px dashed rgba(0, 0, 0, .15);
        background: #fff;
        border-radius: .65rem;
        padding: .35rem .5rem;
        display: flex;
        align-items: center;
        gap: .35rem;
        font-size: .875rem;
        color: #334155;
        box-shadow: 0 1px 2px rgba(16, 24, 40, .05)
    }

    .preview-box i {
        opacity: .75
    }

    .basic-head {
        background: linear-gradient(180deg, #ffffff, #fbfcff);
        border: 1px solid rgba(0, 0, 0, .06)
    }

    .basic-head .head-icon {
        width: 64px;
        height: 64px;
        min-width: 64px;
        border: 1px solid rgba(0, 0, 0, .06);
        background: #f6f8fb;
        box-shadow: 0 2px 6px rgba(16, 24, 40, .06) inset
    }

    .basic-head .head-icon i {
        font-size: 1.9rem;
        color: #0d6efd;
        opacity: .9
    }

    .steps-wrap .sep {
        width: 24px;
        height: 2px;
        background: rgba(13, 110, 253, .25);
        align-self: center;
        border-radius: 1rem
    }

    .steps-wrap .step {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        color: #64748b
    }

    .steps-wrap .step .dot {
        width: 10px;
        height: 10px;
        border-radius: 999px;
        background: #cbd5e1;
        display: inline-block
    }

    .steps-wrap .step.active .dot {
        background: #0d6efd
    }

    .steps-wrap .step.active .label {
        color: #0d6efd;
        font-weight: 600
    }

    .basic-head .bg-bubble {
        position: absolute;
        border-radius: 999px;
        pointer-events: none;
        opacity: .28;
        filter: blur(2px)
    }

    .basic-head .bg-bubble.one {
        width: 160px;
        height: 160px;
        background: radial-gradient(closest-side, #cfe2ff, transparent);
        top: -40px;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: -40px
    }

    .basic-head .bg-bubble.two {
        width: 220px;
        height: 220px;
        background: radial-gradient(closest-side, #e2e8f0, transparent);
        bottom: -60px;
        {{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: -60px
    }

    .bg-success-subtle {
        background: #d1e7dd !important;
        color: #0f5132 !important
    }

    .bg-secondary-subtle {
        background: #e2e3e5 !important;
        color: #41464b !important
    }

    @media (max-width:576px) {
        .basic-head .head-icon {
            width: 54px;
            height: 54px;
            min-width: 54px
        }

        .steps-wrap {
            display: none
        }
    }
</style>
