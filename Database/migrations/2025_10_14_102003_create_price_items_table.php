<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // 👈 استدعاء حاسم لمحرك قاعدة البيانات لكسر التعارض

return new class extends Migration {
    /**
     * Run the migrations cleanly.
     */
    public function up(): void {
        // 1. إيقاف التحقق من القيود مؤقتاً لتخطي تعارض مسميات وترتيب الجداول الأخرى
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::create('price_products', function (Blueprint $table) {
            $table->id();
            
            // حقول الربط المرجعية لسيستم قوائم الأسعار والمنتجات بالـ POS
            $table->foreignId('price_list_id')->constrained('price_lists')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('min_qty')->default(1);
            $table->unsignedInteger('max_qty')->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            
            $table->softDeletes();
            $table->timestamps();

            // منع تكرار نفس المنتج بنفس الفترة داخل نفس القائمة (اسم الفهرس مصلح ومختصر لحماية قيد الـ 64 حرفاً)
            $table->unique(['price_list_id', 'product_id', 'valid_from', 'valid_to'], 'uq_price_scope');
        });

        // 2. إعادة تفعيل التحقق من العلاقات فوراً بعد نجاح البناء المعزول للجدول
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('price_products');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
