<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ----- warehouse_category -----
        if (Schema::hasTable('warehouse_category')) {
            // اسقاط أي قيود قديمة لو موجودة
            $this->dropFkIfExists('warehouse_category', 'warehouse_category_warehouse_id_foreign');
            $this->dropFkIfExists('warehouse_category', 'warehouse_category_category_id_foreign');
            $this->dropIndexIfExists('warehouse_category', 'wh_cat_idx');

            Schema::table('warehouse_category', function (Blueprint $t) {
                // أعطِ أسماء مختلفة وفريدة
                $t->foreign('warehouse_id', 'fk_wc_warehouse')
                    ->references('id')->on('warehouses')->onDelete('cascade');
                $t->foreign('category_id', 'fk_wc_category')
                    ->references('id')->on('categories')->onDelete('cascade');

                $t->index(['warehouse_id','category_id'], 'idx_wc_wh_cat');
            });
        }

        // ----- warehouse_product -----
        if (Schema::hasTable('warehouse_product')) {
            $this->dropFkIfExists('warehouse_product', 'warehouse_product_warehouse_id_foreign');
            $this->dropFkIfExists('warehouse_product', 'warehouse_product_product_id_foreign');
            $this->dropIndexIfExists('warehouse_product', 'wh_prod_idx');

            Schema::table('warehouse_product', function (Blueprint $t) {
                $t->foreign('warehouse_id', 'fk_wp_warehouse')
                    ->references('id')->on('warehouses')->onDelete('cascade');
                $t->foreign('product_id', 'fk_wp_product')
                    ->references('id')->on('products')->onDelete('cascade');

                $t->index(['warehouse_id','product_id'], 'idx_wp_wh_prod');
            });
        }

        // ----- warehouse_managers -----
        if (Schema::hasTable('warehouse_managers')) {
            $this->dropFkIfExists('warehouse_managers', 'warehouse_managers_warehouse_id_foreign');
            $this->dropFkIfExists('warehouse_managers', 'warehouse_managers_user_id_foreign');
            $this->dropIndexIfExists('warehouse_managers', 'wh_mgr_idx');
            $this->dropIndexIfExists('warehouse_managers', 'wh_mgr_role_idx');

            Schema::table('warehouse_managers', function (Blueprint $t) {
                $t->foreign('warehouse_id', 'fk_wm_warehouse')
                    ->references('id')->on('warehouses')->onDelete('cascade');
                $t->foreign('user_id', 'fk_wm_user')
                    ->references('id')->on('users')->onDelete('cascade');

                $t->index(['warehouse_id','user_id'], 'idx_wm_wh_user');
                $t->index(['is_primary','status'], 'idx_wm_role_status');
            });
        }
    }

    public function down(): void
    {
        // warehouse_category
        if (Schema::hasTable('warehouse_category')) {
            Schema::table('warehouse_category', function (Blueprint $t) {
                try { $t->dropForeign('fk_wc_warehouse'); } catch (\Throwable $e) {}
                try { $t->dropForeign('fk_wc_category'); }  catch (\Throwable $e) {}
                try { $t->dropIndex('idx_wc_wh_cat'); }      catch (\Throwable $e) {}
            });
        }

        // warehouse_product
        if (Schema::hasTable('warehouse_product')) {
            Schema::table('warehouse_product', function (Blueprint $t) {
                try { $t->dropForeign('fk_wp_warehouse'); } catch (\Throwable $e) {}
                try { $t->dropForeign('fk_wp_product'); }   catch (\Throwable $e) {}
                try { $t->dropIndex('idx_wp_wh_prod'); }     catch (\Throwable $e) {}
            });
        }

        // warehouse_managers
        if (Schema::hasTable('warehouse_managers')) {
            Schema::table('warehouse_managers', function (Blueprint $t) {
                try { $t->dropForeign('fk_wm_warehouse'); } catch (\Throwable $e) {}
                try { $t->dropForeign('fk_wm_user'); }      catch (\Throwable $e) {}
                try { $t->dropIndex('idx_wm_wh_user'); }     catch (\Throwable $e) {}
                try { $t->dropIndex('idx_wm_role_status'); } catch (\Throwable $e) {}
            });
        }
    }

    /** Helpers */
    private function dropFkIfExists(string $table, string $fkName): void
    {
        try {
            // بعض الإصدارات تحتاج dropIndex قبل dropForeign لو الاسم مطابق للأندكس
            Schema::table($table, fn (Blueprint $t) => $t->dropForeign($fkName));
        } catch (\Throwable $e) {
            // تجاهل
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        try { Schema::table($table, fn (Blueprint $t) => $t->dropIndex($indexName)); }
        catch (\Throwable $e) {}
    }
};
