<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    /**
     * Kolom yang dapat diisi mass assignment
     */
    protected $fillable = [
        'playstation_id',
        'customer_id',
        'user_id',
        'tanggal_sewa',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'durasi',
        'total_biaya',
        'status',
    ];

    /**
     * Cast tipe data untuk kolom tertentu
     */
    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_selesai' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    /**
     * Relasi: Transaction belongs to PlayStation
     */
    public function playstation()
    {
        return $this->belongsTo(Playstation::class);
    }

    /**
     * Relasi: Transaction belongs to Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relasi: Transaction belongs to User (kasir yang input)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Method untuk menghitung durasi dan total biaya
     * Dipanggil saat transaksi selesai
     */
    public function calculateTotal()
    {
        if ($this->jam_mulai && $this->jam_selesai && $this->playstation) {
            // Gabungkan tanggal dan jam untuk perhitungan akurat
            $start = \Carbon\Carbon::parse($this->tanggal_sewa->format('Y-m-d') . ' ' . $this->jam_mulai);
            
            $endDate = $this->tanggal_selesai ? $this->tanggal_selesai->format('Y-m-d') : $this->tanggal_sewa->format('Y-m-d');
            $end = \Carbon\Carbon::parse($endDate . ' ' . $this->jam_selesai);
            
            // Hitung durasi dalam menit
            $this->durasi = $end->diffInMinutes($start);

            // Jika durasi negatif (salah input), set jadi 0
            if ($this->durasi < 0) $this->durasi = 0;

            // Hitung total biaya (durasi dalam jam * harga per jam)
            $durasiJam = $this->durasi / 60;
            $this->total_biaya = $durasiJam * $this->playstation->harga_per_jam;
        }
    }
}
