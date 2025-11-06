<div class="container-fluid px-3">
    <div class="card rounded-4 shadow-sm mb-3" style="border:1px solid rgba(0,0,0,.06)">
        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
            <span><i class="mdi mdi-safe me-1"></i>{{ __('pos.cashbox_ledger') ?? 'دفتر الخزينة' }}</span>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label">{{ __('pos.cashbox') ?? 'الخزينة' }}</label>
                    <select class="form-select" wire:model="cashbox_id">
                        <option value="">{{ __('pos.choose') ?? 'اختر...' }}</option>
                        @foreach($cashboxes as $cb)
                            @php
                                $n = $cb->getTranslation('name', app()->getLocale()) ?: $cb->getTranslation('name', app()->getLocale()==='ar'?'en':'ar');
                            @endphp
                            <option value="{{ $cb->id }}">{{ $n }} (#{{ $cb->id }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('pos.from') ?? 'من' }}</label>
                    <input type="date" class="form-control" wire:model="date_from">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('pos.to') ?? 'إلى' }}</label>
                    <input type="date" class="form-control" wire:model="date_to">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('pos.per_page') ?? 'لكل صفحة' }}</label>
                    <select class="form-select" wire:model="perPage">
                        <option>10</option><option>15</option><option>25</option><option>50</option>
                    </select>
                </div>
            </div>

            @if($cashbox_id)
            <div class="row g-3 mt-3">
                <div class="col-md-4">
                    <div class="border rounded p-2 bg-light">
                        <div class="text-muted small">{{ __('pos.opening_balance') ?? 'الرصيد الافتتاحي' }}</div>
                        <div class="fw-bold">{{ number_format($openingBalance,2) }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-2 bg-light">
                        <div class="text-muted small">{{ __('pos.closing_balance') ?? 'الرصيد الختامي' }}</div>
                        <div class="fw-bold">{{ number_format($closingBalance,2) }}</div>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>{{ __('pos.date') ?? 'التاريخ' }}</th>
                            <th>{{ __('pos.doc_no') ?? 'رقم' }}</th>
                            <th>{{ __('pos.amount_total') ?? 'الإجمالي' }}</th>
                            <th>{{ __('pos.return_amount') ?? 'المرتجع' }}</th>
                            <th>{{ __('pos.net_amount') ?? 'الصافي' }}</th>
                            <th>{{ __('pos.status') ?? 'الحالة' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            @php $net = (float)$r->amount_total - (float)$r->return_amount; @endphp
                            <tr>
                                <td>{{ $r->id }}</td>
                                <td>{{ optional($r->receipt_date)->format('Y-m-d') }}</td>
                                <td>{{ $r->doc_no }}</td>
                                <td>{{ number_format($r->amount_total,2) }}</td>
                                <td>{{ number_format($r->return_amount,2) }}</td>
                                <td>{{ number_format($net,2) }}</td>
                                <td>{{ __('pos.'.$r->status) ?? $r->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">{{ __('pos.no_data') ?? 'لا توجد بيانات' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    @if($rows->count())
                        {{ $rows->firstItem() }}–{{ $rows->lastItem() }} / {{ $rows->total() }}
                    @endif
                </div>
                <div>{{ $rows->links() }}</div>
            </div>
            @endif
        </div>
    </div>
</div>
