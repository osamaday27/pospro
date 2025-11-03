<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('product_store_balances', function (Blueprint $table) {
            if (! Schema::hasColumn('product_store_balances', 'reference')) {
                $table->string('reference', 190)->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_store_balances', function (Blueprint $table) {
            if (Schema::hasColumn('product_store_balances', 'reference')) {
                $table->dropColumn('reference');
            }
        });
    }
};
