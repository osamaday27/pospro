<?php

namespace App\Http\Livewire\Inventory\Adjustments;

use App\Http\Livewire\Inventory\DirectAddition\Manage as DirectAddition;

/** تسوية زيادة (فائض جرد): إضافة للمخزون بنوع حركة "adjustment_plus" */
class AdjustmentPlus extends DirectAddition
{
    protected string $movementType = 'adjustment_plus';

    protected string $redirectRoute = 'inventory.transaction.adjustmentplus.manage';

    protected string $successMessage = 'تم تسجيل تسوية الزيادة بنجاح.';

    public ?string $pageTitle = 'تسوية زيادة';
}
