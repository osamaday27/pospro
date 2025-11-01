<div class="row g-3">
    {{-- فلاتر --}}
    <div class="col-md-3 filters-col">
        <div class="card stylish-card shadow-sm">
            <div class="card-header bg-light fw-bold">فلاتر</div>
            <div class="card-body">

                <div class="mb-2">
                    <label class="form-label small">المخزن</label>
                    <select class="form-select form-select-sm" wire:model="warehouse_id">
                        <option value="">الكل</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label small">الصنف</label>
                    <select class="form-select form-select-sm" wire:model="product_id">
                        <option value="">الكل</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->name }}{{ $p->sku ? ' ['.$p->sku.']' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label small">الوحدة</label>
                    <select class="form-select form-select-sm" wire:model="unit_id">
                        <option value="">الكل</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label small">رقم الباتش</label>
                    <input type="text" class="form-control form-control-sm" wire:model.debounce.500ms="batch_no">
                </div>

                <div class="mb-2">
                    <label class="form-label small">الصلاحية</label>
                    <select class="form-select form-select-sm" wire:model="has_expiry">
                        <option value="">الكل</option>
                        <option value="yes">له تاريخ صلاحية</option>
                        <option value="no">بدون صلاحية</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label small">بحث عام</label>
                    <input type="text" class="form-control form-control-sm"
                           wire:model.debounce.500ms="search"
                           placeholder="اسم/كود/مخزن/وحدة/باتش">
                </div>

                <div class="d-grid gap-2 mt-3">
                    <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm"
                            wire:click="clearFilters">
                        <i class="mdi mdi-filter-remove-outline me-1"></i> مسح الفلاتر
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
                            wire:click="$refresh">
                        <i class="mdi mdi-refresh me-1"></i> تحديث
                    </button>
                </div>

                {{-- KPIs مصغّرة حسب الفلاتر --}}
                <div class="mt-3 small text-muted">
                    <div class="d-flex justify-content-between">
                        <span>الصفوف</span>
                        <span class="fw-bold">{{ number_format($totals['rows']) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>إجمالي</span>
                        <span class="fw-bold">{{ number_format($totals['qty']) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>بالوحدة الأساسية</span>
                        <span class="fw-bold">{{ number_format($totals['qty_bu']) }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- الجدول --}}
    <div class="col-md-9">
        <div class="card stylish-card shadow-sm">
            <div class="card-body">

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="toolbar">
                        <button type="button" class="btn btn-outline-primary btn-sm" wire:click="$refresh">
                            <i class="mdi mdi-reload"></i> Reload
                        </button>
                    </div>
                    <div class="small text-muted">إجمالي النتائج: {{ number_format($totals['rows']) }}</div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width:70px">#</th>
                                <th>المخزن</th>
                                <th>الصنف</th>
                                <th>الوحدة</th>
                                <th class="text-center">الكمية</th>
                                <th class="text-center">بالوحدة الأساسية</th>
                                <th>باتش</th>
                                <th>الصلاحية</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($balances as $i => $b)
                                <tr>
                                    <td>{{ $balances->firstItem() + $i }}</td>

                                    <td>{{ $b->warehouse?->name }}</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span>{{ $b->product?->name }}</span>
                                            @if(!empty($b->product?->sku))
                                                <span class="badge-soft small">{{ $b->product->sku }}</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>{{ $b->unit?->name ?? '—' }}</td>

                                    {{-- الكميات أعداد صحيحة --}}
                                    <td class="text-center">{{ number_format((int) $b->quantity) }}</td>
                                    <td class="text-center">{{ number_format((int) $b->quantity_in_basic_unit) }}</td>

                                    <td>{{ $b->batch_no ?: '—' }}</td>

                                    <td>
                                        @php
                                            $exp = $b->expire_date
                                                ? \Illuminate\Support\Carbon::parse($b->expire_date)->format('Y-m-d')
                                                : '—';
                                        @endphp
                                        {{ $exp }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        لا توجد بيانات مطابقة للفلاتر الحالية
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    {{ $balances->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
