<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // 👈 استدعاء حاسم لمحرك قاعدة البيانات لكسر التعارض

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. إيقاف التحقق من القيود مؤقتاً لتخطي تعارض مسميات وترتيب الجداول الأخرى
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('store_movements');

        Schema::create('store_movements', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            // 🔗 حقول الربط المرجعية لسيستم الـ POS
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('store_id')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            // 🔢 الكميات والتكلفة
            $table->decimal('quantity', 15, 4)->default(0)->comment('الكمية المحركة');
            $table->decimal('unit_cost', 15, 4)->nullable()->comment('تكلفة الوحدة وقت الحركة');
            $table->decimal('total_cost', 15, 4)->nullable()->comment('إجمالي تكلفة الحركة');

            // 🧮 الرصيد قبل/بعد الحركة
            $table->decimal('balance_before', 15, 4)->nullable()->comment('الرصيد قبل تنفيذ الحركة');
            $table->decimal('balance_after', 15, 4)->nullable()->comment('الرصيد بعد تنفيذ الحركة');

            // 📦 بيانات التشغيل والصلاحيات
            $table->string('batch_no', 100)->nullable()->comment('رقم التشغيل إن وجد');
            $table->date('expiry_date')->nullable()->comment('تاريخ انتهاء الصلاحية إن وجد');

            // ⚙️ نوع الحركة المخزنية
            $table->enum('movement_type', [
                'direct_addition',   // إضافة مباشرة
                'normal_addition',   // إضافة بعد محضر فحص
                'withdrawal',        // سحب / صرف
                'transfer',          // تحويل بين مخازن
                'return',            // مرتجع
                'adjustment_plus',   // تسوية بالزيادة
                'adjustment_minus',  // تسوية بالنقص
                'writeoff',          // تكهين
                'inventory',         // جرد
            ])->comment('نوع الحركة');

            // 🧾 مرجع المستندات
            $table->string('reference_no', 100)->nullable()->comment('رقم المستند المرتبط بالحركة');
            $table->string('reference_type', 100)->nullable()->comment('نوع المرجع (فاتورة شراء/بيع... إلخ)');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('ID السجل المرجعي داخل النظام');

            // ⏱️ وقت التنفيذ
            $table->timestamp('movement_at')->useCurrent()->comment('وقت تنفيذ الحركة');

            // ملاحظات وتتبع السجلات والـ Hardware
            $table->text('notes')->nullable()->comment('ملاحظات إضافية حول الحركة');
            $table->string('ip_address', 100)->nullable()->comment('عنوان IP المستخدم');
            $table->string('mac_address', 100)->nullable()->comment('عنوان MAC للجهاز');
            $table->string('user_agent', 255)->nullable()->comment('معلومات الجهاز/المتصفح');
            $table->string('url', 255)->nullable()->comment('الرابط الذي تم تنفيذ الحركة منه');

            // حالة الحركة التشغيلية
            $table->enum('status', ['pending', 'approved', 'reversed'])->default('approved')->comment('حالة الحركة');

            $table->timestamps();
            $table->softDeletes();

            // فهارس مساعدة سريعة ومختصرة لحماية قيد الـ 64 حرفاً في MySQL
            $table->index(['product_id', 'store_id', 'unit_id'], 'sm_prod_store_unit_idx');
            $table->index(['movement_at'], 'sm_movement_at_idx');
            $table->index(['reference_type', 'reference_id'], 'sm_ref_idx');
        });

        // 2. حقن القيود والعلاقات بعد التأكد من مطابقة الأسماء القياسية لجداول مشروعك
        Schema::table('store_movements', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->foreign('store_id')->references('id')->on('warehouses')->cascadeOnDelete();
            
            // 🛠️ التصحيح الذهبي: الربط على جدول الاسم المفرد "unit" المسجل بـ الداتا بيز لديك
            $table->foreign('unit_id')->references('id')->on('unit')->cascadeOnDelete();
            
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        // 3. إعادة تفعيل التحقق من العلاقات فوراً
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('store_movements');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
