<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlaystationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $playstations = [
            ['kode_ps' => 'PS3-001', 'jenis_ps' => 'PS3', 'status' => 'Tersedia', 'harga_per_jam' => 5000],
            ['kode_ps' => 'PS3-002', 'jenis_ps' => 'PS3', 'status' => 'Tersedia', 'harga_per_jam' => 5000],
            ['kode_ps' => 'PS4-001', 'jenis_ps' => 'PS4', 'status' => 'Tersedia', 'harga_per_jam' => 8000],
            ['kode_ps' => 'PS4-002', 'jenis_ps' => 'PS4', 'status' => 'Tersedia', 'harga_per_jam' => 8000],
            ['kode_ps' => 'PS4-003', 'jenis_ps' => 'PS4', 'status' => 'Tersedia', 'harga_per_jam' => 8000],
            ['kode_ps' => 'PS5-001', 'jenis_ps' => 'PS5', 'status' => 'Tersedia', 'harga_per_jam' => 12000],
            ['kode_ps' => 'PS5-002', 'jenis_ps' => 'PS5', 'status' => 'Tersedia', 'harga_per_jam' => 12000],
        ];

        foreach ($playstations as $ps) {
            \App\Models\Playstation::create($ps);
        }
    }
}
