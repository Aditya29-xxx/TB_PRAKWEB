<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Generate laporan berdasarkan filter tanggal
     */
    public function generate(Request $request)
    {
        // Validasi input
        $request->validate([
            'tanggal_dari' => 'required|date',
            'tanggal_sampai' => 'required|date|after_or_equal:tanggal_dari',
        ]);

        // Ambil transaksi berdasarkan range tanggal
        $transactions = Transaction::with(['playstation', 'customer', 'user'])
            ->whereBetween('tanggal_sewa', [$request->tanggal_dari, $request->tanggal_sampai])
            ->where('status', 'Selesai')
            ->orderBy('tanggal_sewa', 'desc')
            ->get();

        // Hitung total revenue
        $totalRevenue = $transactions->sum('total_biaya');

        return view('reports.index', compact('transactions', 'totalRevenue'))
            ->with('filter', [
                'tanggal_dari' => $request->tanggal_dari,
                'tanggal_sampai' => $request->tanggal_sampai,
            ]);
    }
}
