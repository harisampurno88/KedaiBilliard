<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Meja;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Awal
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Data 10 Meja Billiard
        for ($i = 1; $i <= 10; $i++) {
            Meja::create([
                'nomor_meja' => $i,
                'status_meja' => 'tersedia',
                'harga_per_jam' => 40000,
            ]);
        }
    }
}