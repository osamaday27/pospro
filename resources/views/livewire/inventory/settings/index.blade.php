<div class="page-wrap">
    @can('inventory.warehouses.view')
        {{-- ✅ Alerts --}}
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3 rounded-pill px-4">
                <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3 rounded-pill px-4">
                <i class="mdi mdi-alert-circle-outline me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-3">

            {{-- 📌 العنوان الرئيسي --}}
            <div class="col-12 text-success">
                <div class="d-flex align-items-center justify-content-between mb-1 ">
                    <div>
                        <h3 class="mb-1 fw-bold ">
                            <i class="mdi mdi-cog-outline me-2 text-success"></i>
                            {{ __('inventory.settings_title') }}
                        </h3>
                        <div class="text-muted small">
                            {{ __('inventory.settings_sub') }}
                        </div>
                    </div>

                    <div class="d-none d-md-flex align-items-center gap-2 text-muted small">
                        <i class="mdi mdi-shield-check-outline fs-4 text-success"></i>
                        <div>
                            <div class="fw-semibold">{{ trans_or('inventory.security_focus', 'ضبط سياسات المخزون بأمان') }}
                            </div>
                            <div class="small">
                                {{ trans_or('inventory.security_sub', 'تطبيق سياسة السالب والتنبيهات بدقة على كل الحركات') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 🧾 الفورم --}}
            <div class="col-lg-8">
                <form wire:submit.prevent="save" class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    {{-- هيدر الكارد --}}
                    <div class="card-header bg-gradient-inv text-white py-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fw-bold">
                                    <i class="mdi mdi-tune-variant me-2"></i>
                                    {{ __('inventory.settings_title') }}
                                </div>
                                <div class="small opacity-75">
                                    {{ trans_or('inventory.settings_header_help', 'قم بضبط سياسات المخزون والتنبيهات قبل بدء الاستخدام الفعلي للنظام') }}
                                </div>
                            </div>
                            <div class="text-end small">
                                <span class="badge bg-light text-dark rounded-pill px-3">
                                    <i class="mdi mdi-database-cog-outline me-1"></i>
                                    {{ trans_or('inventory.live_effect', 'التغييرات تؤثر فوراً على حركات المخزون') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row g-4">

                            {{-- 🎯 سياسة السالب --}}
                            <div class="col-md-6">
                                <div class="setting-item h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="icon-circle bg-soft-danger text-danger me-2">
                                            <i class="mdi mdi-trending-down"></i>
                                        </div>
                                        <div>
                                            <label class="form-label fw-bold mb-0">
                                                {{ __('inventory.negative_stock_policy') }}
                                            </label>
                                            <div class="small text-muted">
                                                {{ __('inventory.help_negative_stock_policy_short') }}
                                            </div>
                                        </div>
                                    </div>

                                    <select class="form-select" wire:model="negative_stock_policy">
                                        <option value="block">{{ __('inventory.policy_block') }}</option>
                                        <option value="warn">{{ __('inventory.policy_warn') }}</option>
                                    </select>
                                    @error('negative_stock_policy')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror

                                    <ul class="small text-muted mt-2 mb-0 list-unstyled">
                                        <li>
                                            <i class="mdi mdi-circle-small text-danger"></i>
                                            {{ trans_or('inventory.negative_block_hint', 'إيقاف الحركة نهائياً إذا أصبحت الكمية بالسالب.') }}
                                        </li>
                                        <li>
                                            <i class="mdi mdi-circle-small text-warning"></i>
                                            {{ trans_or('inventory.negative_warn_hint', 'إظهار تحذير والسماح للمستخدم ذي الصلاحية بالاستمرار.') }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            {{-- ⏰ أيام تنبيه الصلاحية --}}
                            <div class="col-md-6">
                                <div class="setting-item h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="icon-circle bg-soft-warning text-warning me-2">
                                            <i class="mdi mdi-calendar-alert"></i>
                                        </div>
                                        <div>
                                            <label class="form-label fw-bold mb-0">
                                                {{ __('inventory.expiry_alert_days') }}
                                            </label>
                                            <div class="small text-muted">
                                                {{ __('inventory.help_expiry_alert_days') }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="input-group">
                                        <input type="number" min="0" max="3650" class="form-control"
                                            wire:model.defer="expiry_alert_days" placeholder="مثال: 30">
                                        <span class="input-group-text">
                                            {{ trans_or('inventory.days_label', 'يوم') }}
                                        </span>
                                    </div>

                                    @error('expiry_alert_days')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror

                                    <div class="small mt-2 text-muted">
                                        <i class="mdi mdi-information-outline me-1"></i>
                                        {{ trans_or('inventory.expiry_hint', 'سيتم إظهار تنبيه بالأصناف التي تقترب صلاحيتها من الانتهاء في هذه المدة.') }}
                                    </div>
                                </div>
                            </div>

                            {{-- 🔢 نمط ترقيم الحركة --}}
                            <div class="col-12">
                                <div class="setting-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="icon-circle bg-soft-primary text-primary me-2">
                                            <i class="mdi mdi-pound-box-outline"></i>
                                        </div>
                                        <div>
                                            <label class="form-label fw-bold mb-0">
                                                {{ __('inventory.transaction_pattern') }}
                                            </label>
                                            <div class="small text-muted">
                                                {{ __('inventory.help_transaction_pattern') }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="mdi mdi-pound"></i>
                                        </span>
                                        <input type="text" class="form-control"
                                            wire:model.defer="transaction_sequences.pattern"
                                            placeholder="INV-TRX-{YYYY}-{####}">
                                    </div>
                                    @error('transaction_sequences.pattern')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror

                                    @php
                                        $pattern = $transaction_sequences['pattern'] ?? 'INV-TRX-{YYYY}-{####}';
                                        $preview = str_replace(
                                            ['{YYYY}', '{YY}', '{MM}', '{DD}', '{####}'],
                                            [date('Y'), date('y'), date('m'), date('d'), '0001'],
                                            $pattern,
                                        );
                                    @endphp

                                    <div
                                        class="mt-2 small text-primary d-flex align-items-center justify-content-between flex-wrap">
                                        <div>
                                            <i class="mdi mdi-eye-outline me-1"></i>
                                            {{ __('inventory.example') }}:
                                            <span class="fw-semibold">{{ $preview }}</span>
                                        </div>
                                        <div class="text-muted mt-1 mt-sm-0">
                                            <span class="badge bg-light text-secondary rounded-pill">
                                                {YYYY}, {YY}, {MM}, {DD}, {####}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div> {{-- row --}}
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="small text-muted">
                            <i class="mdi mdi-alert-decagram-outline me-1 text-warning"></i>
                            {{ trans_or('inventory.save_hint', 'تأكد من مراجعة الإعدادات قبل الحفظ، فستؤثر على جميع عمليات المخزون.') }}
                        </div>
                        <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                            <i class="mdi mdi-content-save-outline me-1"></i>
                            {{ __('inventory.btn_save_settings') }}
                        </button>
                    </div>
                </form>
            </div>

            {{-- ℹ️ كارت جانبي للملاحظات / الارشادات --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-circle bg-soft-info text-info me-2">
                                <i class="mdi mdi-lightbulb-on-outline"></i>
                            </div>
                            <div>
                                <div class="fw-bold">
                                    {{ trans_or('inventory.side_tips_title', 'إرشادات سريعة') }}
                                </div>
                                <div class="small text-muted">
                                    {{ trans_or('inventory.side_tips_sub', 'هذه الإعدادات تؤثر بشكل مباشر على دقة الجرد والتقارير.') }}
                                </div>
                            </div>
                        </div>

                        <ul class="list-unstyled small mb-0 text-muted">
                            <li class="mb-2">
                                <i class="mdi mdi-check-circle-outline text-success me-1"></i>
                                {{ trans_or('inventory.tip_1', 'اختر سياسة السالب بما يتوافق مع سياسة الجهة الرقابية / الإدارة المالية.') }}
                            </li>
                            <li class="mb-2">
                                <i class="mdi mdi-bell-outline text-warning me-1"></i>
                                {{ trans_or('inventory.tip_2', 'اضبط مدة تنبيه الصلاحية بما يتناسب مع دورة التوريد للمخزن.') }}
                            </li>
                            <li class="mb-2">
                                <i class="mdi mdi-format-list-numbered text-primary me-1"></i>
                                {{ trans_or('inventory.tip_3', 'حافظ على نمط ثابت لترقيم الحركات لتسهيل تتبعها في التقارير والمراجعة.') }}
                            </li>
                            <li>
                                <i class="mdi mdi-account-check-outline text-info me-1"></i>
                                {{ trans_or('inventory.tip_4', 'يُفضّل حصر تعديل هذه الإعدادات على مدير النظام أو مدير المخزون فقط.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div> {{-- row --}}

    @endcan
</div>

{{-- 🎨 ستايل إضافي بسيط --}}
<style>
    .bg-gradient-inv {
        background: linear-gradient(135deg, #1a5490, #0f2f52);
    }

    .icon-circle {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .bg-soft-danger {
        background: #fef2f2;
    }

    .bg-soft-warning {
        background: #fffbeb;
    }

    .bg-soft-primary {
        background: #eef2ff;
    }

    .bg-soft-info {
        background: #e0f2fe;
    }

    .setting-item {
        border: 1px solid rgba(15, 23, 42, .06);
        border-radius: 1rem;
        padding: .9rem .95rem;
        background: #fff;
    }
</style>
