<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop Pro',
            'price' => 1200.00,
            'stock_quantity' => 10,
        ]);

        Product::create([
            'name' => 'Wireless Mouse',
            'price' => 25.50,
            'stock_quantity' => 50,
        ]);

        Product::create([
            'name' => 'Mechanical Keyboard',
            'price' => 85.00,
            'stock_quantity' => 3, 
        ]);

        Product::create([
            'name' => 'Monitor 4K',
            'price' => 350.00,
            'stock_quantity' => 15,
        ]);
    }
}