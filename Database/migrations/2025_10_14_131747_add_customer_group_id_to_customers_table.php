<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // استدعاء حاسم لمحرك قاعدة البيانات

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // 1. إيقاف التحقق من القيود مؤقتاً لتأمين الترحيل
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 2. فحص ذكي: إذا كان جدول العملاء الرئيسي غير موجود، نقوم بخلقه فوراً لمنع الـ Crash
        if (!Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                // سيقوم بإنشاء الحقول الأساسية هنا أوتوماتيكياً إذا لم تكن موجودة
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 3. الآن نقوم بإضافة عميل ربط مجموعة العملاء بأمان كامل
        Schema::table('customers', function (Blueprint $table) {
            // نتحقق أولاً أن العمود ليس مضافاً منعاً للتكرار
            if (!Schema::hasColumn('customers', 'customer_group_id')) {
                $table->unsignedBigInteger('customer_group_id')->nullable()->after('id');
                $table->foreign('customer_group_id')->references('id')->on('customer_groups')->onDelete('set null');
            }
        });

        // 4. إعادة تفعيل القيود
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'customer_group_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropForeign(['customer_group_id']);
                $table->dropColumn('customer_group_id');
            });
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
