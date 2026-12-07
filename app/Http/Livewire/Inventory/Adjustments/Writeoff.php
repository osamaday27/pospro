<?php

namespace App\Http\Livewire\Inventory\Adjustments;

use App\Http\Livewire\Inventory\DirectWithdrawal\Manage as DirectWithdrawal;

/** إتلاف: سحب من المخزون بنوع حركة "writeoff" */
class Writeoff extends DirectWithdrawal
{
    protected string $movementType = 'writeoff';

    protected string $redirectRoute = 'inventory.transaction.writeoff.manage';

    protected ?string $successMessage = 'تم تسجيل الإتلاف بنجاح.';

    public ?string $pageTitle = 'إتلاف أصناف';
}
