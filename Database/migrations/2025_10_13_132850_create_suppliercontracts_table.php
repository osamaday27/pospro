<?php
// database/migrations/2025_10_13_000008_create_supplier_contracts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // استدعاء محرك قاعدة البيانات للتأمين الهيكلي

return new class extends Migration {
    /**
     * Run the migrations cleanly.
     */
    public function up(): void {
        // 1. إيقاف التحقق من القيود مؤقتاً لتفادي تعارض الترتيب الهيكلي للجداول المرجعية
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::create('supplier_contracts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $t->foreignId('payment_term_id')->nullable()->constrained('payment_terms');

            $t->date('start_date');
            $t->date('end_date');
            $t->enum('status', ['draft', 'active', 'inactive'])->default('active');

            $t->timestamps();
            $t->softDeletes();

            // 🛠️ التصحيح الحاسم: إعطاء اسم يدوي مختصر ومحترف للفهرس لتخطي قيد الـ 64 حرفاً في MySQL
            $t->index(
                ['supplier_id', 'status', 'start_date', 'end_date'], 
                'supp_contracts_id_status_dates_idx'
            );
        });

        // 2. إعادة تفعيل التحقق من العلاقات فوراً بعد نجاح البناء
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('supplier_contracts');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
