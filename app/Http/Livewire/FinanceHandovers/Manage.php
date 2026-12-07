<?php

namespace App\Http\Livewire\FinanceHandovers;

use App\models\finance\finance_handover as Handover;
use App\models\finance\finance_settings as Settings;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Manage extends Component
{
    public $handover_id;

    // خزائن
    public $from_finance_settings_id;

    public $to_finance_settings_id;

    // بيانات أساسية
    public $handover_date;

    public $amount_expected = 0;

    public $amount_counted = 0;

    public $status = 'draft';

    public $doc_no;

    public $notes = ['ar' => '', 'en' => ''];

    // أعمدة جدولك الفعلية
    public $delivered_by = null;   // موجود في الجدول

    public $received_by = null;   // موجود في الجدول

    public $finance_settings_id;   // موجود في الجدول

    // مصادر
    public $cashboxes;

    public $users;

    // رصيد “من” لعرضه
    public float $ownBalance = 0.0;

    protected $rules = [
        'from_finance_settings_id' => 'required|integer|different:to_finance_settings_id',
        'to_finance_settings_id' => 'required|integer',
        'handover_date' => 'required|date',
        'amount_expected' => 'nullable|numeric|min:0',
        'amount_counted' => 'required|numeric|min:0',
        'status' => 'required|in:draft,submitted,received,rejected',
        'doc_no' => 'nullable|string|max:50',
        'notes.ar' => 'nullable|string|max:1000',
        'notes.en' => 'nullable|string|max:1000',
        // موجودة فعلًا في الجدول
        'delivered_by' => 'nullable|integer|exists:users,id',
        'received_by' => 'nullable|integer|exists:users,id',
    ];

    /* ---------- Helpers ---------- */

    /** فلتر يسمح فقط بالأعمدة الموجودة فعليًا بالجدول */
    private function filterByExistingColumns(string $table, array $payload): array
    {
        $cols = Schema::getColumnListing($table);

        return array_intersect_key($payload, array_flip($cols));
    }

    private function getSettingsOwnBalance(int $cashboxId): ?float
    {
        $t = 'finance_settings';
        if (! Schema::hasTable($t)) {
            return null;
        }
        foreach (['current_balance', 'balance', 'opening_balance', 'initial_balance'] as $c) {
            if (Schema::hasColumn($t, $c)) {
                return (float) (DB::table($t)->where('id', $cashboxId)->value($c) ?? 0);
            }
        }

        return null;
    }

    private function movementsMap(): array
    {
        $candidates = ['finance_movements', 'fin_movements', 'movements'];
        $table = null;
        foreach ($candidates as $t) {
            if (Schema::hasTable($t)) {
                $table = $t;
                break;
            }
        }
        if (! $table) {
            return ['table' => null, 'fs_col' => 'finance_settings_id', 'amount' => 'amount', 'direction' => null, 'status' => null];
        }

        $fsCol = Schema::hasColumn($table, 'finance_settings_id') ? 'finance_settings_id' : (Schema::hasColumn($table, 'cashbox_id') ? 'cashbox_id' : 'finance_settings_id');
        $amount = Schema::hasColumn($table, 'amount') ? 'amount' : (Schema::hasColumn($table, 'amount_total') ? 'amount_total' : 'amount');
        $direction = Schema::hasColumn($table, 'direction') ? 'direction' : null;
        $status = Schema::hasColumn($table, 'status') ? 'status' : null;

        return ['table' => $table, 'fs_col' => $fsCol, 'amount' => $amount, 'direction' => $direction, 'status' => $status];
    }

    private function getOwnBalanceFromMovements(int $cashboxId): float
    {
        $opening = 0.0;
        if (Schema::hasTable('finance_settings')) {
            foreach (['opening_balance', 'initial_balance'] as $c) {
                if (Schema::hasColumn('finance_settings', $c)) {
                    $opening = (float) (DB::table('finance_settings')->where('id', $cashboxId)->value($c) ?? 0);
                    break;
                }
            }
        }

        $m = $this->movementsMap();
        if (! $m['table']) {
            return round($opening, 2);
        }

        $base = DB::table($m['table'])
            ->whereNull('deleted_at')
            ->where($m['fs_col'], $cashboxId);

        if ($m['status']) {
            $base->where($m['status'], 'posted');
        }

        $sumIn = (float) (clone $base)
            ->when($m['direction'], fn ($q) => $q->where($m['direction'], 'in'))
            ->selectRaw('COALESCE(SUM(COALESCE('.$m['amount'].',0)),0) s')->value('s');

        $sumOut = (float) (clone $base)
            ->when($m['direction'], fn ($q) => $q->where($m['direction'], 'out'))
            ->when(! $m['direction'], fn ($q) => $q->whereRaw('1=0'))
            ->selectRaw('COALESCE(SUM(COALESCE('.$m['amount'].',0)),0) s')->value('s');

        return round($opening + $sumIn - $sumOut, 2);
    }

    private function refreshOwnBalance(): void
    {
        $id = (int) ($this->from_finance_settings_id ?? 0);
        if (! $id) {
            $this->ownBalance = 0.0;

            return;
        }

        $direct = $this->getSettingsOwnBalance($id);
        $this->ownBalance = ($direct !== null) ? (float) $direct : $this->getOwnBalanceFromMovements($id);
    }

    /* ---------- Livewire hooks ---------- */

    public function updatedFromFinanceSettingsId(): void
    {
        $this->refreshOwnBalance();
        if ((float) $this->amount_expected === 0.0) {
            $this->amount_expected = (float) $this->ownBalance;
        }
    }

    public function updatedToFinanceSettingsId($value): void
    {
        // توافق: جدولك فيه عمود واحد finance_settings_id
        $this->finance_settings_id = $value;
    }

    public function swapCashboxes(): void
    {
        [$this->from_finance_settings_id, $this->to_finance_settings_id] =
            [$this->to_finance_settings_id, $this->from_finance_settings_id];

        $this->updatedToFinanceSettingsId($this->to_finance_settings_id);
        $this->refreshOwnBalance();
    }

    public function mount($id = null)
    {
        $this->cashboxes = Settings::select('id', 'name', 'currency_id')->orderBy('id')->get();
        $this->users = User::orderBy('name')->get();
        $this->handover_date = now()->toDateString();

        if ($id) {
            $this->handover_id = $id;
            $row = Handover::findOrFail($id);

            // جدولك يحوي finance_settings_id فقط
            $this->from_finance_settings_id = $row->finance_settings_id;
            $this->to_finance_settings_id = $row->finance_settings_id;

            $this->handover_date = optional($row->handover_date)?->format('Y-m-d') ?? $this->handover_date;
            $this->amount_expected = (float) ($row->amount_expected ?? 0);
            $this->amount_counted = (float) ($row->amount_counted ?? 0);
            $this->status = $row->status ?? 'draft';
            $this->doc_no = $row->doc_no ?? null;
            $this->notes = $row->getTranslations('notes') ?: $this->notes;

            $this->delivered_by = $row->delivered_by ?? null;
            $this->received_by = $row->received_by ?? null;

            $this->finance_settings_id = $row->finance_settings_id;
        } else {
            $this->finance_settings_id = $this->to_finance_settings_id ?: $this->from_finance_settings_id;
        }

        $this->refreshOwnBalance();
        if (! $id && (float) $this->amount_expected === 0.0) {
            $this->amount_expected = (float) $this->ownBalance;
        }
    }
    /* ---------- Computed ---------- */

    // الفرق = المتوقّع - المُحصّل (أو غيّره كما تحب)
    public function getDifferenceProperty(): float
    {
        return round((float) ($this->amount_expected ?? 0) - (float) ($this->amount_counted ?? 0), 2);
    }

    /* ---------- Save ---------- */

    public function save()
    {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            $this->validate();

            // هنحفظ على عمود واحد بس: finance_settings_id
            $cashboxId = $this->to_finance_settings_id ?: $this->from_finance_settings_id;

            // payload أبيض بالكامل - نفس أعمدة جدول finance_handovers عندك
            $payload = [
                'finance_settings_id' => $cashboxId,
                'handover_date' => $this->handover_date ? \Carbon\Carbon::parse($this->handover_date)->startOfDay() : null,
                'doc_no' => $this->doc_no,
                'amount_expected' => $this->amount_expected ?: 0,
                'amount_counted' => $this->amount_counted ?: 0,
                'difference' => $this->difference,   // خاصية محسوبة
                'status' => $this->status,
                'notes' => $this->notes,
                'delivered_by' => $this->delivered_by, // موجودة في الجدول
                'received_by' => $this->received_by,  // موجودة في الجدول
                'updated_by' => \Illuminate\Support\Facades\Auth::id(),
            ];

            // لو تعديل ولا إنشاء؟
            if ($this->handover_id) {
                \App\models\finance\finance_handover::whereKey($this->handover_id)->update($payload);
            } else {
                $payload['created_by'] = \Illuminate\Support\Facades\Auth::id();
                $row = \App\models\finance\finance_handover::create($payload);
                $this->handover_id = $row->id;
            }

            session()->flash('success', trans_or('pos.msg_saved', 'تم الحفظ بنجاح.'));

            return redirect()->route('finance.handovers');
        });
    }

    public function render()
    {
        return view('livewire.finance-handovers.manage', [
            'cashboxes' => $this->cashboxes,
            'users' => $this->users,
            'ownBalance' => $this->ownBalance,
            'difference' => $this->difference,
        ]);
    }
}
