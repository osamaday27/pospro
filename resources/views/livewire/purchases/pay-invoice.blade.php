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
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">

            {{-- 👇 معلومات الفاتورة + الملخص --}}
            <div>
                <div class="fw-bold mb-1">
                    <i class="mdi mdi-cash-check text-success me-1"></i>
                    {{ trans_or('pos.pay_invoice', 'سداد الفاتورة') }}
                    <span class="badge bg-light text-dark border ms-1">
                        #{{ $purchase->purchase_no ?? $purchaseId }}
                    </span>
                </div>

                <div class="small text-muted">
                    {{ trans_or('pos.grand_total', 'إجمالى الفاتورة') }}:
                    <strong class="text-dark">
                        {{ number_format((float)($grandTotal ?? 0), 2) }}
                    </strong>

                    <span class="mx-2">•</span>

                    {{ trans_or('pos.total_paid', 'المدفوع') }}:
                    <strong class="text-success">
                        {{ number_format((float)($totalPaid ?? 0), 2) }}
                    </strong>

                    <span class="mx-2">•</span>

                    {{ trans_or('pos.remaining', 'المتبقى') }}:
                    <strong class="{{ ($remainingAmount ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format((float)($remainingAmount ?? 0), 2) }}
                    </strong>
                </div>
            </div>

            {{-- 👇 حالة السداد + زر فتح النموذج --}}
            <div class="d-flex align-items-center gap-2">

                @if ($isPaid)
                    <span class="badge bg-success rounded-pill px-3 py-2">
                        <i class="mdi mdi-check-decagram me-1"></i>
                        {{ trans_or('pos.invoice_paid', 'تم سداد الفاتورة بالكامل') }}
                    </span>
                @else
                    <button type="button"
                            class="btn btn-success rounded-pill px-4 shadow-sm"
                            wire:click="toggleForm">
                        <i class="mdi mdi-cash-plus me-1"></i>
                        {{ trans_or('pos.pay_now', 'إضافة دفعة') }}
                    </button>
                @endif

            </div>
        </div>

        {{-- 🧾 نموذج السداد (دفعة واحدة من الدفعات) --}}
        @if ($showForm && ! $isPaid)
            <div class="card-body border-top">
                <form wire:submit.prevent="pay" class="row g-3">

                    {{-- تاريخ السداد --}}
                    <div class="col-md-3">
                        <label class="form-label fw-bold mb-1">
                            {{ trans_or('pos.payment_date', 'تاريخ السداد') }}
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
                            {{ trans_or('pos.amount', 'المبلغ') }}
                        </label>
                        <input type="number" step="0.01"
                               class="form-control @error('amount') is-invalid @enderror"
                               wire:model="amount">
                        <div class="form-text text-muted small">
                            {{ trans_or('pos.remaining', 'المتبقى') }}:
                            {{ number_format((float)($remainingAmount ?? 0), 2) }}
                        </div>
                        @error('amount')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- طريقة السداد --}}
                    <div class="col-md-3">
                        <label class="form-label fw-bold mb-1">
                            {{ trans_or('pos.method', 'طريقة السداد') }}
                        </label>
                        <select class="form-select @error('method') is-invalid @enderror"
                                wire:model="method">
                            <option value="cash">{{ trans_or('pos.method_cash', 'نقداً') }}</option>
                            <option value="bank">{{ trans_or('pos.method_bank', 'شيك / تحويل بنكي') }}</option>
                            <option value="pos">{{ trans_or('pos.method_pos', 'POS') }}</option>
                            <option value="transfer">{{ trans_or('pos.method_transfer', 'تحويل') }}</option>
                        </select>
                        @error('method')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 🏦 إعدادات مالية (الخزنة / الإعداد المالي) --}}
                    @if (!empty($financeSettings) && count($financeSettings))
                        <div class="col-md-3">
                            <label class="form-label fw-bold mb-1">
                                {{ trans_or('pos.finance_setting', 'الخزنة / الإعداد المالي') }}
                            </label>

                            <select class="form-select @error('finance_settings_id') is-invalid @enderror"
                                    wire:model="finance_settings_id">
                                <option value="">
                                    {{ trans_or('pos.choose', 'اختر') }}
                                </option>

                                @foreach ($financeSettings as $fs)
                                    @php
                                        $item = is_array($fs) ? (object) $fs : $fs;
                                        $name = $item->name ?? null;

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
                                {{ trans_or('pos.currency', 'العملة') }}
                            </label>
                            <select class="form-select @error('currency_id') is-invalid @enderror"
                                    wire:model="currency_id">
                                @foreach($currencies as $curRaw)
                                    @php
                                        // معالجة لو الجوّى Array أو Object
                                        $cur = is_array($curRaw) ? (object) $curRaw : $curRaw;
                                    @endphp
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
                            {{ trans_or('pos.notes', 'ملاحظات') }}
                        </label>
                        <textarea class="form-control" rows="2"
                                  wire:model="notes"
                                  placeholder="{{ trans_or('pos.notes_ph', 'اكتب أي ملاحظات عن عملية السداد / القسط') }}"></textarea>
                    </div>

                    {{-- أزرار --}}
                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                        <button type="button"
                                class="btn btn-outline-secondary rounded-pill px-4"
                                wire:click="toggleForm">
                            {{ trans_or('pos.cancel', 'إلغاء') }}
                        </button>

                        <button type="submit"
                                class="btn btn-success rounded-pill px-4 shadow-sm"
                                wire:loading.attr="disabled">
                            <span wire:loading wire:target="pay"
                                  class="spinner-border spinner-border-sm me-1"></span>
                            <i class="mdi mdi-cash-check me-1"></i>
                            {{ trans_or('pos.confirm_pay', 'تسجيل الدفعة') }}
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- 📋 جدول الدفعات السابقة (أقساط / دفعات) --}}
        @if (!empty($payments) && $payments->count())
            <div class="card-body border-top bg-light-subtle">
                <h6 class="fw-bold mb-2">
                    <i class="mdi mdi-format-list-numbered me-1"></i>
                    {{ trans_or('pos.payments_list', 'سجل الدفعات المسجلة على الفاتورة') }}
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:70px">#</th>
                                <th style="width:120px">{{ trans_or('pos.payment_date', 'التاريخ') }}</th>
                                <th style="width:120px">{{ trans_or('pos.amount', 'المبلغ') }}</th>
                                <th style="width:120px">{{ trans_or('pos.status', 'الحالة') }}</th>
                                <th>{{ trans_or('pos.notes', 'ملاحظات') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $p)
                                <tr>
                                    <td>{{ $p->installment_no }}</td>
                                    <td>{{ optional($p->paid_at ?? $p->due_date)->format('Y-m-d') }}</td>
                                    <td class="text-success fw-semibold">
                                        {{ number_format((float)$p->amount, 2) }}
                                    </td>
                                    <td>
                                        @php
                                            $bClass = match($p->status) {
                                                'paid'     => 'bg-success-subtle text-success',
                                                'pending'  => 'bg-warning-subtle text-warning',
                                                'overdue'  => 'bg-danger-subtle text-danger',
                                                default    => 'bg-secondary-subtle text-secondary',
                                            };
                                        @endphp
                                        <span class="badge rounded-pill {{ $bClass }}">
                                            {{ enum_label($p->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $p->notes ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endcan
</div>
