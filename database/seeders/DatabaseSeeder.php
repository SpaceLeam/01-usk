<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@printer.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        // Sample Products
        Produk::create([
            'kode' => 'PRN-001',
            'nama' => 'EcoPrint Pro X1',
            'tipe' => 'Inkjet',
            'jenis' => 'All-in-One',
            'harga' => 2450000,
            'stok' => 15,
        ]);

        Produk::create([
            'kode' => 'PRN-002',
            'nama' => 'LaserJet Elite 500',
            'tipe' => 'Laser',
            'jenis' => 'Pratama',
            'harga' => 4800000,
            'stok' => 8,
        ]);

        Produk::create([
            'kode' => 'PRN-003',
            'nama' => 'PhotoMate Z9',
            'tipe' => 'Dye Sublimation',
            'jenis' => 'Photo Studio',
            'harga' => 3200000,
            'stok' => 20,
        ]);

        // Guest User for sample purchases
        $guestUser = User::create([
            'name' => 'John Doe',
            'email' => 'guest@printer.com',
            'password' => Hash::make('password'),
            'role' => 'Guest',
        ]);

        // Sample Purchases
        $products = Produk::all();
        foreach ($products as $product) {
            \App\Models\Pembelian::create([
                'user_id' => $guestUser->id,
                'produk_id' => $product->id,
                'kode_pembelian' => 'P-' . $product->id . '-' . $guestUser->id . time() . rand(100, 999),
                'banyak' => rand(2, 10),
                'bayar' => $product->harga * rand(2, 10),
                'status' => 'Selesai',
            ]);
        }

        // More purchases for product 1 (to make it the top seller)
        for ($i = 0; $i < 3; $i++) {
            \App\Models\Pembelian::create([
                'user_id' => $guestUser->id,
                'produk_id' => 1,
                'kode_pembelian' => 'P-1-' . $guestUser->id . time() . $i,
                'banyak' => rand(5, 15),
                'bayar' => Produk::find(1)->harga * rand(5, 15),
                'status' => 'Selesai',
            ]);
        }
    }
}
