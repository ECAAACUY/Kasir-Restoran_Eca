<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Makanan
            ['nama_produk' => 'Nasi Goreng Spesial', 'kategori' => 'Makanan', 'harga' => 25000, 'stok' => 50],
            ['nama_produk' => 'Ayam Bakar Madu', 'kategori' => 'Makanan', 'harga' => 35000, 'stok' => 30],
            ['nama_produk' => 'Mie Goreng Seafood', 'kategori' => 'Makanan', 'harga' => 30000, 'stok' => 40],
            ['nama_produk' => 'Sate Ayam Madura', 'kategori' => 'Makanan', 'harga' => 28000, 'stok' => 60],
            ['nama_produk' => 'Soto Ayam Lamongan', 'kategori' => 'Makanan', 'harga' => 22000, 'stok' => 35],
            ['nama_produk' => 'Rawon Daging Sapi', 'kategori' => 'Makanan', 'harga' => 38000, 'stok' => 25],
            
            // Minuman
            ['nama_produk' => 'Es Teh Manis', 'kategori' => 'Minuman', 'harga' => 5000, 'stok' => 100],
            ['nama_produk' => 'Es Jeruk Peras', 'kategori' => 'Minuman', 'harga' => 10000, 'stok' => 80],
            ['nama_produk' => 'Jus Alpukat', 'kategori' => 'Minuman', 'harga' => 15000, 'stok' => 40],
            ['nama_produk' => 'Es Kopi Susu Gula Aren', 'kategori' => 'Minuman', 'harga' => 18000, 'stok' => 50],
            ['nama_produk' => 'Milkshake Coklat', 'kategori' => 'Minuman', 'harga' => 20000, 'stok' => 30],
            ['nama_produk' => 'Teh Lemon Hangat', 'kategori' => 'Minuman', 'harga' => 8000, 'stok' => 70],
            
            // Cemilan
            ['nama_produk' => 'Kentang Goreng', 'kategori' => 'Cemilan', 'harga' => 15000, 'stok' => 50],
            ['nama_produk' => 'Pisang Bakar Keju', 'kategori' => 'Cemilan', 'harga' => 18000, 'stok' => 40],
            ['nama_produk' => 'Roti Bakar Coklat Keju', 'kategori' => 'Cemilan', 'harga' => 20000, 'stok' => 35],
            ['nama_produk' => 'Tahu Crispy', 'kategori' => 'Cemilan', 'harga' => 12000, 'stok' => 60],
        ];

        foreach ($products as $product) {
            // Use updateOrCreate to avoid duplicates if run multiple times
            Product::updateOrCreate(
                ['nama_produk' => $product['nama_produk']],
                $product
            );
        }
    }
}
