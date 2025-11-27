<?php

namespace App\Http\Controllers;
use App\models\pos\Pos;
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

    public function edit($id)
    {
        return view('pos.edit', compact('id'));
    }

    public function show($id)
    {
        return view('pos.show', compact('id'));
    }
        /**
     * طباعة فاتورة البيع
     */
    public function print($id)
    {
        // تحميل الفاتورة مع العلاقات المطلوبة
        $pos = Pos::with([
            'lines.product',
            'warehouse',
            'customer',
            'user',
            'currency',
            'financeSettings',
        ])->findOrFail($id);

        // لو حابب تمنع طباعة غير المسجّلة/المُرحّلة فقط:
        /*
        if ($pos->status !== Pos::STATUS_POSTED) {
            abort(403, 'لا يمكن طباعة فاتورة غير مرحلة.');
        }
        */

        $lines = $pos->lines;

        return view('pos.print', [
            'pos'   => $pos,
            'lines' => $lines,
        ]);
    }
      public function destroy($id)
    {
        $pos = Pos::findOrFail($id);
        $pos->delete(); // هيعمل soft delete

        return redirect()
            ->route('pos.index')
            ->with('success', __('pos.deleted_successfully') ?? 'تم حذف الفاتورة بنجاح.');
    }


}
