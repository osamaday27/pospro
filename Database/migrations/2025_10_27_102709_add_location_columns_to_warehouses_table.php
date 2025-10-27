<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('warehouses', function (Blueprint $table) {
            if (!Schema::hasColumn('warehouses','country_id')) $table->unsignedBigInteger('country_id')->nullable()->after('warehouse_type');
            if (!Schema::hasColumn('warehouses','governorate_id'))   $table->unsignedBigInteger('governorate_id')->nullable()->after('country_id');
            if (!Schema::hasColumn('warehouses','city_id'))    $table->unsignedBigInteger('city_id')->nullable()->after('governorate_id');
            if (!Schema::hasColumn('warehouses','area_id'))    $table->unsignedBigInteger('area_id')->nullable()->after('city_id');
        });
    }
    public function down(): void {
        Schema::table('warehouses', function (Blueprint $table) {
            foreach (['area_id','city_id','governorate_id','country_id'] as $c) {
                if (Schema::hasColumn('warehouses', $c)) $table->dropColumn($c);
            }
        });
    }
};
