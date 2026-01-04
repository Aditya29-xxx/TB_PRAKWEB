<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user Admin
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@rentalps.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Buat user Kasir
        \App\Models\User::create([
            'name' => 'Kasir',
            'email' => 'kasir@rentalps.com',
            'password' => bcrypt('kasir123'),
            'role' => 'kasir',
        ]);
    }
}
