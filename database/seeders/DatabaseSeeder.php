<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun untuk Login
        User::create([
            'name' => 'Si Admin',
            'username' => 'admin',
            'password' => Hash::make('123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Mba Kasir',
            'username' => 'kasir',
            'password' => Hash::make('123'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Bu Akip',
            'username' => 'buakip',
            'password' => Hash::make('123'),
            'role' => 'pemilik',
        ]);

        // 2. Buat Data Barang (Sembako & Kelontong)
        $barangs = [
            ['nama_barang' => 'Beras Raja Lele 5kg', 'kategori' => 'Sembako', 'harga_beli' => 60000, 'harga_jual' => 65000, 'stok' => 20],
            ['nama_barang' => 'Minyak Goreng Bimoli 1L', 'kategori' => 'Sembako', 'harga_beli' => 18000, 'harga_jual' => 20000, 'stok' => 50],
            ['nama_barang' => 'Gula Pasir Gulaku 1kg', 'kategori' => 'Sembako', 'harga_beli' => 13000, 'harga_jual' => 15000, 'stok' => 30],
            ['nama_barang' => 'Indomie Goreng', 'kategori' => 'Kelontong', 'harga_beli' => 2800, 'harga_jual' => 3500, 'stok' => 100],
            ['nama_barang' => 'Telur Ayam 1kg', 'kategori' => 'Sembako', 'harga_beli' => 24000, 'harga_jual' => 27000, 'stok' => 15],
            ['nama_barang' => 'Kopi Kapal Api Sachet', 'kategori' => 'Kelontong', 'harga_beli' => 1200, 'harga_jual' => 2000, 'stok' => 200],
        ];

        foreach ($barangs as $brg) {
            Product::create($brg);
        }
    }
}