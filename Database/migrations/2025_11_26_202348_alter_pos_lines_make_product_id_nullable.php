<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AlterPosLinesMakeProductIdNullable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // نجعل product_id يقبل NULL علشان سطور الخدمات
        DB::statement('ALTER TABLE `pos_lines` MODIFY `product_id` BIGINT(20) UNSIGNED NULL;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // نرجّعه زي ما كان (لو حبيت ترجع الميجريشن)
        DB::statement('ALTER TABLE `pos_lines` MODIFY `product_id` BIGINT(20) UNSIGNED NOT NULL;');
    }
}
