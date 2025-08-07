<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Warehouse;
class WarehouseSeeder extends Seeder
{
    
    public function run(): void
    {
       Warehouse::create([
            'name' => 'Central Warehouse',
            'latitude' => 10.0000,
            'longitude' => 76.0000,
        ]);

        Warehouse::create([
            'name' => 'East Warehouse',
            'latitude' => 10.5000,
            'longitude' => 76.5000,
        ]);

         Warehouse::create([
            'name' => 'West Warehouse',
            'latitude' => 11.5001,
            'longitude' => 78.5000,
        ]);
    }
}
