<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
  
    public function run(): void
    {
        Product::create([
            'name' => 'Test Product 1',
            'description' => 'Example product description',
            'base_price' => 100,
        ]);

        Product::create([
            'name' => 'Test Product 2',
            'description' => 'Another example',
            'base_price' => 150,
        ]);

        Product::create([
                'name' => 'Test Product 3',
                'description' => 'Third product',
                'base_price' => 120,
            ]);
    }
}
