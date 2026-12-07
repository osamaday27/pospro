<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Spatie\Permission\Middleware\PermissionMiddleware;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // في بيئة التطوير: اكشف مشاكل N+1 والوصول لأعمدة غير محمّلة مبكراً
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::handleLazyLoadingViolationUsing(function ($model, $relation) {
            logger()->warning('Lazy loading detected', ['model' => get_class($model), 'relation' => $relation]);
        });

        // أعد تطبيق صلاحيات المسار على كل طلبات Livewire اللاحقة للصفحة
        // (بدونها يستطيع المستخدم استدعاء أفعال المكوّن مباشرة وتجاوز صلاحية الصفحة)
        Livewire::addPersistentMiddleware([
            PermissionMiddleware::class,
        ]);

        // شاشات حركات مخزنية مبنية على الإضافة/الصرف المباشر بنوع حركة مختلف
        Livewire::component('inventory.return.manage', \App\Http\Livewire\Inventory\Adjustments\StockReturn::class);
        Livewire::component('inventory.adjustmentplus.manage', \App\Http\Livewire\Inventory\Adjustments\AdjustmentPlus::class);
        Livewire::component('inventory.adjustmentminus.manage', \App\Http\Livewire\Inventory\Adjustments\AdjustmentMinus::class);
        Livewire::component('inventory.writeoff.manage', \App\Http\Livewire\Inventory\Adjustments\Writeoff::class);
    }
}
