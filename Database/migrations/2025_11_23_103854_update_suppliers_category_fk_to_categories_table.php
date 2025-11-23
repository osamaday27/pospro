<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            // 🧹 احذف الـ FK القديم
            $table->dropForeign('suppliers_supplier_category_id_foreign');

            // 🔗 أضف FK جديد على جدول categories
            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            // رجوع للحالة القديمة لو عملت rollback
            $table->dropForeign('suppliers_category_id_foreign');

            $table->foreign('category_id')
                  ->references('id')
                  ->on('supplier_categories')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }
};
