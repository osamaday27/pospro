<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warehouse_product', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('product_id');

            // نفس أسلوب بقية جداولك
            $table->enum('status', ['active','inactive'])->default('active');

            $table->timestamps();

            // منع تكرار نفس المنتج لنفس المخزن
            $table->unique(['warehouse_id','product_id'], 'warehouse_product_unique');

            // فهارس مساعدة
            $table->index(['warehouse_id','product_id'], 'warehouse_product_idx');

            // علاقات (عدّل أسماء الجداول لو مختلفة عندك)
            $table->foreign('warehouse_id')
                  ->references('id')->on('warehouses')
                  ->onDelete('cascade');

            $table->foreign('product_id')
                  ->references('id')->on('products')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_product');
    }
};
