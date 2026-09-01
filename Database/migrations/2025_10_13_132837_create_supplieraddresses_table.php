<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // استدعاء حاسم لمحرك قاعدة البيانات

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        // 1. إيقاف التحقق من القيود والعلاقات مؤقتاً لتخطي تعارض مسميات جداول الجغرافيا
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::create('supplier_addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();

            $t->json('label')->nullable();        // ar/en
            $t->json('address_line')->nullable(); // ar/en
            $t->string('postal_code')->nullable();

            $t->unsignedBigInteger('country_id')->nullable();
            $t->unsignedBigInteger('governorate_id')->nullable();
            
            // CORRECTED: تم تعديل $table إلى $t للمطابقة البرمجية الكاملة
            $t->unsignedBigInteger('city_id')->nullable(); 
            $t->unsignedBigInteger('area_id')->nullable();

            $t->boolean('is_default')->default(false);

            $t->timestamps();
            $t->softDeletes();

            // حقن الروابط والـ Indexes داخل نفس الهيكل
            $t->foreign('country_id')->references('id')->on('country')->onDelete('set null');
            $t->foreign('governorate_id')->references('id')->on('governorate')->onDelete('set null');
            $t->foreign('city_id')->references('id')->on('city')->onDelete('set null');
            $t->foreign('area_id')->references('id')->on('Area')->onDelete('set null'); // Case Sensitive

            $t->index(['supplier_id', 'is_default']);
        });

        // 2. إعادة تفعيل التحقق من العلاقات فوراً بعد نجاح ترحيل وبناء جدول العناوين
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('supplier_addresses');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
