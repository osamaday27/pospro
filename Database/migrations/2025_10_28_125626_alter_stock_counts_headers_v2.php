<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function indexExists(string $table, string $index): bool
    {
        $db  = DB::getDatabaseName();
        $row = DB::selectOne(
            'SELECT COUNT(*) AS c
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND INDEX_NAME = ?
             LIMIT 1',
            [$db, $table, $index]
        );
        return (int)($row->c ?? 0) > 0;
    }

    public function up(): void
    {
        // أضف عمود الحذف الناعم لو ناقص
        Schema::table('stock_counts', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_counts','deleted_at')) {
                $table->softDeletes();
            }
        });

        // أنشئ الفهارس فقط إذا لم تكن موجودة
        if (! $this->indexExists('stock_counts', 'stock_counts_warehouse_id_status_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->index(['warehouse_id','status'], 'stock_counts_warehouse_id_status_index'));
        }
        if (! $this->indexExists('stock_counts', 'stock_counts_policy_status_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->index(['policy','status'], 'stock_counts_policy_status_index'));
        }
        if (! $this->indexExists('stock_counts', 'stock_counts_started_at_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->index(['started_at'], 'stock_counts_started_at_index'));
        }
        if (! $this->indexExists('stock_counts', 'stock_counts_approved_at_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->index(['approved_at'], 'stock_counts_approved_at_index'));
        }
    }

    public function down(): void
    {
        if ($this->indexExists('stock_counts', 'stock_counts_warehouse_id_status_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->dropIndex('stock_counts_warehouse_id_status_index'));
        }
        if ($this->indexExists('stock_counts', 'stock_counts_policy_status_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->dropIndex('stock_counts_policy_status_index'));
        }
        if ($this->indexExists('stock_counts', 'stock_counts_started_at_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->dropIndex('stock_counts_started_at_index'));
        }
        if ($this->indexExists('stock_counts', 'stock_counts_approved_at_index')) {
            Schema::table('stock_counts', fn (Blueprint $t)
                => $t->dropIndex('stock_counts_approved_at_index'));
        }
    }
};
