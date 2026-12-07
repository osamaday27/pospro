<?php

namespace App\Http\Livewire\Inventory\Adjustments;

use App\Http\Livewire\Inventory\DirectWithdrawal\Manage as DirectWithdrawal;

/** تسوية عجز (نقص جرد): سحب من المخزون بنوع حركة "adjustment_minus" */
class AdjustmentMinus extends DirectWithdrawal
{
    protected string $movementType = 'adjustment_minus';

    protected string $redirectRoute = 'inventory.transaction.adjustmentminus.manage';

    protected ?string $successMessage = 'تم تسجيل تسوية العجز بنجاح.';

    public ?string $pageTitle = 'تسوية عجز';
}
