<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    /**
     * Kolom yang dapat diisi mass assignment
     */
    protected $fillable = [
        'nama',
        'no_hp',
        'alamat',
    ];

    /**
     * Relasi: Customer memiliki banyak transaksi
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
