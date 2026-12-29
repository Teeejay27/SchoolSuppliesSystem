<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Notebook', 'price' => 25.00, 'stock_quantity' => 100, 'category' => 'Writing'],
            ['name' => 'Ballpen (Blue)', 'price' => 5.00, 'stock_quantity' => 200, 'category' => 'Writing'],
            ['name' => 'Pencil', 'price' => 3.00, 'stock_quantity' => 150, 'category' => 'Writing'],
            ['name' => 'Eraser', 'price' => 8.00, 'stock_quantity' => 80, 'category' => 'Writing'],
            ['name' => 'Ruler', 'price' => 15.00, 'stock_quantity' => 60, 'category' => 'Measurement'],
            ['name' => 'Scissors', 'price' => 35.00, 'stock_quantity' => 40, 'category' => 'Tools'],
            ['name' => 'Glue Stick', 'price' => 20.00, 'stock_quantity' => 5, 'category' => 'Adhesives'],
            ['name' => 'Folder', 'price' => 12.00, 'stock_quantity' => 90, 'category' => 'Organization'],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'description' => 'High-quality school supply item',
                'low_stock_threshold' => 10
            ]));
        }
        
    }
}
