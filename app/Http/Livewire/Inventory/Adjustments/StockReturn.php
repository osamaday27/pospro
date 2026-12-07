<?php

namespace App\Http\Livewire\Inventory\Adjustments;

use App\Http\Livewire\Inventory\DirectAddition\Manage as DirectAddition;

/** مرتجع مخزني: إضافة للمخزون بنوع حركة "return" */
class StockReturn extends DirectAddition
{
    protected string $movementType = 'return';

    protected string $redirectRoute = 'inventory.transaction.return.manage';

    protected string $successMessage = 'تم تسجيل المرتجع بنجاح.';

    public ?string $pageTitle = 'مرتجع مخزني';
}
