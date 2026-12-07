{{-- resources/views/livewire/finance-receipts/index.blade.php --}}
@canany(['finance.receipts.view','finance.receipts.manage'])
<div>
    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
.pos-ribbon {
            background: linear-gradient(135deg, var(--blue1), var(--blue2));
            border-radius: 1.25rem;
            padding: .9rem 1rem;
            color: #fff;
            box-shadow: 0 6px 18px rgba(26, 109, 255, .15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem
        }

        .pill-btn {
            border-radius: 999px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .2);
            color: #fff;
            padding: .45rem .9rem;
            font-weight: 600
        }

        .pill-btn:hover {
            background: rgba(255, 255, 255, .25);
            color: #fff
        }

        .stylish-card {
            border: 1px solid var(--soft);
            border-radius: 1.25rem
        }

        .soft-badge {
            font-size: .75rem
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            background: var(--chip);
            border: 1px solid var(--soft);
            border-radius: 999px;
            padding: .25rem .6rem;
            font-size: .8rem;
            color: var(--muted)
        }

        .table td,
        .table th {
            vertical-align: middle
        }

        .filter-title {
            font-weight: 700;
            color: #5b6b7f
        }
    </style>

    <div class="pos-ribbon">
        <div class="fw-bold">
            <i class="mdi mdi-clipboard-text-outline me-1"></i>{{ trans_or('pos.cashboxes_receipts', 'إيصالات الخزينة') }}
        </div>
        <div class="d-flex gap-2">
            @can('finance.receipts.manage')
                <a href="{{ route('finance.receipts.manage') }}" class="pill-btn">
                    <i class="mdi mdi-plus"></i> {{ trans_or('pos.btn_new', 'جديد') }}
                </a>
            @endcan

            @canany(['finance.receipts.view','finance.receipts.manage'])
                <a href="{{route('finance.receipts.ledger')}}"
                   class="btn btn-outline-secondary rounded-pill px-3 shadow-sm">
                    <i class="mdi mdi-notebook-outline me-1"></i>
                    {{ trans_or('pos.cashbox_ledger', 'دفتر الخزينة') }}
                </a>
            @endcanany
        </div>
    </div>

    <div class="card stylish-card shadow-sm">
        <div class="card-body">
            {{-- Filters --}}
            <div class="row g-3 align-items-end mb-3">
                <div class="col-12">
                    <div class="filter-title"><i class="mdi mdi-filter"></i> {{ trans_or('pos.filters', 'الفلاتر') }}</div>
                </div>

                <div class="col-xxl-3 col-lg-4">
                    <label class="form-label">{{ trans_or('pos.search', 'بحث') }}</label>
                    <input type="text" class="form-control" wire:model.debounce.500ms="q"
                           placeholder="{{ trans_or('pos.search', 'بحث...') }}">
                </div>

                <div class="col-xl-2 col-lg-3">
                    <label class="form-label">{{ trans_or('pos.cashbox', 'الخزينة') }}</label>
                    <select class="form-select" wire:model="cashbox_id">
                        <option value="all">{{ trans_or('pos.all', 'الكل') }}</option>
                        @foreach ($cashboxes as $cb)
                            @php $n=$cb->getTranslation('name',app()->getLocale()) ?: $cb->getTranslation('name',app()->getLocale()==='ar'?'en':'ar'); @endphp
                            <option value="{{ $cb->id }}">{{ $n }} ({{ $cb->id }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3">
                    <label class="form-label">{{ trans_or('pos.method', 'الطريقة') }}</label>
                    <select class="form-select" wire:model="method">
                        <option value="all">{{ trans_or('pos.all', 'الكل') }}</option>
                        <option value="cash">{{ trans_or('pos.method_cash', 'نقدي') }}</option>
                        <option value="bank">{{ trans_or('pos.method_bank', 'بنك') }}</option>
                        <option value="pos">{{ trans_or('pos.method_pos', 'POS') }}</option>
                        <option value="transfer">{{ trans_or('pos.method_transfer', 'تحويل') }}</option>
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3">
                    <label class="form-label">{{ trans_or('pos.status', 'الحالة') }}</label>
                    <select class="form-select" wire:model="status">
                        <option value="all">{{ trans_or('pos.all', 'الكل') }}</option>
                        <option value="draft">{{ trans_or('pos.draft', 'مسودة') }}</option>
                        <option value="posted">{{ trans_or('pos.posted', 'مُثبت') }}</option>
                        <option value="returned">{{ trans_or('pos.returned', 'مرتجع') }}</option>
                        <option value="canceled">{{ trans_or('pos.canceled', 'ملغي') }}</option>
                    </select>
                </div>

                <div class="col-xl-3 col-lg-4">
                    <label class="form-label">{{ trans_or('pos.date_range', 'الفترة') }}</label>
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control" wire:model="date_from">
                        <input type="date" class="form-control" wire:model="date_to">
                    </div>
                </div>

                <div class="col-xl-2 col-lg-3">
                    <label class="form-label">{{ trans_or('pos.min_amount', 'أقل مبلغ') }}</label>
                    <input type="number" class="form-control" step="0.01" wire:model="min_amount">
                </div>
                <div class="col-xl-2 col-lg-3">
                    <label class="form-label">{{ trans_or('pos.max_amount', 'أقصى مبلغ') }}</label>
                    <input type="number" class="form-control" step="0.01" wire:model="max_amount">
                </div>

                <div class="col-xl-2 col-lg-3">
                    <label class="form-label">{{ trans_or('pos.per_page', 'لكل صفحة') }}</label>
                    <select class="form-select" wire:model="perPage">
                        <option>10</option>
                        <option>15</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3">
                    <label class="form-label">{{ trans_or('pos.trash', 'المحذوف') }}</label>
                    <select class="form-select" wire:model="trashed">
                        <option value="active">{{ trans_or('pos.active_only', 'النشطة فقط') }}</option>
                        <option value="with">{{ trans_or('pos.with_deleted', 'مع المحذوف') }}</option>
                        <option value="only">{{ trans_or('pos.deleted_only', 'المحذوف فقط') }}</option>
                    </select>
                </div>

                <div class="col-lg-2 d-flex align-items-end">
                    <button class="btn btn-outline-secondary w-100" wire:click="clearFilters"><i
                            class="mdi mdi-broom"></i></button>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:80px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('id')">#
                                    @if ($sortField === 'id')
                                        <i class="mdi mdi-chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>{{ trans_or('pos.doc_no', 'رقم') }}</th>
                            <th style="width:160px">
                                <a href="#" class="text-decoration-none"
                                   wire:click.prevent="setSort('receipt_date')">{{ trans_or('pos.date', 'التاريخ') }}
                                    @if ($sortField === 'receipt_date')
                                        <i class="mdi mdi-chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>{{ trans_or('pos.cashbox', 'الخزينة') }}</th>
                            <th>{{ trans_or('pos.method', 'الطريقة') }}</th>
                            <th class="text-end" style="width:140px">{{ trans_or('pos.amount_total', 'الإجمالي') }}</th>
                            <th class="text-end" style="width:140px">{{ trans_or('pos.return_amount', 'المرتجع') }}</th>
                            <th class="text-end" style="width:140px">{{ trans_or('pos.net_amount', 'الصافي') }}</th>
                            <th style="width:130px">{{ trans_or('pos.status', 'الحالة') }}</th>
                            <th class="text-end" style="width:220px">{{ trans_or('pos.col_actions', 'إجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            @php
                                $name =
                                    $row->cashbox?->getTranslation('name', app()->getLocale()) ?:
                                    $row->cashbox?->getTranslation('name', app()->getLocale() === 'ar' ? 'en' : 'ar');
                                $net = (float) $row->amount_total - (float) $row->return_amount;
                                $mMap = [
                                    'cash' => trans_or('pos.method_cash', 'نقدي'),
                                    'bank' => trans_or('pos.method_bank', 'بنك'),
                                    'pos' => trans_or('pos.method_pos', 'POS'),
                                    'transfer' => trans_or('pos.method_transfer', 'تحويل'),
                                ];
                                $sMap = [
                                    'draft' => 'secondary',
                                    'posted' => 'primary',
                                    'returned' => 'warning',
                                    'canceled' => 'dark',
                                ];
                            @endphp
                            <tr @if ($row->trashed()) class="table-danger" @endif>
                                <td>{{ $row->id }}</td>
                                <td>{{ $row->doc_no }}</td>
                                <td>{{ optional($row->receipt_date)->format('Y-m-d H:i') }}</td>
                                <td>{{ $name ? $name . ' (#' . $row->finance_settings_id . ')' : '—' }}</td>
                                <td>{{ $mMap[$row->method] ?? $row->method }}</td>
                                <td class="text-end">{{ number_format($row->amount_total, 2) }}</td>
                                <td class="text-end">{{ number_format($row->return_amount, 2) }}</td>
                                <td class="text-end">{{ number_format($net, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $sMap[$row->status] ?? 'secondary' }} soft-badge">
                                        {{ __('pos.' . $row->status) ?? $row->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @can('finance.receipts.manage')
                                        <div class="btn-group">
                                            <a href="{{ route('finance.receipts.manage', $row->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-pencil-outline"></i>
                                            </a>

                                            @if (!$row->trashed())
                                                <button class="btn btn-sm btn-outline-success"
                                                        wire:click="setStatus({{ $row->id }}, 'posted')"
                                                        title="{{ __('pos.posted') }}"><i
                                                        class="mdi mdi-check-all"></i></button>
                                                <button class="btn btn-sm btn-outline-warning"
                                                        wire:click="setStatus({{ $row->id }}, 'returned')"
                                                        title="{{ __('pos.returned') }}"><i
                                                        class="mdi mdi-backup-restore"></i></button>
                                                <button class="btn btn-sm btn-outline-dark"
                                                        wire:click="setStatus({{ $row->id }}, 'canceled')"
                                                        title="{{ __('pos.canceled') }}"><i
                                                        class="mdi mdi-cancel"></i></button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                        onclick="confirmDelete({{ $row->id }})">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline-secondary"
                                                        wire:click="restore({{ $row->id }})">
                                                    <i class="mdi mdi-restore"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    <i class="mdi mdi-information-outline me-1"></i>{{ trans_or('pos.no_data', 'لا توجد بيانات') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="text-muted small">
                    {{ __('pos.pagination_info', ['from' => $rows->firstItem(), 'to' => $rows->lastItem(), 'total' => $rows->total()]) }}
                </div>
                <div>{{ $rows->links() }}</div>
            </div>
        </div>
    </div>

    {{-- ✅ SweetAlert2 --}}
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'تحذير',
                text: '⚠️ هل أنت متأكد أنك تريد حذف هذا الإجراء لا يمكن التراجع عنه!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: 'نعم، احذفها',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit('deleteConfirmed', id);
                    Swal.fire('تم الحذف!', '✅ تم الحذف  بنجاح.', 'success');
                }
            })
        }
    </script>
</div>
@else
    <div class="alert alert-danger rounded-4 shadow-sm">
        <i class="mdi mdi-lock-outline me-1"></i>
        {{ trans_or('pos.not_authorized', 'ليست لديك صلاحية لاستعراض إيصالات الخزائن.') }}
    </div>
@endcanany
