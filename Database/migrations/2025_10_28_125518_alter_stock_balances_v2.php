<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) إضافة الأعمدة الجديدة لو ناقصة
        Schema::table('stock_balances', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_balances', 'unit_id')) {
                $table->unsignedBigInteger('unit_id')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('stock_balances', 'quantity')) {
                $table->decimal('quantity', 24, 8)->default(0)->after('product_id');
            }
            if (!Schema::hasColumn('stock_balances', 'batch_no')) {
                $table->string('batch_no', 100)->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('stock_balances', 'expire_date')) {
                $table->date('expire_date')->nullable()->after('batch_no');
            }
            if (!Schema::hasColumn('stock_balances', 'quantity_in_basic_unit')) {
                $table->decimal('quantity_in_basic_unit', 24, 8)->default(0)->after('expire_date');
            }
        });

        // 2) ترحيل بيانات قديمة (onhand/uom -> الأعمدة الجديدة) لو الأعمدة القديمة موجودة
        if (Schema::hasColumn('stock_balances','onhand')) {
            $unitsByName = DB::table('unit')->select('id','name')->get()
                ->reduce(function($carry,$u){ $carry[mb_strtolower($u->name)] = (int)$u->id; return $carry; }, []);

            $rows = DB::table('stock_balances')->select('id','uom','onhand','product_id')->get();

            foreach ($rows as $r) {
                $uomName = $r->uom ? mb_strtolower((string)$r->uom) : null;
                $unitId  = $uomName && isset($unitsByName[$uomName]) ? $unitsByName[$uomName] : null;

                // factor تقريبي من products.units_matrix (إن أمكن)
                $factor = 1.0;
                $prod = DB::table('products')->select('unit_id','units_matrix')->where('id',$r->product_id)->first();
                if ($prod) {
                    $baseUnitId = (int)($prod->unit_id ?? 0);
                    $matrixRaw  = $prod->units_matrix;
                    $matrix     = is_array($matrixRaw) ? $matrixRaw :
                                  ((is_string($matrixRaw) && $matrixRaw !== '') ? json_decode($matrixRaw, true) : []);

                    if (is_array($matrix) && $unitId) {
                        foreach (['minor','middle','major'] as $k) {
                            if (isset($matrix[$k]) && is_array($matrix[$k])) {
                                $e = $matrix[$k];
                                $uid = $e['unit_id'] ?? $e['id'] ?? null;
                                $f   = $e['factor']   ?? 1;
                                if ($uid && (int)$uid === (int)$unitId) {
                                    $factor = (float)$f;
                                    break;
                                }
                            }
                        }
                    }
                    if ($unitId && $baseUnitId && $unitId === $baseUnitId) {
                        $factor = 1.0;
                    }
                }

                DB::table('stock_balances')->where('id', $r->id)->update([
                    'unit_id'                => $unitId,
                    'quantity'               => $r->onhand ?? 0,
                    'quantity_in_basic_unit' => (float)($r->onhand ?? 0) * (float)$factor,
                ]);
            }
        }

        // 3) إسقاط الأعمدة القديمة داخل try/catch (لا يفشل لو غير موجودة)
        foreach (['uom','onhand','last_trx_id','last_trx_date'] as $legacy) {
            try {
                DB::statement("ALTER TABLE `stock_balances` DROP COLUMN `$legacy`");
            } catch (\Throwable $e) {
                // تجاهل أي خطأ (العمود غير موجود بالفعل، أو أي سبب آخر)
            }
        }

        // 4) فهرس فريد لمنع الازدواج
        try {
            Schema::table('stock_balances', function (Blueprint $table) {
                $table->unique(
                    ['warehouse_id','product_id','unit_id','batch_no','expire_date'],
                    'stock_balances_unique_key'
                );
            });
        } catch (\Throwable $e) { /* ignore if exists */ }
    }

    public function down(): void
    {
        Schema::table('stock_balances', function (Blueprint $table) {
            // إزالة الأعمدة الجديدة
            if (Schema::hasColumn('stock_balances','quantity_in_basic_unit')) $table->dropColumn('quantity_in_basic_unit');
            if (Schema::hasColumn('stock_balances','expire_date'))            $table->dropColumn('expire_date');
            if (Schema::hasColumn('stock_balances','batch_no'))               $table->dropColumn('batch_no');
            if (Schema::hasColumn('stock_balances','quantity'))               $table->dropColumn('quantity');

            if (Schema::hasColumn('stock_balances','unit_id')) {
                try { $table->dropForeign(['unit_id']); } catch (\Throwable $e) {}
                $table->dropColumn('unit_id');
            }

            // إسقاط الفهرس الفريد
            try { $table->dropUnique('stock_balances_unique_key'); } catch (\Throwable $e) {}

            // إعادة الأعمدة القديمة (اختياري)
            if (!Schema::hasColumn('stock_balances','uom')) {
                $table->string('uom', 50)->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('stock_balances','onhand')) {
                $table->decimal('onhand', 24, 8)->default(0)->after('uom');
            }
        });
    }
};
