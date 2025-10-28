<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function colExists(string $table, string $column): bool
    {
        $db  = DB::getDatabaseName();
        $row = DB::selectOne(
            'SELECT COUNT(*) AS c
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?
             LIMIT 1',
            [$db, $table, $column]
        );
        return (int)($row->c ?? 0) > 0;
    }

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
        // 0) تأمين الأعمدة الأساسية الموجودة
        if (!Schema::hasTable('stock_count_lines')) return;

        // 1) بدل rename item_id -> product_id: أضف product_id ثم انسخ البيانات ثم احذف item_id
        if (! $this->colExists('stock_count_lines','product_id')) {
            Schema::table('stock_count_lines', function (Blueprint $table) {
                $table->unsignedBigInteger('product_id')->nullable();
            });
            if ($this->colExists('stock_count_lines','item_id')) {
                DB::statement('UPDATE stock_count_lines SET product_id = item_id WHERE product_id IS NULL');
                // احذف item_id بأمان
                try {
                    Schema::table('stock_count_lines', function (Blueprint $table) {
                        $table->dropColumn('item_id');
                    });
                } catch (\Throwable $e) {
                    // تجاهل لو فيه قيد/فهرس قديم؛ سنعالج لاحقًا عند الحاجة
                }
            }
        }

        // 2) أضف الأعمدة الجديدة بدون after
        Schema::table('stock_count_lines', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_count_lines', 'unit_id')) {
                $table->unsignedBigInteger('unit_id')->nullable();
            }
            if (!Schema::hasColumn('stock_count_lines', 'batch_no')) {
                $table->string('batch_no', 100)->nullable();
            }
            if (!Schema::hasColumn('stock_count_lines', 'expire_date')) {
                $table->date('expire_date')->nullable();
            }
        });

        // 3) إعادة تسمية أعمدة الكميات القديمة إن وُجدت — إن لم يدعم السيرفر rename، نتجنبها ونضيف الأعمدة الحديثة ثم ننسخ القيم
        // system_qty -> system_quantity
        if ($this->colExists('stock_count_lines','system_qty') && ! $this->colExists('stock_count_lines','system_quantity')) {
            Schema::table('stock_count_lines', function (Blueprint $table) {
                $table->decimal('system_quantity', 24, 8)->nullable();
            });
            DB::statement('UPDATE stock_count_lines SET system_quantity = system_qty WHERE system_quantity IS NULL');
            try {
                Schema::table('stock_count_lines', function (Blueprint $table) {
                    $table->dropColumn('system_qty');
                });
            } catch (\Throwable $e) {}
        }

        // counted_qty -> counted_quantity
        if ($this->colExists('stock_count_lines','counted_qty') && ! $this->colExists('stock_count_lines','counted_quantity')) {
            Schema::table('stock_count_lines', function (Blueprint $table) {
                $table->decimal('counted_quantity', 24, 8)->nullable();
            });
            DB::statement('UPDATE stock_count_lines SET counted_quantity = counted_qty WHERE counted_quantity IS NULL');
            try {
                Schema::table('stock_count_lines', function (Blueprint $table) {
                    $table->dropColumn('counted_qty');
                });
            } catch (\Throwable $e) {}
        }

        // difference_qty -> difference_quantity
        if ($this->colExists('stock_count_lines','difference_qty') && ! $this->colExists('stock_count_lines','difference_quantity')) {
            Schema::table('stock_count_lines', function (Blueprint $table) {
                $table->decimal('difference_quantity', 24, 8)->nullable();
            });
            DB::statement('UPDATE stock_count_lines SET difference_quantity = difference_qty WHERE difference_quantity IS NULL');
            try {
                Schema::table('stock_count_lines', function (Blueprint $table) {
                    $table->dropColumn('difference_qty');
                });
            } catch (\Throwable $e) {}
        }

        // 4) quantity_in_basic_unit
        if (! $this->colExists('stock_count_lines','quantity_in_basic_unit')) {
            Schema::table('stock_count_lines', function (Blueprint $table) {
                $table->decimal('quantity_in_basic_unit', 24, 8)->default(0);
            });
        }

        // 5) حذف batch_id القديم إن وُجد
        if ($this->colExists('stock_count_lines','batch_id')) {
            try {
                Schema::table('stock_count_lines', fn (Blueprint $t) => $t->dropColumn('batch_id'));
            } catch (\Throwable $e) {}
        }

        // 6) الفهرس الفريد (لو مش موجود)
        if (! $this->indexExists('stock_count_lines', 'stock_count_lines_unique_key')) {
            try {
                Schema::table('stock_count_lines', function (Blueprint $table) {
                    $table->unique(
                        ['stock_count_id','product_id','unit_id','batch_no','expire_date'],
                        'stock_count_lines_unique_key'
                    );
                });
            } catch (\Throwable $e) { /* ignore if creation failed due to legacy data */ }
        }
    }

    public function down(): void
    {
        // إسقاط الفهرس
        if ($this->indexExists('stock_count_lines', 'stock_count_lines_unique_key')) {
            Schema::table('stock_count_lines', fn (Blueprint $t) => $t->dropUnique('stock_count_lines_unique_key'));
        }

        // إزالة الأعمدة الجديدة
        Schema::table('stock_count_lines', function (Blueprint $table) {
            if (Schema::hasColumn('stock_count_lines','quantity_in_basic_unit')) $table->dropColumn('quantity_in_basic_unit');
            if (Schema::hasColumn('stock_count_lines','expire_date'))            $table->dropColumn('expire_date');
            if (Schema::hasColumn('stock_count_lines','batch_no'))               $table->dropColumn('batch_no');
            if (Schema::hasColumn('stock_count_lines','unit_id')) {
                try { $table->dropForeign(['unit_id']); } catch (\Throwable $e) {}
                $table->dropColumn('unit_id');
            }
        });

        // رجّع أسماء الكميات القديمة (اختياري)
        if (! $this->colExists('stock_count_lines','system_qty') && $this->colExists('stock_count_lines','system_quantity')) {
            Schema::table('stock_count_lines', fn (Blueprint $t) => $t->renameColumn('system_quantity','system_qty'));
        }
        if (! $this->colExists('stock_count_lines','counted_qty') && $this->colExists('stock_count_lines','counted_quantity')) {
            Schema::table('stock_count_lines', fn (Blueprint $t) => $t->renameColumn('counted_quantity','counted_qty'));
        }
        if (! $this->colExists('stock_count_lines','difference_qty') && $this->colExists('stock_count_lines','difference_quantity')) {
            Schema::table('stock_count_lines', fn (Blueprint $t) => $t->renameColumn('difference_quantity','difference_qty'));
        }

        // رجّع item_id (اختياري)، وانسخ البيانات من product_id ثم احذف product_id
        if (! $this->colExists('stock_count_lines','item_id')) {
            Schema::table('stock_count_lines', fn (Blueprint $t) => $t->unsignedBigInteger('item_id')->nullable());
            if ($this->colExists('stock_count_lines','product_id')) {
                DB::statement('UPDATE stock_count_lines SET item_id = product_id WHERE item_id IS NULL');
                try {
                    Schema::table('stock_count_lines', fn (Blueprint $t) => $t->dropColumn('product_id'));
                } catch (\Throwable $e) {}
            }
        }
    }
};
