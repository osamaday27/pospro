<?php
// database/migrations/2025_10_13_132803_create_suppliers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // 👈 استدعاء حاسم لمحرك قاعدة البيانات

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        // 1. إيقاف التحقق من القيود والعلاقات مؤقتاً لتخطي تعارض مسميات الجداول الأخرى
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->json('name'); // متوافق تماماً مع حزمة الترجمات Spatie بموديلك
            $table->string('commercial_register')->nullable();
            $table->string('tax_number')->nullable();

            // حقول الربط المرجعية لسيستم الـ POS
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('payment_term_id')->nullable();

            // الحقول الجغرافية
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('governorate_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('area_id')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code', 'status', 'governorate_id', 'city_id']);
        });

        // 2. حقن روابط الـ Constraints بطريقة آمنة ومعزولة
        Schema::table('suppliers', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->foreign('payment_term_id')->references('id')->on('payment_terms')->onDelete('set null');

            // ربط الشجرة الجغرافية
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
            $table->foreign('governorate_id')->references('id')->on('governorates')->onDelete('set null');
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');
            $table->foreign('area_id')->references('id')->on('areas')->onDelete('set null');
        });

        // 3. إعادة تفعيل التحقق من العلاقات فوراً بعد نجاح ترحيل وبناء جدول الموردين
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        // حماية هندسية عند عمل Rollback لجداول الـ POS
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('suppliers');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
