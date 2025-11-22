<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) تعديل جدول الإيصالات
        Schema::table('finance_receipts', function (Blueprint $table) {
            // لو مافيش عمود amount ضيفه
            if (!Schema::hasColumn('finance_receipts', 'amount')) {
                $table->decimal('amount', 18, 2)
                    ->default(0)
                    ->after('method');
            }

            // نوع السند (قبض / صرف)
            if (!Schema::hasColumn('finance_receipts', 'doc_type')) {
                $table->string('doc_type', 10)
                    ->default('in')    // in = سند قبض، out = سند صرف
                    ->after('amount');
            }

            // عدد مرات الطباعة
            if (!Schema::hasColumn('finance_receipts', 'print_count')) {
                $table->unsignedInteger('print_count')
                    ->default(0)
                    ->after('status');
            }

            // آخر وقت تم طباعة السند فيه
            if (!Schema::hasColumn('finance_receipts', 'last_printed_at')) {
                $table->timestamp('last_printed_at')
                    ->nullable()
                    ->after('print_count');
            }

            // ⚠️ لا نضيف أي FOREIGN KEYS هنا نهائياً
        });

        // 2) تعديل جدول الحركات: إضافة receipt_id لو مش موجود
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
                try {
                    $table->dropForeign('fm_receipt_fk');
                } catch (\Throwable $e) {
                    // تجاهل لو مش موجود
                }
                $table->dropColumn('receipt_id');
            }
        });

        // رجوع جدول الإيصالات
        Schema::table('finance_receipts', function (Blueprint $table) {
            if (Schema::hasColumn('finance_receipts', 'last_printed_at')) {
                $table->dropColumn('last_printed_at');
            }
            if (Schema::hasColumn('finance_receipts', 'print_count')) {
                $table->dropColumn('print_count');
            }
            if (Schema::hasColumn('finance_receipts', 'doc_type')) {
                $table->dropColumn('doc_type');
            }
            if (Schema::hasColumn('finance_receipts', 'amount')) {
                $table->dropColumn('amount');
            }
        });
    }
};
