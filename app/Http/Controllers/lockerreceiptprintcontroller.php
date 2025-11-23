<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\models\finance\finance_receipt as FinanceReceipt;

class lockerreceiptprintcontroller extends Controller
{
    public function show($id)
    {
        $receipt = FinanceReceipt::with([
                'cashbox',
                'currency',
                'customer',
                'deliveredBy',
                'receivedBy',
            ])
            ->findOrFail($id);

        if ($receipt->status !== FinanceReceipt::STATUS_POSTED) {
            abort(403, 'Only posted receipts can be printed.');
        }

        return view('finance.receipts_print', [
            'receipt' => $receipt,
        ]);
    }
}
