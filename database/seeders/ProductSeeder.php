<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if products already exist
        if (Product::count() > 0) {
            return; // Already seeded
        }

        $products = [
            ['name' => 'Wireless Headphones', 'description' => 'Premium wireless headphones with noise cancellation', 'price' => 199.99, 'cost' => 80],
            ['name' => 'USB-C Cable', 'description' => 'Fast charging USB-C cable, 2 meters', 'price' => 19.99, 'cost' => 5],
            ['name' => 'Phone Stand', 'description' => 'Adjustable phone stand for desk', 'price' => 24.99, 'cost' => 8],
            ['name' => 'Screen Protector', 'description' => 'Tempered glass screen protector', 'price' => 9.99, 'cost' => 2],
            ['name' => 'Phone Case', 'description' => 'Protective silicone phone case', 'price' => 29.99, 'cost' => 10],
            ['name' => 'Portable Charger', 'description' => '20000mAh portable power bank', 'price' => 49.99, 'cost' => 20],
            ['name' => 'Wireless Charger', 'description' => 'Fast wireless charging pad', 'price' => 39.99, 'cost' => 15],
            ['name' => 'Laptop Stand', 'description' => 'Ergonomic aluminum laptop stand', 'price' => 79.99, 'cost' => 30],
            ['name' => 'Keyboard', 'description' => 'Mechanical keyboard RGB backlit', 'price' => 129.99, 'cost' => 50],
            ['name' => 'Mouse', 'description' => 'Wireless mouse with precision tracking', 'price' => 49.99, 'cost' => 18],
        ];

        foreach ($products as $index => $product) {
            Product::create([
                'name' => $product['name'],
                'slug' => str()->slug($product['name']),
                'description' => $product['description'],
                'sku' => 'SKU-' . str_pad($index + 1, 5, '0', STR_PAD_LEFT),
                'price' => $product['price'],
                'cost_price' => $product['cost'],
                'quantity' => rand(10, 500),
                'is_active' => true,
            ]);
        }
    }
}
