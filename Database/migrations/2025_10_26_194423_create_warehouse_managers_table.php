<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warehouse_managers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('user_id');

            // صلاحيات مثل الصورة (صرف/إضافة/جرد/تقرير) + أمين رئيسي
            $table->boolean('is_primary')->default(false);
            $table->boolean('can_issue')->default(false);    // صرف
            $table->boolean('can_receive')->default(false);  // إضافة
            $table->boolean('can_adjust')->default(false);   // جرد
            $table->boolean('can_report')->default(false);   // تقرير

            $table->enum('status', ['active','inactive'])->default('active');
            $table->text('notes')->nullable();

            $table->timestamps();

            // لا يتكرر نفس المسئول على نفس المخزن
            $table->unique(['warehouse_id','user_id'], 'warehouse_managers_unique');

            $table->index(['warehouse_id','user_id'], 'warehouse_managers_idx');

            // علاقات
            $table->foreign('warehouse_id')
                  ->references('id')->on('warehouses')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_managers');
    }
};
