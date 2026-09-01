<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // استدعاء حاسم للتأمين

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // إيقاف التحقق من القيود ومسح الجدول القديم إن وجد لتهيئة الهيكل الجديد
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('products');

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->comment('كود داخلي للمنتج مثل PRD-0001');
            $table->string('barcode', 50)->nullable()->comment('الباركود إن وجد');
            $table->string('name_ar', 255)->comment('الاسم بالعربية');
            $table->string('name_en', 255)->nullable()->comment('الاسم بالإنجليزية');
            $table->text('description_ar')->nullable()->comment('الوصف بالعربية');
            $table->text('description_en')->nullable()->comment('الوصف بالإنجليزية');

            // حقول الربط المرجعية لسيستم الـ POS (تحديد أسواق الجداول بدقة)
            $table->foreignId('department_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            
            // ربط الوحدات (تراعي اسم الجدول المفرد 'unit' المسجل بمشروعك)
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

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('products');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
