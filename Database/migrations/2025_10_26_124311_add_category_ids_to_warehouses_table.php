<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            // بعض إصدارات MariaDB تعامِل json كـ longtext داخلياً، json() آمن
            if (!Schema::hasColumn('warehouses', 'category_ids')) {
                $table->json('category_ids')->nullable()->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            if (Schema::hasColumn('warehouses', 'category_ids')) {
                $table->dropColumn('category_ids');
            }
        });
    }
};
