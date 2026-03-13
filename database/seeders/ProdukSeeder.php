<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produk')->insert([
            ['nama_produk' => 'High Heels Glitter Rose Gold', 'kategori' => 'High Heels', 'harga' => 285000, 'stok' => 15, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'High Heels Stiletto Hitam', 'kategori' => 'High Heels', 'harga' => 320000, 'stok' => 10, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Anting Mutiara Pink', 'kategori' => 'Anting', 'harga' => 75000, 'stok' => 30, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Anting Bunga Emas', 'kategori' => 'Anting', 'harga' => 95000, 'stok' => 25, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Kalung Rantai Silver', 'kategori' => 'Kalung', 'harga' => 120000, 'stok' => 20, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Kalung Choker Hitam', 'kategori' => 'Kalung', 'harga' => 85000, 'stok' => 18, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Gelang Charm Perak', 'kategori' => 'Gelang', 'harga' => 110000, 'stok' => 22, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Set Anting Kalung Gelang Mawar', 'kategori' => 'Anting', 'harga' => 250000, 'stok' => 12, 'bundling' => 'Anting-Kalung-Gelang', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Baju Kebaya Modern Putih', 'kategori' => 'Baju', 'harga' => 450000, 'stok' => 8, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Rok Plisket Pastel', 'kategori' => 'Rok', 'harga' => 185000, 'stok' => 14, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Set Baju Rok Batik Modern', 'kategori' => 'Baju', 'harga' => 550000, 'stok' => 6, 'bundling' => 'Baju-Rok', 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Cushion Bedak Pink Glow', 'kategori' => 'Cushion', 'harga' => 165000, 'stok' => 35, 'bundling' => 'Tidak', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}