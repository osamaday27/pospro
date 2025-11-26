<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code', 50)->unique();        // كود الخدمة
            $table->string('barcode', 100)->nullable()->unique(); // الباركود (اختياري)

            $table->string('name_ar');                   // الاسم عربي
            $table->string('name_en');                   // الاسم إنجليزي

            $table->text('description_ar')->nullable();  // الوصف عربي
            $table->text('description_en')->nullable();  // الوصف إنجليزي

            $table->enum('status', ['active', 'inactive'])
                  ->default('active');                   // حالة الخدمة

            $table->timestamps();
            $table->softDeletes();                       // Soft Delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
