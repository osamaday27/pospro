<?php

namespace Tests\Concerns;

use App\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/** بيانات أساسية للاختبارات: مستخدمون بأدوار، مخزن، أصناف بوحدات، خزنة وعملة */
trait BuildsPosFixtures
{
    protected function seedSecurity(): void
    {
        $this->seed(\Database\Seeders\SecuritySeeder::class);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function userWithRole(string $role): User
    {
        $user = User::create([
            'name' => ucfirst($role),
            'email' => $role . uniqid() . '@test.local',
            'password' => bcrypt('password'),
            'roles_name' => [$role],
            'Status' => 'active',
        ]);
        $user->email_verified_at = now();
        $user->save();
        $user->assignRole(Role::findByName($role, 'web'));

        return $user;
    }

    protected function makeWarehouse(string $code = 'WH1'): int
    {
        return DB::table('warehouses')->insertGetId([
            'code' => $code . uniqid(),
            'name' => json_encode(['ar' => 'مخزن ' . $code, 'en' => 'Warehouse ' . $code]),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function makeUnit(string $name): int
    {
        return DB::table('unit')->insertGetId([
            'name' => json_encode(['ar' => $name, 'en' => $name]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * صنف بثلاث وحدات: قطعة (صغرى)، علبة = 12 قطعة (وسطى)، كرتونة = 10 علب (كبرى).
     *
     * @return array{product:int, piece:int, box:int, carton:int}
     */
    protected function makeProductWithUnits(int $warehouseId, float $piecePrice = 5): array
    {
        $piece = $this->makeUnit('قطعة');
        $box = $this->makeUnit('علبة');
        $carton = $this->makeUnit('كرتونة');

        $product = DB::table('products')->insertGetId([
            'code' => 'P' . uniqid(),
            'name_ar' => 'صنف تجريبي',
            'name_en' => 'Test product',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ([
            ['small', $piece, 1, $piecePrice, 1],
            ['medium', $box, 12, $piecePrice * 12, 0],
            ['large', $carton, 10, $piecePrice * 120, 0],
        ] as [$level, $unit, $factor, $price, $default]) {
            DB::table('product_units')->insert([
                'product_id' => $product,
                'unit_id' => $unit,
                'level' => $level,
                'cost_price' => $price / 2,
                'sale_price' => $price,
                'conversion_factor' => $factor,
                'is_default' => $default,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('warehouse_product')->insert([
            'warehouse_id' => $warehouseId,
            'product_id' => $product,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return compact('product', 'piece', 'box', 'carton');
    }

    protected function makeCashbox(): array
    {
        $currency = DB::table('currencies')->insertGetId([
            'code' => 'EGP' . substr(uniqid(), -4),
            'name' => json_encode(['ar' => 'جنيه', 'en' => 'Pound']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cashbox = DB::table('finance_settings')->insertGetId([
            'name' => json_encode(['ar' => 'خزنة', 'en' => 'Cashbox']),
            'currency_id' => $currency,
            'is_available' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ['currency' => $currency, 'cashbox' => $cashbox];
    }

    protected function stockOf(int $productId, int $warehouseId): float
    {
        return (float) DB::table('product_store_balances')
            ->where('product_id', $productId)
            ->where('store_id', $warehouseId)
            ->sum('quantity');
    }
}
