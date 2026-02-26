<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\AlatMotor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jakarta, Indonesia',
        ]);

        User::create([
            'name' => 'Petugas User',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'phone' => '081234567891',
            'address' => 'Bandung, Indonesia',
        ]);

        User::create([
            'name' => 'Peminjam User',
            'email' => 'peminjam@example.com',
            'password' => Hash::make('password'),
            'role' => 'peminjam',
            'phone' => '081234567892',
            'address' => 'Surabaya, Indonesia',
        ]);

        // Create categories
        $kategori1 = Kategori::create([
            'name' => 'Mesin',
            'description' => 'Berbagai macam mesin motor',
            'code' => 'MES',
        ]);

        $kategori2 = Kategori::create([
            'name' => 'Body Parts',
            'description' => 'Sparepart body motor',
            'code' => 'BDY',
        ]);

        $kategori3 = Kategori::create([
            'name' => 'Tools',
            'description' => 'Alat-alat perkakas',
            'code' => 'TLS',
        ]);

        // Create tools
        AlatMotor::create([
            'name' => 'Mesin Honda Beat',
            'code' => 'MB001',
            'kategori_id' => $kategori1->id,
            'description' => 'Mesin Honda Beat original',
            'stock' => 3,
            'available' => 3,
            'daily_rate' => 50000,
            'late_fee_per_day' => 10000,
            'status' => 'available',
        ]);

        AlatMotor::create([
            'name' => 'Mesin Yamaha Mio',
            'code' => 'MY001',
            'kategori_id' => $kategori1->id,
            'description' => 'Mesin Yamaha Mio original',
            'stock' => 2,
            'available' => 2,
            'daily_rate' => 45000,
            'late_fee_per_day' => 10000,
            'status' => 'available',
        ]);

        AlatMotor::create([
            'name' => 'Set Body Beat',
            'code' => 'SBD001',
            'kategori_id' => $kategori2->id,
            'description' => 'Full body set Honda Beat',
            'stock' => 5,
            'available' => 5,
            'daily_rate' => 25000,
            'late_fee_per_day' => 5000,
            'status' => 'available',
        ]);

        AlatMotor::create([
            'name' => 'Toolkit Set',
            'code' => 'TL001',
            'kategori_id' => $kategori3->id,
            'description' => 'Complete toolkit for motorcycle repair',
            'stock' => 10,
            'available' => 10,
            'daily_rate' => 15000,
            'late_fee_per_day' => 3000,
            'status' => 'available',
        ]);
    }
}
