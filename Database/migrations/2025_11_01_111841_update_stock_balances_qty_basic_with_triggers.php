<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // اكتشف اسم جدول الوحدات (unit أو units)
        $unitTable = Schema::hasTable('unit') ? 'unit' : (Schema::hasTable('units') ? 'units' : null);
        if (!$unitTable) {
            throw new RuntimeException('Units table not found. Expected "unit" or "units".');
        }

        // أضف العمود لو مش موجود
        if (!Schema::hasColumn($unitTable, 'factor_to_smallest')) {
            DB::statement("ALTER TABLE `{$unitTable}` ADD COLUMN `factor_to_smallest` BIGINT NULL DEFAULT 1 AFTER `name`");
            // قيمة افتراضية آمنة
            DB::statement("UPDATE `{$unitTable}` SET `factor_to_smallest` = 1 WHERE `factor_to_smallest` IS NULL");
        }

        // أنواع أعمدة الرصيد (لو حاليًا نصية)
        DB::statement("ALTER TABLE `stock_balances`
            MODIFY `quantity` DECIMAL(18,4) NULL,
            MODIFY `quantity_in_basic_unit` BIGINT NULL
        ");

        // Drop old triggers (إن وجدت)
        DB::unprepared("DROP TRIGGER IF EXISTS trg_stock_balances_bi");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_stock_balances_bu");

        // BEFORE INSERT
        DB::unprepared("
            CREATE TRIGGER trg_stock_balances_bi
            BEFORE INSERT ON stock_balances
            FOR EACH ROW
            BEGIN
              DECLARE v_factor BIGINT DEFAULT 1;
              IF NEW.unit_id IS NOT NULL THEN
                SELECT COALESCE(u.factor_to_smallest,1) INTO v_factor
                FROM `{$unitTable}` u WHERE u.id = NEW.unit_id LIMIT 1;
              END IF;

              SET NEW.quantity_in_basic_unit = COALESCE(NEW.quantity,0) * v_factor;
            END
        ");

        // BEFORE UPDATE
        DB::unprepared("
            CREATE TRIGGER trg_stock_balances_bu
            BEFORE UPDATE ON stock_balances
            FOR EACH ROW
            BEGIN
              DECLARE v_factor BIGINT DEFAULT 1;
              IF NEW.unit_id IS NOT NULL THEN
                SELECT COALESCE(u.factor_to_smallest,1) INTO v_factor
                FROM `{$unitTable}` u WHERE u.id = NEW.unit_id LIMIT 1;
              END IF;

              SET NEW.quantity_in_basic_unit = COALESCE(NEW.quantity,0) * v_factor;
            END
        ");

        // Backfill لكل البيانات الحالية لتظهر فورًا في التقارير
        DB::statement("
            UPDATE stock_balances sb
            LEFT JOIN `{$unitTable}` u ON u.id = sb.unit_id
            SET sb.quantity_in_basic_unit = COALESCE(sb.quantity,0) * COALESCE(u.factor_to_smallest,1)
        ");
    }

    public function down(): void
    {
        // رجوع بسيط: احذف التريجرات فقط
        DB::unprepared('DROP TRIGGER IF EXISTS trg_stock_balances_bi');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_stock_balances_bu');
        // لا نلغي الأعمدة لتجنب فقد البيانات
    }
};
