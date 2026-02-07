<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and gadgets'],
            ['name' => 'Clothing', 'description' => 'Apparel and clothing items'],
            ['name' => 'Home & Garden', 'description' => 'Home and garden products'],
            ['name' => 'Sports & Outdoors', 'description' => 'Sports and outdoor equipment'],
            ['name' => 'Books', 'description' => 'Books and literature'],
            ['name' => 'Toys', 'description' => 'Toys and games'],
        ];

        foreach ($categories as $category) {
            $slug = Str::slug($category['name']);
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description'] ?? null, 'slug' => $slug]
            );
        }
    }
}
