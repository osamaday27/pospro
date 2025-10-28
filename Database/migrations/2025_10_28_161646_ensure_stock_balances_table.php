<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) إنشاء الجدول إن لم يكن موجودًا
        if (!Schema::hasTable('stock_balances')) {
            Schema::create('stock_balances', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('warehouse_id');
                $table->unsignedBigInteger('product_id');
                $table->string('uom', 30)->default('');
                $table->decimal('onhand', 18, 4)->default(0);
                $table->timestamps();

                $table->unique(['warehouse_id', 'product_id', 'uom'], 'sb_wh_prod_uom_unique');
                $table->index(['warehouse_id', 'product_id'], 'sb_wh_prod_idx');
            });
            return;
        }

        // 2) تأكيد الأعمدة
        Schema::table('stock_balances', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_balances', 'uom')) {
                $table->string('uom', 30)->default('')->after('product_id');
            }
            if (!Schema::hasColumn('stock_balances', 'onhand')) {
                $table->decimal('onhand', 18, 4)->default(0)->after('uom');
            }
        });

        // 3) تأكيد الـ UNIQUE المركب بدون Doctrine عبر information_schema
        $dbName = DB::getDatabaseName();
        $hasUnique = DB::table('information_schema.statistics')
            ->where('table_schema', $dbName)
            ->where('table_name', 'stock_balances')
            ->where('index_name', 'sb_wh_prod_uom_unique')
            ->exists();

        if (! $hasUnique) {
            // حاول حذف أي اسم قديم للفهرس المركب لو موجود
            try {
                DB::statement('DROP INDEX `stock_balances_warehouse_id_product_id_uom_unique` ON `stock_balances`');
            } catch (\Throwable $e) {
                // تجاهل لو غير موجود
            }

            try {
                DB::statement('ALTER TABLE `stock_balances` ADD UNIQUE `sb_wh_prod_uom_unique` (`warehouse_id`,`product_id`,`uom`)');
            } catch (\Throwable $e) {
                // لو فيه تضارب، تجاهل — الهدف الاساسي وجود الفهرس
            }
        }
    }

    public function down(): void
    {
        // لا نحذف الجدول لحماية الأرصدة
        // لو تريد: Schema::dropIfExists('stock_balances');
    }
};
