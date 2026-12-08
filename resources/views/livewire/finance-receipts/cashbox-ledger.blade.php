<div class="page-wrap" dir="rtl">

    {{-- 🔔 Alerts --}}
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

    {{-- 🟦 هيدر الصفحة --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="card-body p-3" style="background: linear-gradient(135deg,#0284c7,#0ea5e9); color:#fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width:38px;height:38px;background:rgba(255,255,255,0.12);">
                        <i class="mdi mdi-book-open-page-variant fs-5"></i>
                    </span>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ __('pos.cashbox_ledger_title') }}</h4>
                        <small class="opacity-75">Cashbox / Locker Ledger</small>
                    </div>

                </div>

                <div class="d-flex flex-wrap gap-3 text-end small">
                    <div>
                        <div class="opacity-75">{{ __('pos.cashbox_ledger_kpi_total_in') }}</div>
                        <div class="fw-bold">{{ number_format($summary['total_in'], 2) }}</div>
                    </div>
                    <div>
                        <div class="opacity-75">{{ __('pos.cashbox_ledger_kpi_total_out') }}</div>
                        <div class="fw-bold">{{ number_format($summary['total_out'], 2) }}</div>
                    </div>
                    <div>
                        <div class="opacity-75">{{ __('pos.cashbox_ledger_kpi_balance') }}</div>
                        <div class="fw-bold">{{ number_format($summary['balance'], 2) }}</div>
                    </div>
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm text-white">
                        <i class="mdi mdi-arrow-left"></i> {{ trans_or('pos.btn_back', 'رجوع') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">

        {{-- 🎛 فلاتر يمين --}}
        <div class="col-lg-3">
            <div class="card shadow-sm border-0 rounded-4 filters-col">
                <div class="card-header bg-white border-0 rounded-top-4 py-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="fw-bold small">
                            <i class="mdi mdi-filter-variant me-1 text-primary"></i>
                            {{ __('pos.cashbox_ledger_filters_title') }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-3">

                    <div class="mb-2">
                        <label class="form-label small">{{ __('pos.cashbox_ledger_filter_cashbox') }}</label>
                        <select class="form-select form-select-sm" wire:model="finance_settings_id">
                            <option value="">{{ __('pos.locker_select_placeholder') }}</option>
                            @foreach ($financeSettingsList as $fs)
                                <option value="{{ $fs->id }}">{{ $fs->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small">{{ __('pos.cashbox_ledger_filter_currency') }}</label>
                        <select class="form-select form-select-sm" wire:model="currency_id">
                            <option value="">{{ __('pos.locker_select_placeholder') }}</option>
                            @foreach ($currenciesList as $cur)
                                <option value="{{ $cur->id }}">{{ $cur->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">{{ __('pos.cashbox_ledger_filter_from') }}</label>
                            <input type="date" class="form-control form-control-sm" wire:model="from_date">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">{{ __('pos.cashbox_ledger_filter_to') }}</label>
                            <input type="date" class="form-control form-control-sm" wire:model="to_date">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small">{{ __('pos.cashbox_ledger_filter_direction') }}</label>
                        <select class="form-select form-select-sm" wire:model="direction">
                            <option value="">{{ __('pos.cashbox_ledger_all') }}</option>
                            <option value="in">{{ __('pos.locker_doc_type_in') }}</option>
                            <option value="out">{{ __('pos.locker_doc_type_out') }}</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small">{{ __('pos.cashbox_ledger_filter_method') }}</label>
                        <select class="form-select form-select-sm" wire:model="method">
                            <option value="">{{ __('pos.cashbox_ledger_all') }}</option>
                            <option value="cash">{{ __('pos.locker_method_cash') }}</option>
                            <option value="bank">{{ __('pos.locker_method_bank') }}</option>
                            <option value="pos">{{ __('pos.locker_method_pos') }}</option>
                            <option value="transfer">{{ __('pos.locker_method_transfer') }}</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small">{{ __('pos.cashbox_ledger_filter_status') }}</label>
                        <select class="form-select form-select-sm" wire:model="status">
                            <option value="">{{ __('pos.cashbox_ledger_all') }}</option>
                            <option value="draft">{{ __('pos.locker_status_draft') }}</option>
                            <option value="posted">{{ __('pos.locker_status_posted') }}</option>
                            <option value="void">{{ __('pos.cashbox_ledger_status_void') }}</option>
                        </select>
                    </div>

                    <div class="mt-3 d-flex justify-content-between">
                        <button type="button" wire:click="$refresh"
                            class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                            <i class="mdi mdi-magnify me-1"></i>
                            {{ __('pos.cashbox_ledger_btn_apply') }}
                        </button>

                        <button type="button"
                            wire:click="$set('finance_settings_id', null);
                                            $set('currency_id', null);
                                            $set('direction', null);
                                            $set('method', null);
                                            $set('status', 'posted');"
                            class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-sm">
                            <i class="mdi mdi-refresh me-1"></i>
                            {{ __('pos.cashbox_ledger_btn_reset') }}
                        </button>
                    </div>

                </div>
            </div>
        </div>

        {{-- 📋 جدول الحركة (يسار) --}}
        <div class="col-lg-9">
            <div class="card stylish-card shadow-sm rounded-4">
                <div class="card-header bg-white border-0 rounded-top-4 py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="mdi mdi-format-list-bulleted me-1 text-primary"></i>
                            {{ __('pos.cashbox_ledger_table_title') }}
                        </h5>
                        <span class="small text-muted">
                            {{ __('pos.cashbox_ledger_rows_count') }}:
                            <strong>{{ $summary['count'] }}</strong>
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('pos.cashbox_ledger_col_date') }}</th>
                                    <th>{{ __('pos.cashbox_ledger_col_direction') }}</th>
                                    <th>{{ __('pos.cashbox_ledger_col_doc_no') }}</th>
                                    <th>{{ __('pos.cashbox_ledger_col_reference') }}</th>
                                    <th class="text-end">{{ __('pos.cashbox_ledger_col_in') }}</th>
                                    <th class="text-end">{{ __('pos.cashbox_ledger_col_out') }}</th>
                                    <th class="text-end">{{ __('pos.cashbox_ledger_col_balance') }}</th>
                                    <th>{{ __('pos.cashbox_ledger_col_method') }}</th>
                                    <th>{{ __('pos.cashbox_ledger_col_status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $index => $row)
                                    @php
                                        $isIn = $row->direction === 'in';
                                        $statusClass = match ($row->status) {
                                            'posted' => 'bg-success',
                                            'draft' => 'bg-secondary',
                                            'void' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ optional($row->movement_date)->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge {{ $isIn ? 'bg-primary' : 'bg-danger' }}">
                                                {{ $isIn ? __('pos.locker_doc_type_in') : __('pos.locker_doc_type_out') }}
                                            </span>
                                        </td>
                                        <td>{{ $row->doc_no }}</td>
                                        <td>{{ $row->reference }}</td>
                                        <td class="text-end">
                                            {{ $isIn ? number_format($row->amount, 2) : '-' }}
                                        </td>
                                        <td class="text-end">
                                            {{ !$isIn ? number_format($row->amount, 2) : '-' }}
                                        </td>
                                        <td class="text-end fw-bold">
                                            {{ number_format($row->running_balance, 2) }}
                                        </td>
                                        <td>
                                            @switch($row->method)
                                                @case('cash')
                                                    {{ __('pos.locker_method_cash') }}
                                                @break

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
                                                    {{ $row->method }}
                                            @endswitch
                                        </td>
                                        <td>
                                            <span class="badge {{ $statusClass }}">
                                                @if ($row->status === 'posted')
                                                    {{ __('pos.locker_status_posted') }}
                                                @elseif($row->status === 'draft')
                                                    {{ __('pos.locker_status_draft') }}
                                                @elseif($row->status === 'void')
                                                    {{ __('pos.cashbox_ledger_status_void') }}
                                                @else
                                                    {{ enum_label($row->status) }}
                                                @endif
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-3">
                                                {{ __('pos.cashbox_ledger_no_rows') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
