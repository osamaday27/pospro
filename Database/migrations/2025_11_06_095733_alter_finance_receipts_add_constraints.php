<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) تأكيد وجود amount_total باسم النهائي
        if (! Schema::hasColumn('finance_receipts', 'amount_total')) {
            if (Schema::hasColumn('finance_receipts', 'amount_total_new')) {
                // إعادة تسمية بطريقة متوافقة مع MariaDB (بدون doctrine)
                DB::statement(
                    'ALTER TABLE `finance_receipts`
                     CHANGE `amount_total_new` `amount_total` DECIMAL(18,2) NOT NULL DEFAULT 0.00'
                );
            } else {
                Schema::table('finance_receipts', function (Blueprint $table) {
                    $table->decimal('amount_total', 18, 2)
                          ->default(0.00)
                          ->after('method');
                });
            }
        }

        // 2) لو الاتنين موجودين: انسخ القيم احترسًا ثم احذف المؤقت
        if (Schema::hasColumn('finance_receipts', 'amount_total_new')
            && Schema::hasColumn('finance_receipts', 'amount_total')) {

            DB::table('finance_receipts')->update([
                'amount_total' => DB::raw('COALESCE(amount_total_new, amount_total, 0)')
            ]);

            Schema::table('finance_receipts', function (Blueprint $table) {
                $table->dropColumn('amount_total_new');
            });
        }

        // 3) method ENUM + default
        if (Schema::hasColumn('finance_receipts', 'method')) {
            DB::statement(
                "ALTER TABLE `finance_receipts`
                 MODIFY `method` ENUM('cash','bank','pos','transfer') NOT NULL DEFAULT 'cash'"
            );
        }

        // 4) فهارس مفيدة
        Schema::table('finance_receipts', function (Blueprint $table) {
            $this->addIndexIfMissing('finance_receipts','receipt_date','fr_receipt_date_idx');
            $this->addIndexIfMissing('finance_receipts','status','fr_status_idx');
            $this->addIndexIfMissing('finance_receipts','method','fr_method_idx');
            $this->addIndexIfMissing('finance_receipts','finance_settings_id','fr_finset_idx');
            if (Schema::hasColumn('finance_receipts','customer_id')) {
                $this->addIndexIfMissing('finance_receipts','customer_id','fr_customer_idx');
            }
        });

        // 5) علاقات خارجية (آمنة/اختيارية)
        if (Schema::hasTable('finance_settings') && Schema::hasColumn('finance_receipts','finance_settings_id')) {
            $this->addFkIfMissing('finance_receipts','fr_finset_fk','finance_settings_id','finance_settings','id','cascade','cascade');
        }
        if (Schema::hasTable('currencies') && Schema::hasColumn('finance_receipts','currency_id')) {
            $this->addFkIfMissing('finance_receipts','fr_currency_fk','currency_id','currencies','id','set null','set null');
        }
        if (Schema::hasTable('customers') && Schema::hasColumn('finance_receipts','customer_id')) {
            $this->addFkIfMissing('finance_receipts','fr_customer_fk','customer_id','customers','id','set null','set null');
        }
        if (Schema::hasTable('users')) {
            foreach (['delivered_by_user_id'=>'fr_delivered_by_fk',
                      'received_by_user_id'=>'fr_received_by_fk',
                      'canceled_by'=>'fr_canceled_by_fk',
                      'created_by'=>'fr_created_by_fk',
                      'updated_by'=>'fr_updated_by_fk'] as $col => $fk) {
                if (Schema::hasColumn('finance_receipts',$col)) {
                    $this->addFkIfMissing('finance_receipts',$fk,$col,'users','id','set null','set null');
                }
            }
        }
    }

    public function down(): void
    {
        // رجوع بسيط: إعادة إنشاء العمود المؤقت ونقل القيم
        if (! Schema::hasColumn('finance_receipts', 'amount_total_new')
            && Schema::hasColumn('finance_receipts','amount_total')) {

            Schema::table('finance_receipts', function (Blueprint $table) {
                $table->decimal('amount_total_new', 18, 2)->default(0.00)->after('updated_at');
            });

            DB::table('finance_receipts')->update([
                'amount_total_new' => DB::raw('COALESCE(amount_total,0)')
            ]);

            Schema::table('finance_receipts', function (Blueprint $table) {
                $table->dropColumn('amount_total');
            });
        }

        // حذف الـ FKs لو اتضافت
        foreach ([
            'fr_finset_fk','fr_currency_fk','fr_customer_fk',
            'fr_delivered_by_fk','fr_received_by_fk',
            'fr_canceled_by_fk','fr_created_by_fk','fr_updated_by_fk'
        ] as $fk) {
            $this->dropFkIfExists('finance_receipts', $fk);
        }

        // حذف الفهارس
        foreach ([
            'fr_receipt_date_idx','fr_status_idx','fr_method_idx',
            'fr_finset_idx','fr_customer_idx'
        ] as $idx) {
            $this->dropIndexIfExists('finance_receipts', $idx);
        }
    }

    /* ---------------- Helpers ---------------- */

    private function addIndexIfMissing(string $table, string $col, string $indexName): void
    {
        $exists = DB::select("
            SELECT 1 FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name = ?
              AND index_name = ?
            LIMIT 1
        ", [$table, $indexName]);

        if (!$exists) {
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` (`{$col}`)");
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        try { DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`"); } catch (\Throwable $e) {}
    }

    private function addFkIfMissing(
        string $table, string $fkName, string $col,
        string $refTable, string $refCol = 'id',
        string $onDelete = 'cascade', string $onUpdate = 'cascade'
    ): void {
        $exists = DB::select("
            SELECT 1 FROM information_schema.REFERENTIAL_CONSTRAINTS
            WHERE CONSTRAINT_SCHEMA = DATABASE()
              AND CONSTRAINT_NAME = ?
              AND TABLE_NAME = ?
            LIMIT 1
        ", [$fkName, $table]);

        if ($exists) return;

        // لازم فهرس على العمود قبل إنشاء FK
        try { DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$fkName}_idx` (`{$col}`)"); } catch (\Throwable $e) {}

        DB::statement("
            ALTER TABLE `{$table}`
            ADD CONSTRAINT `{$fkName}`
            FOREIGN KEY (`{$col}`) REFERENCES `{$refTable}`(`{$refCol}`)
            ON DELETE " . strtoupper($onDelete) . "
            ON UPDATE " . strtoupper($onUpdate)
        );
    }

    private function dropFkIfExists(string $table, string $fkName): void
    {
        try { DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fkName}`"); } catch (\Throwable $e) {}
        try { DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$fkName}_idx`"); } catch (\Throwable $e) {}
    }
};
