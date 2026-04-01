<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Akun Admin
        User::create([
            'Username' => 'adminbima',
            'Password' => Hash::make('admin123'),
            'Email' => 'admin@bima.com',
            'NamaLengkap' => 'Administrator Bima',
            'Alamat' => 'Kantor Perpustakaan',
            'role' => 'administrator', // Role penting untuk filter login
        ]);

        // Buat Akun Petugas (Opsional)
        User::create([
            'Username' => 'petugasbima',
            'Password' => Hash::make('petugas123'),
            'Email' => 'petugas@bima.com',
            'NamaLengkap' => 'Petugas Perpustakaan',
            'Alamat' => 'Meja Layanan',
            'role' => 'petugas',
        ]);
    }
}