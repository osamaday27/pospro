<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // غيّر الـENUM إلى القيم المستخدمة في الكود
        DB::statement("
            ALTER TABLE `finance_receipts`
            MODIFY COLUMN `status`
            ENUM('draft','posted','returned','canceled')
            NOT NULL DEFAULT 'draft'
        ");
    }

    public function down(): void
    {
        // ارجاع محتمل (عدّل حسب حالتك القديمة)
        DB::statement("
            ALTER TABLE `finance_receipts`
            MODIFY COLUMN `status`
            ENUM('active','canceled')
            NOT NULL DEFAULT 'active'
        ");
    }
};
