<?php

namespace Tests\Feature\Pos;

use App\Exceptions\InsufficientStockException;
use App\models\pos\Pos;
use App\models\pos\PosLine;
use App\models\pos\PosPayment;
use App\Services\Inventory\StoreBalanceService;
use App\Services\Pos\PosSaleService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\BuildsPosFixtures;
use Tests\TestCase;

/** دورة فاتورة البيع: مسودة → تأكيد → دفعات (جزئي/كامل) → إلغاء */
class PosSaleServiceTest extends TestCase
{
    use BuildsPosFixtures;
    use RefreshDatabase;

    private PosSaleService $sales;

    private int $wh;

    private array $p;

    private array $cash;

    private int $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSecurity();
        $this->actingAs($this->userWithRole('cashier'));

        $this->sales = app(PosSaleService::class);
        $this->wh = $this->makeWarehouse();
        $this->p = $this->makeProductWithUnits($this->wh);
        $this->cash = $this->makeCashbox();
        $this->customer = DB::table('customer')->insertGetId([
            'code' => 'C-1', 'name' => json_encode(['ar' => 'أحمد علي', 'en' => 'Ahmed Ali']),
            'mobile' => '01012345678', 'status' => 'active', 'created_at' => now(), 'updated_at' => now(),
        ]);

        app(StoreBalanceService::class)->addStock([
            'product_id' => $this->p['product'], 'store_id' => $this->wh, 'unit_id' => $this->p['carton'], 'quantity' => 1,
        ]); // 120 قطعة
    }

    private function header(float $total, ?int $customer = null): array
    {
        return [
            'pos_date' => now()->toDateString(),
            'warehouse_id' => $this->wh,
            'customer_id' => $customer,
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

    private function cashIn(Pos $pos): float
    {
        return (float) DB::table('finance_movements')
            ->where('reference', 'like', 'POS#'.$pos->id.'/PAY#%')->where('status', 'posted')->sum('amount');
    }

    /* ======================= التأكيد والدفع ======================= */

    public function test_full_payment_posts_invoice_deducts_stock_and_records_one_payment(): void
    {
        $pos = $this->sales->save($this->header(120), [$this->boxLine(2)], null, PosSaleService::MODE_POST, 120);

        $this->assertSame(Pos::STATUS_POSTED, $pos->status);
        $this->assertSame(Pos::PAYMENT_PAID, $pos->payment_status);
        $this->assertEquals(0, $pos->due_total);
        $this->assertSame(96.0, $this->stockOf($this->p['product'], $this->wh)); // 120 - 2×12
        $this->assertSame(1, $pos->payments->count());
        $this->assertSame(120.0, $this->cashIn($pos));
        $this->assertMatchesRegularExpression('/^POS-\d{8}-\d{5}$/', $pos->pos_no);
    }

    public function test_overpayment_records_only_the_total_and_leaves_change(): void
    {
        $pos = $this->sales->save($this->header(120), [$this->boxLine(2)], null, PosSaleService::MODE_POST, 200);

        $this->assertSame(120.0, $this->cashIn($pos)); // الباقي (80) يُرد للعميل ولا يدخل الخزينة
        $this->assertSame(Pos::PAYMENT_PAID, $pos->payment_status);
    }

    public function test_partial_payment_leaves_balance_on_customer_and_can_be_completed_later(): void
    {
        $pos = $this->sales->save($this->header(300, $this->customer), [$this->boxLine(5)], null, PosSaleService::MODE_POST, 100);

        $this->assertSame(Pos::PAYMENT_PARTIAL, $pos->payment_status);
        $this->assertEquals(100, $pos->paid_total);
        $this->assertEquals(200, $pos->due_total);

        $this->sales->addPayment($pos->id, 150, 'card', $this->cash['cashbox']);
        $pos->refresh();
        $this->assertSame(Pos::PAYMENT_PARTIAL, $pos->payment_status);
        $this->assertEquals(50, $pos->due_total);

        $this->sales->addPayment($pos->id, 50, 'cash', $this->cash['cashbox']);
        $pos->refresh();
        $this->assertSame(Pos::PAYMENT_PAID, $pos->payment_status);
        $this->assertSame(3, PosPayment::where('pos_id', $pos->id)->posted()->count());
        $this->assertSame(300.0, $this->cashIn($pos));
    }

    public function test_payment_cannot_exceed_remaining_balance(): void
    {
        $pos = $this->sales->save($this->header(300, $this->customer), [$this->boxLine(5)], null, PosSaleService::MODE_POST, 100);

        $this->expectException(DomainException::class);
        $this->sales->addPayment($pos->id, 250, 'cash', $this->cash['cashbox']);
    }

    public function test_credit_sale_requires_a_customer(): void
    {
        try {
            $this->sales->save($this->header(120), [$this->boxLine(2)], null, PosSaleService::MODE_POST, 50);
            $this->fail('Expected DomainException');
        } catch (DomainException) {
        }

        // لا شيء اتسجل: لا فاتورة ولا خصم مخزون
        $this->assertSame(0, Pos::count());
        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
    }

    public function test_voiding_a_payment_restores_the_balance_and_voids_cash(): void
    {
        $pos = $this->sales->save($this->header(120, $this->customer), [$this->boxLine(2)], null, PosSaleService::MODE_POST, 120);
        $payment = $pos->payments->first();

        $this->sales->voidPayment($payment->id);
        $pos->refresh();

        $this->assertSame(Pos::PAYMENT_UNPAID, $pos->payment_status);
        $this->assertEquals(120, $pos->due_total);
        $this->assertSame(0.0, $this->cashIn($pos));
        $this->assertDatabaseHas('finance_movements', ['id' => $payment->finance_movement_id, 'status' => 'void']);
    }

    /* ======================= المسودة ======================= */

    public function test_draft_touches_neither_stock_nor_cash_until_confirmed(): void
    {
        $pos = $this->sales->save($this->header(120), [$this->boxLine(2)], null, PosSaleService::MODE_DRAFT, 120);

        $this->assertSame(Pos::STATUS_DRAFT, $pos->status);
        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
        $this->assertSame(0, PosPayment::count());

        $this->sales->post($pos->id, 120, 'cash', $this->cash['cashbox'], $this->cash['currency']);
        $pos->refresh();

        $this->assertSame(Pos::STATUS_POSTED, $pos->status);
        $this->assertSame(Pos::PAYMENT_PAID, $pos->payment_status);
        $this->assertSame(96.0, $this->stockOf($this->p['product'], $this->wh));
    }

    public function test_posted_invoice_cannot_go_back_to_draft(): void
    {
        $pos = $this->sales->save($this->header(120), [$this->boxLine(2)], null, PosSaleService::MODE_POST, 120);

        $this->expectException(DomainException::class);
        $this->sales->save($this->header(120), [$this->boxLine(2)], $pos->id, PosSaleService::MODE_DRAFT);
    }

    /* ======================= التعديل والإلغاء ======================= */

    public function test_editing_keeps_payments_and_does_not_deduct_stock_twice(): void
    {
        $pos = $this->sales->save($this->header(120, $this->customer), [$this->boxLine(2)], null, PosSaleService::MODE_POST, 120);
        $pos = $this->sales->save($this->header(180, $this->customer), [$this->boxLine(3)], $pos->id, PosSaleService::MODE_POST, 0);

        $this->assertSame(84.0, $this->stockOf($this->p['product'], $this->wh)); // 120 - 3×12
        $this->assertSame(1, PosLine::where('pos_id', $pos->id)->count());
        $this->assertEquals(120, $pos->paid_total);
        $this->assertEquals(60, $pos->due_total);
        $this->assertSame(Pos::PAYMENT_PARTIAL, $pos->payment_status);
    }

    public function test_cannot_reduce_total_below_amount_already_paid(): void
    {
        $pos = $this->sales->save($this->header(180), [$this->boxLine(3)], null, PosSaleService::MODE_POST, 180);

        $this->expectException(DomainException::class);
        $this->sales->save($this->header(60), [$this->boxLine(1)], $pos->id, PosSaleService::MODE_POST);
    }

    public function test_cancel_restores_stock_and_voids_every_payment(): void
    {
        $pos = $this->sales->save($this->header(300, $this->customer), [$this->boxLine(5)], null, PosSaleService::MODE_POST, 100);
        $this->sales->addPayment($pos->id, 50, 'cash', $this->cash['cashbox']);

        $this->sales->cancel($pos->id);
        $pos->refresh();

        $this->assertSame(Pos::STATUS_CANCELLED, $pos->status);
        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
        $this->assertSame(0, PosPayment::where('pos_id', $pos->id)->posted()->count());
        $this->assertSame(0.0, $this->cashIn($pos));
        $this->assertEquals(0, $pos->due_total);
    }

    public function test_insufficient_stock_rolls_back_the_whole_sale(): void
    {
        try {
            $this->sales->save($this->header(660), [$this->boxLine(11)], null, PosSaleService::MODE_POST, 660); // 132 > 120
            $this->fail('Expected InsufficientStockException');
        } catch (InsufficientStockException) {
        }

        $this->assertSame(0, Pos::withTrashed()->count());
        $this->assertSame(0, DB::table('finance_movements')->count());
        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
    }

    public function test_service_lines_do_not_touch_stock_and_quick_customer_is_created(): void
    {
        $header = $this->header(50);
        $header['warehouse_id'] = null;
        $header['new_customer_name'] = 'عميل سريع';

        $pos = $this->sales->save($header, [[
            'type' => 'service', 'qty' => 1, 'unit_price' => 50, 'notes' => ['service_id' => 1, 'serial' => 'SN-1', 'name' => 'صيانة'],
        ]]); // بدون دفع ⇒ آجل على العميل الجديد

        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
        $this->assertNotNull($pos->customer_id);
        $this->assertSame(Pos::PAYMENT_UNPAID, $pos->payment_status);
        $this->assertMatchesRegularExpression('/^CUST-\d{6}$/', DB::table('customer')->where('id', $pos->customer_id)->value('code'));
        $this->assertSame(['service_id' => 1, 'serial' => 'SN-1', 'name' => 'صيانة'], $pos->lines->first()->serviceMeta());
    }

    /* ======================= شاشة الكاشير ======================= */

    public function test_component_recomputes_totals_ignoring_tampered_client_values(): void
    {
        \Livewire\Livewire::test(\App\Http\Livewire\Pos\Manage::class)
            ->set('warehouse_id', $this->wh)
            ->call('addProductToCart', $this->p['product'])
            ->set('grand', 0)              // قيم يرسلها متصفح متلاعب
            ->set('subtotal', 0)
            ->set('coupon_value', 999)
            ->set('coupon_applied', true)
            ->set('amount_paid', 5)
            ->call('save')
            ->assertHasNoErrors();

        $pos = Pos::latest('id')->first();
        $this->assertEquals(5, (float) $pos->grand_total); // سعر القطعة الافتراضي
        $this->assertSame(Pos::PAYMENT_PAID, $pos->payment_status);
        $this->assertSame(119.0, $this->stockOf($this->p['product'], $this->wh));
    }

    public function test_cleared_numeric_inputs_and_all_filters_do_not_crash(): void
    {
        // تفريغ الحقول الرقمية في شاشة الكاشير (كان يسبب: Cannot assign string ... of type float)
        \Livewire\Livewire::test(\App\Http\Livewire\Pos\Manage::class)
            ->set('warehouse_id', $this->wh)
            ->call('addProductToCart', $this->p['product'])
            ->set('amount_paid', '')
            ->set('discount', '')
            ->set('tax', '')
            ->set('service_qty', '')
            ->set('service_price', '')
            ->assertSet('grand', 5.0)
            ->assertSet('change_due', 0.0);

        // اختيار "الكل" في فلاتر قائمة الفواتير يرسل ""
        \Livewire\Livewire::test(\App\Http\Livewire\Pos\Index::class)
            ->set('warehouse_id', '')
            ->set('customer_id', '')
            ->set('payment_status', '')
            ->assertOk();
    }

    public function test_customer_search_finds_by_name_mobile_and_code(): void
    {
        $component = \Livewire\Livewire::test(\App\Http\Livewire\Pos\Manage::class);

        foreach (['أحمد', 'Ahmed', '0101234', '010 1234', 'C-1'] as $term) {
            $component->set('customerSearch', $term);
            $this->assertSame([$this->customer], array_column($component->get('customerResults'), 'id'), "search: $term");
        }

        $component->call('chooseCustomer', $this->customer)
            ->assertSet('customer_id', $this->customer)
            ->assertSet('selectedCustomer.mobile', '01012345678');
    }

    public function test_component_saves_draft_then_shows_status(): void
    {
        \Livewire\Livewire::test(\App\Http\Livewire\Pos\Manage::class)
            ->set('warehouse_id', $this->wh)
            ->call('addProductToCart', $this->p['product'])
            ->call('saveDraft')
            ->assertHasNoErrors()
            ->assertSet('posStatus', Pos::STATUS_DRAFT);

        $this->assertSame(120.0, $this->stockOf($this->p['product'], $this->wh));
    }
}
