{{-- resources/views/livewire/inventory/warehouses/show.blade.php --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css"/>

@php
    $locale = app()->getLocale() ?: 'ar';

    // اسم المخزن حسب اللغة
    $wArr   = is_array($wh->name ?? null) ? $wh->name : (json_decode($wh->name ?? '', true) ?: []);
    $wName  = $wArr ? ($wArr[$locale] ?? ($wArr['ar'] ?? ($wArr['en'] ?? ''))) : (string)($wh->name ?? '');

    // النوع والحالة
    $typeLabel   = $wh->warehouse_type === 'sub' ? __('pos.sub') : __('pos.main');
    $statusLabel = ($wh->status ?? 'active') === 'active' ? __('pos.active') : __('pos.inactive');

    // أرقام كلية
    $catsCount = is_countable($categoryLabels ?? []) ? count($categoryLabels ?? []) : 0;
    $prodsCount = ($products ?? collect()) instanceof \Illuminate\Support\Collection
        ? ($products ?? collect())->count()
        : (is_countable($products ?? []) ? count($products ?? []) : 0);
@endphp

<style>
    :root{
        --bg:#f7fafc;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
        --radius:16px;--shadow:0 1px 3px rgba(0,0,0,.06);--shadow-md:0 8px 24px rgba(15,23,42,.06);
        --sky:#0ea5e9;--sky-600:#0284c7;--success:#16a34a;--danger:#ef4444
    }
    *{box-sizing:border-box}
    .hero{position:relative;border-radius:18px;overflow:hidden;margin:6px 0 12px;border:1px solid var(--border);
          background:radial-gradient(900px 420px at 120% -30%, rgba(255,255,255,.35) 0%, transparent 70%),
                     linear-gradient(135deg, var(--sky) 0%, var(--sky-600) 100%);color:#fff;box-shadow:var(--shadow-md)}
    .hero-inner{display:flex;align-items:center;justify-content:space-between;padding:12px 16px}
    .hero-title{display:flex;align-items:center;gap:10px}
    .hero-title i{background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.25);width:40px;height:40px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center}
    .hero h1{margin:0;font-size:1.05rem;font-weight:900}
    .hero-sub{opacity:.95;font-size:.8rem;margin-top:2px}
    .chip{display:inline-flex;align-items:center;gap:.35rem;border-radius:999px;padding:.32rem .7rem;font-size:.78rem;border:1px solid rgba(255,255,255,.22);background:rgba(255,255,255,.15);backdrop-filter:blur(4px)}
    .chip.success{background:rgba(22,163,74,.18);border-color:rgba(22,163,74,.35)}
    .chip.gray{background:rgba(255,255,255,.12)}
    .btn-ghost{background:#fff;border:1px solid var(--border);color:#111827;border-radius:10px;padding:.45rem .9rem;font-weight:700}
    .btn-primary{background:#fff;color:#0b1220;border:none;border-radius:10px;padding:.45rem .9rem;font-weight:800}
    .btn-ghost:hover{border-color:#dbeafe;background:#f8fbff}
    .section{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:12px;margin-bottom:10px}
    .section h6{font-weight:900;font-size:.92rem;margin:0 0 10px;display:flex;align-items:center;gap:6px}
    .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
    .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
    @media(max-width:992px){.grid-4{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:576px){.grid-2,.grid-4{grid-template-columns:1fr}}
    .meta{border:1px dashed var(--border);border-radius:12px;padding:10px;background:#fcfdff}
    .meta .label{color:var(--muted);font-size:.8rem}
    .meta .value{font-weight:800}
    .chips{display:flex;gap:8px;flex-wrap:wrap}
    .pill{padding:.25rem .6rem;border-radius:999px;background:#f8fafc;border:1px solid var(--border);font-size:.78rem;color:#334155}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{padding:.55rem;border-top:1px solid var(--border)}
    .table thead th{background:#f8fafc;font-weight:800}
    .ok{color:#16a34a}.no{color:#9ca3af}
    .products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px}
    .product-card{border:1px solid var(--border);border-radius:14px;background:#fff;display:flex;flex-direction:column;overflow:hidden;box-shadow:var(--shadow)}
    .p-body{padding:10px}
    .p-title{font-weight:900;margin:0 0 4px}
    .p-meta{display:flex;gap:8px;flex-wrap:wrap;color:#64748b;font-size:.8rem}
    .empty{border:1px dashed var(--border);border-radius:12px;padding:14px;text-align:center;color:#64748b}
    @media print { .btn-ghost,.btn-primary{display:none} }
</style>
    @can('inventory.warehouses.view')

{{-- HERO --}}
<div class="hero">
    <div class="hero-inner">
        <div class="hero-title">
            <i class="mdi mdi-warehouse"></i>
            <div>
                <h1>{{ $wName ?: '—' }}</h1>
                <div class="hero-sub">
                    {{ $wh->code }} • {{ $branchLabel ?: __('pos.wh.no_branch') }}
                </div>
            </div>
        </div>
        <div class="chips">
            <span class="chip {{ ($wh->status ?? 'active') === 'active' ? 'success' : '' }}">
                <i class="mdi mdi-circle-small"></i>{{ $statusLabel }}
            </span>
            <span class="chip gray"><i class="mdi mdi-office-building"></i>{{ $typeLabel }}</span>
            <span class="chip gray"><i class="mdi mdi-shape-outline"></i>{{ $catsCount }} {{ __('pos.wh.sections') }}</span>
            <span class="chip gray"><i class="mdi mdi-package-variant-closed"></i>{{ $prodsCount }} {{ __('pos.wh.products') }}</span>
            <a href="{{ route('inventory.warehouses.index') }}" class="btn-ghost"><i class="mdi mdi-arrow-left"></i> {{ __('pos.wh.btn_back') }}</a>
            @if (Route::has('inventory.warehouses.edit'))
                <a href="{{ route('inventory.warehouses.edit', $wh->id) }}" class="btn-primary"><i class="mdi mdi-pencil-outline"></i> {{ __('pos.wh.btn_edit') }}</a>
            @endif
        </div>
    </div>
</div>

{{-- 1) بيانات المخزن --}}
<div class="section">
    <h6><i class="mdi mdi-information-outline"></i> {{ __('pos.basic_info') }}</h6>
    <div class="grid-4">
        <div class="meta">
            <div class="label">{{ __('pos.code') }}</div>
            <div class="value">{{ $wh->code }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.branch') }}</div>
            <div class="value">{{ $branchLabel ?: '—' }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.status') }}</div>
            <div class="value">{{ $statusLabel }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.warehouse_type') }}</div>
            <div class="value">{{ $typeLabel }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.country') }}</div>
            <div class="value">{{ $address['country'] ? (is_array($address['country']) ? ($address['country'][$locale] ?? ($address['country']['ar'] ?? ($address['country']['en'] ?? ''))) : (is_array(json_decode($address['country'] ?? '', true)) ? (json_decode($address['country'], true)[$locale] ?? '') : $address['country'])) : '—' }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.governorate') }}</div>
            <div class="value">{{ $address['governorate'] ? (is_array($address['governorate']) ? ($address['governorate'][$locale] ?? ($address['governorate']['ar'] ?? ($address['governorate']['en'] ?? ''))) : (is_array(json_decode($address['governorate'] ?? '', true)) ? (json_decode($address['governorate'], true)[$locale] ?? '') : $address['governorate'])) : '—' }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.city') }}</div>
            <div class="value">{{ $address['city'] ? (is_array($address['city']) ? ($address['city'][$locale] ?? ($address['city']['ar'] ?? ($address['city']['en'] ?? ''))) : (is_array(json_decode($address['city'] ?? '', true)) ? (json_decode($address['city'], true)[$locale] ?? '') : $address['city'])) : '—' }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.area') }}</div>
            <div class="value">{{ $address['area'] ? (is_array($address['area']) ? ($address['area'][$locale] ?? ($address['area']['ar'] ?? ($address['area']['en'] ?? ''))) : (is_array(json_decode($address['area'] ?? '', true)) ? (json_decode($address['area'], true)[$locale] ?? '') : $address['area'])) : '—' }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.created_at') }}</div>
            <div class="value">{{ optional($wh->created_at)->format('Y-m-d H:i') ?: '—' }}</div>
        </div>

        <div class="meta">
            <div class="label">{{ __('pos.updated_at') }}</div>
            <div class="value">{{ optional($wh->updated_at)->format('Y-m-d H:i') ?: '—' }}</div>
        </div>
    </div>
</div>

{{-- 2) مسؤولو المخزن + الصلاحيات --}}
<div class="section">
    <h6><i class="mdi mdi-account-multiple-outline"></i> {{ __('pos.warehouse_managers') }}</h6>
    @if(($managers ?? collect())->count())
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('pos.user') }}</th>
                        <th class="text-center">{{ __('pos.primary_keeper') }}</th>
                        <th class="text-center">{{ __('pos.issue') }}</th>
                        <th class="text-center">{{ __('pos.receive') }}</th>
                        <th class="text-center">{{ __('pos.adjust') }}</th>
                        <th class="text-center">{{ __('pos.report') }}</th>
                        <th class="text-center">{{ __('pos.status') }}</th>
                        <th>{{ __('pos.notes') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($managers as $m)
                        <tr>
                            <td>{{ $m->user_name }}</td>
                            <td class="text-center">{!! !empty($m->is_primary) ? '<i class="mdi mdi-check-circle ok"></i>' : '<i class="mdi mdi-close-circle no"></i>' !!}</td>
                            <td class="text-center">{!! !empty($m->can_issue) ? '<i class="mdi mdi-check-circle ok"></i>' : '<i class="mdi mdi-close-circle no"></i>' !!}</td>
                            <td class="text-center">{!! !empty($m->can_receive) ? '<i class="mdi mdi-check-circle ok"></i>' : '<i class="mdi mdi-close-circle no"></i>' !!}</td>
                            <td class="text-center">{!! !empty($m->can_adjust) ? '<i class="mdi mdi-check-circle ok"></i>' : '<i class="mdi mdi-close-circle no"></i>' !!}</td>
                            <td class="text-center">{!! !empty($m->can_report) ? '<i class="mdi mdi-check-circle ok"></i>' : '<i class="mdi mdi-close-circle no"></i>' !!}</td>
                            <td class="text-center">
                                <span class="pill">{{ ($m->status ?? 'active') === 'active' ? __('pos.active') : __('pos.inactive') }}</span>
                            </td>
                            <td>{{ $m->notes ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty">{{ __('pos.no_data') }}</div>
    @endif
</div>

{{-- 3) الأقسام --}}
<div class="section">
    <h6><i class="mdi mdi-shape-outline"></i> {{ __('pos.categories') }}</h6>
    @if(is_countable($categoryLabels ?? []) && count($categoryLabels ?? []))
        <div class="chips">
            @foreach($categoryLabels as $lbl)
                <span class="pill">{{ $lbl }}</span>
            @endforeach
        </div>
    @else
        <div class="empty">{{ __('pos.no_data') }}</div>
    @endif
</div>
{{-- ===== PRODUCTS (with image) ===== --}}
<style>
    .products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px}
    .product-card{border:1px solid var(--border);border-radius:14px;background:#fff;overflow:hidden;box-shadow:var(--shadow)}
    .thumb{height:160px;background:linear-gradient(135deg,#eef7ff,#e6f6ff);display:flex;align-items:center;justify-content:center;position:relative}
    .thumb img{width:100%;height:100%;object-fit:cover}
    .cat-badge{position:absolute;top:8px;left:8px;background:#fff;border:1px solid var(--border);border-radius:999px;padding:.2rem .5rem;font-size:.75rem;color:#475569}
    .p-body{padding:10px}
    .p-title{font-weight:900;margin-bottom:4px}
    .p-meta{display:flex;gap:8px;flex-wrap:wrap;color:#64748b;font-size:.8rem}
    .pill{padding:.25rem .6rem;border-radius:999px;background:#f8fafc;border:1px solid var(--border);font-size:.75rem;color:#334155}
    .empty{border:1px dashed var(--border);border-radius:12px;padding:14px;text-align:center;color:#64748b}
</style>

<div class="section">
    <h6><i class="mdi mdi-package-variant-closed"></i> {{ __('pos.products') }}</h6>

    @if(($products ?? collect()) instanceof \Illuminate\Support\Collection && ($products ?? collect())->isNotEmpty())
        <div class="products-grid">
            @foreach($products as $p)
                @php
                    // عنوان المنتج
                    $title = $p->label
                        ?? (is_array($p->name ?? null) ? ($p->name[$locale] ?? reset($p->name)) : (string)($p->name ?? ''));

                    // تحديد رابط الصورة: يدعم مسار نسبي (storage) أو رابط كامل http(s)
                    $img = $p->image_url ?? $p->image_path ?? null;
                    if ($img && !preg_match('~^https?://~i', $img)) {
                        $img = asset('attachments/'.$img); // تأكد إن عندك storage:link
                    }
                @endphp

                <div class="product-card">
                    <div class="thumb">
                        @if($img)
                            <img src="{{ $img }}" alt="{{ $title }}" loading="lazy">
                        @else
                            <i class="mdi mdi-image-off-outline" style="font-size:42px;opacity:.35"></i>
                        @endif

                        @if(!empty($p->category_label))
                            <span class="cat-badge">{{ $p->category_label }}</span>
                        @endif
                    </div>

                    <div class="p-body">
                        <div class="p-title">{{ $title ?: '—' }}</div>
                        <div class="p-meta">
                            @if(!empty($p->code)) <span class="pill">{{ $p->code }}</span> @endif
                            @if(!empty($p->unit_key)) <span class="pill">{{ $p->unit_key }}</span> @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty">{{ __('pos.no_data') }}</div>
    @endif
</div>
@endcan
