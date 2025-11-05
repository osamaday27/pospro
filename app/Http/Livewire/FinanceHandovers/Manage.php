<?php

namespace App\Http\Livewire\FinanceHandovers;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

// Models
use App\models\finance\finance_handover as Handover;
use App\models\finance\finance_settings as Settings;
use App\User;

class Manage extends Component
{
    public $handover_id;

    // من ← إلى
    public $from_finance_settings_id = null;
    public $to_finance_settings_id   = null;

    // تاريخ
    public $handover_date;

    // مبالغ
    public $amount_expected = 0;
    public $amount_counted  = 0;

    // حالة + رقم + ملاحظات
    public $status = 'draft';
    public $doc_no;
    public $notes = ['ar' => '', 'en' => ''];

    // مطابق لجدولك
    public $delivered_by = null;   // users.id
    public $received_by  = null;   // users.id

    // توافق قديم
    public $finance_settings_id = null;

    // قوائم
    public $cashboxes;
    public $users;

    // رصيد الخزنة
    public float $ownBalance = 0.0;

    protected $rules = [
        'from_finance_settings_id' => 'required|integer|different:to_finance_settings_id',
        'to_finance_settings_id'   => 'required|integer',
        'handover_date'            => 'required|date',
        'amount_expected'          => 'nullable|numeric|min:0',
        'amount_counted'           => 'required|numeric|min:0',
        'status'                   => 'required|in:draft,submitted,received,rejected',
        'doc_no'                   => 'nullable|string|max:50',
        'notes.ar'                 => 'nullable|string|max:1000',
        'notes.en'                 => 'nullable|string|max:1000',
        'delivered_by'             => 'nullable|integer|exists:users,id',
        'received_by'              => 'nullable|integer|exists:users,id',
    ];

    /* ---------- Helper: خريطة الأعمدة (لو موجودة) ---------- */
    private function handoversColumnMap(): array
    {
        $t = 'finance_handovers';
        if (Schema::hasColumn($t, 'source_finance_settings_id') && Schema::hasColumn($t, 'target_finance_settings_id')) {
            return ['src' => 'source_finance_settings_id', 'dst' => 'target_finance_settings_id'];
        }
        if (Schema::hasColumn($t, 'from_finance_settings_id') && Schema::hasColumn($t, 'to_finance_settings_id')) {
            return ['src' => 'from_finance_settings_id', 'dst' => 'to_finance_settings_id'];
        }
        // جدولك الحالي: عمود واحد finance_settings_id
        return ['src' => 'finance_settings_id', 'dst' => 'finance_settings_id'];
    }

    /* ---------- Helper: فلترة الأعمدة حسب الجدول ---------- */
    private function filterByExistingColumns(string $table, array $payload): array
    {
        $keep = [];
        foreach ($payload as $k => $v) {
            if (Schema::hasColumn($table, $k)) {
                $keep[$k] = $v;
            }
        }
        return $keep;
    }

    /* ---------- رصيد الخزنة ---------- */
    private function getSettingsOwnBalance(int $cashboxId): ?float
    {
        $t = 'finance_settings';
        if (!Schema::hasTable($t)) return null;

        foreach (['current_balance','balance','opening_balance','initial_balance'] as $c) {
            if (Schema::hasColumn($t, $c)) {
                return (float) (DB::table($t)->where('id',$cashboxId)->value($c) ?? 0);
            }
        }
        return null;
    }

    private function getOwnBalanceFromMovements(int $cashboxId): float
    {
        $opening = 0.0;
        if (Schema::hasTable('finance_settings')) {
            foreach (['opening_balance','initial_balance'] as $c) {
                if (Schema::hasColumn('finance_settings',$c)) {
                    $opening = (float) (DB::table('finance_settings')->where('id',$cashboxId)->value($c) ?? 0);
                    break;
                }
            }
        }

        $table = null;
        foreach (['finance_movements','fin_movements','movements'] as $t) {
            if (Schema::hasTable($t)) { $table = $t; break; }
        }
        if (!$table) return round($opening,2);

        $fsCol     = Schema::hasColumn($table,'finance_settings_id') ? 'finance_settings_id' : (Schema::hasColumn($table,'cashbox_id') ? 'cashbox_id' : 'finance_settings_id');
        $amountCol = Schema::hasColumn($table,'amount') ? 'amount' : (Schema::hasColumn($table,'amount_total') ? 'amount_total' : 'amount');
        $hasDir    = Schema::hasColumn($table,'direction');
        $hasStat   = Schema::hasColumn($table,'status');

        $base = DB::table($table)->whereNull('deleted_at')->where($fsCol,$cashboxId);
        if ($hasStat) $base->where('status','posted');

        $sumIn  = (float) (clone $base)->when($hasDir, fn($q)=>$q->where('direction','in' ))->selectRaw("COALESCE(SUM(COALESCE($amountCol,0)),0) s")->value('s');
        $sumOut = (float) (clone $base)->when($hasDir, fn($q)=>$q->where('direction','out'))->selectRaw("COALESCE(SUM(COALESCE($amountCol,0)),0) s")->value('s');

        return round($opening + $sumIn - $sumOut, 2);
    }

    private function refreshOwnBalance(): void
    {
        $id = (int) ($this->from_finance_settings_id ?? 0);
        if (!$id) { $this->ownBalance = 0.0; return; }

        $direct = $this->getSettingsOwnBalance($id);
        $this->ownBalance = ($direct !== null) ? (float) $direct : $this->getOwnBalanceFromMovements($id);

        // نملأ المتوقع تلقائيًا
        $this->amount_expected = (float) $this->ownBalance;
    }

    /* ---------- Livewire Hooks ---------- */
    public function updatedFromFinanceSettingsId($v): void { $this->refreshOwnBalance(); }
    public function updatedToFinanceSettingsId($v): void   { $this->finance_settings_id = $v; }

    public function swapCashboxes(): void
    {
        [$this->from_finance_settings_id, $this->to_finance_settings_id] =
            [$this->to_finance_settings_id, $this->from_finance_settings_id];
        $this->updatedToFinanceSettingsId($this->to_finance_settings_id);
        $this->refreshOwnBalance();
    }

    public function mount($id = null)
    {
        $this->cashboxes     = Settings::select('id','name','currency_id')->orderBy('id')->get();
        $this->users         = User::orderBy('name')->get();
        $this->handover_date = now()->toDateString();

        if ($id) {
            $this->handover_id = $id;
            $row = Handover::findOrFail($id);
            $map = $this->handoversColumnMap();

            $this->from_finance_settings_id = $row->{$map['src']} ?? null;
            $this->to_finance_settings_id   = $row->{$map['dst']} ?? null;

            $this->handover_date   = optional($row->handover_date)?->format('Y-m-d') ?? $this->handover_date;
            $this->amount_expected = (float) ($row->amount_expected ?? 0);
            $this->amount_counted  = (float) ($row->amount_counted  ?? 0);
            $this->status          = $row->status ?? 'draft';
            $this->doc_no          = $row->doc_no ?? null;
            $this->notes           = $row->getTranslations('notes') ?: $this->notes;

            // مطابق لجدولك
            $this->delivered_by    = $row->delivered_by ?? null;
            $this->received_by     = $row->received_by  ?? null;

            $this->finance_settings_id = $row->finance_settings_id ?? $this->to_finance_settings_id;
        } else {
            $this->finance_settings_id = $this->to_finance_settings_id;
        }

        $this->refreshOwnBalance();
        if (!$id && $this->amount_expected == 0) {
            $this->amount_expected = (float) $this->ownBalance;
        }
    }

    /* ---------- Accessor: الفرق الصحيح ---------- */
    public function getDifferenceProperty(): float
    {
        return round((float)($this->amount_counted ?? 0) - (float)($this->amount_expected ?? 0), 2);
    }

    /* ---------- Save ---------- */
    public function save()
    {
        $this->validate();

        $map = $this->handoversColumnMap();

        $payload = [
            // خريطة الأعمدة (قد تُسقِط على finance_settings_id)
            $map['src']              => $this->from_finance_settings_id,
            $map['dst']              => $this->to_finance_settings_id,

            'handover_date'          => $this->handover_date ? Carbon::parse($this->handover_date)->startOfDay() : null,
            'amount_expected'        => $this->amount_expected ?: 0,
            'amount_counted'         => $this->amount_counted  ?: 0,
            'difference'             => $this->difference,
            'status'                 => $this->status,
            'doc_no'                 => $this->doc_no,
            'notes'                  => $this->notes,

            // توافق قديم
            'finance_settings_id'    => $this->to_finance_settings_id,

            // أعمدة جدولك الفعلية
            'delivered_by'           => $this->delivered_by,
            'received_by'            => $this->received_by,
            'updated_by'             => Auth::id(),
        ];

        // ⚠️ هنا بنرشّح الأعمدة الموجودة فقط لتجنّب خطأ Unknown column
        $payload = $this->filterByExistingColumns('finance_handovers', $payload);

        if ($this->handover_id) {
            Handover::findOrFail($this->handover_id)->update($payload);
        } else {
            $payload['created_by'] = Auth::id();
            $row = Handover::create($payload);
            $this->handover_id = $row->id;
        }

        session()->flash('success', __('pos.msg_saved') ?? 'تم الحفظ بنجاح.');
        return redirect()->route('finance.handovers');
    }

    public function render()
    {
        return view('livewire.finance-handovers.manage', [
            'cashboxes'  => $this->cashboxes,
            'users'      => $this->users,
            'ownBalance' => $this->ownBalance,
            'difference' => $this->difference,
        ]);
    }
}
