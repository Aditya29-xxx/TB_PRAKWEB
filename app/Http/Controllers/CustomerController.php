<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     * Tampilkan semua data Customer
     */
    public function index()
    {
        $customers = Customer::latest()->paginate(10);
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     * Tampilkan form tambah Customer
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     * Simpan Customer baru dengan validasi
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|max:255',
            'no_hp' => 'required|max:20',
            'alamat' => 'required',
        ]);

        // Simpan data
        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     * Tampilkan form edit Customer
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     * Update data Customer dengan validasi
     */
    public function update(Request $request, Customer $customer)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|max:255',
            'no_hp' => 'required|max:20',
            'alamat' => 'required',
        ]);

        // Update data
        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     * Hapus Customer
     */
    public function destroy(Customer $customer)
    {
        // Cek apakah customer pernah melakukan transaksi
        if ($customer->transactions()->count() > 0) {
            return redirect()->route('customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi!');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }
}
