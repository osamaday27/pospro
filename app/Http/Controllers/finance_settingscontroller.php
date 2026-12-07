<?php

namespace App\Http\Controllers;

class finance_settingscontroller extends Controller
{
    public function index()
    {
        return view('finance_settings.index');
    }

    public function create()
    {
        return view('finance_settings.manage');
    }

    public function edit($id)
    {
        return view('finance_settings.manage', compact('id'));
    }

    public function show(int $id)
    {
        $cashbox = \App\models\finance\finance_settings::with(['branch', 'warehouse', 'currency', 'userLimits.user'])
            ->findOrFail($id);

        $totals = \App\models\finance\finance_movement::query()
            ->where('finance_settings_id', $id)
            ->where('status', 'posted')
            ->selectRaw("COALESCE(SUM(CASE WHEN direction = 'in' THEN amount END), 0) AS total_in")
            ->selectRaw("COALESCE(SUM(CASE WHEN direction = 'out' THEN amount END), 0) AS total_out")
            ->first();

        return view('finance_settings.show', compact('cashbox', 'totals'));
    }
}
