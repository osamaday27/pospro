<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('area', function (Blueprint $table) {
            $table->id();                 // BIGINT UNSIGNED
            $table->json('name');

            // ✅ جميع الـ FK كـ BIGINT UNSIGNED (مطابقة لـ $table->id() في الجداول الأب)
            $table->foreignId('country_id')
                  ->constrained('country')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('governorate_ides')
                  ->constrained('governorate')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('city_id')
                  ->constrained('city')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('user_add')->default(0);
            $table->unsignedBigInteger('user_update')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['country_id','governorate_ides','city_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('area');
    }
};
