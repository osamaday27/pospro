{{-- resources/views/livewire/finance/handovers/index.blade.php --}}
@canany(['finance.handovers.view','finance.handovers.manage'])
<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Ribbon Header --}}
    <style>
        :root{
            --blue1:#0e9ffd; --blue2:#1a6dff; --soft:rgba(0,0,0,.06);
            --chip:#f8f9fa; --muted:#6c757d;
        }
        .pos-ribbon{background:linear-gradient(135deg,var(--blue1),var(--blue2));border-radius:1.25rem;padding:.9rem 1rem;color:#fff;box-shadow:0 6px 18px rgba(26,109,255,.15);display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem}
        .pill-btn{border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;padding:.45rem .9rem;font-weight:600}
        .pill-btn:hover{background:rgba(255,255,255,.25);color:#fff}
        .stylish-card{border:1px solid var(--soft);border-radius:1.25rem}
        .card-header.soft{background:#fff;border-bottom:1px solid var(--soft)}
        .filters .form-label{font-weight:600}
        .soft-input,.soft-select{border:1px solid var(--soft);border-radius:.9rem}
        .soft-input:focus,.soft-select:focus{border-color:#9ec5fe;box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        .soft-badge{font-size:.75rem}
        .table td,.table th{vertical-align:middle}
    </style>

    <div class="pos-ribbon">
        <div class="fw-bold">
            <i class="mdi mdi-handshake-outline me-1"></i>{{ __('pos.handover_title_index') ?? 'استلام/تسليم الخزينة' }}
        </div>
        <div class="d-flex gap-2">
            @can('finance.handovers.manage')
                <a href="{{ route('finance.handovers.manage') }}" class="pill-btn">
                    <i class="mdi mdi-plus"></i> {{ __('pos.btn_new') }}
                </a>
            @endcan
        </div>
    </div>

    <div class="card rounded-4 shadow-sm stylish-card">
        <div class="card-header soft fw-bold d-flex align-items-center justify-content-between">
            <span><i class="mdi mdi-filter-variant me-1"></i>{{ __('pos.filters') ?? 'فلاتر' }}</span>
            <button class="btn btn-outline-secondary rounded-pill px-3" wire:click="clearFilters">
                <i class="mdi mdi-broom"></i>
            </button>
        </div>

        <div class="card-body">
            {{-- Filters --}}
            <div class="row g-2 filters mb-3">
                <div class="col-xxl-3 col-lg-4">
                    <label class="form-label"><i class="mdi mdi-magnify me-1"></i>{{ __('pos.search') ?? 'بحث' }}</label>
                    <input type="text" class="form-control soft-input" wire:model.debounce.500ms="q" placeholder="{{ __('pos.search') ?? 'بحث...' }}">
                </div>

                <div class="col-lg-2">
                    <label class="form-label">{{ __('pos.cashbox') ?? 'الخزينة' }}</label>
                    <select class="form-select soft-select" wire:model="cashbox_id">
                        <option value="all">{{ __('pos.all') }}</option>
                        @foreach($cashboxes as $cb)
                            @php
                                try{
                                    $n = $cb->getTranslation('name', app()->getLocale())
                                         ?: $cb->getTranslation('name', app()->getLocale()==='ar'?'en':'ar');
                                } catch(\Throwable $e){
                                    $n = is_array($cb->name) ? ($cb->name[app()->getLocale()] ?? reset($cb->name)) : ($cb->name ?? '');
                                }
                            @endphp
                            <option value="{{ $cb->id }}">{{ $n }} ({{ $cb->id }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">{{ __('pos.status') ?? 'الحالة' }}</label>
                    <select class="form-select soft-select" wire:model="status">
                        <option value="all">{{ __('pos.all') }}</option>
                        <option value="draft">{{ __('pos.draft') ?? 'مسودة' }}</option>
                        <option value="submitted">{{ __('pos.submitted') ?? 'مُرسلة' }}</option>
                        <option value="received">{{ __('pos.received') ?? 'مستلمة' }}</option>
                        <option value="rejected">{{ __('pos.rejected') ?? 'مرفوضة' }}</option>
                    </select>
                </div>

                <div class="col-lg-3">
                    <label class="form-label">{{ __('pos.date_range') ?? 'الفترة' }}</label>
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control soft-input" wire:model="date_from">
                        <input type="date" class="form-control soft-input" wire:model="date_to">
                    </div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">{{ __('pos.per_page') ?? 'لكل صفحة' }}</label>
                    <select class="form-select soft-select" wire:model="perPage">
                        <option>10</option><option>15</option><option>25</option><option>50</option>
                    </select>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('id')">
                                    # @if($sortField==='id')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif
                                </a>
                            </th>
                            <th>{{ __('pos.cashbox') ?? 'الخزينة' }}</th>
                            <th style="width:160px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('handover_date')">
                                    {{ __('pos.date') ?? 'التاريخ' }}
                                    @if($sortField==='handover_date')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif
                                </a>
                            </th>
                            <th style="width:130px">{{ __('pos.amount_expected') ?? 'المتوقّع' }}</th>
                            <th style="width:130px">{{ __('pos.amount_counted') ?? 'المحصّل' }}</th>
                            <th style="width:130px">{{ __('pos.difference') ?? 'الفرق' }}</th>
                            <th style="width:130px">{{ __('pos.status') ?? 'الحالة' }}</th>
                            <th style="width:140px">{{ __('pos.doc_no') ?? 'رقم' }}</th>
                            <th class="text-end" style="width:220px">{{ __('pos.col_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            @php
                                $cbName = '';
                                if ($row->cashbox) {
                                    try{
                                        $cbName = $row->cashbox->getTranslation('name', app()->getLocale())
                                               ?: $row->cashbox->getTranslation('name', app()->getLocale()==='ar'?'en':'ar');
                                    } catch(\Throwable $e){
                                        $raw = $row->cashbox->name;
                                        $cbName = is_array($raw) ? ($raw[app()->getLocale()] ?? reset($raw)) : ($raw ?? '');
                                    }
                                }
                                $diff = is_null($row->difference)
                                    ? (float)$row->amount_counted - (float)$row->amount_expected
                                    : (float)$row->difference;
                            @endphp
                            <tr @if($row->trashed()) class="table-danger" @endif>
                                <td>{{ $row->id }}</td>
                                <td>{{ $cbName ? $cbName.' (#'.$row->finance_settings_id.')' : '—' }}</td>
                                <td>{{ optional($row->handover_date)->format('Y-m-d H:i') }}</td>
                                <td>{{ number_format((float)$row->amount_expected, 2) }}</td>
                                <td>{{ number_format((float)$row->amount_counted, 2) }}</td>
                                <td>
                                    <span class="badge {{ $diff==0 ? 'bg-success' : ($diff>0 ? 'bg-primary' : 'bg-danger') }} soft-badge">
                                        {{ number_format($diff, 2) }}
                                    </span>
                                </td>
                                <td>
                                    @php $map=['draft'=>'secondary','submitted'=>'warning','received'=>'success','rejected'=>'dark']; @endphp
                                    <span class="badge bg-{{ $map[$row->status] ?? 'secondary' }} soft-badge">
                                        {{ __('pos.'.$row->status) ?? $row->status }}
                                    </span>
                                </td>
                                <td>{{ $row->doc_no ?? '—' }}</td>
                                <td class="text-end">
                                    @can('finance.handovers.manage')
                                        <div class="btn-group">
                                            <a href="{{ route('finance.handovers.manage', $row->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-pencil-outline"></i>
                                            </a>

                                            @if(!$row->trashed())
                                                <button class="btn btn-sm btn-outline-warning" wire:click="setStatus({{ $row->id }}, 'submitted')" title="{{ __('pos.submitted') }}"><i class="mdi mdi-send"></i></button>
                                                <button class="btn btn-sm btn-outline-success" wire:click="setStatus({{ $row->id }}, 'received')"  title="{{ __('pos.received') }}"><i class="mdi mdi-check-all"></i></button>
                                                <button class="btn btn-sm btn-outline-dark"    wire:click="setStatus({{ $row->id }}, 'rejected')"  title="{{ __('pos.rejected') }}"><i class="mdi mdi-cancel"></i></button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete({{ $row->id }})">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline-secondary" wire:click="restore({{ $row->id }})">
                                                    <i class="mdi mdi-restore"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="mdi mdi-information-outline me-1"></i>{{ __('pos.no_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="text-muted small">
                    {{ __('pos.pagination_info', ['from'=>$rows->firstItem(), 'to'=>$rows->lastItem(), 'total'=>$rows->total()]) }}
                </div>
                <div>{{ $rows->links() }}</div>
            </div>
        </div>
    </div>

    {{-- ✅ SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        {{ __('pos.not_authorized') ?? 'ليست لديك صلاحية لاستعراض استلام/تسليم الخزائن.' }}
    </div>
@endcanany
