<?php

namespace App\Http\Controllers;

use App\models\pos\Pos;
use App\Services\Pos\PosSaleService;

class poscontroller extends Controller
{
    public function index()
    {
        return view('pos.index');
    }

    public function create()
    {
        return view('pos.create');
    }

    public function edit(int $id)
    {
        $pos = Pos::findOrFail($id);
        abort_if($pos->status === Pos::STATUS_CANCELLED, 403, __('لا يمكن تعديل فاتورة ملغاة.'));

        return view('pos.edit', compact('id'));
    }

    public function show(int $id)
    {
        return view('pos.show', compact('id'));
    }

    /** طباعة فاتورة البيع */
    public function print(int $id)
    {
        $pos = Pos::with(['lines.product', 'lines.unit', 'warehouse', 'customer', 'user', 'currency', 'financeSettings'])
            ->findOrFail($id);

        return view('pos.print', [
            'pos' => $pos,
            'lines' => $pos->lines,
        ]);
    }

    /**
     * إلغاء الفاتورة: يعيد الكميات للمخزون ويبطل الحركة المالية ثم يحذفها حذفاً ناعماً.
     * (الحذف المباشر سابقاً كان يترك المخزون مخصوماً والخزينة محمّلة بالمبلغ.)
     */
    public function destroy(int $id, PosSaleService $sales)
    {
        $pos = $sales->cancel($id);
        $pos->delete();

        return redirect()
            ->route('pos.index')
            ->with('success', __('تم إلغاء الفاتورة وإرجاع الكميات للمخزون.'));
    }
}
