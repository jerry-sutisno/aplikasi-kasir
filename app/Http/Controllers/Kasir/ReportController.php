<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class ReportController extends Controller
{
    // Ini udah lu bikin (buat nampilin tabel)
    public function index()
    {
        $transactions = Transaction::latest()->get();
        $totalRevenue = $transactions->sum('final_price');
        
        return view('kasir.report.index', compact('transactions', 'totalRevenue'));
    }

    public function show($id)
    {
        // Cari data transaksi berdasarkan ID
        $transaction = Transaction::findOrFail($id);
        
        // Arahin ke halaman struk (show.blade.php) yang udah lu bikin tadi
        return view('kasir.report.show', compact('transaction'));
    }
}