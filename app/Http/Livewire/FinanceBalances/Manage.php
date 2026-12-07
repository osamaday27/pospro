<?php

namespace App\Http\Livewire\FinanceBalances;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\models\finance\finance_settings as Settings;
use App\models\finance\finance_movement as Movement;
use App\models\currencies\currencies as Currency;

class Manage extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\SanitizesListing;
    use AppHttpivewireconcernssanitizeslisting;

    protected $paginationTheme = 'bootstrap';

    // فلاتر
    public string $cashbox_id = 'all'; // all | id
    public ?string $date_from = null;
    public ?string $date_to   = null;
    public string $direction  = 'all'; // all | in | out
    public int $perPage       = 10;

    // فرز الجدول
    public string $sortField = 'movement_date';
    public string $sortDirection = 'desc';

    public function updated($field)
    {
        if (in_array($field, ['cashbox_id','date_from','date_to','direction','perPage'])) {
            $this->resetPage();
        }
    }

    public function setSort($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    /* ====== Helpers للحسابات ====== */

    /** إجماليات (داخل/خارج) لفترة */
    private function periodSums(int $cashboxId, ?string $from, ?string $to): array
    {
        $row = Movement::query()
            ->where('finance_settings_id', $cashboxId)
            ->when($from, fn($q)=>$q->whereDate('movement_date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('movement_date','<=',$to))
            ->selectRaw("
                SUM(CASE WHEN direction='in'  THEN amount ELSE 0 END) AS tin,
                SUM(CASE WHEN direction='out' THEN amount ELSE 0 END) AS tout
            ")->first();

        $tin  = (float)($row->tin  ?? 0);
        $tout = (float)($row->tout ?? 0);
        return ['in'=>$tin, 'out'=>$tout, 'net'=>$tin - $tout];
    }

    /** رصيد افتتاحي حتى ما قبل تاريخ from */
    private function openingSum(int $cashboxId, ?string $from): float
    {
        if (!$from) return 0.0;

        $row = Movement::query()
            ->where('finance_settings_id', $cashboxId)
            ->whereDate('movement_date','<',$from)
            ->selectRaw("
                SUM(CASE WHEN direction='in'  THEN amount ELSE 0 END) -
                SUM(CASE WHEN direction='out' THEN amount ELSE 0 END) AS openbal
            ")->first();

        return (float)($row->openbal ?? 0);
    }

    /** تفصيل بالعملة داخل الفترة (لو عندك أكثر من عملة) */
    private function currencyBreakdown(int $cashboxId, ?string $from, ?string $to): array
    {
        $items = Movement::query()
            ->where('finance_settings_id', $cashboxId)
            ->when($from, fn($q)=>$q->whereDate('movement_date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('movement_date','<=',$to))
            ->groupBy('currency_id')
            ->selectRaw("
                currency_id,
                SUM(CASE WHEN direction='in'  THEN amount ELSE 0 END) AS tin,
                SUM(CASE WHEN direction='out' THEN amount ELSE 0 END) AS tout
            ")->get();

        // labels جاهزة
        $currMap = Currency::query()->get()->keyBy('id');

        return $items->map(function($x) use ($currMap) {
            $c = $currMap->get($x->currency_id);
            $label = $c ? $this->buildCurrencyLabel($c) : trans_or('pos.currency', 'العملة');
            return [
                'currency_id' => $x->currency_id,
                'label'       => $label,
                'in'          => (float)$x->tin,
                'out'         => (float)$x->tout,
                'net'         => (float)$x->tin - (float)$x->tout,
            ];
        })->values()->all();
    }

    private function buildCurrencyLabel($c): string
    {
        $locale = app()->getLocale();
        $name = null;

        if (method_exists($c, 'getTranslation')) {
            try {
                $name = $c->getTranslation('name', $locale) ?: $c->getTranslation('name', $locale==='ar'?'en':'ar');
            } catch (\Throwable $e) {}
        }
        if (!$name) {
            $raw = $c->name ?? null;
            if (is_array($raw)) $name = $raw[$locale] ?? (reset($raw) ?: '');
            else $name = $raw ?: '';
        }

        $label = $c->code;
        if (!empty($c->symbol)) $label .= " ({$c->symbol})";
        if (!empty($name))      $label .= " — {$name}";
        return $label;
    }

    /* ====== بيانات الجدول عند اختيار خزنة ====== */
    public function getRowsProperty()
    {
        if ($this->cashbox_id === 'all') {
            return collect(); // لا جدول في وضع "كل الخزائن"
        }

        $q = Movement::query()
            ->with(['cashbox'])
            ->where('finance_settings_id', (int)$this->cashbox_id)
            ->when($this->date_from, fn($qq)=>$qq->whereDate('movement_date','>=',$this->date_from))
            ->when($this->date_to,   fn($qq)=>$qq->whereDate('movement_date','<=',$this->date_to))
            ->when(in_array($this->direction,['in','out']), fn($qq)=>$qq->where('direction',$this->direction));

        $q->orderBy($this->sortField, $this->sortDirection);

        return $q->paginate($this->perPage);
    }

    /* ====== KPIs ====== */
    public function getKpisProperty(): array
    {
        // عند اختيار خزنة محددة نُظهر KPIs تفصيلية
        if ($this->cashbox_id !== 'all') {
            $id = (int)$this->cashbox_id;
            $open = $this->openingSum($id, $this->date_from);
            $period = $this->periodSums($id, $this->date_from, $this->date_to);
            $close  = $open + $period['net'];

            return [
                'opening' => $open,
                'in'      => $period['in'],
                'out'     => $period['out'],
                'net'     => $period['net'],
                'closing' => $close,
                'by_currency' => $this->currencyBreakdown($id, $this->date_from, $this->date_to),
            ];
        }

        // وضع كل الخزائن: نجهز كروت لكل خزينة
        $cards = [];
        $cashboxes = Settings::orderBy('id')->get(['id','name']);
        foreach ($cashboxes as $cb) {
            $id = (int)$cb->id;
            $period = $this->periodSums($id, $this->date_from, $this->date_to);
            $open   = $this->openingSum($id, $this->date_from);
            $close  = $open + $period['net'];
            $cards[] = [
                'id'      => $id,
                'name'    => $cb->getTranslation('name', app()->getLocale()) ?: $cb->getTranslation('name', app()->getLocale()==='ar'?'en':'ar'),
                'opening' => $open,
                'in'      => $period['in'],
                'out'     => $period['out'],
                'net'     => $period['net'],
                'closing' => $close,
            ];
        }
        return ['cards' => $cards];
    }

    public function render()
    {
        return view('livewire.finance-balances.manage', [
            'cashboxes' => Settings::orderBy('id')->get(['id','name']),
            'rows'      => $this->rows,     // جدول الحركات عند اختيار خزنة
            'kpis'      => $this->kpis,     // بيانات الكروت
        ]);
    }
}
