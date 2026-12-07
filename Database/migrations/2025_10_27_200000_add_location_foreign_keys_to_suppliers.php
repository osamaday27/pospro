<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * روابط موقع المورد بجداول الأماكن الفعلية (country / governorate / city / area).
 * كانت تشير سابقاً لجداول غير موجودة (countries / governorates / cities / areas)
 * فكان حفظ أي مورد بموقع يفشل.
 */
return new class extends Migration
{
    private array $links = [
        'country_id' => 'country',
        'governorate_id' => 'governorate',
        'city_id' => 'city',
        'area_id' => 'area',
    ];

    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            foreach ($this->links as $column => $target) {
                $table->foreign($column, "suppliers_{$column}_fk")->references('id')->on($target)->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            foreach (array_keys($this->links) as $column) {
                $table->dropForeign("suppliers_{$column}_fk");
            }
        });
    }
};
