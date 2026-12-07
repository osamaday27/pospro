<div>
        @can('finance.balances.manage')

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
.ribbon{background:linear-gradient(135deg,var(--blue1),var(--blue2)); color:#fff; border-radius:1.25rem; padding:.9rem 1rem; margin-bottom:1rem; display:flex; align-items:center; justify-content:space-between; box-shadow:0 6px 18px rgba(26,109,255,.15)}
        .pill{border-radius:999px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.2); color:#fff; padding:.45rem .9rem; font-weight:600}
        .pill:hover{background:rgba(255,255,255,.25); color:#fff}
        .card-soft{border:1px solid var(--soft); border-radius:1.25rem}
        .card-soft .card-header{background:#fff; border-bottom:1px solid var(--soft); border-top-left-radius:1.25rem; border-top-right-radius:1.25rem; font-weight:700; color:var(--muted)}
        .filters .form-label{font-weight:600}
        .input-wrap{position:relative}
        .input-wrap .leading{position:absolute; inset-inline-start:.9rem; top:50%; transform:translateY(-50%); color:#8aa0b6}
        .neo-field{padding-inline-start:2.4rem !important; border-radius:1rem !important; border:1px solid var(--soft) !important; height:44px}
        .neo-field:focus{border-color:#9ec5fe !important; box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        .kpi{border:1px solid var(--soft); border-radius:1rem; padding:1rem; background:#fff}
        .kpi .title{color:#667; font-weight:600; font-size:.85rem}
        .kpi .value{font-weight:800; font-size:1.25rem}
        .kpi.positive{background:linear-gradient(180deg, #f6fffb, #fff)}
        .kpi.negative{background:linear-gradient(180deg, #fff6f6, #fff)}
        .soft-badge{font-size:.75rem}
        .table td,.table th{vertical-align:middle}
        .divider{height:1px; background:var(--soft)}
    </style>

    {{-- Ribbon --}}
    <div class="ribbon">
        <div class="d-flex align-items-center gap-2">
            <i class="mdi mdi-safe-square"></i>
            <strong>{{ trans_or('pos.cashbox_balance_manage', 'إدارة رصيد الخزائن') }}</strong>
            <span class="badge bg-light text-dark soft-badge">{{ now()->format('d-m-Y') }}</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('finance.movements') }}" class="pill">
                <i class="mdi mdi-cash-register"></i> {{ trans_or('pos.mov_title_index', 'حركات الخزائن') }}
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card card-soft mb-3">
        <div class="card-body">
            <div class="row g-2 filters">
                <div class="col-lg-3">
                    <label class="form-label"><i class="mdi mdi-safe me-1"></i>{{ trans_or('pos.cashbox', 'الخزينة') }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-safe leading"></i>
                        <select class="form-select neo-field" wire:model="cashbox_id">
                            <option value="all">{{ trans_or('pos.all', 'الكل') }}</option>
                            @foreach($cashboxes as $cb)
                                @php $nm = $cb->getTranslation('name', app()->getLocale()) ?: $cb->getTranslation('name', app()->getLocale()==='ar'?'en':'ar'); @endphp
                                <option value="{{ $cb->id }}">{{ $nm }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-4">
                    <label class="form-label"><i class="mdi mdi-calendar-range me-1"></i>{{ trans_or('pos.date_range', 'الفترة') }}</label>
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control neo-field" wire:model="date_from">
                        <input type="date" class="form-control neo-field" wire:model="date_to">
                    </div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label"><i class="mdi mdi-swap-horizontal me-1"></i>{{ trans_or('pos.direction', 'النوع') }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-swap-horizontal leading"></i>
                        <select class="form-select neo-field" wire:model="direction">
                            <option value="all">{{ trans_or('pos.all', 'الكل') }}</option>
                            <option value="in">{{ trans_or('pos.mov_in', 'قبض') }}</option>
                            <option value="out">{{ trans_or('pos.mov_out', 'صرف') }}</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label"><i class="mdi mdi-format-list-bulleted-square me-1"></i>{{ trans_or('pos.per_page', 'لكل صفحة') }}</label>
                    <select class="form-select neo-field" wire:model="perPage">
                        <option>10</option><option>15</option><option>25</option><option>50</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- ====== Cards / KPIs ====== --}}
    @if($cashbox_id === 'all')
        {{-- شبكة كروت لكل خزينة --}}
        <div class="row g-3">
            @foreach(($kpis['cards'] ?? []) as $c)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="kpi">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="title"><i class="mdi mdi-safe me-1"></i>{{ $c['name'] }} <span class="text-muted">#{{ $c['id'] }}</span></div>
                            <a href="#" wire:click.prevent="$set('cashbox_id','{{ $c['id'] }}')" class="badge bg-primary soft-badge">{{ trans_or('pos.details', 'تفاصيل') }}</a>
                        </div>
                        <div class="value mb-2">{{ number_format($c['closing'], 2) }}</div>
                        <div class="small text-muted">
                            <span class="me-2"><i class="mdi mdi-chevron-double-up text-success"></i> {{ number_format($c['in'],2) }}</span>
                            <span class="me-2"><i class="mdi mdi-chevron-double-down text-danger"></i> {{ number_format($c['out'],2) }}</span>
                            <span class="{{ $c['net']>=0?'text-success':'text-danger' }}"><i class="mdi mdi-equal"></i> {{ number_format($c['net'],2) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
            @if(empty($kpis['cards']))
                <div class="col-12 text-muted text-center py-4">{{ trans_or('pos.no_data', 'لا توجد بيانات') }}</div>
            @endif
        </div>
    @else
        {{-- خزينة محددة: 4 KPIs + تفصيل بالعملة --}}
        <div class="row g-3 mb-3">
            <div class="col-md-3"><div class="kpi"><div class="title">{{ trans_or('pos.opening_balance', 'الرصيد الافتتاحي') }}</div><div class="value">{{ number_format($kpis['opening'] ?? 0,2) }}</div></div></div>
            <div class="col-md-3"><div class="kpi positive"><div class="title">{{ trans_or('pos.total_in', 'إجمالي القبض') }}</div><div class="value text-success">{{ number_format($kpis['in'] ?? 0,2) }}</div></div></div>
            <div class="col-md-3"><div class="kpi negative"><div class="title">{{ trans_or('pos.total_out', 'إجمالي الصرف') }}</div><div class="value text-danger">{{ number_format($kpis['out'] ?? 0,2) }}</div></div></div>
            <div class="col-md-3"><div class="kpi"><div class="title">{{ trans_or('pos.closing_balance', 'الرصيد الختامي') }}</div><div class="value">{{ number_format($kpis['closing'] ?? 0,2) }}</div></div></div>
        </div>

        {{-- تفصيل بالعملة (اختياري إن وجِد تعدد عملات) --}}
        @if(!empty($kpis['by_currency']))
            <div class="card card-soft mb-3">
                <div class="card-header"><i class="mdi mdi-cash-multiple me-1"></i>{{ trans_or('pos.by_currency', 'تفصيل حسب العملة') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($kpis['by_currency'] as $bc)
                            <div class="col-lg-3">
                                <div class="kpi">
                                    <div class="title">{{ $bc['label'] }}</div>
                                    <div class="small text-muted mb-1">
                                        <span class="me-2 text-success"><i class="mdi mdi-chevron-up"></i> {{ number_format($bc['in'],2) }}</span>
                                        <span class="me-2 text-danger"><i class="mdi mdi-chevron-down"></i> {{ number_format($bc['out'],2) }}</span>
                                    </div>
                                    <div class="value {{ $bc['net']>=0?'text-success':'' }}">{{ number_format($bc['net'],2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- جدول الحركات (حسب الفلاتر) --}}
        <div class="card card-soft">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="mdi mdi-format-list-bulleted me-1"></i>{{ trans_or('pos.mov_title_index', 'حركات الخزائن') }}</span>
                <span class="text-muted small">{{ trans_or('pos.filtered_results', 'نتائج حسب الفلاتر') }}</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                        <tr>
                            <th style="width:70px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('id')"># @if($sortField==='id')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif</a>
                            </th>
                            <th style="width:130px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('movement_date')">{{ trans_or('pos.date', 'التاريخ') }} @if($sortField==='movement_date')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif</a>
                            </th>
                            <th style="width:110px">{{ trans_or('pos.direction', 'النوع') }}</th>
                            <th style="width:130px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('amount')">{{ trans_or('pos.amount', 'المبلغ') }} @if($sortField==='amount')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif</a>
                            </th>
                            <th style="width:150px">{{ trans_or('pos.currency', 'العملة') }}</th>
                            <th style="width:160px">{{ trans_or('pos.status', 'الحالة') }}</th>
                            <th>{{ trans_or('pos.doc_no', 'رقم المستند') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($rows as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>{{ optional($row->movement_date)->format('Y-m-d') }}</td>
                                <td>
                                    <span class="badge {{ $row->direction==='in'?'bg-success':'bg-danger' }} soft-badge">
                                        {{ $row->direction==='in' ? __('pos.mov_in') ?? 'قبض' : trans_or('pos.mov_out', 'صرف') }}
                                    </span>
                                </td>
                                <td>{{ number_format($row->amount, 2) }}</td>
                                <td>{{ $row->currency_id ?: '—' }}</td>
                                <td>
                                    @php
                                        $map = ['draft'=>'secondary','posted'=>'primary','void'=>'dark'];
                                        $txt = ['draft'=>trans_or('pos.draft', 'مسودة'),'posted'=>trans_or('pos.posted', 'مُرحّلة'),'void'=>trans_or('pos.void', 'ملغاة')];
                                    @endphp
                                    <span class="badge bg-{{ $map[$row->status] ?? 'secondary' }} soft-badge">{{ $txt[$row->status] ?? $row->status }}</span>
                                </td>
                                <td>{{ $row->doc_no ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">{{ trans_or('pos.no_data', 'لا توجد بيانات') }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        @if($rows instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            {{ __('pos.pagination_info', ['from'=>$rows->firstItem(), 'to'=>$rows->lastItem(), 'total'=>$rows->total()]) }}
                        @endif
                    </div>
                    <div>{{ $rows instanceof \Illuminate\Pagination\LengthAwarePaginator ? $rows->links() : '' }}</div>
                </div>
            </div>
        </div>
    @endif
    @endcan
</div>
