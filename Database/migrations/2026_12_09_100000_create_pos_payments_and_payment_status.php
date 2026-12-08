<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * دفعات فواتير البيع: كل دفعة لها حركة خزينة خاصة، والفاتورة تحمل المدفوع / المتبقي / حالة السداد.
 *
 * الفواتير القديمة كانت تسجّل حركة خزينة واحدة بقيمة الإجمالي (reference = POS#id)،
 * فنحوّل كل حركة منها إلى دفعة مرتبطة حتى تبقى الأرصدة متطابقة.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pos_id')->constrained('pos')->cascadeOnDelete();
            $table->decimal('amount', 24, 4);
            $table->enum('method', ['cash', 'card', 'instapay', 'wallet'])->default('cash');
            $table->foreignId('finance_settings_id')->nullable()->constrained('finance_settings')->nullOnDelete();
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->nullOnDelete();
            $table->foreignId('finance_movement_id')->nullable()->constrained('finance_movements')->nullOnDelete();
            $table->dateTime('paid_at');
            $table->enum('status', ['posted', 'void'])->default('posted');
            $table->string('notes', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['pos_id', 'status']);
        });

        Schema::table('pos', function (Blueprint $table) {
            $table->decimal('paid_total', 24, 4)->default(0)->after('grand_total');
            $table->decimal('due_total', 24, 4)->default(0)->after('paid_total');
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid')->after('due_total');
            $table->index(['customer_id', 'payment_status']);
            $table->index(['status', 'pos_date']);
        });

        // تحويل الحركة المالية القديمة لكل فاتورة إلى دفعة
        DB::table('pos')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $pos) {
                $movement = DB::table('finance_movements')->where('reference', 'POS#'.$pos->id)->first();
                $paid = 0.0;

                if ($movement && $movement->status !== 'void' && $pos->status !== 'cancelled') {
                    $paid = min((float) $movement->amount, (float) $pos->grand_total);
                    $paymentId = DB::table('pos_payments')->insertGetId([
                        'pos_id' => $pos->id,
                        'amount' => $paid,
                        'method' => match ($movement->method) {
                            'bank' => 'card', 'pos' => 'wallet', default => 'cash'
                        },
                        'finance_settings_id' => $movement->finance_settings_id,
                        'currency_id' => $movement->currency_id,
                        'finance_movement_id' => $movement->id,
                        'paid_at' => $movement->movement_date.' 00:00:00',
                        'status' => 'posted',
                        'user_id' => $pos->user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    DB::table('finance_movements')->where('id', $movement->id)
                        ->update(['reference' => 'POS#'.$pos->id.'/PAY#'.$paymentId]);
                }

                $grand = (float) $pos->grand_total;
                DB::table('pos')->where('id', $pos->id)->update([
                    'paid_total' => $paid,
                    'due_total' => $pos->status === 'cancelled' ? 0 : max(0, $grand - $paid),
                    'payment_status' => $paid <= 0 ? 'unpaid' : ($paid + 0.004 >= $grand ? 'paid' : 'partial'),
                ]);
            }
        });
    }

    public function down(): void
    {
        DB::table('pos_payments')->whereNotNull('finance_movement_id')->orderBy('id')->each(function ($p) {
            DB::table('finance_movements')->where('id', $p->finance_movement_id)->update(['reference' => 'POS#'.$p->pos_id]);
        });

        Schema::table('pos', function (Blueprint $table) {
            $table->dropIndex(['customer_id', 'payment_status']);
            $table->dropIndex(['status', 'pos_date']);
            $table->dropColumn(['paid_total', 'due_total', 'payment_status']);
        });

        Schema::dropIfExists('pos_payments');
    }
};
