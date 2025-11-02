<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_movements', function (Blueprint $table) {
            // عمود المورد — nullable لأن البيانات القديمة قد لا تحتوي على مورد
            $table->foreignId('supplier_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('suppliers')
                  ->nullOnDelete(); // ON DELETE SET NULL
        });
    }

    public function down(): void
    {
        Schema::table('store_movements', function (Blueprint $table) {
            // يحذف القيد والعمود معًا
            $table->dropConstrainedForeignId('supplier_id');
        });
    }
};
