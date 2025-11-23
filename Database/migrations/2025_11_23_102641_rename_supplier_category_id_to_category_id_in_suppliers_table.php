<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // نتأكد إن الجدول موجود قبل التنفيذ
        if (Schema::hasTable('suppliers')) {
            // تغيير اسم العمود مع الحفاظ على نفس النوع والخصائص
            DB::statement("
                ALTER TABLE `suppliers`
                CHANGE `supplier_category_id` `category_id`
                BIGINT(20) UNSIGNED NULL DEFAULT NULL
            ");
        }
    }

    public function down(): void
    {
        // رجوع للاسم القديم في حالة rollback
        if (Schema::hasTable('suppliers')) {
            DB::statement("
                ALTER TABLE `suppliers`
                CHANGE `category_id` `supplier_category_id`
                BIGINT(20) UNSIGNED NULL DEFAULT NULL
            ");
        }
    }
};
