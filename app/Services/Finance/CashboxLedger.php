<?php

namespace App\Services\Finance;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\models\finance\finance_receipt as Receipt;

class CashboxLedger
{
    /**
     * إسم جدول الدفتر. لو مفيش الجدول ده، هنجرب أسماء بديلة.
     */
    private function ledgerTable(): ?string
    {
        foreach (['finance_cashbox_ledger', 'fin_cashbox_ledger', 'cashbox_ledger'] as $t) {
            if (Schema::hasTable($t)) return $t;
        }
        return null;
    }

    /**
     * اسم عمود الرصيد في جدول إعدادات الخزنة.
     */
    private function balanceColumn(): ?string
    {
        if (!Schema::hasTable('finance_settings')) return null;

        foreach (['current_balance', 'balance'] as $c) {
            if (Schema::hasColumn('finance_settings', $c)) return $c;
        }
        return null;
    }

    /**
     * رصيد افتتاحي محتمل (لو موجود).
     */
    private function openingBalance(int $cashboxId): float
    {
        $opening = 0.0;
        if (!Schema::hasTable('finance_settings')) return 0.0;

        foreach (['opening_balance', 'initial_balance'] as $c) {
            if (Schema::hasColumn('finance_settings', $c)) {
                $opening = (float) (DB::table('finance_settings')->where('id', $cashboxId)->value($c) ?? 0);
                break;
            }
        }
        return $opening;
    }

    /**
     * احسب صافي الإيصال = الإجمالي - المرتجع (لا يقل عن صفر).
     */
    private function netAmount(Receipt $r): float
    {
        $total  = (float) ($r->amount_total ?? 0);
        $ret    = (float) ($r->return_amount ?? 0);
        $net    = $total - $ret;
        return $net > 0 ? round($net, 2) : 0.0;
    }

    /**
     * اعمل upsert لقيد الدفتر الخاص بالإيصال.
     * - draft/canceled => مسح أي قيد متعلق بالإيصال
     * - posted/returned => إدراج/تحديث قيد بإتجاه "in" بقيمة صافي المبلغ
     */
    public function syncInput(Receipt $receipt): void
    {
        $table = $this->ledgerTable();
        if (!$table) {
            // لو لسه ماعملتش جدول الدفتر، هنكتفي بتحديث الرصيد فقط (لو فيه عمود واضح)
            $this->recomputeCashboxBalance($receipt->finance_settings_id);
            return;
        }

        $cashboxId = (int) $receipt->finance_settings_id;
        $trxId     = (int) $receipt->id;
        $postedAt  = $receipt->receipt_date ?? now();
        $currency  = $receipt->currency_id ?? null;

        // امسح أي قيود قديمة للإيصال
        DB::table($table)->where([
            'trx_type'             => 'receipt',
            'trx_id'               => $trxId,
            'finance_settings_id'  => $cashboxId,
        ])->delete();

        // لو الإيصال draft أو canceled => مفيش قيد
        $status = (string) ($receipt->status ?? 'draft');
        if (in_array($status, ['draft', 'canceled'], true)) {
            $this->recomputeCashboxBalance($cashboxId);
            return;
        }

        // otherwise posted / returned => قيد "داخل" بقيمة الصافي
        $net = $this->netAmount($receipt);
        if ($net > 0) {
            DB::table($table)->insert([
                'finance_settings_id' => $cashboxId,
                'trx_type'            => 'receipt',
                'trx_id'              => $trxId,
                'direction'           => 'in',           // إيصال = دخول نقدية
                'amount'              => $net,
                'currency_id'         => $currency,
                'description'         => 'Receipt #' . ($receipt->doc_no ?? $trxId),
                'posted_at'           => $postedAt,
                'created_by'          => $receipt->created_by ?? null,
                'updated_by'          => $receipt->updated_by ?? null,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
        }

        // حدّث رصيد الخزنة
        $this->recomputeCashboxBalance($cashboxId);
    }

    /**
     * إعادة احتساب رصيد الخزنة = (opening) + مجموع الداخل - الخارج من الدفتر.
     */
    public function recomputeCashboxBalance(int $cashboxId): void
    {
        $balanceCol = $this->balanceColumn();
        if (!$balanceCol) return;

        $table = $this->ledgerTable();
        $opening = $this->openingBalance($cashboxId);

        $in  = 0.0;
        $out = 0.0;

        if ($table) {
            $in  = (float) DB::table($table)
                ->where('finance_settings_id', $cashboxId)
                ->where('direction', 'in')
                ->sum('amount');

            $out = (float) DB::table($table)
                ->where('finance_settings_id', $cashboxId)
                ->where('direction', 'out')
                ->sum('amount');
        }

        $newBalance = round($opening + $in - $out, 2);

        DB::table('finance_settings')
            ->where('id', $cashboxId)
            ->update([$balanceCol => $newBalance, 'updated_at' => now()]);
    }

    /**
     * غلاف للتوافق مع استدعاءات قديمة.
     */
    public function syncReceipt(Receipt $receipt): void
    {
        $this->syncInput($receipt);
    }
}
