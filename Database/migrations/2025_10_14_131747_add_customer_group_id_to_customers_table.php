<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ربط العميل بمجموعة عملاء.
 * جدول العملاء الفعلي اسمه `customer` (انظر 2025_10_14_101953_create_customer_table).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer', function (Blueprint $table) {
            $table->foreignId('customer_group_id')
                ->nullable()
                ->after('id')
                ->constrained('customer_groups')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('customer', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_group_id');
        });
    }
};
