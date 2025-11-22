<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) تعديل جدول الإيصالات: إضافة amount فقط
        Schema::table('finance_receipts', function (Blueprint $table) {
            if (!Schema::hasColumn('finance_receipts', 'amount')) {
                $table->decimal('amount', 18, 2)
                    ->default(0)
                    ->after('method');
            }
            // ⚠️ لا نضيف أي FOREIGN KEYS هنا نهائياً
            // لأن عندك بالفعل FKs قديمة على finance_settings_id وغيرها
        });

        // 2) تعديل جدول الحركات: إضافة receipt_id + FK عليه
        Schema::table('finance_movements', function (Blueprint $table) {
            if (!Schema::hasColumn('finance_movements', 'receipt_id')) {
                $table->unsignedBigInteger('receipt_id')
                    ->nullable()
                    ->after('finance_settings_id');

                $table->foreign('receipt_id', 'fm_receipt_fk')
                    ->references('id')
                    ->on('finance_receipts')
                    ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        // رجوع جدول الحركات
        Schema::table('finance_movements', function (Blueprint $table) {
            if (Schema::hasColumn('finance_movements', 'receipt_id')) {
                // نحاول نحذف الـ FK لو موجود
                try {
                    $table->dropForeign('fm_receipt_fk');
                } catch (\Throwable $e) {
                    // تجاهل لو الاسم مختلف أو الـ FK مش موجود
                }

                $table->dropColumn('receipt_id');
            }
        });

        // رجوع جدول الإيصالات
        Schema::table('finance_receipts', function (Blueprint $table) {
            if (Schema::hasColumn('finance_receipts', 'amount')) {
                $table->dropColumn('amount');
            }
            // ⚠️ لا نحذف أي FKs هنا لأنها مش مضافة في هذه الميجريشن
        });
    }
};
