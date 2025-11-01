<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_store_balances', function (Blueprint $table) {
            $table->id();

            // 🏪 الأساسيات
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();

            // ⚖️ الوحدة الأساسية (الصغرى)
            $table->foreignId('base_unit_id')->constrained('units')->cascadeOnDelete()
                  ->comment('الوحدة الأساسية التي يُخزن بها الرصيد فعلياً');

            // 🧾 الوحدة التي أدخل بها المستخدم الكمية (قد تكون وسطى أو كبرى)
            $table->foreignId('input_unit_id')->nullable()->constrained('units')->nullOnDelete()
                  ->comment('الوحدة التي استخدمها المستخدم عند إدخال الكمية');

            // 👤 المستخدم المسؤول عن الإدخال
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('المستخدم الذي أدخل أو عدّل الرصيد');

            // 🔢 بيانات الكميات
            $table->decimal('quantity', 15, 4)->default(0)->comment('الرصيد الفعلي بالوحدة الأساسية');
            $table->decimal('quantity_input', 15, 4)->nullable()->comment('الكمية الأصلية التي أدخلها المستخدم كما هي');
            $table->decimal('reserved_quantity', 15, 4)->default(0)->comment('كمية محجوزة أو غير متاحة للبيع');

            // 💰 تفاصيل التكلفة
            $table->decimal('average_cost', 15, 4)->default(0)->comment('التكلفة المتوسطة لكل وحدة أساسية');

            // 📦 التشغيل والصلاحية
            $table->string('batch_no', 100)->nullable()->comment('رقم التشغيله إن وجد');
            $table->date('expiry_date')->nullable()->comment('تاريخ انتهاء الصلاحية إن وجد');

            // ⏱️ التتبع
            $table->timestamp('last_movement_at')->nullable()->comment('تاريخ آخر حركة تمت على الرصيد');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            // 🔐 فهرس فريد لضمان عدم تكرار نفس الرصيد
            $table->unique(['store_id', 'product_id', 'base_unit_id', 'batch_no', 'expiry_date'], 'unique_balance_row');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_store_balances');
    }
};