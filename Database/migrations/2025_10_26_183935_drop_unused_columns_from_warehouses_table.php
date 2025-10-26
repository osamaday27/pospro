<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $db = DB::getDatabaseName();

        // 1) إسقاط أي مفاتيح أجنبية على warehouses.category_id (بالاسم الفعلي أياً كان)
        $fks = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME = 'warehouses'
              AND COLUMN_NAME = 'category_id'
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ", [$db]);

        foreach ($fks as $fk) {
            try {
                DB::statement("ALTER TABLE `warehouses` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
            } catch (\Throwable $e) {
                // تجاهل لو غير موجود
            }
        }

        // 2) إسقاط أي فهارس على warehouses.category_id (قد تُنشأ تلقائيًا مع الـ FK)
        $indexes = DB::select("
            SELECT DISTINCT INDEX_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME = 'warehouses'
              AND COLUMN_NAME = 'category_id'
        ", [$db]);

        foreach ($indexes as $idx) {
            $name = $idx->INDEX_NAME;
            if (strtolower($name) === 'primary') continue;
            try {
                DB::statement("ALTER TABLE `warehouses` DROP INDEX `{$name}`");
            } catch (\Throwable $e) {
                // تجاهل لو غير موجود
            }
        }

        // 3) حذف الأعمدة (اجعل category_id في الآخر)
        $toDrop = ['manager_ids','address','category_ids','product_ids','category_id'];
        foreach ($toDrop as $col) {
            if (Schema::hasColumn('warehouses', $col)) {
                Schema::table('warehouses', function (Blueprint $table) use ($col) {
                    $table->dropColumn($col);
                });
            }
        }
    }

    public function down(): void
    {
        // إعادة إنشاء الأعمدة (أنواع كما كانت بالصورة)
        Schema::table('warehouses', function (Blueprint $table) {
            if (!Schema::hasColumn('warehouses', 'manager_ids')) {
                $table->longText('manager_ids')->nullable()->after('warehouse_type');
            }
            if (!Schema::hasColumn('warehouses', 'address')) {
                $table->text('address')->nullable()->after('manager_ids');
            }
            if (!Schema::hasColumn('warehouses', 'category_ids')) {
                $table->longText('category_ids')->nullable()->after('address');
            }
            if (!Schema::hasColumn('warehouses', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('category_ids');
            }
            if (!Schema::hasColumn('warehouses', 'product_ids')) {
                $table->longText('product_ids')->nullable()->after('category_id');
            }
        });

        // (اختياري) إعادة الـ FK على categories.id إذا كان الجدول موجودًا
        if (Schema::hasTable('categories') && Schema::hasColumn('warehouses', 'category_id')) {
            try {
                Schema::table('warehouses', function (Blueprint $table) {
                    $table->foreign('category_id', 'warehouses_category_id_foreign')
                          ->references('id')->on('categories')
                          ->nullOnDelete(); // ON DELETE SET NULL
                });
            } catch (\Throwable $e) {
                // تجاهل لو فشل (مثلاً لو index موجود بالفعل باسم مختلف)
            }
        }
    }
};
