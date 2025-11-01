<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // نحدّد اسم جدول الوحدات (عندك إما unit أو units)
        $unitTable = null;
        if (Schema::hasTable('unit'))  { $unitTable = 'unit'; }
        if (Schema::hasTable('units')) { $unitTable = 'units'; }

        // تأكيد وجود عمود "factor_to_smallest" كعدد صحيح (عدد الوحدات الأصغر داخل وحدة واحدة)
        if ($unitTable) {
            if (!Schema::hasColumn($unitTable, 'factor_to_smallest')) {
                Schema::table($unitTable, function (Blueprint $t) {
                    $t->unsignedBigInteger('factor_to_smallest')->default(1)->after('name');
                });
            } else {
                DB::statement("ALTER TABLE `{$unitTable}` 
                               MODIFY `factor_to_smallest` BIGINT UNSIGNED NOT NULL DEFAULT 1");
            }
        }

        // نجعل الكميات أعداد صحيحة
        DB::statement("
            ALTER TABLE `stock_balances`
              MODIFY `quantity` BIGINT NULL,
              MODIFY `quantity_in_basic_unit` BIGINT NULL
        ");

        // تعبئة أولية للـ quantity_in_basic_unit = quantity * factor_to_smallest
        if ($unitTable && Schema::hasColumn($unitTable, 'factor_to_smallest')) {
            DB::statement("
                UPDATE `stock_balances` sb
                LEFT JOIN `{$unitTable}` u ON u.id = sb.unit_id
                SET sb.`quantity_in_basic_unit` = COALESCE(sb.`quantity`,0) * COALESCE(u.`factor_to_smallest`,1)
            ");
        } else {
            DB::statement("
                UPDATE `stock_balances` 
                SET `quantity_in_basic_unit` = COALESCE(`quantity`,0)
            ");
        }

        // إزالة أي تريجرات سابقة
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bi`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bu`;");

        // إنشاء تريجرات قبل الإدراج/التحديث لتحديث quantity_in_basic_unit تلقائياً
        if ($unitTable && Schema::hasColumn($unitTable, 'factor_to_smallest')) {
            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bi`
            BEFORE INSERT ON `stock_balances`
            FOR EACH ROW
            BEGIN
                DECLARE v_factor BIGINT DEFAULT 1;
                IF NEW.unit_id IS NOT NULL THEN
                    SELECT COALESCE(factor_to_smallest,1) INTO v_factor
                    FROM `{$unitTable}` WHERE id = NEW.unit_id LIMIT 1;
                END IF;
                SET NEW.quantity := COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit := NEW.quantity * v_factor;
            END;");

            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bu`
            BEFORE UPDATE ON `stock_balances`
            FOR EACH ROW
            BEGIN
                DECLARE v_factor BIGINT DEFAULT 1;
                DECLARE v_unit BIGINT;
                SET v_unit := COALESCE(NEW.unit_id, OLD.unit_id);
                IF v_unit IS NOT NULL THEN
                    SELECT COALESCE(factor_to_smallest,1) INTO v_factor
                    FROM `{$unitTable}` WHERE id = v_unit LIMIT 1;
                END IF;
                SET NEW.quantity := COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit := NEW.quantity * v_factor;
            END;");
        } else {
            // في حال لا يوجد جدول وحدات/عمود معامل: نعتبر الأصغر=نفس الوحدة
            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bi`
            BEFORE INSERT ON `stock_balances`
            FOR EACH ROW
            BEGIN
                SET NEW.quantity := COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit := NEW.quantity;
            END;");

            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bu`
            BEFORE UPDATE ON `stock_balances`
            FOR EACH ROW
            BEGIN
                SET NEW.quantity := COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit := NEW.quantity;
            END;");
        }
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bi`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bu`;");
        // نترك الأعمدة كما هي حتى لا نخسر بيانات
    }
};
