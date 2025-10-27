<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $table = 'governorate';

    public function up(): void
    {
        $db = DB::getDatabaseName();

        // 0) إسقاط أي مفاتيح أجنبية على id_country (أياً كان اسم القيد)
        $fks = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME   = ?
              AND COLUMN_NAME  = 'id_country'
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ", [$db, $this->table]);

        foreach ($fks as $fk) {
            try { DB::statement("ALTER TABLE `{$this->table}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`"); } catch (\Throwable $e) {}
        }

        // 1) إسقاط أي فهارس على id_country
        $idxs = DB::select("
            SELECT DISTINCT INDEX_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME   = ?
              AND COLUMN_NAME  = 'id_country'
        ", [$db, $this->table]);

        foreach ($idxs as $idx) {
            if (strtolower($idx->INDEX_NAME) === 'primary') continue;
            try { DB::statement("ALTER TABLE `{$this->table}` DROP INDEX `{$idx->INDEX_NAME}`"); } catch (\Throwable $e) {}
        }

        // 2) إعادة التسمية (نفس النوع BIGINT UNSIGNED NOT NULL)
        if (Schema::hasColumn($this->table, 'id_country')) {
            DB::statement("
                ALTER TABLE `{$this->table}`
                CHANGE `id_country` `country_id` BIGINT(20) UNSIGNED NOT NULL
            ");
        }

        // 3) إنشاء فهرس بسيط على country_id (لو مش موجود)
        $hasIdx = DB::selectOne("
            SELECT COUNT(*) AS c FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND INDEX_NAME = 'governorate_country_id_idx'
        ", [$db, $this->table]);
        if (!$hasIdx || (int)$hasIdx->c === 0) {
            try { DB::statement("CREATE INDEX `governorate_country_id_idx` ON `{$this->table}` (`country_id`)"); } catch (\Throwable $e) {}
        }

        // (اختياري) رجّع FK بعد التسمية — عدّل اسم جدول الدول ثم أزل التعليقات:
        /*
        Schema::table($this->table, function (Blueprint $table) {
            $table->foreign('country_id', 'governorate_country_id_foreign')
                  ->references('id')->on('countries') // أو 'country' لو عندك مفرد
                  ->nullOnDelete();
        });
        */
    }

    public function down(): void
    {
        $db = DB::getDatabaseName();

        // إسقاط أي FK/Index على country_id قبل الرجوع
        $fks = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME   = ?
              AND COLUMN_NAME  = 'country_id'
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ", [$db, $this->table]);
        foreach ($fks as $fk) {
            try { DB::statement("ALTER TABLE `{$this->table}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`"); } catch (\Throwable $e) {}
        }
        try { DB::statement("ALTER TABLE `{$this->table}` DROP INDEX `governorate_country_id_idx`"); } catch (\Throwable $e) {}

        if (Schema::hasColumn($this->table, 'country_id')) {
            DB::statement("
                ALTER TABLE `{$this->table}`
                CHANGE `country_id` `id_country` BIGINT(20) UNSIGNED NOT NULL
            ");
        }
    }
};
