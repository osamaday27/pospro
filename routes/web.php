<?php

use App\Http\Controllers\currenciescontroller;
use App\Http\Controllers\customer\customercontroller;
use App\Http\Controllers\finance_settingscontroller;
use App\Http\Controllers\financecontroller;
use App\Http\Controllers\financehandovercontroller;
use App\Http\Controllers\financemovementscontroller;
use App\Http\Controllers\financereceiptcontroller;
use App\Http\Controllers\general\branchcontroller;
use App\Http\Controllers\inventory\alertscontroller;
use App\Http\Controllers\Inventory\balancescontroller;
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
use App\Http\Controllers\product\productcontroller;
use App\Http\Controllers\reports\systemdashboardcontroller;
use App\Http\Controllers\Security\securitydashboardcontroller;
use App\Http\Controllers\Security\securityrolecontroller;
use App\Http\Controllers\Security\securityusercontroller;
use App\Http\Controllers\services\servicemanagecontroller;
use App\Http\Controllers\supplier\ssupplier_statement_reportcontroller;
use App\Http\Controllers\supplier\suppliercontroller;
// ✅ استيراد كنترولر الأمان
use App\Http\Controllers\unitcontroller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Auth::routes(['verify' => true]);

Route::group(['middleware' => ['guest']], function () {
    Route::get('/', function () {
        return view('auth.login');
    });
});

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth', 'verified'],
    ],
    function () {

        // ===== Application_settings =====
        Route::group(['namespace' => 'Application_settings'], function () {
            Route::resource('places_settings', 'place_settingsController');
            Route::resource('country', 'countryController');
            Route::get('/city/{id}', 'CityController@getgovernorate');
            Route::resource('city', 'CityController');
            Route::resource('governorate', 'governorateController');
            Route::get('/area/{id}', 'areaController@getcity');
            Route::resource('area', 'areaController');
            Route::resource('settings_type', 'settings_typeController');
            Route::resource('settings', 'application_settingsController');
            Route::resource('currencies', 'currenciesController');
            Route::resource('nationalities_settings', 'nationalities_settingsController');
        });

        // ===== Dashboard =====
        Route::group(['namespace' => 'dashbord'], function () {
            Route::resource('dashbord', 'dashbordController');
        });

        // ===== Customers =====
        Route::prefix('customers')->group(function () {
            Route::get('/', [customercontroller::class, 'index'])->name('customers.index');
            Route::get('/create', [customercontroller::class, 'create'])->name('customers.create');
            Route::get('/{id}/edit', [customercontroller::class, 'edit'])->name('customers.edit');
            Route::get('/{id}/show', [customercontroller::class, 'show'])->name('customers.show');
            Route::get('/{id}/visits', [customercontroller::class, 'visits'])->name('customer_visits.index');
        });

        // ===== Suppliers =====
        Route::resource('suppliers', suppliercontroller::class)
            ->parameters(['suppliers' => 'supplier'])
            ->names('suppliers');
        Route::get('supplier_statement_report', [ssupplier_statement_reportcontroller::class, 'index'])
            ->name('supplier_statement_report.index');
        // ===== Products & Categories =====
        Route::prefix('products')->group(function () {
            Route::get('/', [productcontroller::class, 'index'])->name('product.index');
            Route::get('/create', [productcontroller::class, 'create'])->name('product.create');
            Route::get('/{id}/edit', [productcontroller::class, 'edit'])->name('product.edit');
            Route::get('/{id}/show', [productcontroller::class, 'show'])->name('product.show');

            Route::get('/manage', [productcontroller::class, 'manage'])->name('product.manage');

            Route::get('services/manage', [servicemanagecontroller::class, 'index'])->name('services.manage.index');

            Route::get('/categories', [categorycontroller::class, 'index'])->name('categories.index');
            Route::get('/categories/create', [categorycontroller::class, 'create'])->name('categories.create');
            Route::get('/categories/{id}/edit', [categorycontroller::class, 'edit'])->name('categories.edit');
        });

        // طباعة الباركود
        Route::get('/products/barcodes/print/{payload?}', \App\Http\Controllers\product\printbarcodecontroller::class.'@show')
            ->name('product.barcodes');
        Route::post('/products/barcodes/print', \App\Http\Controllers\product\printbarcodecontroller::class.'@showPost')
            ->name('product.barcodes.post');

        // ===== Units =====
        Route::prefix('units')->group(function () {
            Route::get('/', [unitcontroller::class, 'index'])->name('units.index');
            Route::get('/create', [unitcontroller::class, 'create'])->name('units.create');
            Route::get('/{id}/edit', [unitcontroller::class, 'edit'])->name('units.edit');
        });

        // ===== Inventory Main & Settings =====
        Route::prefix('inventory')->group(function () {
            Route::get('/', [inventorycontroller::class, 'manage'])->name('inventory.manage');

            Route::get('warehouses', [warehousescontroller::class, 'index'])->name('inventory.warehouses.index');
            Route::get('warehouses/create', [warehousescontroller::class, 'create'])->name('inventory.warehouses.create');
            Route::post('warehouses/store', [warehousescontroller::class, 'store'])->name('inventory.warehouses.store');
            Route::get('warehouses/{id}/edit', [warehousescontroller::class, 'edit'])->name('inventory.warehouses.edit');
            Route::post('warehouses/{id}/update', [warehousescontroller::class, 'update'])->name('inventory.warehouses.update');
            Route::post('warehouses/{id}/delete', [warehousescontroller::class, 'destroy'])->name('inventory.warehouses.destroy');
            Route::get('warehouses/{warehouse}', [warehousescontroller::class, 'show'])->name('inventory.warehouses.show');

            Route::get('counts', [countscontroller::class, 'index'])->name('inventory.counts.index');
            Route::post('counts/filter', [countscontroller::class, 'filter'])->name('inventory.counts.filter');

            Route::get('alerts', [alertscontroller::class, 'index'])->name('inventory.alerts.index');
            Route::post('alerts/filter', [alertscontroller::class, 'filter'])->name('inventory.alerts.filter');

            Route::get('settings', [settingscontroller::class, 'index'])->name('inventory.settings.index');
            Route::post('settings/update', [settingscontroller::class, 'update'])->name('inventory.settings.update');
        });

        // ===== Branches =====
        Route::prefix('branches')->name('branches.')->controller(branchcontroller::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::get('/{branch_id}/edit', 'edit')->name('edit');
        });

        // ===== Offers =====
        Route::prefix('offers')->name('offers.')->group(function () {
            Route::get('/', [offerscontroller::class, 'index'])->name('index');
            Route::get('/create', [offerscontroller::class, 'create'])->name('create');
            Route::get('/{offer}/edit', [offerscontroller::class, 'edit'])->name('edit');
            Route::get('/{offer}', [offerscontroller::class, 'show'])->name('show');
        });

        // ===== Coupons =====
        Route::prefix('coupons')->name('coupons.')->group(function () {
            Route::get('/', [couponscontroller::class, 'index'])->name('index');
            Route::get('/create', [couponscontroller::class, 'create'])->name('create');
            Route::get('/{coupon}/edit', [couponscontroller::class, 'edit'])->name('edit');
        });

        // ===== System Reports =====
        Route::get('system_reports', 'reports\system_reportscontroller@index')
            ->name('system_reports.index');

        // ===== Inventory Transactions Types =====
        Route::prefix('inventory/transaction')->name('inventory.transaction.')->group(function () {
            Route::get('directaddition', [movmentscontroller::class, 'directaddition'])->name('directaddition.manage');
            Route::get('withdrawal', [movmentscontroller::class, 'withdrawal'])->name('withdrawal.manage');
            Route::get('transfer', [movmentscontroller::class, 'transfer'])->name('transfer.manage');
            Route::get('return', [movmentscontroller::class, 'returns'])->name('return.manage');
            Route::get('adjustmentplus', [movmentscontroller::class, 'adjustmentplus'])->name('adjustmentplus.manage');
            Route::get('adjustmentminus', [movmentscontroller::class, 'adjustmentminus'])->name('adjustmentminus.manage');
            Route::get('writeoff', [movmentscontroller::class, 'writeoff'])->name('writeoff.manage');
        });

        // ===== Inventory Balances Report =====
        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::get('balances', [balancescontroller::class, 'index'])->name('balances.index');
            Route::get('balances/export', [balancescontroller::class, 'export'])->name('balances.export');
            Route::get('balances/print', [balancescontroller::class, 'print'])->name('balances.print');
        });

        // ===== Purchases =====
        Route::prefix('inventory')->group(function () {
            Route::get('purchases', [purchasescontroller::class, 'index'])->name('purchases.index');
            Route::get('purchases/create', [purchasescontroller::class, 'create'])->name('purchases.create');
            Route::get('purchases/{id}/edit', [purchasescontroller::class, 'edit'])->name('purchases.edit');
            Route::get('purchases/{id}/show', [purchasescontroller::class, 'show'])->name('purchases.show');
            Route::get('purchases/{id}/print', [purchasescontroller::class, 'print'])->name('purchases.print');
        });

        Route::get('/inventory/transactions', function () {
            return view('inventory.transactions.index');
        })->name('inventory.transactions.index');

        // ===== POS =====

        Route::get('pos', [poscontroller::class, 'index'])->name('pos.index');
        Route::get('pos/create', [poscontroller::class, 'create'])->name('pos.create');
        Route::get('pos/{id}/edit', [poscontroller::class, 'edit'])->name('pos.edit');
        Route::get('pos/{id}', [poscontroller::class, 'show'])->name('pos.show');
        Route::get('pos/{id}/print', [poscontroller::class, 'print'])->name('pos.print');
        Route::delete('pos/{id}', [poscontroller::class, 'destroy'])->name('pos.destroy');

        // ===== Finance =====
        Route::get('/finance', [financecontroller::class, 'index'])->name('finance.index');
        Route::get('/finance/balances/manage', [financecontroller::class, 'balancesManage'])->name('finance.balances.manage');

        Route::resource('finance_settings', finance_settingscontroller::class)->names([
            'index' => 'finance_settings.index',
            'create' => 'finance_settings.create',
            'store' => 'finance_settings.store',
            'edit' => 'finance_settings.edit',
            'update' => 'finance_settings.update',
            'destroy' => 'finance_settings.destroy',
            'show' => 'finance_settings.show',
        ]);

        Route::get('finance/receipts/print/{id}', [lockerreceiptprintcontroller::class, 'show'])
            ->name('finance.receipts.print');

        Route::prefix('finance')->group(function () {
            Route::get('/movements', [financemovementscontroller::class, 'index'])->name('finance.movements');
            Route::get('/movements/manage/{id?}', [financemovementscontroller::class, 'manage'])->name('finance.movements.manage');
        });

        Route::get('/finance/receipts/ledger', [financereceiptcontroller::class, 'ledger'])->name('finance.receipts.ledger');
        Route::get('/finance/handovers', [financehandovercontroller::class, 'index'])->name('finance.handovers');
        Route::get('/finance/handovers/manage/{id?}', [financehandovercontroller::class, 'manage'])->name('finance.handovers.manage');

        Route::prefix('finance')->group(function () {
            Route::get('/receipts', [financereceiptcontroller::class, 'index'])->name('finance.receipts');
            Route::get('/receipts/manage/{id?}', [financereceiptcontroller::class, 'manage'])->name('finance.receipts.manage');
        });

        Route::get('/currencies', [currenciescontroller::class, 'index'])->name('currencies.index');

        // ===== Places (Livewire Pages) =====
        Route::controller(placescontroller::class)->group(function () {
            Route::get('/country', 'countries')->name('country.index');
            Route::get('/governorate', 'governorates')->name('governorate.index');
            Route::get('/city', 'cities')->name('city.index');
            Route::get('/area', 'areas')->name('area.index');
        });
        route::get('system-dashboard', [systemdashboardcontroller::class, 'index'])
            ->name('reports.system_dashboard');

        // ===== Security Management =====
        Route::prefix('security')->name('security.')->group(function () {
            Route::get('/dashboard', [securitydashboardcontroller::class, 'index'])->name('dashboard');

            Route::resource('users', securityusercontroller::class);
            Route::resource('roles', securityrolecontroller::class);
        });

        Route::get('/{page}', 'AdminController@index');
    }
);

Auth::routes();
// Auth::routes(['register' => false]);
