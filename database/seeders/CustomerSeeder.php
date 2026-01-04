<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            ['nama' => 'Budi Santoso', 'no_hp' => '081234567890', 'alamat' => 'Jl. Merdeka No. 10, Jakarta'],
            ['nama' => 'Siti Nurhaliza', 'no_hp' => '082345678901', 'alamat' => 'Jl. Sudirman No. 25, Bandung'],
            ['nama' => 'Ahmad Rizki', 'no_hp' => '083456789012', 'alamat' => 'Jl. Gatot Subroto No. 5, Surabaya'],
            ['nama' => 'Dewi Lestari', 'no_hp' => '084567890123', 'alamat' => 'Jl. Ahmad Yani No. 15, Yogyakarta'],
            ['nama' => 'Eko Prasetyo', 'no_hp' => '085678901234', 'alamat' => 'Jl. Diponegoro No. 30, Semarang'],
        ];

        foreach ($customers as $customer) {
            \App\Models\Customer::create($customer);
        }
    }
}
