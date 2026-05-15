<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            ['kode_item' => 'BRG001', 'nama_item' => 'Indomie Goreng', 'harga' => 3500, 'stok' => 100],
            ['kode_item' => 'BRG002', 'nama_item' => 'Aqua 600ml', 'harga' => 4000, 'stok' => 150],
            ['kode_item' => 'BRG003', 'nama_item' => 'Beras 5kg', 'harga' => 65000, 'stok' => 50],
            ['kode_item' => 'BRG004', 'nama_item' => 'Minyak Goreng 2L', 'harga' => 42000, 'stok' => 75],
            ['kode_item' => 'BRG005', 'nama_item' => 'Gula Pasir 1kg', 'harga' => 14000, 'stok' => 80],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
