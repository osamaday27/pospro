<?php

use App\Http\Controllers\currenciescontroller;
use App\Http\Controllers\customer\customercontroller;
use App\Http\Controllers\dashbord\dashbordController;
use App\Http\Controllers\finance_settingscontroller;
use App\Http\Controllers\financecontroller;
use App\Http\Controllers\financehandovercontroller;
use App\Http\Controllers\financemovementscontroller;
use App\Http\Controllers\financereceiptcontroller;
use App\Http\Controllers\general\branchcontroller;
use App\Http\Controllers\inventory\alertscontroller;
use App\Http\Controllers\inventory\balancescontroller;
use App\Http\Controllers\inventory\countscontroller;
use App\Http\Controllers\inventory\inventorycontroller;
use App\Http\Controllers\inventory\movmentscontroller;
use App\Http\Controllers\inventory\purchasescontroller;
use App\Http\Controllers\inventory\settingscontroller;
use App\Http\Controllers\inventory\warehousescontroller;
use App\Http\Controllers\lockerreceiptprintcontroller;
use App\Http\Controllers\offers\couponscontroller;
use App\Http\Controllers\offers\offerscontroller;
use App\Http\Controllers\placescontroller;
use App\Http\Controllers\poscontroller;
use App\Http\Controllers\product\categorycontroller;
use App\Http\Controllers\product\printbarcodecontroller;
use App\Http\Controllers\product\productcontroller;
use App\Http\Controllers\reports\system_reportscontroller;
use App\Http\Controllers\reports\systemdashboardcontroller;
use App\Http\Controllers\Security\securitydashboardcontroller;
use App\Http\Controllers\Security\securityrolecontroller;
use App\Http\Controllers\Security\securityusercontroller;
use App\Http\Controllers\services\servicemanagecontroller;
use App\Http\Controllers\supplier\ssupplier_statement_reportcontroller;
use App\Http\Controllers\supplier\suppliercontroller;
use App\Http\Controllers\systemsettingscontroller;
use App\Http\Controllers\unitcontroller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| كل مسار محمي بصلاحية Spatie مطابقة لما هو معرّف في SecuritySeeder.
| الصيغة permission:a|b تعني "أيٌّ من الصلاحيتين".
| التسجيل العام مغلق: المستخدمون يُنشؤون من شاشة الأمان فقط.
*/

Auth::routes(['register' => false]);

Route::middleware('guest')->get('/', fn () => view('auth.login'));

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth'],
    ],
    function () {

        // ===== Landing after login: أول شاشة مسموحة للمستخدم =====
        Route::get('/home', function () {
            $user = auth()->user();

            return match (true) {
                $user->can('pos.sales.create') => redirect()->route('pos.create'),
                $user->can('pos.reports.dashboard') => redirect()->route('dashbord.index'),
                default => view('dashbord.welcome'),
            };
        })->name('home');

        // ===== Dashboard =====
        Route::get('dashbord', [dashbordController::class, 'index'])
            ->middleware('permission:pos.reports.dashboard')
            ->name('dashbord.index');

        // ===== System settings & places =====
        Route::middleware('permission:settings.view|settings.manage')->group(function () {
            Route::get('settings', [systemsettingscontroller::class, 'index'])->name('settings.index');
        });

        Route::middleware('permission:settings.manage')->group(function () {
            Route::get('places_settings', [systemsettingscontroller::class, 'places'])->name('places_settings.index');

            Route::controller(placescontroller::class)->group(function () {
                Route::get('/country', 'countries')->name('country.index');
                Route::get('/governorate', 'governorates')->name('governorate.index');
                Route::get('/city', 'cities')->name('city.index');
                Route::get('/area', 'areas')->name('area.index');
            });

            Route::get('/currencies', [currenciescontroller::class, 'index'])->name('currencies.index');

            Route::prefix('units')->name('units.')->controller(unitcontroller::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
            });

            Route::prefix('branches')->name('branches.')->controller(branchcontroller::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::get('/{branch_id}/edit', 'edit')->whereNumber('branch_id')->name('edit');
            });

            Route::get('inventory/settings', [settingscontroller::class, 'index'])->name('inventory.settings.index');
        });

        // ===== Customers =====
        Route::prefix('customers')->name('customers.')->controller(customercontroller::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:customers.view')->name('index');
            Route::get('/create', 'create')->middleware('permission:customers.create')->name('create');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->middleware('permission:customers.edit')->name('edit');
            Route::get('/{id}/show', 'show')->whereNumber('id')->middleware('permission:customers.view')->name('show');
        });
        Route::get('customers/{id}/visits', [customercontroller::class, 'visits'])
            ->whereNumber('id')
            ->middleware('permission:customers.view')
            ->name('customer_visits.index');

        // ===== Suppliers =====
        Route::middleware('permission:suppliers.view')->group(function () {
            Route::get('suppliers', [suppliercontroller::class, 'index'])->name('suppliers.index');
            Route::get('suppliers/{supplier}', [suppliercontroller::class, 'show'])->whereNumber('supplier')->name('suppliers.show');
            Route::get('supplier_statement_report', [ssupplier_statement_reportcontroller::class, 'index'])
                ->name('supplier_statement_report.index');
        });
        Route::get('suppliers/create', [suppliercontroller::class, 'create'])
            ->middleware('permission:suppliers.create')->name('suppliers.create');
        Route::get('suppliers/{supplier}/edit', [suppliercontroller::class, 'edit'])
            ->whereNumber('supplier')->middleware('permission:suppliers.edit')->name('suppliers.edit');
        Route::delete('suppliers/{supplier}', [suppliercontroller::class, 'destroy'])
            ->whereNumber('supplier')->middleware('permission:suppliers.delete')->name('suppliers.destroy');

        // ===== Products, services & categories =====
        Route::prefix('products')->group(function () {
            Route::middleware('permission:products.view')->group(function () {
                Route::get('/', [productcontroller::class, 'index'])->name('product.index');
                Route::get('/{id}/show', [productcontroller::class, 'show'])->whereNumber('id')->name('product.show');
                Route::get('/barcodes/print/{payload?}', [printbarcodecontroller::class, 'show'])->name('product.barcodes');
                Route::post('/barcodes/print', [printbarcodecontroller::class, 'showPost'])->name('product.barcodes.post');
            });

            Route::get('/create', [productcontroller::class, 'create'])->middleware('permission:products.create')->name('product.create');
            Route::get('/{id}/edit', [productcontroller::class, 'edit'])->whereNumber('id')->middleware('permission:products.edit')->name('product.edit');
            Route::get('/manage', [productcontroller::class, 'manage'])->middleware('permission:products.manage')->name('product.manage');
            Route::get('services/manage', [servicemanagecontroller::class, 'index'])->middleware('permission:products.manage')->name('services.manage.index');

            Route::get('/categories', [categorycontroller::class, 'index'])->middleware('permission:categories.view')->name('categories.index');
            Route::get('/categories/create', [categorycontroller::class, 'create'])->middleware('permission:categories.create')->name('categories.create');
            Route::get('/categories/{id}/edit', [categorycontroller::class, 'edit'])->whereNumber('id')->middleware('permission:categories.edit')->name('categories.edit');
        });

        // ===== Inventory =====
        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::middleware('permission:inventory.warehouses.view')->group(function () {
                Route::get('/', [inventorycontroller::class, 'manage'])->name('manage');
                Route::get('warehouses', [warehousescontroller::class, 'index'])->name('warehouses.index');
                Route::get('warehouses/{warehouse}', [warehousescontroller::class, 'show'])->whereNumber('warehouse')->name('warehouses.show');
            });

            Route::middleware('permission:inventory.warehouses.manage')->group(function () {
                Route::get('warehouses/create', [warehousescontroller::class, 'create'])->name('warehouses.create');
                Route::get('warehouses/{id}/edit', [warehousescontroller::class, 'edit'])->whereNumber('id')->name('warehouses.edit');
            });

            Route::get('counts', [countscontroller::class, 'index'])->middleware('permission:inventory.transactions.view')->name('counts.index');
            Route::get('alerts', [alertscontroller::class, 'index'])->middleware('permission:inventory.alerts.view')->name('alerts.index');

            Route::middleware('permission:inventory.balances.view')->group(function () {
                Route::get('balances', [balancescontroller::class, 'index'])->name('balances.index');
                Route::get('balances/export', [balancescontroller::class, 'export'])->name('balances.export');
                Route::get('balances/print', [balancescontroller::class, 'print'])->name('balances.print');
            });

            Route::get('transactions', fn () => view('inventory.transactions.index'))
                ->middleware('permission:inventory.transactions.view')
                ->name('transactions.index');

            Route::prefix('transaction')->name('transaction.')
                ->middleware('permission:inventory.transactions.manage')
                ->controller(movmentscontroller::class)
                ->group(function () {
                    Route::get('directaddition', 'directaddition')->name('directaddition.manage');
                    Route::get('withdrawal', 'withdrawal')->name('withdrawal.manage');
                    Route::get('transfer', 'transfer')->name('transfer.manage');
                    Route::get('return', 'returns')->name('return.manage');
                    Route::get('adjustmentplus', 'adjustmentplus')->name('adjustmentplus.manage');
                    Route::get('adjustmentminus', 'adjustmentminus')->name('adjustmentminus.manage');
                    Route::get('writeoff', 'writeoff')->name('writeoff.manage');
                });
        });

        // ===== Purchases =====
        Route::prefix('inventory/purchases')->name('purchases.')->controller(purchasescontroller::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:purchases.view')->name('index');
            Route::get('/create', 'create')->middleware('permission:purchases.create')->name('create');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->middleware('permission:purchases.edit')->name('edit');
            Route::get('/{id}/show', 'show')->whereNumber('id')->middleware('permission:purchases.view')->name('show');
            Route::get('/{id}/print', 'print')->whereNumber('id')->middleware('permission:purchases.view')->name('print');
        });

        // ===== Offers & coupons =====
        Route::prefix('offers')->name('offers.')->controller(offerscontroller::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:offers.offers.view')->name('index');
            Route::get('/create', 'create')->middleware('permission:offers.offers.manage')->name('create');
            Route::get('/{offer}/edit', 'edit')->whereNumber('offer')->middleware('permission:offers.offers.manage')->name('edit');
            Route::get('/{offer}', 'show')->whereNumber('offer')->middleware('permission:offers.offers.view')->name('show');
        });

        Route::prefix('coupons')->name('coupons.')->controller(couponscontroller::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:offers.coupons.view')->name('index');
            Route::get('/create', 'create')->middleware('permission:offers.coupons.manage')->name('create');
            Route::get('/{coupon}/edit', 'edit')->whereNumber('coupon')->middleware('permission:offers.coupons.manage')->name('edit');
        });

        // ===== POS =====
        Route::prefix('pos')->name('pos.')->controller(poscontroller::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:pos.sales.view')->name('index');
            Route::get('/create', 'create')->middleware('permission:pos.sales.create')->name('create');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->middleware('permission:pos.sales.edit')->name('edit');
            Route::get('/{id}', 'show')->whereNumber('id')->middleware('permission:pos.sales.view')->name('show');
            Route::get('/{id}/print', 'print')->whereNumber('id')->middleware('permission:pos.sales.view')->name('print');
            Route::delete('/{id}', 'destroy')->whereNumber('id')->middleware('permission:pos.sales.cancel')->name('destroy');
        });

        // ===== Finance =====
        Route::prefix('finance')->name('finance.')->group(function () {
            Route::get('/', [financecontroller::class, 'index'])->middleware('permission:finance.dashboard.view')->name('index');
            Route::get('/balances/manage', [financecontroller::class, 'balancesManage'])->middleware('permission:finance.balances.manage')->name('balances.manage');

            Route::middleware('permission:finance.movements.view')->group(function () {
                Route::get('/movements', [financemovementscontroller::class, 'index'])->name('movements');
            });
            Route::get('/movements/manage/{id?}', [financemovementscontroller::class, 'manage'])
                ->whereNumber('id')->middleware('permission:finance.movements.manage')->name('movements.manage');

            Route::middleware('permission:finance.receipts.view')->group(function () {
                Route::get('/receipts', [financereceiptcontroller::class, 'index'])->name('receipts');
                Route::get('/receipts/ledger', [financereceiptcontroller::class, 'ledger'])->name('receipts.ledger');
                Route::get('/receipts/print/{id}', [lockerreceiptprintcontroller::class, 'show'])->whereNumber('id')->name('receipts.print');
            });
            Route::get('/receipts/manage/{id?}', [financereceiptcontroller::class, 'manage'])
                ->whereNumber('id')->middleware('permission:finance.receipts.manage')->name('receipts.manage');

            Route::get('/handovers', [financehandovercontroller::class, 'index'])->middleware('permission:finance.handovers.view')->name('handovers');
            Route::get('/handovers/manage/{id?}', [financehandovercontroller::class, 'manage'])
                ->whereNumber('id')->middleware('permission:finance.handovers.manage')->name('handovers.manage');
        });

        Route::prefix('finance_settings')->name('finance_settings.')->controller(finance_settingscontroller::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:finance.settings.view')->name('index');
            Route::get('/create', 'create')->middleware('permission:finance.settings.manage')->name('create');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->middleware('permission:finance.settings.manage')->name('edit');
            Route::get('/{id}', 'show')->whereNumber('id')->middleware('permission:finance.settings.view')->name('show');
        });

        // ===== Reports =====
        Route::middleware('permission:reports.view')->group(function () {
            Route::get('system_reports', [system_reportscontroller::class, 'index'])->name('system_reports.index');
            Route::get('system-dashboard', [systemdashboardcontroller::class, 'index'])->name('reports.system_dashboard');
        });

        // ===== Security =====
        Route::prefix('security')->name('security.')->group(function () {
            Route::get('/dashboard', [securitydashboardcontroller::class, 'index'])
                ->middleware('permission:security.manage')->name('dashboard');

            Route::get('users', [securityusercontroller::class, 'index'])->middleware('permission:security.users.view|security.users.manage')->name('users.index');
            Route::get('users/{user}', [securityusercontroller::class, 'show'])->whereNumber('user')->middleware('permission:security.users.view|security.users.manage')->name('users.show');
            Route::middleware('permission:security.users.manage')->group(function () {
                Route::get('users/create', [securityusercontroller::class, 'create'])->name('users.create');
                Route::post('users', [securityusercontroller::class, 'store'])->name('users.store');
                Route::get('users/{user}/edit', [securityusercontroller::class, 'edit'])->whereNumber('user')->name('users.edit');
                Route::match(['put', 'patch'], 'users/{user}', [securityusercontroller::class, 'update'])->whereNumber('user')->name('users.update');
                Route::delete('users/{user}', [securityusercontroller::class, 'destroy'])->whereNumber('user')->name('users.destroy');
            });

            Route::get('roles', [securityrolecontroller::class, 'index'])->middleware('permission:security.roles.view|security.roles.manage')->name('roles.index');
            Route::get('roles/{role}', [securityrolecontroller::class, 'show'])->whereNumber('role')->middleware('permission:security.roles.view|security.roles.manage')->name('roles.show');
            Route::middleware('permission:security.roles.manage')->group(function () {
                Route::get('roles/create', [securityrolecontroller::class, 'create'])->name('roles.create');
                Route::post('roles', [securityrolecontroller::class, 'store'])->name('roles.store');
                Route::get('roles/{role}/edit', [securityrolecontroller::class, 'edit'])->whereNumber('role')->name('roles.edit');
                Route::match(['put', 'patch'], 'roles/{role}', [securityrolecontroller::class, 'update'])->whereNumber('role')->name('roles.update');
                Route::delete('roles/{role}', [securityrolecontroller::class, 'destroy'])->whereNumber('role')->name('roles.destroy');
            });
        });
    }
);
