<?php

namespace Tests\Feature\Pos;

use App\Exceptions\InsufficientStockException;
use App\models\pos\Pos;
use App\Services\Inventory\StoreBalanceService;
use App\Services\Pos\PosSaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\BuildsPosFixtures;
use Tests\TestCase;

class PosSaleServiceTest extends TestCase
{
    use BuildsPosFixtures;
    use RefreshDatabase;

    private PosSaleService $sales;

    private int $wh;

    private array $p;

    private array $cash;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSecurity();
        $this->actingAs($this->userWithRole('cashier'));

        $this->sales = app(PosSaleService::class);
        $this->wh = $this->makeWarehouse();
        $this->p = $this->makeProductWithUnits($this->wh);
        $this->cash = $this->makeCashbox();

        app(StoreBalanceService::class)->addStock([
            'product_id' => $this->p['product'], 'store_id' => $this->wh, 'unit_id' => $this->p['carton'], 'quantity' => 1,
        ]); // 120 قطعة
    }

    private function header(float $total): array
    {
        return [
            'pos_date' => now()->toDateString(),
            'warehouse_id' => $this->wh,
            'customer_id' => null,
            'new_customer_name' => '',
            'notes' => null,
            'subtotal' => $total,
            'discount' => 0,
            'tax' => 0,
            'grand_total' => $total,
            'finance_settings_id' => $this->cash['cashbox'],
            'currency_id' => $this->cash['currency'],
            'payment_method' => 'cash',
        ];
    }

    private function boxLine(float $qty): array
    {
        return ['type' => 'product', 'product_id' => $this->p['product'], 'unit_id' => $this->p['box'], 'qty' => $qty, 'unit_price' => 60];
    }

    public function test_sale_deducts_stock_in_smallest_units_and_posts_cash(): void
    {
        $pos = $this->sales->save($this->header(120), [$this->boxLine(2)]);

        $this->assertSame(96.0, $this->stockOf($this->p['product'], $this->wh)); // 120 - 2×12
        $this->assertSame(Pos::STATUS_POSTED, $pos->status);
        $this->assertMatchesRegularExpression('/^POS-\d{8}-\d{5}$/', $pos->pos_no);
        $this->assertDatabaseHas('finance_movements', ['reference' => 'POS#' . $pos->id, 'amount' => 120, 'status' => 'posted']);
    }

    public function test_editing_a_sale_does_not_deduct_twice_or_duplicate_cash(): void
    {
        $pos = $this->sales->save($this->header(120), [$this->boxLine(2)]);
        $this->sales->save($this->header(180), [$this->boxLine(3)], $pos->id);

        $this->assertSame(84.0, $this->stockOf($this->p['product'], $this->wh)); // 120 - 3×12
        $this->assertSame(1, DB::table('finance_movements')->where('reference', 'POS#' . $pos->id)->count());
        $this->assertDatabaseHas('finance_movements', ['reference' => 'POS#' . $pos->id, 'amount' => 180]);
        $this->assertSame(1, DB::table('pos_lines')->where('pos_id', $pos->id)->count());
    }

    public function test_cancel_restores_stock_and_voids_cash(): void
    {
        $pos = $this->sales->save($this->header(120), [$this->boxLine(2)]);
        $this->sales->cancel($pos->id);

        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
        $this->assertDatabaseHas('finance_movements', ['reference' => 'POS#' . $pos->id, 'status' => 'void']);
        $this->assertSame(Pos::STATUS_CANCELLED, $pos->fresh()->status);
    }

    public function test_insufficient_stock_rolls_back_the_whole_sale(): void
    {
        try {
            $this->sales->save($this->header(660), [$this->boxLine(11)]); // 132 > 120
            $this->fail('Expected InsufficientStockException');
        } catch (InsufficientStockException) {
        }

        $this->assertSame(0, Pos::withTrashed()->count());
        $this->assertSame(0, DB::table('finance_movements')->count());
        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
    }

    public function test_component_recomputes_totals_ignoring_tampered_client_values(): void
    {
        \Livewire\Livewire::test(\App\Http\Livewire\Pos\Manage::class)
            ->set('warehouse_id', $this->wh)
            ->call('addProductToCart', $this->p['product'])
            ->set('grand', 0)              // قيم يرسلها متصفح متلاعب
            ->set('subtotal', 0)
            ->set('coupon_value', 999)
            ->set('coupon_applied', true)
            ->call('save')
            ->assertHasNoErrors();

        $pos = Pos::latest('id')->first();
        $this->assertEquals(5, (float) $pos->grand_total); // سعر القطعة الافتراضي
        $this->assertSame(119.0, $this->stockOf($this->p['product'], $this->wh));
    }

    public function test_service_lines_do_not_touch_stock_and_quick_customer_is_created(): void
    {
        $header = $this->header(50);
        $header['warehouse_id'] = null;
        $header['new_customer_name'] = 'عميل سريع';

        $pos = $this->sales->save($header, [[
            'type' => 'service', 'qty' => 1, 'unit_price' => 50, 'notes' => ['service_id' => 1, 'serial' => 'SN-1', 'name' => 'صيانة'],
        ]]);

        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
        $this->assertNotNull($pos->customer_id);
        $this->assertMatchesRegularExpression('/^CUST-\d{6}$/', DB::table('customer')->where('id', $pos->customer_id)->value('code'));
        $line = $pos->lines->first();
        $this->assertSame(['service_id' => 1, 'serial' => 'SN-1', 'name' => 'صيانة'], $line->serviceMeta());
        $this->assertSame(1, \App\models\pos\PosLine::withServiceSerial('SN-1')->count());
    }
}
