<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // اكتشاف اسم جدول الوحدات الحقيقي
        $unitTable = null;
        if (Schema::hasTable('unit'))  { $unitTable = 'unit'; }
        if (Schema::hasTable('units')) { $unitTable = 'units'; }

        // تأكيد وجود factor_to_basic كعدد صحيح
        if ($unitTable) {
            if (!Schema::hasColumn($unitTable, 'factor_to_basic')) {
                Schema::table($unitTable, function (Blueprint $table) {
                    $table->bigInteger('factor_to_basic')->default(1)->after('name');
                });
            } else {
                // في حالة كان ديسمل – نحوله لعدد صحيح
                DB::statement("ALTER TABLE `{$unitTable}` MODIFY `factor_to_basic` BIGINT NOT NULL DEFAULT 1");
            }
        }

        // تحويل quantity و quantity_in_basic_unit إلى أعداد صحيحة
        DB::statement("
            ALTER TABLE `stock_balances`
              MODIFY `quantity` BIGINT NULL,
              MODIFY `quantity_in_basic_unit` BIGINT NULL
        ");

        // تعبئة أولية (Backfill) كأعداد صحيحة
        if ($unitTable && Schema::hasColumn($unitTable, 'factor_to_basic')) {
            DB::statement("
                UPDATE `stock_balances` sb
                LEFT JOIN `{$unitTable}` u ON u.id = sb.unit_id
                SET sb.`quantity_in_basic_unit` = CAST(COALESCE(sb.`quantity`,0) * COALESCE(u.`factor_to_basic`,1) AS SIGNED)
            ");
        } else {
            DB::statement("
                UPDATE `stock_balances` sb
                SET sb.`quantity_in_basic_unit` = CAST(COALESCE(sb.`quantity`,0) AS SIGNED)
            ");
        }

        // حذف التريجرات القديمة إن وجدت
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bi`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bu`;");

        // إنشاء تريجرات صحيحة تعتمد على factor_to_basic (كأعداد صحيحة)
        if ($unitTable && Schema::hasColumn($unitTable, 'factor_to_basic')) {
            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bi`
            BEFORE INSERT ON `stock_balances`
            FOR EACH ROW
            BEGIN
                DECLARE v_factor BIGINT DEFAULT 1;
                IF NEW.unit_id IS NOT NULL THEN
                    SELECT COALESCE(factor_to_basic,1) INTO v_factor
                    FROM `{$unitTable}` WHERE id = NEW.unit_id LIMIT 1;
                END IF;
                SET NEW.quantity = COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit = CAST(NEW.quantity * v_factor AS SIGNED);
            END;");

            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bu`
            BEFORE UPDATE ON `stock_balances`
            FOR EACH ROW
            BEGIN
                DECLARE v_factor BIGINT DEFAULT 1;
                DECLARE v_unit BIGINT;
                SET v_unit = COALESCE(NEW.unit_id, OLD.unit_id);
                IF v_unit IS NOT NULL THEN
                    SELECT COALESCE(factor_to_basic,1) INTO v_factor
                    FROM `{$unitTable}` WHERE id = v_unit LIMIT 1;
                END IF;
                SET NEW.quantity = COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit = CAST(NEW.quantity * v_factor AS SIGNED);
            END;");
        } else {
            // نسخة احتياطية بدون factor_to_basic (الأساسي = الكمية)
            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bi`
            BEFORE INSERT ON `stock_balances`
            FOR EACH ROW
            BEGIN
                SET NEW.quantity = COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit = CAST(NEW.quantity AS SIGNED);
            END;");

            DB::unprepared("
            CREATE TRIGGER `trg_stock_balances_bu`
            BEFORE UPDATE ON `stock_balances`
            FOR EACH ROW
            BEGIN
                SET NEW.quantity = COALESCE(NEW.quantity,0);
                SET NEW.quantity_in_basic_unit = CAST(NEW.quantity AS SIGNED);
            END;");
        }
    }

    public function down(): void
    {
        // رجوع بسيط: حذف التريجرات فقط (اترك الأعمدة صحيحة لو مش عايز تفقد بيانات)
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bi`;");
        DB::unprepared("DROP TRIGGER IF EXISTS `trg_stock_balances_bu`;");
    }
};
