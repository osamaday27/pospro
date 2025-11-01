<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->comment('كود داخلي للمنتج مثل PRD-0001');
            $table->string('barcode', 50)->nullable()->comment('الباركود إن وجد');
            $table->string('name_ar', 255)->comment('الاسم بالعربية');
            $table->string('name_en', 255)->nullable()->comment('الاسم بالإنجليزية');
            $table->text('description_ar')->nullable()->comment('الوصف بالعربية');
            $table->text('description_en')->nullable()->comment('الوصف بالإنجليزية');

            $table->foreignId('department_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('default_unit_id')->nullable()->constrained('unit')->nullOnDelete();
            $table->foreignId('purchase_unit_id')->nullable()->constrained('unit')->nullOnDelete();
            $table->foreignId('sale_unit_id')->nullable()->constrained('unit')->nullOnDelete();

            $table->boolean('has_expiry')->default(false)->comment('هل له صلاحية؟');
            $table->string('image_path', 255)->nullable()->comment('مسار صورة المنتج');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->foreignId('user_id')->nullable()->comment('منشئ السجل');
            $table->timestamps();
            $table->softDeletes();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};