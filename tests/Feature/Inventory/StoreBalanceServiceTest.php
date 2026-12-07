<?php

namespace Tests\Feature\Inventory;

use App\Exceptions\InsufficientStockException;
use App\Services\Inventory\StoreBalanceService;
use App\Services\Inventory\UnitConversionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\BuildsPosFixtures;
use Tests\TestCase;

class StoreBalanceServiceTest extends TestCase
{
    use BuildsPosFixtures;
    use RefreshDatabase;

    private StoreBalanceService $stock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stock = app(StoreBalanceService::class);
    }

    public function test_unit_factors_follow_the_product_form_semantics(): void
    {
        $wh = $this->makeWarehouse();
        $p = $this->makeProductWithUnits($wh);
        $conv = app(UnitConversionService::class);

        $this->assertSame(1.0, $conv->factorToSmallest($p['product'], $p['piece']));
        $this->assertSame(12.0, $conv->factorToSmallest($p['product'], $p['box']));
        $this->assertSame(120.0, $conv->factorToSmallest($p['product'], $p['carton']));
        $this->assertSame($p['piece'], $conv->getSmallestUnitId($p['product']));
    }

    public function test_adding_a_carton_adds_120_pieces_and_tracks_weighted_cost(): void
    {
        $wh = $this->makeWarehouse();
        $p = $this->makeProductWithUnits($wh);

        $this->stock->addStock(['product_id' => $p['product'], 'store_id' => $wh, 'unit_id' => $p['carton'], 'quantity' => 1, 'unit_cost' => 240]);
        $this->stock->addStock(['product_id' => $p['product'], 'store_id' => $wh, 'unit_id' => $p['piece'], 'quantity' => 120, 'unit_cost' => 4]);

        $this->assertSame(240.0, $this->stockOf($p['product'], $wh));
        // (120 × 2 + 120 × 4) / 240 = 3
        $this->assertEquals(3.0, (float) DB::table('product_store_balances')->where('product_id', $p['product'])->value('average_cost'));
    }

    public function test_withdrawal_uses_fifo_by_expiry_and_rejects_overdraw(): void
    {
        $wh = $this->makeWarehouse();
        $p = $this->makeProductWithUnits($wh);

        $this->stock->addStock(['product_id' => $p['product'], 'store_id' => $wh, 'quantity' => 10, 'batch_no' => 'LATE', 'expiry_date' => '2030-01-01']);
        $this->stock->addStock(['product_id' => $p['product'], 'store_id' => $wh, 'quantity' => 10, 'batch_no' => 'SOON', 'expiry_date' => '2027-01-01']);

        $this->stock->withdrawStock(['product_id' => $p['product'], 'store_id' => $wh, 'quantity' => 12]);

        $this->assertEquals(0, DB::table('product_store_balances')->where('batch_no', 'SOON')->value('quantity'));
        $this->assertEquals(8, DB::table('product_store_balances')->where('batch_no', 'LATE')->value('quantity'));

        $this->expectException(InsufficientStockException::class);
        $this->stock->withdrawStock(['product_id' => $p['product'], 'store_id' => $wh, 'quantity' => 9]);
    }

    public function test_failed_withdrawal_leaves_stock_untouched(): void
    {
        $wh = $this->makeWarehouse();
        $p = $this->makeProductWithUnits($wh);
        $this->stock->addStock(['product_id' => $p['product'], 'store_id' => $wh, 'quantity' => 5]);

        try {
            $this->stock->withdrawStock(['product_id' => $p['product'], 'store_id' => $wh, 'unit_id' => $p['box'], 'quantity' => 1]);
            $this->fail('Expected InsufficientStockException');
        } catch (InsufficientStockException $e) {
            $this->assertSame(12.0, $e->requested);
        }

        $this->assertSame(5.0, $this->stockOf($p['product'], $wh));
    }

    public function test_transfer_moves_batches_with_their_expiry_and_cost(): void
    {
        $from = $this->makeWarehouse('A');
        $to = $this->makeWarehouse('B');
        $p = $this->makeProductWithUnits($from);

        $this->stock->addStock(['product_id' => $p['product'], 'store_id' => $from, 'quantity' => 30, 'unit_cost' => 7, 'batch_no' => 'B1', 'expiry_date' => '2028-05-01']);

        $this->stock->transferStock(['product_id' => $p['product'], 'store_id' => $from, 'unit_id' => $p['box'], 'quantity' => 2], $to);

        $this->assertSame(6.0, $this->stockOf($p['product'], $from));
        $dest = DB::table('product_store_balances')->where('store_id', $to)->first();
        $this->assertEquals(24, $dest->quantity);
        $this->assertSame('B1', $dest->batch_no);
        $this->assertSame('2028-05-01', $dest->expiry_date);
        $this->assertEquals(7, $dest->average_cost);
    }

    public function test_reverse_reference_restores_exact_batches(): void
    {
        $wh = $this->makeWarehouse();
        $p = $this->makeProductWithUnits($wh);
        $this->stock->addStock(['product_id' => $p['product'], 'store_id' => $wh, 'quantity' => 10, 'batch_no' => 'X']);

        $this->stock->withdrawStock(['product_id' => $p['product'], 'store_id' => $wh, 'quantity' => 4, 'reference_type' => 'doc', 'reference_id' => 1]);
        $this->assertSame(6.0, $this->stockOf($p['product'], $wh));

        $this->stock->reverseReference('doc', 1);
        $this->assertSame(10.0, $this->stockOf($p['product'], $wh));

        // عكس مرة ثانية لا يكرر الإرجاع
        $this->stock->reverseReference('doc', 1);
        $this->assertSame(10.0, $this->stockOf($p['product'], $wh));
    }
}
