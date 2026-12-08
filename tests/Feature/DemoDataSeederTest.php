<?php

namespace Tests\Feature;

use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\BuildsPosFixtures;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use BuildsPosFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSecurity();
        $this->seed(DemoDataSeeder::class);
    }

    public function test_it_creates_ten_records_per_module(): void
    {
        foreach ([
            'country', 'governorate', 'city', 'area', 'branches', 'warehouses', 'unit', 'categories',
            'products', 'customer', 'customer_groups', 'customer_visits', 'suppliers', 'supplier_categories',
            'payment_terms', 'supplier_contacts', 'services', 'finance_settings', 'offers', 'coupons',
            'purchases', 'pos', 'finance_receipts', 'finance_handovers',
        ] as $table) {
            $this->assertSame(10, DB::table($table)->count(), "Table [$table] should have 10 demo rows");
        }
    }

    public function test_stock_is_consistent_with_movements(): void
    {
        $this->assertSame(0, DB::table('product_store_balances')->where('quantity', '<', 0)->count());

        // الرصيد الحالي = مجموع الإضافات − مجموع الصرف (كل الحركات بالوحدة الصغرى)
        $net = DB::table('store_movements')->where('status', 'approved')
            ->selectRaw('SUM(balance_after - balance_before) AS net')->value('net');

        $this->assertEqualsWithDelta((float) DB::table('product_store_balances')->sum('quantity'), (float) $net, 0.0001);
        $this->assertSame(10, DB::table('pos')->where('status', 'posted')->count());
        // 9 فواتير عليها دفعة (واحدة آجل بالكامل)، وكل دفعة لها حركة خزينة واحدة
        $this->assertSame(9, DB::table('pos_payments')->where('status', 'posted')->count());
        $this->assertSame(9, DB::table('finance_movements')->where('reference', 'like', 'POS#%/PAY#%')->count());
        $this->assertSame(['paid' => 7, 'partial' => 2, 'unpaid' => 1],
            DB::table('pos')->selectRaw('payment_status, COUNT(*) c')->groupBy('payment_status')->pluck('c', 'payment_status')
                ->map(fn ($c) => (int) $c)->sortKeys()->all() + ['paid' => 0, 'partial' => 0, 'unpaid' => 0]);
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(10, DB::table('products')->count());
    }

    public function test_every_page_renders_with_demo_data(): void
    {
        $this->actingAs(\App\User::where('email', 'admin@admin.com')->firstOrFail());
        $redirector = app('redirect');
        $failures = [];

        $routes = collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn (Route $r) => in_array('GET', $r->methods(), true) && $r->getName())
            ->reject(fn (Route $r) => preg_match('/^(livewire|ignition|sanctum|password|login|logout)/', $r->getName()));

        // الجزء الذي يسبق {param} في الرابط ⇒ الجدول الذي نأخذ منه أول id فعلي
        $tables = [
            'units' => 'unit', 'customers' => 'customer', 'suppliers' => 'suppliers', 'products' => 'products',
            'categories' => 'categories', 'warehouses' => 'warehouses', 'purchases' => 'purchases', 'pos' => 'pos',
            'branches' => 'branches', 'offers' => 'offers', 'coupons' => 'coupons', 'finance_settings' => 'finance_settings',
            'users' => 'users', 'roles' => 'roles', 'receipts' => 'finance_receipts', 'print' => 'finance_receipts',
            'handovers' => 'finance_handovers', 'movements' => 'finance_movements', 'manage' => null,
        ];

        foreach ($routes as $route) {
            $segments = explode('/', preg_replace('/\{[a-z_]+\?\}/', '', $route->uri()));
            foreach ($segments as $i => $segment) {
                if (preg_match('/^\{(?!locale)[a-z_]+\}$/', $segment)) {
                    $table = $tables[$segments[$i - 1] ?? ''] ?? null;
                    $segments[$i] = $table ? (string) DB::table($table)->min('id') : '1';
                }
            }
            $uri = implode('/', $segments);

            app()->instance('redirect', $redirector);
            \Livewire\Features\SupportRedirects::$redirectorCacheStack = [];

            $resp = $this->get('/'.trim($uri, '/'));
            $status = $resp->getStatusCode();
            if ($status >= 500) {
                $failures[] = "{$route->getName()} (/{$uri}) => {$status} ".substr((string) $resp->exception?->getMessage(), 0, 200);
            }
        }

        $this->assertSame([], $failures, "Pages that crashed:\n".implode("\n", $failures));
    }
}
