<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. إيقاف التحقق من القيود مؤقتاً لتأمين ترحيل الـ View
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::unprepared("DROP VIEW IF EXISTS stock_balances_v");

        // 2. فحص ذكي لاسم عمود المنتج الحقيقي داخل جدول حركات المخازن لمنع خطأ 1054
        $productColumn = 'product_id';
        if (Schema::hasTable('stock_transaction_lines')) {
            if (!Schema::hasColumn('stock_transaction_lines', 'product_id') && Schema::hasColumn('stock_transaction_lines', 'item_id')) {
                $productColumn = 'item_id'; // التحويل التلقائي لـ item_id إذا كان هو المعتمد بالسيستم
            }
        }

        // 3. بناء الـ View الاستعلامي بالعمود المكتشف والمصحح
        DB::unprepared("
            CREATE VIEW stock_balances_v AS
            SELECT
                t.warehouse_id,
                t.product_id,
                t.uom,
                SUM(t.qty) AS onhand
            FROM (
                -- وارد إلى المخزن (يزوّد الرصيد)
                SELECT
                    st.warehouse_to_id AS warehouse_id,
                    stl.{$productColumn} AS product_id,
                    stl.uom,
                    CAST(stl.qty AS DECIMAL(24,4)) AS qty
                FROM stock_transaction_lines stl
                JOIN stock_transactions st ON st.id = stl.stock_transaction_id
                WHERE st.warehouse_to_id IS NOT NULL

                UNION ALL

                -- صادر من المخزن (يقلّل الرصيد)
                SELECT
                    st.warehouse_from_id AS warehouse_id,
                    stl.{$productColumn} AS product_id,
                    stl.uom,
                    CAST(-stl.qty AS DECIMAL(24,4)) AS qty
                FROM stock_transaction_lines stl
                JOIN stock_transactions st ON st.id = stl.stock_transaction_id
                WHERE st.warehouse_from_id IS NOT NULL
            ) t
            GROUP BY t.warehouse_id, t.product_id, t.uom
        ");

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::unprepared("DROP VIEW IF EXISTS stock_balances_v");
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
