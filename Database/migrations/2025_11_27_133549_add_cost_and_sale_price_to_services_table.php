<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // حقل سعر التكلفة
            $table->decimal('cost_price', 15, 2)
                ->nullable()
                ->after('description_en');

            // حقل سعر البيع
            $table->decimal('sale_price', 15, 2)
                ->nullable()
                ->after('cost_price');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['cost_price', 'sale_price']);
        });
    }
};
