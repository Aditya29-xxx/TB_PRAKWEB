<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Playstation;
use App\Models\Customer;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     * Tampilkan semua transaksi (admin: semua, kasir: miliknya)
     */
    public function index()
    {
        $query = Transaction::with(['playstation', 'customer', 'user'])->latest();

        // Jika kasir, hanya tampilkan transaksi miliknya
        if (auth()->user()->isKasir()) {
            $query->where('user_id', auth()->id());
        }

        $transactions = $query->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     * Tampilkan form transaksi baru
     */
    public function create()
    {
        // Ambil PS yang tersedia dan semua customer
        $playstations = Playstation::where('status', 'Tersedia')->get();
        $customers = Customer::all();

        return view('transactions.create', compact('playstations', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     * Simpan transaksi baru dan update status PS
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'playstation_id' => 'required|exists:playstations,id',
            'customer_id' => 'required|exists:customers,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_sewa',
            'jam_mulai' => 'required',
            'jam_selesai' => 'nullable', // Boleh null untuk running time
        ]);

        // Tambahkan user_id (kasir yang input)
        $validated['user_id'] = auth()->id();
        
        // Simpan transaksi awal
        $transaction = new Transaction($validated);
        $transaction->status = 'Aktif';

        // Jika jam selesai diisi di awal, hitung biaya otomatis
        if ($request->jam_selesai) {
            $playstation = Playstation::find($validated['playstation_id']);
            $transaction->setRelation('playstation', $playstation);
            $transaction->calculateTotal();
        }

        $transaction->save();

        // Update status PlayStation jadi "Disewa"
        $playstation = Playstation::find($validated['playstation_id']);
        $playstation->update(['status' => 'Disewa']);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi rental berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     * Tampilkan detail transaksi
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['playstation', 'customer', 'user']);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Selesaikan transaksi
     * Hitung durasi dan total biaya, update status PS
     */
    public function complete(Request $request, Transaction $transaction)
    {
        // Validasi jam selesai
        $request->validate([
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_sewa',
            'jam_selesai' => 'required',
        ]);

        // Update data selesai
        $transaction->tanggal_selesai = $request->tanggal_selesai;
        $transaction->jam_selesai = $request->jam_selesai;

        // Hitung durasi dan total biaya
        $transaction->calculateTotal();

        // Update status transaksi
        $transaction->status = 'Selesai';
        $transaction->save();

        // Update status PlayStation jadi "Tersedia"
        $transaction->playstation->update(['status' => 'Tersedia']);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diselesaikan! Total: Rp ' . number_format($transaction->total_biaya, 0, ',', '.'));
    }

    /**
     * Cetak nota/receipt
     */
    public function printReceipt(Transaction $transaction)
    {
        $transaction->load(['playstation', 'customer', 'user']);
        return view('transactions.receipt', compact('transaction'));
    }
}
