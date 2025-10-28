<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('stock_transaction_lines', 'unit_id')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                $table->unsignedBigInteger('unit_id')->nullable()->after('product_id');
                // جدول الوحدات اسمه "unit" عندك
                $table->foreign('unit_id')->references('id')->on('unit')->nullOnDelete();
            });
        }

        // (اختياري) تأكد من وجود الأعمدة الأخرى المستخدمة في الحفظ
        if (!Schema::hasColumn('stock_transaction_lines', 'uom')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                $table->string('uom', 64)->default('')->after('unit_id');
            });
        }
        if (!Schema::hasColumn('stock_transaction_lines', 'qty')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                $table->decimal('qty', 18, 4)->default(0)->after('uom');
            });
        }
        if (!Schema::hasColumn('stock_transaction_lines', 'reason')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                $table->string('reason', 64)->nullable()->after('qty');
            });
        }
        if (!Schema::hasColumn('stock_transaction_lines', 'expiry_date')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                $table->date('expiry_date')->nullable()->after('reason');
            });
        }
        if (!Schema::hasColumn('stock_transaction_lines', 'batch_no')) {
            Schema::table('stock_transaction_lines', function (Blueprint $table) {
                $table->string('batch_no', 64)->nullable()->after('expiry_date');
            });
        }
    }

    public function down(): void
    {
        Schema::table('stock_transaction_lines', function (Blueprint $table) {
            if (Schema::hasColumn('stock_transaction_lines', 'unit_id')) {
                $table->dropForeign(['unit_id']);
                $table->dropColumn('unit_id');
            }
            // الأعمدة الاختيارية:
            foreach (['uom','qty','reason','expiry_date','batch_no'] as $c) {
                if (Schema::hasColumn('stock_transaction_lines', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
