<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Product::insert([
            ['name' => 'Visval Telescope', 'sku' => 'VIS-TSL', 'price' => 80000, 'original_price' => 100000, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Visval Reel', 'sku' => 'VIS-RL', 'price' => 80000, 'original_price' => 100000, 'stock' => 18, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Visval Runway', 'sku' => 'VIS-RWY', 'price' => 80000, 'original_price' => 100000, 'stock' => 22, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Visval Metro', 'sku' => 'VIS-MTR', 'price' => 80000, 'original_price' => 100000, 'stock' => 16, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
