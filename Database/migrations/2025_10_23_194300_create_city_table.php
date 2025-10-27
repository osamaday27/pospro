<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      Schema::create('city', function (Blueprint $table) {
    $table->id();                 // BIGINT UNSIGNED
    $table->json('name');

    // ✅ اجعلها foreignId لتطابق BIGINT UNSIGNED في country/governorate
    $table->foreignId('country_id')
          ->constrained('country')
          ->restrictOnDelete()
          ->cascadeOnUpdate();

    $table->foreignId('governorate_ides')
          ->constrained('governorate')
          ->restrictOnDelete()
          ->cascadeOnUpdate();

    $table->enum('status', ['active', 'inactive'])->default('active');
    $table->unsignedBigInteger('user_add')->default(0);
    $table->unsignedBigInteger('user_update')->nullable();

    $table->timestamps();
    $table->softDeletes();

    $table->index(['country_id','governorate_ides','status']);
});


    }

    public function down(): void
    {
        Schema::dropIfExists('city');
    }
};
