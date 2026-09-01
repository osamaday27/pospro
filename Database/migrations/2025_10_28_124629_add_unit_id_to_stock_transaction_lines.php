<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        if (Schema::hasTable('stock_transaction_lines')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                
                // 1. فحص ذكي لموقع حقن الحقل (إذا وجد product_id يضع بعده، وإذا وجد item_id يضع بعده)
                $targetColumn = Schema::hasColumn('stock_transaction_lines', 'product_id') ? 'product_id' : (Schema::hasColumn('stock_transaction_lines', 'item_id') ? 'item_id' : 'id');

                if (!Schema::hasColumn('stock_transaction_lines', 'unit_id')) {
                    $table->unsignedBigInteger('unit_id')->nullable()->after($targetColumn);
                    $table->foreign('unit_id')->references('id')->on('unit')->nullOnDelete();
                }

                // 2. تأمين بقية الحقول المستخدمة في الحفظ والجريد التابع للـ POS
                if (!Schema::hasColumn('stock_transaction_lines', 'uom')) {
                    $table->string('uom', 64)->default('')->after('unit_id');
                }
                if (!Schema::hasColumn('stock_transaction_lines', 'qty')) {
                    $table->decimal('qty', 18, 4)->default(0)->after('uom');
                }
                if (!Schema::hasColumn('stock_transaction_lines', 'reason')) {
                    $table->string('reason', 64)->nullable()->after('qty');
                }
                if (!Schema::hasColumn('stock_transaction_lines', 'expiry_date')) {
                    $table->date('expiry_date')->nullable()->after('reason');
                }
                if (!Schema::hasColumn('stock_transaction_lines', 'batch_no')) {
                    $table->string('batch_no', 64)->nullable()->after('expiry_date');
                }
            });
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        if (Schema::hasTable('stock_transaction_lines')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                if (Schema::hasColumn('stock_transaction_lines', 'unit_id')) {
                    $table->dropForeign(['unit_id']);
                    $table->dropColumn('unit_id');
                }
                foreach (['uom', 'qty', 'reason', 'expiry_date', 'batch_no'] as $c) {
                    if (Schema::hasColumn('stock_transaction_lines', $c)) {
                        $table->dropColumn($c);
                    }
                }
            });
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
