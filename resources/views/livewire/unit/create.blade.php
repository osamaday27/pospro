<div>
  @can('settings.manage')
    <style>
        .stylish-card{
            border:1px solid rgba(15,23,42,.06);
            background:#ffffff;
        }
        .page-header-card{
            border-radius:1.25rem;
            border:0;
            background:radial-gradient(circle at top right,#e3f2ff 0,#f9fbff 40%,#ffffff 100%);
            margin-bottom:1rem;
        }
        .hero-icon{
            width:52px;height:52px;
            border-radius:18px;
            background:linear-gradient(135deg,#0d6efd1a,#0d6efd21);
            color:#0d6efd;
            font-size:26px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            box-shadow:0 8px 18px rgba(13,110,253,.12);
        }
        .preview-chip{
            display:inline-flex;
            align-items:center;
            gap:.35rem;
            background:#f8f9fa;
            border:1px solid rgba(0,0,0,.06);
            border-radius:999px;
            padding:.25rem .75rem;
            font-size:.78rem;
            color:#6c757d;
        }
        .preview-chip i{font-size:1rem}
        .help{
            font-size:.8rem;
            color:#6c757d;
        }
        .field-label{
            font-weight:600;
            font-size:.9rem;
            margin-bottom:.25rem;
        }
        .soft-input{
            border-radius:.9rem;
        }
        .soft-input:focus{
            border-color:#0d6efd;
            box-shadow:0 0 0 .15rem rgba(13,110,253,.12);
        }
        .section-title{
            font-size:.9rem;
            font-weight:600;
            color:#6b7280;
            text-transform:uppercase;
            letter-spacing:.08em;
            margin-bottom:.5rem;
        }
        .btn-save-unit{
            font-weight:600;
            padding-inline:2.5rem;
        }
    </style>

    {{-- هيدر بسيط للصفحة --}}
    <div class="card page-header-card shadow-sm">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="mdi mdi-ruler-square"></i>
                </div>
                <div>
                    <h4 class="mb-1 fw-bold">
                        {{ __('units.create_title') ?? trans_or('pos.unit_create_title', 'إنشاء وحدة جديدة') }}
                    </h4>
                    <div class="text-muted small">
                        {{ __('units.create_subtitle') ?? trans_or('pos.unit_create_subtitle', 'تعريف وحدة قياس مع الاسم بالعربي والإنجليزي') }}
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('units.index') }}"
                   class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                    <i class="mdi mdi-arrow-left"></i>
                    {{ __('units.btn_back') ?? trans_or('pos.btn_back', 'رجوع للوحدات') }}
                </a>
            </div>
        </div>
    </div>

    {{-- كارت الفورم --}}
    <div class="card border-0 shadow-lg rounded-4 stylish-card">
        <div class="card-body p-4">

            <form wire:submit.prevent="save" class="row g-4">

                {{-- ✅ Section: الاسم --}}
                <div class="col-12">
                    <div class="section-title">
                        <i class="mdi mdi-format-letter-case"></i>
                        {{ trans_or('units.section_names', 'أسماء الوحدة') }}
                    </div>
                </div>

                {{-- الاسم عربي --}}
                <div class="col-md-6">
                    <label class="field-label">
                        <i class="mdi mdi-alphabetical"></i>
                        {{ __('pos.name_ar') }}
                    </label>
                    <input type="text"
                           class="form-control soft-input @error('name.ar') is-invalid @enderror"
                           wire:model.lazy="name.ar">
                    <div class="help">{{ __('pos.hint_name_ar') }}</div>
                    @error('name.ar')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div class="mt-2">
                        <span class="preview-chip">
                            <i class="mdi mdi-eye-outline"></i>
                            {{ $name['ar'] ?: trans_or('units.preview_empty', 'لا يوجد نص حتى الآن') }}
                        </span>
                    </div>
                </div>

                {{-- الاسم إنجليزي --}}
                <div class="col-md-6">
                    <label class="field-label">
                        <i class="mdi mdi-alphabetical-variant"></i>
                        {{ __('pos.name_en') }}
                    </label>
                    <input type="text"
                           class="form-control soft-input @error('name.en') is-invalid @enderror"
                           wire:model.lazy="name.en">
                    <div class="help">{{ __('pos.hint_name_en') }}</div>
                    @error('name.en')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div class="mt-2">
                        <span class="preview-chip">
                            <i class="mdi mdi-eye-outline"></i>
                            {{ $name['en'] ?: trans_or('units.preview_empty', 'No text yet') }}
                        </span>
                    </div>
                </div>

                {{-- ✅ Section: الوصف --}}
                <div class="col-12 mt-2">
                    <div class="section-title">
                        <i class="mdi mdi-text-long"></i>
                        {{ trans_or('units.section_descriptions', 'الوصف (اختياري)') }}
                    </div>
                </div>

                {{-- الوصف عربي --}}
                <div class="col-md-6">
                    <label class="field-label">
                        <i class="mdi mdi-text-long"></i>
                        {{ __('pos.description_ar') }}
                    </label>
                    <textarea class="form-control soft-input"
                              rows="3"
                              wire:model.lazy="description.ar"></textarea>
                    <div class="help">{{ __('pos.hint_description_ar') }}</div>

                    <div class="mt-2">
                        <span class="preview-chip">
                            <i class="mdi mdi-eye-outline"></i>
                            {{ $description['ar'] ?: trans_or('units.preview_empty', 'لا يوجد وصف بعد') }}
                        </span>
                    </div>
                </div>

                {{-- الوصف إنجليزي --}}
                <div class="col-md-6">
                    <label class="field-label">
                        <i class="mdi mdi-text-long"></i>
                        {{ __('pos.description_en') }}
                    </label>
                    <textarea class="form-control soft-input"
                              rows="3"
                              wire:model.lazy="description.en"></textarea>
                    <div class="help">{{ __('pos.hint_description_en') }}</div>

                    <div class="mt-2">
                        <span class="preview-chip">
                            <i class="mdi mdi-eye-outline"></i>
                            {{ $description['en'] ?: trans_or('units.preview_empty', 'No description yet') }}
                        </span>
                    </div>
                </div>

                {{-- ✅ Section: الإعدادات --}}
                <div class="col-12 mt-2">
                    <div class="section-title">
                        <i class="mdi mdi-tune"></i>
                        {{ trans_or('units.section_settings', 'إعدادات الوحدة') }}
                    </div>
                </div>

                {{-- الحالة --}}
                <div class="col-md-6">
                    <label class="field-label">
                        <i class="mdi mdi-toggle-switch"></i>
                        {{ __('pos.status') }}
                    </label>
                    <select class="form-select soft-input @error('status') is-invalid @enderror"
                            wire:model="status">
                        <option value="active">{{ __('pos.active') }}</option>
                        <option value="inactive">{{ __('pos.inactive') }}</option>
                    </select>
                    <div class="help">{{ __('pos.hint_status') }}</div>
                    @error('status')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div class="mt-2">
                        <span class="preview-chip">
                            <i class="mdi mdi-eye-outline"></i>
                            {{ __('pos.'.$status) }}
                        </span>
                    </div>
                </div>

                {{-- أزرار الحفظ --}}
                <div class="col-12 mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="text-muted small">
                        <i class="mdi mdi-information-outline me-1"></i>
                        {{ trans_or('units.form_hint', 'تأكد من إدخال الاسم باللغتين قبل الحفظ.') }}
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit"
                                class="btn btn-success rounded-pill px-4 shadow-sm btn-save-unit">
                            <i class="mdi mdi-content-save-outline"></i>
                            {{ __('pos.btn_save') }}
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
    @endcan
</div>
