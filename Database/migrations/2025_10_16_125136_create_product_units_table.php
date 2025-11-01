<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('unit')->cascadeOnDelete();

            $table->enum('level', ['small', 'medium', 'large'])->comment('مستوى الوحدة');
            $table->decimal('cost_price', 15, 4)->default(0)->comment('تكلفة الشراء أو التصنيع');
            $table->decimal('sale_price', 15, 4)->default(0)->comment('سعر البيع المقترح');
            $table->decimal('conversion_factor', 15, 4)->default(1)->comment('عدد الوحدات الأصغر التي تكون هذه الوحدة');
            $table->boolean('is_default')->default(false)->comment('هل هي الوحدة الافتراضية؟');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_units');
    }
};
