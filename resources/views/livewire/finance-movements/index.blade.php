{{-- resources/views/livewire/finance/movements/index.blade.php --}}
@canany(['finance.movements.view','finance.movements.manage'])
<div>
    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
            <i class="mdi mdi-alert-circle-outline me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        :root{
            --blue1:#0e9ffd; --blue2:#1a6dff; --soft:rgba(0,0,0,.08);
            --muted:#6c757d; --chip:#f8f9fa;
        }
        /* Ribbon */
        .ribbon{background:linear-gradient(135deg,var(--blue1),var(--blue2)); color:#fff;
            border-radius:1.25rem; padding:.9rem 1rem; margin-bottom:1rem;
            display:flex; align-items:center; justify-content:space-between;
            box-shadow:0 6px 18px rgba(26,109,255,.15)}
        .pill{border-radius:999px; background:rgba(255,255,255,.15);
            border:1px solid rgba(255,255,255,.2); color:#fff; padding:.45rem .9rem; font-weight:600}
        .pill:hover{background:rgba(255,255,255,.25); color:#fff}

        /* Cards & inputs */
        .card-soft{border:1px solid var(--soft); border-radius:1.25rem}
        .card-soft .card-header{background:#fff; border-bottom:1px solid var(--soft);
            border-top-left-radius:1.25rem; border-top-right-radius:1.25rem; font-weight:700; color:var(--muted)}
        .input-wrap{position:relative}
        .input-wrap .leading{position:absolute; inset-inline-start:.9rem; top:50%; transform:translateY(-50%); color:#8aa0b6}
        .neo-field{padding-inline-start:2.4rem !important; border-radius:1rem !important; border:1px solid var(--soft) !important; height:44px}
        .neo-field:focus{border-color:#9ec5fe !important; box-shadow:0 0 0 .2rem rgba(13,110,253,.08)}
        .preview-chip{display:inline-flex; align-items:center; gap:.35rem; background:var(--chip);
            border:1px solid var(--soft); border-radius:999px; padding:.25rem .6rem; font-size:.8rem; color:#607d8b; margin-top:.45rem}
        .divider{height:1px; background:var(--soft)}
        .table td,.table th{vertical-align:middle}
        .soft-badge{font-size:.75rem}
    </style>

    {{-- Ribbon --}}
    <div class="ribbon">
        <div class="d-flex align-items-center gap-2">
            <i class="mdi mdi-cash-multiple"></i>
            <strong>{{ __('pos.mov_title_index') ?? 'حركات الخزائن' }}</strong>
        </div>
        <div class="d-flex gap-2">
            @can('finance.movements.manage')
                <a href="{{ route('finance.movements.manage') }}" class="pill">
                    <i class="mdi mdi-plus"></i> {{ __('pos.btn_new') }}
                </a>
            @endcan
            <button class="pill" onclick="location.reload()">
                <i class="mdi mdi-refresh"></i>
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card card-soft mb-3">
        <div class="card-header"><i class="mdi mdi-filter-cog-outline me-1"></i> {{ __('pos.filters') ?? 'الفلاتر' }}</div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-lg-3">
                    <label class="form-label fw-bold"><i class="mdi mdi-magnify me-1"></i>{{ __('pos.search') ?? 'بحث' }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-magnify leading"></i>
                        <input type="text" class="form-control neo-field" wire:model.debounce.500ms="q" placeholder="{{ __('pos.search') ?? 'بحث...' }}">
                    </div>
                    @if(trim($q)!=='')
                        <div class="preview-chip"><i class="mdi mdi-eye-outline"></i>{{ $q }}</div>
                    @endif
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-bold">{{ __('pos.cashbox') ?? 'الخزينة' }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-safe leading"></i>
                        <select class="form-select neo-field" wire:model="cashbox_id">
                            <option value="all">{{ __('pos.all') }}</option>
                            @foreach($cashboxes as $cb)
                                @php $name = $cb->getTranslation('name', app()->getLocale())
                                        ?: $cb->getTranslation('name', app()->getLocale()==='ar'?'en':'ar'); @endphp
                                <option value="{{ $cb->id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if($cashbox_id!=='all' && $cashbox_id)
                        <div class="preview-chip"><i class="mdi mdi-eye-outline"></i>
                            {{ optional($cashboxes->firstWhere('id',$cashbox_id))->getTranslation('name', app()->getLocale()) }}
                        </div>
                    @endif
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-bold">{{ __('pos.direction') ?? 'النوع' }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-swap-vertical-bold leading"></i>
                        <select class="form-select neo-field" wire:model="direction">
                            <option value="all">{{ __('pos.all') }}</option>
                            <option value="in">{{ __('pos.mov_in') ?? 'قبض' }}</option>
                            <option value="out">{{ __('pos.mov_out') ?? 'صرف' }}</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-bold">{{ __('pos.status') ?? 'الحالة' }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-check-decagram leading"></i>
                        <select class="form-select neo-field" wire:model="status">
                            <option value="all">{{ __('pos.all') }}</option>
                            <option value="draft">{{ __('pos.draft') ?? 'مسودة' }}</option>
                            <option value="posted">{{ __('pos.posted') ?? 'مُرحّلة' }}</option>
                            <option value="void">{{ __('pos.void') ?? 'ملغاة' }}</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">{{ __('pos.date_range') ?? 'الفترة' }}</label>
                    <div class="d-flex gap-2">
                        <div class="input-wrap flex-fill">
                            <i class="mdi mdi-calendar leading"></i>
                            <input type="date" class="form-control neo-field" wire:model="date_from">
                        </div>
                        <div class="input-wrap flex-fill">
                            <i class="mdi mdi-calendar leading"></i>
                            <input type="date" class="form-control neo-field" wire:model="date_to">
                        </div>
                    </div>
                    @if($date_from || $date_to)
                        <div class="preview-chip"><i class="mdi mdi-eye-outline"></i>
                            {{ $date_from ?: '—' }} → {{ $date_to ?: '—' }}
                        </div>
                    @endif
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">{{ __('pos.amount_range') ?? 'نطاق المبلغ' }}</label>
                    <div class="d-flex gap-2">
                        <div class="input-wrap flex-fill">
                            <i class="mdi mdi-cash leading"></i>
                            <input type="number" step="0.01" class="form-control neo-field" wire:model="min_amount" placeholder="min">
                        </div>
                        <div class="input-wrap flex-fill">
                            <i class="mdi mdi-cash leading"></i>
                            <input type="number" step="0.01" class="form-control neo-field" wire:model="max_amount" placeholder="max">
                        </div>
                    </div>
                    @if($min_amount || $max_amount)
                        <div class="preview-chip"><i class="mdi mdi-eye-outline"></i>
                            {{ $min_amount ?: '0.00' }} – {{ $max_amount ?: '∞' }}
                        </div>
                    @endif
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-bold">{{ __('pos.trashed') ?? 'المحذوف' }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-delete-outline leading"></i>
                        <select class="form-select neo-field" wire:model="trashed">
                            <option value="active">{{ __('pos.active_only') ?? 'النشطة فقط' }}</option>
                            <option value="with">{{ __('pos.with_trashed') ?? 'مع المحذوف' }}</option>
                            <option value="only">{{ __('pos.only_trashed') ?? 'المحذوف فقط' }}</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label fw-bold">{{ __('pos.per_page') ?? 'لكل صفحة' }}</label>
                    <div class="input-wrap">
                        <i class="mdi mdi-format-list-bulleted leading"></i>
                        <select class="form-select neo-field" wire:model="perPage">
                            <option>10</option><option>15</option><option>25</option><option>50</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100 rounded-pill" wire:click="clearFilters">
                        <i class="mdi mdi-broom"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card card-soft">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="mdi mdi-format-list-bulleted me-1"></i> {{ __('pos.listing') ?? 'القائمة' }}</span>
            <div class="text-muted small">{{ $rows->firstItem() }}–{{ $rows->lastItem() }} / {{ $rows->total() }}</div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('id')">
                                    # @if($sortField==='id')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif
                                </a>
                            </th>
                            <th style="width:130px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('movement_date')">
                                    {{ __('pos.date') ?? 'التاريخ' }}
                                    @if($sortField==='movement_date')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif
                                </a>
                            </th>
                            <th>{{ __('pos.cashbox') ?? 'الخزينة' }}</th>
                            <th style="width:100px">{{ __('pos.direction') ?? 'النوع' }}</th>
                            <th style="width:130px">
                                <a href="#" class="text-decoration-none" wire:click.prevent="setSort('amount')">
                                    {{ __('pos.amount') ?? 'المبلغ' }}
                                    @if($sortField==='amount')<i class="mdi mdi-chevron-{{$sortDirection==='asc'?'up':'down'}}"></i>@endif
                                </a>
                            </th>
                            <th style="width:130px">{{ __('pos.currency') ?? 'العملة' }}</th>
                            <th style="width:120px">{{ __('pos.status') ?? 'الحالة' }}</th>
                            <th>{{ __('pos.doc_no') ?? 'رقم المستند' }}</th>
                            <th class="text-end" style="width:180px">{{ __('pos.col_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            @php
                                $cbName = $row->cashbox?->getTranslation('name', app()->getLocale())
                                        ?: $row->cashbox?->getTranslation('name', app()->getLocale()==='ar'?'en':'ar');
                                $cur = optional($row->currency);
                                $curLabel = $cur?->code ? ($cur->code . ($cur->symbol ? " ({$cur->symbol})" : '')) : '—';
                                $statusMap = ['draft'=>'secondary','posted'=>'primary','void'=>'dark'];
                                $statusTxt = ['draft'=>__('pos.draft')??'مسودة','posted'=>__('pos.posted')??'مُرحّلة','void'=>__('pos.void')??'ملغاة'];
                            @endphp
                            <tr @if($row->trashed()) class="table-danger" @endif>
                                <td>{{ $row->id }}</td>
                                <td>{{ optional($row->movement_date)->format('Y-m-d') }}</td>
                                <td>{{ $cbName ?: '—' }}</td>
                                <td>
                                    <span class="badge {{ $row->direction==='in'?'bg-success':'bg-danger' }} soft-badge">
                                        {{ $row->direction==='in' ? __('pos.mov_in') ?? 'قبض' : __('pos.mov_out') ?? 'صرف' }}
                                    </span>
                                </td>
                                <td>{{ number_format($row->amount, 2) }}</td>
                                <td>{{ $curLabel }}</td>
                                <td><span class="badge bg-{{ $statusMap[$row->status] }} soft-badge">{{ $statusTxt[$row->status] }}</span></td>
                                <td>{{ $row->doc_no ?? '—' }}</td>
                                <td class="text-end">
                                    @can('finance.movements.manage')
                                        <div class="btn-group">
                                            @if(!$row->trashed())
                                                <button class="btn btn-sm btn-outline-success rounded-pill" wire:click="togglePost({{ $row->id }})" title="{{ __('pos.posted') ?? 'ترحيل' }}">
                                                    <i class="mdi mdi-checkbox-multiple-marked-outline"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-dark rounded-pill" wire:click="void({{ $row->id }})" title="{{ __('pos.void') ?? 'إلغاء' }}">
                                                    <i class="mdi mdi-cancel"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="confirmDelete({{ $row->id }})">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline-secondary rounded-pill" wire:click="restore({{ $row->id }})">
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

            <div class="d-flex justify-content-between align-items-center">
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
        {{ __('pos.not_authorized') ?? 'ليست لديك صلاحية لاستعراض حركات الخزائن.' }}
    </div>
@endcanany
