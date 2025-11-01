<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // تأكيد أن العمود عددي (اختياري لو مضبوط عندك)
        Schema::table('stock_balances', function ($table) {
            // ملاحظة: لو العمود موجود كنص، غيّره لرقمي مناسب. مثلاً BIGINT.
            DB::statement("ALTER TABLE `stock_balances` 
                MODIFY `quantity_in_basic_unit` BIGINT NULL");
        });

        // حدّث البيانات الحالية مرة واحدة
        DB::statement("
            UPDATE `stock_balances`
            SET `quantity_in_basic_unit` = COALESCE(`quantity`,0) * COALESCE(`unit_id`,1)
        ");

        // احذف أي ترايجرز قديمة بنفس الاسم
        DB::unprepared("DROP TRIGGER IF EXISTS trg_stock_balances_bi;");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_stock_balances_bu;");

        // BEFORE INSERT: احسب الحقل = quantity * unit_id
        DB::unprepared("
            CREATE TRIGGER trg_stock_balances_bi
            BEFORE INSERT ON stock_balances
            FOR EACH ROW
            BEGIN
                SET NEW.quantity_in_basic_unit = COALESCE(NEW.quantity,0) * COALESCE(NEW.unit_id,1);
            END
        ");

        // BEFORE UPDATE: احسب الحقل = quantity * unit_id
        DB::unprepared("
            CREATE TRIGGER trg_stock_balances_bu
            BEFORE UPDATE ON stock_balances
            FOR EACH ROW
            BEGIN
                SET NEW.quantity_in_basic_unit = COALESCE(NEW.quantity,0) * COALESCE(NEW.unit_id,1);
            END
        ");
    }

    public function down(): void
    {
        // إرجاع الحالة كما كانت: حذف الترايجرز فقط
        DB::unprepared("DROP TRIGGER IF EXISTS trg_stock_balances_bi;");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_stock_balances_bu;");
        // لا نغيّر نوع العمود رجوعًا—لو عايز ترجّعه لنص أو NULL عدّل هنا حسب احتياجك
    }
};
