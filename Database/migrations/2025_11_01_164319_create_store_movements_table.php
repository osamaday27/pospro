<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // لا تُنشئ الجدول لو كان موجود بالفعل
        if (Schema::hasTable('store_movements')) {
            return;
        }

        Schema::create('store_movements', function (Blueprint $table) {
            // محرك InnoDB مطلوب لدعم الـ FKs
            $table->engine = 'InnoDB';

            $table->id();

            // 🔗 العلاقات (تأكد من أسماء الجداول كما هي عندك)
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // ملاحظة: لو جدول المخازن عندك اسمه "stores" بدلاً من "warehouses" غيّر السطر التالي
            $table->foreignId('store_id')
                ->constrained('warehouses')
                ->cascadeOnDelete();

            // اسم العمود الصحيح "unit_id" (وليس units_id)
            $table->foreignId('unit_id')
                ->constrained('units')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->comment('المستخدم المنفذ للحركة');

            // 🔢 الكميات والتكلفة
            $table->decimal('quantity', 15, 4)->default(0)->comment('الكمية المحركة');
            $table->decimal('unit_cost', 15, 4)->nullable()->comment('تكلفة الوحدة وقت الحركة');
            $table->decimal('total_cost', 15, 4)->nullable()->comment('إجمالي تكلفة الحركة');

            // 🧮 الرصيد قبل/بعد الحركة (اختياريان)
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
                'inventory',          // جرد
            ])->comment('نوع الحركة');

            // 🧾 مرجع خارجي
            $table->string('reference_no', 100)->nullable()->comment('رقم المستند المرتبط بالحركة');
            $table->string('reference_type', 100)->nullable()->comment('نوع المرجع (فاتورة شراء/بيع... إلخ)');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('ID السجل المرجعي داخل النظام');

            // ⏱️ وقت التنفيذ (timestamp أدق من date + default صحيح)
            $table->timestamp('movement_at')
                ->useCurrent()
                ->comment('وقت تنفيذ الحركة');

            // ملاحظات وتتبع
            $table->text('notes')->nullable()->comment('ملاحظات إضافية حول الحركة');
            $table->string('ip_address', 100)->nullable()->comment('عنوان IP المستخدم');
            $table->string('mac_address', 100)->nullable()->comment('عنوان MAC للجهاز');
            $table->string('user_agent', 255)->nullable()->comment('معلومات الجهاز/المتصفح');
            $table->string('url', 255)->nullable()->comment('الرابط الذي تم تنفيذ الحركة منه');

            // حالة الحركة
            $table->enum('status', ['pending', 'approved', 'reversed'])
                ->default('approved')
                ->comment('حالة الحركة');

            $table->timestamps();
            $table->softDeletes();

            // فهارس مساعدة للاستعلامات الشائعة
            $table->index(['product_id', 'store_id', 'unit_id'], 'sm_prod_store_unit_idx');
            $table->index(['movement_at'], 'sm_movement_at_idx');
            $table->index(['reference_type', 'reference_id'], 'sm_reference_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_movements');
    }
};
