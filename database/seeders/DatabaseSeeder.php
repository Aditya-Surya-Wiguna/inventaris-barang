<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Barang;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // User tunggal
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Contoh barang
        Barang::create([
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Laptop ASUS',
            'kategori' => 'Elektronik',
            'merek' => 'ASUS VivoBook',
            'jumlah' => 5,
            'kondisi' => 'Baik',
            'lokasi' => 'Lab Komputer 1',
            'tanggal_masuk' => '2025-01-15',
            'keterangan' => 'Digunakan untuk praktikum mahasiswa.',
        ]);
    }
}
