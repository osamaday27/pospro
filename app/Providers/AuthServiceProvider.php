<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [];

    public function boot(): void
    {
        $this->registerPolicies();

        // مدير النظام يملك كل الصلاحيات تلقائياً (حتى الصلاحيات المضافة لاحقاً)
        Gate::before(function ($user) {
            return method_exists($user, 'hasRole') && $user->hasRole('super_admin') ? true : null;
        });
    }
}
