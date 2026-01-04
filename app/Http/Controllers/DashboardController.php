<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard dengan statistik
     */
    public function index()
    {
        // Hitung statistik
        $totalPs = \App\Models\Playstation::count();
        $pstersedia = \App\Models\Playstation::where('status', 'Tersedia')->count();
        $transaksiAktif = \App\Models\Transaction::where('status', 'Aktif')->count();
        
        // Revenue hari ini
        $revenueToday = \App\Models\Transaction::where('tanggal_sewa', today())
            ->where('status', 'Selesai')
            ->sum('total_biaya');

        return view('dashboard.index', compact(
            'totalPs',
            'pstersedia',
            'transaksiAktif',
            'revenueToday'
        ));
    }
}
