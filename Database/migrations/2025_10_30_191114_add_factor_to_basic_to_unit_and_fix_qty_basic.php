<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 0) حدد اسم جدول الوحدات الحقيقي: 'unit' أو 'units'
        $unitTable = null;
        if (Schema::hasTable('unit'))  { $unitTable = 'unit'; }
        if (Schema::hasTable('units')) { $unitTable = 'units'; }

        // 1) أضف عمود factor_to_basic لو الجدول موجود والعمود غير موجود
        $hasFactor = false;
        if ($unitTable) {
            if (!Schema::hasColumn($unitTable, 'factor_to_basic')) {
                Schema::table($unitTable, function (Blueprint $table) {
                    $table->decimal('factor_to_basic', 18, 6)->default(1)->after('name');
                });
            }
            $hasFactor = Schema::hasColumn($unitTable, 'factor_to_basic');
        }

        // 2) تأكد أن أعمدة الرصيد رقمية
        DB::statement("
            ALTER TABLE `stock_balances`
              MODIFY COLUMN `quantity` DECIMAL(18,4) NULL,
              MODIFY COLUMN `quantity_in_basic_unit` DECIMAL(18,4) NULL
        ");

        // 3) Backfill أولي لـ quantity_in_basic_unit
        if ($unitTable && $hasFactor) {
            DB::statement("
                UPDATE `stock_balances` AS sb
                LEFT JOIN `{$unitTable}` AS u ON u.id = sb.unit_id
                SET sb.`quantity_in_basic_unit` = COALESCE(sb.`quantity`,0) * COALESCE(u.`factor_to_basic`, 1)
            ");
        } else {
            // لو مفيش عمود عامل تحويل، على الأقل خلِّ الأساس = الكمية مؤقتًا
            DB::statement("
                UPDATE `stock_balances` AS sb
                SET sb.`quantity_in_basic_unit` = COALESCE(sb.`quantity`,0)
            ");
        }

        // 4) حاول تهيئة factor_to_basic بقيم تقريبية (اختياري)
        if ($unitTable && $hasFactor) {
            try {
                // عدّل الأنماط حسب مسمياتك/أكوادك الفعلية
                DB::statement("UPDATE `{$unitTable}` SET `factor_to_basic` = 1     WHERE LOWER(`name`) REGEXP '(kg|كيلوجرام|كجم)' OR LOWER(COALESCE(`code`,'')) REGEXP '(^kg$)';");
                DB::statement("UPDATE `{$unitTable}` SET `factor_to_basic` = 1000  WHERE LOWER(`name`) REGEXP '(طن|ton)'               OR LOWER(COALESCE(`code`,'')) REGEXP '(^ton$)';");
                DB::statement("UPDATE `{$unitTable}` SET `factor_to_basic` = 0.001 WHERE LOWER(`name`) REGEXP '(جرام|gram|g)'          OR LOWER(COALESCE(`code`,'')) REGEXP '(^g$)';");
                DB::statement("UPDATE `{$unitTable}` SET `factor_to_basic` = 1     WHERE LOWER(`name`) REGEXP '(قطعة|pcs|piece)'       OR LOWER(COALESCE(`code`,'')) REGEXP '(pcs|pc)';");
            } catch (\Throwable $e) {
                // تجاهل لو مفيش عمود code أو لو الأسماء مختلفة
            }
        }

        // 5) احذف أي تريجر قديم وأعد إنشاء التريجرات بناءً على توافر factor_to_basic
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bi`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bu`;");

        if ($unitTable && $hasFactor) {
            // نسخة تعتمد على factor_to_basic
            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bi`
            BEFORE INSERT ON `stock_balances`
            FOR EACH ROW
            BEGIN
                DECLARE v_factor DECIMAL(18,6) DEFAULT 1;
                IF NEW.unit_id IS NOT NULL THEN
                    SELECT COALESCE(factor_to_basic,1) INTO v_factor
                    FROM `{$unitTable}` WHERE `id` = NEW.`unit_id` LIMIT 1;
                END IF;
                IF NEW.`quantity` IS NULL THEN SET NEW.`quantity` = 0; END IF;
                SET NEW.`quantity_in_basic_unit` = NEW.`quantity` * v_factor;
            END;");

            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bu`
            BEFORE UPDATE ON `stock_balances`
            FOR EACH ROW
            BEGIN
                DECLARE v_factor DECIMAL(18,6) DEFAULT 1;
                DECLARE v_unit_id BIGINT;
                SET v_unit_id = COALESCE(NEW.`unit_id`, OLD.`unit_id`);
                IF v_unit_id IS NOT NULL THEN
                    SELECT COALESCE(factor_to_basic,1) INTO v_factor
                    FROM `{$unitTable}` WHERE `id` = v_unit_id LIMIT 1;
                END IF;
                IF NEW.`quantity` IS NULL THEN SET NEW.`quantity` = 0; END IF;
                SET NEW.`quantity_in_basic_unit` = NEW.`quantity` * v_factor;
            END;");
        } else {
            // نسخة احتياطية لا تعتمد على العمود (تحسب الأساس = الكمية فقط)
            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bi`
            BEFORE INSERT ON `stock_balances`
            FOR EACH ROW
            BEGIN
                IF NEW.`quantity` IS NULL THEN SET NEW.`quantity` = 0; END IF;
                SET NEW.`quantity_in_basic_unit` = NEW.`quantity`;
            END;");

            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bu`
            BEFORE UPDATE ON `stock_balances`
            FOR EACH ROW
            BEGIN
                IF NEW.`quantity` IS NULL THEN SET NEW.`quantity` = 0; END IF;
                SET NEW.`quantity_in_basic_unit` = NEW.`quantity`;
            END;");
        }
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bi`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bu`;");
        // مُمكن ترجع النوع لنصي أو تحذف العمود لو حبيت — تركته بدون تغيير لتفادي فقدان بيانات.
    }
};
