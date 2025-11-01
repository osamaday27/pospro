<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('store_movements', function (Blueprint $table) {
            $table->id();

            // 🏷️ روابط أساسية
            $table->foreignId('product_id')->constrained('products_data')->onDelete('cascade');
            $table->foreignId('store_id')->constrained('store_main_date')->onDelete('cascade');
            $table->foreignId('units_id')->constrained('units')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('المستخدم المنفذ للحركة');

            // 🔢 بيانات الكميات والتكلفة
            $table->decimal('quantity', 15, 4)->default(0)->comment('الكمية المحركة');
            $table->decimal('unit_cost', 15, 4)->nullable()->comment('تكلفة الوحدة وقت الحركة');
            $table->decimal('total_cost', 15, 4)->nullable()->comment('إجمالي تكلفة الحركة');

            // 🧮 الرصيد قبل وبعد الحركة
            $table->decimal('balance_before', 15, 4)->nullable()->comment('الرصيد قبل تنفيذ الحركة');
            $table->decimal('balance_after', 15, 4)->nullable()->comment('الرصيد بعد تنفيذ الحركة');

            // 📦 بيانات التشغيل
            $table->string('batch_no', 100)->nullable()->comment('رقم التشغيل إن وجد');
            $table->date('expiry_date')->nullable()->comment('تاريخ انتهاء الصلاحية إن وجد');

            // ⚙️ نوع الحركة
            $table->enum('movement_type', [
                'direct_addition',   // إضافة مباشرة
                'normal_addition',   // إضافة بعد محضر فحص
                'withdrawal',        // سحب / صرف
                'transfer',          // تحويل بين مخازن
                'return',            // مرتجع
                'adjustment_plus',   // تسوية بالزيادة
                'adjustment_minus',  // تسوية بالنقص
                'writeoff',          // تكهين
                'inventory'          // جرد
            ])->comment('نوع الحركة');

            // 🧾 بيانات المرجع الخارجي
            $table->string('reference_no', 100)->nullable()->comment('رقم الفاتورة أو المحضر أو المستند المرتبط بالحركة');
            $table->string('reference_type', 100)->nullable()->comment('نوع المرجع مثل فاتورة شراء، فاتورة بيع، طلب صرف');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('معرّف السجل المرجعي داخل النظام');

            // 📅 التاريخ والملاحظات
            $table->date('movement_date')->default(now())->comment('تاريخ تنفيذ الحركة');
            $table->text('notes')->nullable()->comment('ملاحظات إضافية حول الحركة');

            // 🌐 بيانات التتبع (للتدقيق الأمني)
            $table->string('ip_address', 100)->nullable()->comment('عنوان IP المستخدم');
            $table->string('mac_address', 100)->nullable()->comment('عنوان MAC للجهاز');
            $table->string('user_agent')->nullable()->comment('معلومات الجهاز أو المتصفح المستخدم');
            $table->string('url')->nullable()->comment('الرابط الذي تم تنفيذ الحركة منه');

            // ⚙️ حالة الحركة
            $table->enum('status', ['pending', 'approved', 'reversed'])->default('approved')->comment('حالة الحركة');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_movements');
    }
};