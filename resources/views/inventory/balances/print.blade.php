<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>طباعة رصيد المخزون</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
:root{
  --brand:#1a5490; --brand2:#0d2f53; --line:#e9edf3; --soft:#f8fafc; --txt:#0f172a;
}
*{box-sizing:border-box}
body{font-family:Tahoma,Arial; color:var(--txt); margin:16px; background:#fff}
.header{
  display:flex; justify-content:space-between; align-items:center;
  padding:14px 16px; background:linear-gradient(135deg,var(--brand),var(--brand2));
  color:#fff; border-radius:14px;
}
.header h3{margin:0; font-size:18px; font-weight:800; letter-spacing:.3px}
.sub{font-size:12px; opacity:.9}

.toolbar{
  display:flex; gap:8px; align-items:center; margin:10px 0 0;
}
.btn{
  border:1px solid var(--line); background:#fff; padding:8px 14px; border-radius:999px;
  font-size:13px; cursor:pointer; box-shadow:0 2px 8px rgba(0,0,0,.04);
}
.btn-primary{ background:var(--brand); color:#fff; border-color:transparent }
.btn:active{transform:translateY(1px)}
.badge{display:inline-block;background:#eef6ff;color:#1b4b91;padding:2px 8px;border-radius:999px;font-size:11px;border:1px solid #dbe7fb}

.chips{display:flex;flex-wrap:wrap;gap:6px;margin:12px 0 0}
.chip{background:#f1f5f9;border:1px solid #e2e8f0;border-radius:999px;padding:2px 8px;font-size:12px}
.chip-title{background:#e0f2fe;border-color:#bae6fd;font-weight:bold}

.table-wrap{margin-top:12px}
table{width:100%; border-collapse:separate; border-spacing:0; font-size:13px}
thead th{
  background:linear-gradient(135deg,#f7fbff,#eef4fb);
  color:#093a74; text-align:right; padding:10px 8px; position:sticky; top:0; z-index:1;
  border-bottom:1px solid var(--line);
}
tbody td{padding:8px; border-bottom:1px solid var(--line); background:#fff}
tbody tr:nth-child(even) td{background:#fcfdff}
td.num{text-align:center}
td.right{ text-align:right }
.small{font-size:11px; color:#64748b}

.footer{
  display:flex; gap:16px; align-items:center; justify-content:flex-start;
  margin-top:10px; font-size:12px; color:#475569;
}
.footer .k{background:#f8fafc;border:1px solid var(--line);border-radius:10px;padding:6px 10px}

@page{size:A4 portrait; margin:14mm}
@media print{
  .toolbar{display:none !important}
  .header{border-radius:0}
}
</style>
<script>
function doPrint(){ window.print(); }
function toggleOrientation(cb){
  const css = document.getElementById('page-orientation') || (() => {
    const s = document.createElement('style'); s.id='page-orientation'; document.head.appendChild(s); return s;
  })();
  css.innerHTML = cb.checked
    ? '@page{size:A4 landscape;margin:12mm}'
    : '@page{size:A4 portrait;margin:14mm}';
}
</script>
</head>
<body>

<div class="header">
  <div>
    <h3>{{ __('inv_balance.print_title') }}</h3>
    <div class="sub">{{ __('inv_balance.print_subtitle') }}</div>

    {{-- فلاتر التقرير --}}
    <div class="chips">
      @foreach(($filters ?? []) as $k=>$v)
        @if($v!=='')
          <span class="chip">{{ $k }}: {{ $v }}</span>
        @endif
      @endforeach
    </div>

    {{-- الصلاحيات --}}
    @if(!empty($permissions))
      <div class="chips">
        <span class="chip chip-title">{{ __('inv_balance.perm_title') }}</span>
        @foreach($permissions as $label)
          <span class="chip">{{ $label }}</span>
        @endforeach
      </div>
    @endif
  </div>

  <div class="toolbar">
    <label class="small" style="color:#e2e8f0;">
      <input type="checkbox" onchange="toggleOrientation(this)">
      {{ __('inv_balance.print_landscape_toggle') }}
    </label>

    <button class="btn btn-primary" onclick="doPrint()">
      🖨️ {{ __('inv_balance.btn_print') }}
    </button>
  </div>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th style="width:60px">#</th>
        <th>{{ __('inv_balance.col_warehouse') }}</th>
        <th>{{ __('inv_balance.col_product') }}</th>
        <th style="width:120px">code</th>
        <th style="width:140px">{{ __('inv_balance.col_unit') }}</th>
        <th class="num" style="width:140px">{{ __('inv_balance.col_qty') }}</th>
        <th class="num" style="width:170px">{{ __('inv_balance.col_qty_bu') }}</th>
        <th style="width:140px">{{ __('inv_balance.col_batch') }}</th>
        <th style="width:140px">{{ __('inv_balance.col_expiry') }}</th>
      </tr>
    </thead>
    <tbody>
      @php $sumQty=0; $sumBU=0; @endphp
      @foreach($rows as $i=>$b)
        @php
          $sumQty += (float)($b->quantity ?? 0);
          $sumBU  += (float)($b->quantity ?? 0); // الرصيد مخزّن بالوحدة الأساسية

          $rawExpire = $b->expiry_date ?? $b->expire_date ?? null;
          $expDate   = $rawExpire ? \Illuminate\Support\Carbon::parse($rawExpire)->format('Y-m-d') : '—';
        @endphp
        <tr>
          <td class="num">{{ $i+1 }}</td>
          <td class="right">{{ $b->warehouse->name ?? '—' }}</td>
          <td class="right">
            {{ $b->product?->name_ar ?: ($b->product?->name_en ?? '—') }}
            @if(!empty($b->product->code))
              <span class="badge">{{ $b->product->code }}</span>
            @endif
          </td>
          <td class="right">{{ $b->product->code ?? '—' }}</td>
          <td class="right">{{ $b->unit->name ?? '—' }}</td>
          <td class="num">{{ number_format((float)($b->quantity ?? 0), 4) }}</td>
          <td class="num">{{ number_format((float)($b->quantity ?? 0), 4) }}</td>
          <td class="right">{{ $b->batch_no ?: '—' }}</td>
          <td class="right">{{ $expDate }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="footer">
  <div class="k">{{ __('inv_balance.footer_rows') }} <strong>{{ count($rows) }}</strong></div>
  <div class="k">{{ __('inv_balance.footer_sum_qty') }} <strong>{{ number_format($sumQty,4) }}</strong></div>
  <div class="k">{{ __('inv_balance.footer_sum_bu') }} <strong>{{ number_format($sumBU,4) }}</strong></div>
  <div class="k small">{{ __('inv_balance.footer_printed_at') }} {{ now()->format('Y-m-d H:i') }}</div>
</div>

</body>
</html>
