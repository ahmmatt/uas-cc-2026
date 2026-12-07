<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::count() > 0) {
            return;
        }

        $products = [
            ['sku' => 'MIN-001', 'name' => 'Air Mineral 600ml', 'category' => 'Minuman', 'price' => 4000, 'stock' => 200],
            ['sku' => 'MIN-002', 'name' => 'Kopi Susu Botol 250ml', 'category' => 'Minuman', 'price' => 9500, 'stock' => 150],
            ['sku' => 'SNK-001', 'name' => 'Roti Tawar Gandum', 'category' => 'Roti & Kue', 'price' => 18500, 'stock' => 80],
            ['sku' => 'SNK-002', 'name' => 'Keripik Kentang Original', 'category' => 'Snack', 'price' => 12000, 'stock' => 120],
            ['sku' => 'SMB-001', 'name' => 'Minyak Goreng 1 Liter', 'category' => 'Sembako', 'price' => 17500, 'stock' => 90],
            ['sku' => 'SMB-002', 'name' => 'Beras Premium 5 Kg', 'category' => 'Sembako', 'price' => 74000, 'stock' => 60],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
