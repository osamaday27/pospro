@php
    use Illuminate\Support\Str;

    $locale = app()->getLocale();
@endphp

<div>
@can('purchases.view')

    {{-- ✅ Alerts خاصة بالسداد --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 rounded-pill px-3 py-2">
            <i class="mdi mdi-check-circle-outline me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2 rounded-pill px-3 py-2">
            <i class="mdi mdi-alert-circle-outline me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2">

            {{-- 👇 معلومات الفاتورة --}}
            <div>
                <div class="fw-bold mb-1">
                    <i class="mdi mdi-cash-check text-success me-1"></i>
                    {{ __('pos.pay_invoice') ?? 'سداد الفاتورة' }}
                    <span class="badge bg-light text-dark border ms-1">
                        #{{ $purchase->purchase_no ?? $purchaseId }}
                    </span>
                </div>
                <div class="small text-muted">
                    {{ __('pos.grand_total') }}:
                    <strong class="text-dark">
                        {{ number_format((float)($purchase->grand_total ?? 0), 2) }}
                    </strong>
                </div>
            </div>

            {{-- 👇 حالة السداد + زر فتح النموذج --}}
            <div class="d-flex align-items-center gap-2">

                @if ($isPaid)
                    <span class="badge bg-success rounded-pill px-3 py-2">
                        <i class="mdi mdi-check-decagram me-1"></i>
                        {{ __('pos.invoice_paid') ?? 'تم سداد الفاتورة' }}
                    </span>
                @else
                    <button type="button"
                            class="btn btn-success rounded-pill px-4 shadow-sm"
                            wire:click="toggleForm">
                        <i class="mdi mdi-cash-plus me-1"></i>
                        {{ __('pos.pay_now') ?? 'سداد الآن' }}
                    </button>
                @endif

            </div>
        </div>

        {{-- 🧾 نموذج السداد --}}
        @if ($showForm && ! $isPaid)
            <div class="card-body border-top">
                <form wire:submit.prevent="pay" class="row g-3">

                    {{-- تاريخ السداد --}}
                    <div class="col-md-3">
                        <label class="form-label fw-bold mb-1">
                            {{ __('pos.payment_date') ?? 'تاريخ السداد' }}
                        </label>
                        <input type="date"
                               class="form-control @error('payment_date') is-invalid @enderror"
                               wire:model="payment_date">
                        @error('payment_date')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- المبلغ --}}
                    <div class="col-md-3">
                        <label class="form-label fw-bold mb-1">
                            {{ __('pos.amount') ?? 'المبلغ' }}
                        </label>
                        <input type="number" step="0.01"
                               class="form-control @error('amount') is-invalid @enderror"
                               wire:model="amount">
                        @error('amount')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- طريقة السداد --}}
                    <div class="col-md-3">
                        <label class="form-label fw-bold mb-1">
                            {{ __('pos.method') ?? 'طريقة السداد' }}
                        </label>
                        <select class="form-select @error('method') is-invalid @enderror"
                                wire:model="method">
                            <option value="cash">{{ __('pos.method_cash') ?? 'نقداً' }}</option>
                            <option value="bank">{{ __('pos.method_bank') ?? 'شيك / تحويل بنكي' }}</option>
                            <option value="pos">{{ __('pos.method_pos') ?? 'POS' }}</option>
                            <option value="transfer">{{ __('pos.method_transfer') ?? 'تحويل' }}</option>
                        </select>
                        @error('method')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 🏦 إعدادات مالية (الخزنة / الإعداد المالي) --}}
                    @if (!empty($financeSettings) && count($financeSettings))
                        <div class="col-md-3">
                            <label class="form-label fw-bold mb-1">
                                {{ __('pos.finance_setting') ?? 'الخزنة / الإعداد المالي' }}
                            </label>

                            <select class="form-select @error('finance_settings_id') is-invalid @enderror"
                                    wire:model="finance_settings_id">
                                <option value="">
                                    {{ __('pos.choose') ?? 'اختر' }}
                                </option>

                                @foreach ($financeSettings as $fs)
                                    @php
                                        // $fs ممكن يكون Array أو Model
                                        $item = is_array($fs) ? (object) $fs : $fs;

                                        $name = $item->name ?? null;

                                        // name JSON أو Array ar/en
                                        if (is_string($name) && Str::startsWith(trim($name), '{')) {
                                            $arr  = json_decode($name, true) ?: [];
                                            $name = $arr[$locale] ?? ($arr['ar'] ?? ($arr['en'] ?? ''));
                                        } elseif (is_array($name)) {
                                            $name = $name[$locale] ?? ($name['ar'] ?? ($name['en'] ?? ''));
                                        }

                                        $name = $name ?: ('FS #' . $item->id);
                                    @endphp

                                    <option value="{{ $item->id }}">
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('finance_settings_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    {{-- 💱 العملة --}}
                    @if (!empty($currencies) && count($currencies))
                        <div class="col-md-3">
                            <label class="form-label fw-bold mb-1">
                                {{ __('pos.currency') ?? 'العملة' }}
                            </label>
                            <select class="form-select @error('currency_id') is-invalid @enderror"
                                    wire:model="currency_id">
                                @foreach($currencies as $cur)
                                    <option value="{{ $cur->id }}">
                                        {{ $cur->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('currency_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    {{-- ملاحظات --}}
                    <div class="col-12">
                        <label class="form-label fw-bold mb-1">
                            {{ __('pos.notes') ?? 'ملاحظات' }}
                        </label>
                        <textarea class="form-control" rows="2"
                                  wire:model="notes"
                                  placeholder="{{ __('pos.notes_ph') ?? 'اكتب أي ملاحظات عن عملية السداد' }}"></textarea>
                    </div>

                    {{-- أزرار --}}
                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                        <button type="button"
                                class="btn btn-outline-secondary rounded-pill px-4"
                                wire:click="toggleForm">
                            {{ __('pos.cancel') ?? 'إلغاء' }}
                        </button>

                        <button type="submit"
                                class="btn btn-success rounded-pill px-4 shadow-sm"
                                wire:loading.attr="disabled">
                            <span wire:loading wire:target="pay"
                                  class="spinner-border spinner-border-sm me-1"></span>
                            <i class="mdi mdi-cash-check me-1"></i>
                            {{ __('pos.confirm_pay') ?? 'تأكيد السداد' }}
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
    @endcan
</div>
