<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $table = 'area';

    public function up(): void
    {
        $db = DB::getDatabaseName();
        $oldNew = [
            'id_country'        => 'country_id',
            'id_governoratees'  => 'governorate_id',
            'id_city'           => 'city_id',
        ];

        // 0) إسقاط أي مفاتيح أجنبية مرتبطة بالأعمدة المراد إعادة تسميتها
        $fks = DB::select("
            SELECT CONSTRAINT_NAME, COLUMN_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME   = ?
              AND COLUMN_NAME IN ('id_country','id_governoratees','id_city')
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ", [$db, $this->table]);

        foreach ($fks as $fk) {
            try {
                DB::statement("ALTER TABLE `{$this->table}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
            } catch (\Throwable $e) {}
        }

        // 1) إسقاط أي فهارس على الأعمدة القديمة (قد تكون أنشئت مع الـ FK)
        $idxs = DB::select("
            SELECT DISTINCT INDEX_NAME, COLUMN_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME   = ?
              AND COLUMN_NAME IN ('id_country','id_governoratees','id_city')
        ", [$db, $this->table]);

        foreach ($idxs as $idx) {
            if (strtolower($idx->INDEX_NAME) === 'primary') continue;
            try {
                DB::statement("ALTER TABLE `{$this->table}` DROP INDEX `{$idx->INDEX_NAME}`");
            } catch (\Throwable $e) {}
        }

        // 2) إعادة التسمية (مع الحفاظ على نفس النوع: BIGINT UNSIGNED NOT NULL)
        foreach ($oldNew as $old => $new) {
            if (Schema::hasColumn($this->table, $old)) {
                DB::statement("
                    ALTER TABLE `{$this->table}`
                    CHANGE `{$old}` `{$new}` BIGINT(20) UNSIGNED NOT NULL
                ");
            }
        }

        // 3) إنشاء فهارس بسيطة على الأعمدة الجديدة (إن لم توجد)
        $existingIndexes = collect(DB::select("
            SELECT DISTINCT INDEX_NAME FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
        ", [$db, $this->table]))->pluck('INDEX_NAME')->all();

        $indexMap = [
            'country_id'      => 'area_country_id_idx',
            'governorate_id'  => 'area_governorate_id_idx',
            'city_id'         => 'area_city_id_idx',
        ];

        foreach ($indexMap as $col => $idxName) {
            if (!in_array($idxName, $existingIndexes, true) && Schema::hasColumn($this->table, $col)) {
                DB::statement("CREATE INDEX `{$idxName}` ON `{$this->table}` (`{$col}`)");
            }
        }

        // (اختياري) لو عايز ترجع المفاتيح الأجنبية بعد التسمية،
        // عدّل أسماء الجداول تحت حسب هيكل مشروعك ثم أزل التعليقات:
        /*
        Schema::table($this->table, function (Blueprint $table) {
            if (Schema::hasColumn($this->table, 'country_id')) {
                $table->foreign('country_id')->references('id')->on('countries')->nullOnDelete();
            }
            if (Schema::hasColumn($this->table, 'governorate_id')) {
                $table->foreign('governorate_id')->references('id')->on('governorates')->nullOnDelete();
            }
            if (Schema::hasColumn($this->table, 'city_id')) {
                $table->foreign('city_id')->references('id')->on('cities')->nullOnDelete();
            }
        });
        */
    }

    public function down(): void
    {
        $db = DB::getDatabaseName();
        $newOld = [
            'country_id'      => 'id_country',
            'governorate_id'  => 'id_governoratees',
            'city_id'         => 'id_city',
        ];

        // أسقط أي FK/Index على الأعمدة الجديدة قبل الرجوع
        $fks = DB::select("
            SELECT CONSTRAINT_NAME, COLUMN_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME   = ?
              AND COLUMN_NAME IN ('country_id','governorate_id','city_id')
              AND REFERENCED_TABLE_NAME IS NOT NULL
        ", [$db, $this->table]);

        foreach ($fks as $fk) {
            try { DB::statement("ALTER TABLE `{$this->table}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`"); } catch (\Throwable $e) {}
        }

        $idxs = DB::select("
            SELECT DISTINCT INDEX_NAME, COLUMN_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME   = ?
              AND COLUMN_NAME IN ('country_id','governorate_id','city_id')
        ", [$db, $this->table]);

        foreach ($idxs as $idx) {
            if (strtolower($idx->INDEX_NAME) === 'primary') continue;
            try { DB::statement("ALTER TABLE `{$this->table}` DROP INDEX `{$idx->INDEX_NAME}`"); } catch (\Throwable $e) {}
        }

        foreach ($newOld as $new => $old) {
            if (Schema::hasColumn($this->table, $new)) {
                DB::statement("
                    ALTER TABLE `{$this->table}`
                    CHANGE `{$new}` `{$old}` BIGINT(20) UNSIGNED NOT NULL
                ");
            }
        }
    }
};
