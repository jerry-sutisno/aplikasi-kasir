<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function adminReport()
    {
        $transactions = Transaction::with('user')
                        ->whereDate('created_at', Carbon::today())
                        ->latest()
                        ->get();
        $totalRevenue = $transactions->sum('final_price');

        return view('admin.report.index', compact('transactions', 'totalRevenue'));
    }

    public function show($id)
    {
        $transaction = Transaction::with('details.product')
            ->where('id', $id)
            ->firstOrFail();
        return view('admin.report.show', compact('transaction'));
    }
}