<?php
// database/migrations/2025_10_13_000009_create_supplier_contract_products_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // 👈 استدعاء حاسم لمحرك قاعدة البيانات

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        // 1. إيقاف التحقق من القيود مؤقتاً لتخطي تعارض الترتيب الهيكلي للجداول
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::create('supplier_contract_products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('supplier_contract_id')->constrained('supplier_contracts')->cascadeOnDelete();

            $t->string('product_code')->nullable();
            $t->json('product_name')->nullable(); // يدعم اللغات المتعددة ar/en
            
            // 🛠️ تصحيح: جعل حقل السعر مرناً ويقبل القيمة الصفرية كافتراضية لحماية عمليات الحساب
            $t->decimal('price', 12, 4)->default(0.0000);
            
            $t->unsignedInteger('min_qty')->nullable();
            $t->unsignedInteger('max_qty')->nullable();

            $t->timestamps();
            $t->softDeletes(); // تفعيل سلة المهملات لمنتجات العقود

            // إعداد الـ Indexes لسرعة جلب المنتجات في نظام الـ POS
            $t->index(['supplier_contract_id', 'product_code']);
        });

        // 2. إعادة تفعيل التحقق من العلاقات فوراً بعد نجاح البناء
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('supplier_contract_products');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
