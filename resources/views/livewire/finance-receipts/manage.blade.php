<div class="page-wrap" dir="rtl">

        @can('finance.receipts.manage')

    {{-- 🔔 التنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-pill px-4 mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-pill px-4 mb-3">
            <i class="mdi mdi-alert-circle-outline me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 px-4 mb-3">
            <i class="mdi mdi-alert-circle-outline me-2"></i>
            <strong>{{ __('pos.form_errors_title', [], app()->getLocale()) ?? 'برجاء مراجعة الأخطاء التالية:' }}</strong>
            <ul class="mt-2 mb-0 small">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🟦 هيدر رئيسي للصفحة --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="card-body p-3" style="background: linear-gradient(135deg,#0284c7,#0ea5e9); color:#fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;background:rgba(255,255,255,0.12);">
                        <i class="mdi mdi-cash-multiple fs-5"></i>
                    </span>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ __('pos.locker_receipts_title') }}</h4>
                        <small class="opacity-75">Locker Receipts & Vouchers</small>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 text-end small">
                    <div>
                        <div class="opacity-75">{{ __('pos.locker_kpi_total_receipts') }}</div>
                        <div class="fw-bold fs-4">{{ $receipts->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">

        {{-- 🧾 نموذج السند (يمين) --}}
        <div class="col-lg-4">
            <div class="card stylish-card shadow-sm rounded-4 h-100">
                <div class="card-header border-0 rounded-top-4 py-2"
                    style="background:linear-gradient(135deg,#0284c7,#0ea5e9); color:#fff;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="mdi mdi-file-document-edit-outline me-1"></i>
                            {{ $receipt_id ? __('pos.locker_receipt_edit_title') : __('pos.locker_receipt_create_title') }}
                        </div>
                        @if ($receipt_id)
                            <span class="badge bg-light text-dark">#{{ $receipt_id }}</span>
                        @endif
                    </div>
                </div>

                <div class="card-body">

                    {{-- 🔹 نوع السند --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small mb-0">{{ __('pos.locker_doc_type') }}</label>
                        </div>
                        <div class="btn-group w-100">
                            <button type="button" wire:click="$set('doc_type','in')"
                                class="btn btn-sm {{ $doc_type === 'in' ? 'btn-primary' : 'btn-outline-primary' }}">
                                {{ __('pos.locker_doc_type_in') }}
                            </button>
                            <button type="button" wire:click="$set('doc_type','out')"
                                class="btn btn-sm {{ $doc_type === 'out' ? 'btn-danger' : 'btn-outline-danger' }}">
                                {{ __('pos.locker_doc_type_out') }}
                            </button>
                        </div>
                    </div>

                    <hr class="my-2">

                    {{-- 🔹 بيانات أساسية --}}
                    <div class="mb-2">
                        <label class="form-label small fw-bold">
                            <i class="mdi mdi-safe me-1 text-muted"></i>
                            {{ __('pos.locker_finance_settings') }}
                        </label>
                        <select class="form-select form-select-sm" wire:model="finance_settings_id">
                            <option value="">{{ __('pos.locker_select_placeholder') }}</option>
                            @foreach ($financeSettingsList as $fs)
                                <option value="{{ $fs->id }}">{{ $fs->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">
                                <i class="mdi mdi-calendar-blank-outline me-1 text-muted"></i>
                                {{ __('pos.locker_receipt_date') }}
                            </label>
                            <input type="date" class="form-control form-control-sm" wire:model="receipt_date">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">
                                <i class="mdi mdi-calendar-import me-1 text-muted"></i>
                                {{ __('pos.locker_handover_date') }}
                            </label>
                            <input type="date" class="form-control form-control-sm" wire:model="handover_date">
                        </div>
                    </div>

                    {{-- 🔹 المسلِّم والمستلم --}}
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_delivered_by') }}</label>
                            <select class="form-select form-select-sm" wire:model="delivered_by_user_id">
                                <option value="">{{ __('pos.locker_none') }}</option>
                                @foreach ($usersList as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_received_by') }}</label>
                            <select class="form-select form-select-sm" wire:model="received_by_user_id">
                                <option value="">{{ __('pos.locker_none') }}</option>
                                @foreach ($usersList as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- 🔹 أرقام المستند --}}
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_doc_no') }}</label>
                            <input type="text" class="form-control form-control-sm" wire:model="doc_no">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_reference') }}</label>
                            <input type="text" class="form-control form-control-sm" wire:model="reference">
                        </div>
                    </div>

                    {{-- 🔹 بيانات مالية --}}
                    <div class="row g-2 mt-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_payment_method') }}</label>
                            <select class="form-select form-select-sm" wire:model="method">
                                <option value="cash">{{ __('pos.locker_method_cash') }}</option>
                                <option value="bank">{{ __('pos.locker_method_bank') }}</option>
                                <option value="pos">{{ __('pos.locker_method_pos') }}</option>
                                <option value="transfer">{{ __('pos.locker_method_transfer') }}</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_currency') }}</label>
                            <select class="form-select form-select-sm" wire:model="currency_id">
                                <option value="">{{ __('pos.locker_select_placeholder') }}</option>
                                @foreach ($currenciesList as $cur)
                                    <option value="{{ $cur->id }}">{{ $cur->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mt-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_amount') }}</label>
                            <input type="number" step="0.01" class="form-control form-control-sm"
                                wire:model="amount">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('pos.locker_status') }}</label>
                            <select class="form-select form-select-sm" wire:model="status">
                                <option value="draft">{{ __('pos.locker_status_draft') }}</option>
                                <option value="posted">{{ __('pos.locker_status_posted') }}</option>
                                <option value="returned">{{ __('pos.locker_status_returned') }}</option>
                                <option value="canceled">{{ __('pos.locker_status_canceled') }}</option>
                            </select>
                        </div>
                    </div>

                    {{-- 🔹 العميل والملاحظات --}}
                    <div class="mt-3">
                        <label class="form-label small fw-bold">{{ __('pos.locker_customer') }}</label>
                        <select class="form-select form-select-sm" wire:model="customer_id">
                            <option value="">{{ __('pos.locker_none') }}</option>
                            @foreach ($customersList as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="form-label small fw-bold">{{ __('pos.locker_notes') }}</label>
                        <textarea rows="2" class="form-control form-control-sm" wire:model="notes"></textarea>
                    </div>

                    {{-- 🔍 ملخص سريع للسند --}}
                    <div class="mt-3 p-2 rounded-3 small" style="background:#f1f5f9;">
                        <div class="fw-bold mb-1">
                            <i class="mdi mdi-information-outline me-1 text-primary"></i>
                            {{ trans_or('pos.locker_quick_summary', 'ملخص سريع') }}
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge {{ $doc_type === 'out' ? 'bg-danger' : 'bg-primary' }}">
                                {{ $doc_type === 'out' ? __('pos.locker_doc_type_out') : __('pos.locker_doc_type_in') }}
                            </span>

                            @if ($amount)
                                <span class="badge bg-secondary">
                                    {{ number_format($amount, 2) }}
                                    @if ($currency_id)
                                        - {{ optional($currenciesList->firstWhere('id', $currency_id))->name }}
                                    @endif
                                </span>
                            @endif

                            @if ($method)
                                <span class="badge bg-light text-dark border">
                                    @switch($method)
                                        @case('bank')
                                            {{ __('pos.locker_method_bank') }}
                                        @break

                                        @case('pos')
                                            {{ __('pos.locker_method_pos') }}
                                        @break

                                        @case('transfer')
                                            {{ __('pos.locker_method_transfer') }}
                                        @break

                                        @default
                                            {{ __('pos.locker_method_cash') }}
                                    @endswitch
                                </span>
                            @endif

                            @if ($status)
                                @php
                                    $stClass = match ($status) {
                                        'posted' => 'bg-success',
                                        'returned' => 'bg-warning',
                                        'canceled' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $stClass }}">
                                    @switch($status)
                                        @case('posted')
                                            {{ __('pos.locker_status_posted') }}
                                        @break

                                        @case('returned')
                                            {{ __('pos.locker_status_returned') }}
                                        @break

                                        @case('canceled')
                                            {{ __('pos.locker_status_canceled') }}
                                        @break

                                        @default
                                            {{ __('pos.locker_status_draft') }}
                                    @endswitch
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- أزرار التحكم --}}
                    <div class="mt-3 d-flex justify-content-between">
                        <button type="button" wire:click="save" class="btn btn-success rounded-pill px-4 shadow-sm">
                            <i class="mdi mdi-content-save-outline me-1"></i>
                            {{ __('pos.locker_btn_save') }}
                        </button>

                        <button type="button" wire:click="resetForm"
                            class="btn btn-outline-secondary rounded-pill px-3 shadow-sm">
                            <i class="mdi mdi-eraser me-1"></i>
                            {{ __('pos.locker_btn_reset') }}
                        </button>
                    </div>

                </div>
            </div>
        </div>

        {{-- 📋 جدول السندات + الفلاتر (يسار) --}}
        <div class="col-lg-8">
            <div class="card stylish-card shadow-sm rounded-4 mb-3">

                {{-- شريط عنوان + أدوات --}}
                <div class="card-header bg-white border-0 rounded-top-4 py-2">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <h5 class="mb-0 fw-bold">
                            <i class="mdi mdi-format-list-bulleted me-1 text-primary"></i>
                            {{ __('pos.locker_receipt_list_title') }}
                        </h5>

                        <div class="d-flex flex-wrap gap-2">
                             <button type="button" wire:click="$refresh"
                                class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="mdi mdi-refresh me-1"></i>
                                {{ trans_or('pos.locker_btn_refresh', 'تحديث') }}
                            </button>
                            <button type="button" wire:click="resetForm"
                                class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="mdi mdi-file-plus-outline me-1"></i>
                                {{ trans_or('pos.locker_btn_new', 'سند جديد') }}
                            </button>
                           

                            <a href="{{ route('finance.receipts.ledger') }}"
                                class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-sm">
                                <i class="mdi mdi-notebook-outline me-1"></i>
                                {{ trans_or('pos.cashbox_ledger', 'دفتر الخزينة') }}
                            </a>
                        </div>
                    </div>

                    {{-- فلاتر سريعة --}}
                    <div class="bg-light rounded-3 p-2">
                        <div class="d-flex flex-wrap gap-2">
                            <select class="form-select form-select-sm" wire:model="filter_doc_type">
                                <option value="">{{ __('pos.locker_filter_doc_type_all') }}</option>
                                <option value="in">{{ __('pos.locker_doc_type_in') }}</option>
                                <option value="out">{{ __('pos.locker_doc_type_out') }}</option>
                            </select>
                            <select class="form-select form-select-sm" wire:model="filter_status">
                                <option value="">{{ __('pos.locker_filter_status_all') }}</option>
                                <option value="draft">{{ __('pos.locker_status_draft') }}</option>
                                <option value="posted">{{ __('pos.locker_status_posted') }}</option>
                                <option value="returned">{{ __('pos.locker_status_returned') }}</option>
                                <option value="canceled">{{ __('pos.locker_status_canceled') }}</option>
                            </select>
                            <input type="date" class="form-control form-control-sm" wire:model="filter_from_date">
                            <input type="date" class="form-control form-control-sm" wire:model="filter_to_date">
                        </div>
                    </div>
                </div>

                {{-- جدول السندات --}}
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('pos.locker_tbl_date') }}</th>
                                    <th>{{ __('pos.locker_tbl_doc_type') }}</th>
                                    <th>{{ __('pos.locker_tbl_cashbox') }}</th>
                                    <th class="text-end">{{ __('pos.locker_tbl_amount') }}</th>
                                    <th>{{ __('pos.locker_tbl_currency') }}</th>
                                    <th>{{ __('pos.locker_tbl_status') }}</th>
                                    <th>{{ __('pos.locker_tbl_actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receipts as $r)
                                    @php
                                        $badgeStatus = match ($r->status) {
                                            'posted' => 'bg-success',
                                            'returned' => 'bg-warning',
                                            'canceled' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                        $badgeType = $r->doc_type === 'out' ? 'bg-danger' : 'bg-primary';
                                    @endphp
                                    <tr>
                                        <td>{{ $r->id }}</td>
                                        <td>{{ optional($r->receipt_date)->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge {{ $badgeType }}">
                                                {{ $r->doc_type === 'out' ? __('pos.locker_doc_type_out') : __('pos.locker_doc_type_in') }}
                                            </span>
                                        </td>
                                        <td>{{ optional($r->cashbox)->name }}</td>
                                        <td class="text-end">{{ number_format($r->amount, 2) }}</td>
                                        <td>{{ optional($r->currency)->name }}</td>
                                        <td>
                                            <span class="badge {{ $badgeStatus }}">
                                                @switch($r->status)
                                                    @case('posted')
                                                        {{ __('pos.locker_status_posted') }}
                                                    @break

                                                    @case('returned')
                                                        {{ __('pos.locker_status_returned') }}
                                                    @break

                                                    @case('canceled')
                                                        {{ __('pos.locker_status_canceled') }}
                                                    @break

                                                    @default
                                                        {{ __('pos.locker_status_draft') }}
                                                @endswitch
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" wire:click="edit({{ $r->id }})"
                                                    class="btn btn-outline-primary">
                                                    <i class="mdi mdi-pencil-outline"></i>
                                                </button>

                                                @if ($r->status !== 'posted')
                                                    <button type="button"
                                                        wire:click="postReceipt({{ $r->id }})"
                                                        class="btn btn-outline-success">
                                                        <i class="mdi mdi-check-bold"></i>
                                                    </button>
                                                @else
                                                    <button type="button"
                                                        wire:click="draftReceipt({{ $r->id }})"
                                                        class="btn btn-outline-warning">
                                                        <i class="mdi mdi-undo-variant"></i>
                                                    </button>
                                                @endif

                                                @if ($r->status === 'posted')
                                                    <button type="button"
                                                        wire:click="printReceipt({{ $r->id }})"
                                                        class="btn btn-outline-info">
                                                        <i class="mdi mdi-printer"></i>
                                                    </button>
                                                @endif

                                                <button type="button" wire:click="delete({{ $r->id }})"
                                                    onclick="return confirm('{{ __('pos.locker_confirm_delete') }}');"
                                                    class="btn btn-outline-danger">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-3">
                                                {{ __('pos.locker_no_receipts') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer py-2">
                        {{ $receipts->links() }}
                    </div>
                </div>
            </div>
        </div>
    @endcan
    </div>

    {{-- 🖨️ سكربت فتح نافذة الطباعة --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.addEventListener('openPrintWindow', function(event) {
                if (event.detail && event.detail.url) {
                    window.open(event.detail.url, '_blank');
                }
            });
        });
    </script>
