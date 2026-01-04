<?php

namespace App\Http\Controllers;

use App\Models\Playstation;
use Illuminate\Http\Request;

class PlaystationController extends Controller
{
    /**
     * Display a listing of the resource.
     * Tampilkan semua data PlayStation
     */
    public function index()
    {
        $playstations = Playstation::latest()->paginate(10);
        return view('playstations.index', compact('playstations'));
    }

    /**
     * Show the form for creating a new resource.
     * Tampilkan form tambah PlayStation
     */
    public function create()
    {
        return view('playstations.create');
    }

    /**
     * Store a newly created resource in storage.
     * Simpan PlayStation baru dengan validasi
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'kode_ps' => 'required|unique:playstations,kode_ps|max:50',
            'jenis_ps' => 'required|in:PS3,PS4,PS5',
            'status' => 'required|in:Tersedia,Disewa',
            'harga_per_jam' => 'required|numeric|min:0',
        ]);

        // Simpan data
        Playstation::create($validated);

        return redirect()->route('playstations.index')
            ->with('success', 'PlayStation berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Playstation $playstation)
    {
        return view('playstations.show', compact('playstation'));
    }

    /**
     * Show the form for editing the specified resource.
     * Tampilkan form edit PlayStation
     */
    public function edit(Playstation $playstation)
    {
        return view('playstations.edit', compact('playstation'));
    }

    /**
     * Update the specified resource in storage.
     * Update data PlayStation dengan validasi
     */
    public function update(Request $request, Playstation $playstation)
    {
        // Validasi input
        $validated = $request->validate([
            'kode_ps' => 'required|max:50|unique:playstations,kode_ps,' . $playstation->id,
            'jenis_ps' => 'required|in:PS3,PS4,PS5',
            'status' => 'required|in:Tersedia,Disewa',
            'harga_per_jam' => 'required|numeric|min:0',
        ]);

        // Update data
        $playstation->update($validated);

        return redirect()->route('playstations.index')
            ->with('success', 'PlayStation berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     * Hapus PlayStation
     */
    public function destroy(Playstation $playstation)
    {
        // Cek apakah PS pernah digunakan dalam transaksi
        if ($playstation->transactions()->count() > 0) {
            return redirect()->route('playstations.index')
                ->with('error', 'PlayStation tidak dapat dihapus karena memiliki riwayat transaksi!');
        }

        $playstation->delete();

        return redirect()->route('playstations.index')
            ->with('success', 'PlayStation berhasil dihapus!');
    }
}
