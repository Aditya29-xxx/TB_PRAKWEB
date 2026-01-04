<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playstation extends Model
{
    /**
     * Kolom yang dapat diisi mass assignment
     */
    protected $fillable = [
        'kode_ps',
        'jenis_ps',
        'status',
        'harga_per_jam',
    ];

    /**
     * Cast tipe data untuk kolom tertentu
     */
    protected $casts = [
        'harga_per_jam' => 'decimal:2',
    ];

    /**
     * Relasi: PlayStation memiliki banyak transaksi
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
