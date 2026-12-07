<?php

namespace App\Http\Livewire\Inventory;

use Livewire\Component;

/** لوحة المخزون: بطاقات الدخول لكل شاشات المخزون (تظهر فقط لمن يملك صلاحيتها) */
class Manage extends Component
{
    public array $modules = [];

    public function mount(): void
    {
        $all = [
            ['route' => 'inventory.balances.index',     'permission' => 'inventory.balances.view',     'icon' => 'mdi-clipboard-text-outline',   'key' => 'stock_balance'],
            ['route' => 'inventory.transactions.index', 'permission' => 'inventory.transactions.view', 'icon' => 'mdi-swap-horizontal-bold',     'key' => 'transactions'],
            ['route' => 'inventory.counts.index',       'permission' => 'inventory.transactions.view', 'icon' => 'mdi-clipboard-list-outline',   'key' => 'counts'],
            ['route' => 'inventory.alerts.index',       'permission' => 'inventory.alerts.view',       'icon' => 'mdi-alert-decagram-outline',   'key' => 'alerts'],
            ['route' => 'inventory.warehouses.index',   'permission' => 'inventory.warehouses.view',   'icon' => 'mdi-warehouse',                'key' => 'warehouses'],
            ['route' => 'branches.index',               'permission' => 'settings.manage',             'icon' => 'mdi-office-building-outline',  'key' => 'branches'],
            ['route' => 'inventory.settings.index',     'permission' => 'settings.manage',             'icon' => 'mdi-cog-outline',              'key' => 'settings'],
        ];

        $user = auth()->user();
        $this->modules = array_values(array_filter($all, fn ($m) => $user?->can($m['permission'])));
    }

    public function render()
    {
        return view('livewire.inventory.manage');
    }
}
