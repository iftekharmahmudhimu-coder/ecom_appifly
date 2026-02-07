<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['name' => 'Apple', 'description' => 'Premium electronics brand'],
            ['name' => 'Samsung', 'description' => 'Electronics and appliances'],
            ['name' => 'Sony', 'description' => 'Entertainment electronics'],
            ['name' => 'LG', 'description' => 'Electronics and appliances'],
            ['name' => 'Nike', 'description' => 'Sports and athletic wear'],
            ['name' => 'Adidas', 'description' => 'Sports and athletic wear'],
            ['name' => 'Puma', 'description' => 'Sports and athletic wear'],
            ['name' => 'Canon', 'description' => 'Camera and imaging products'],
        ];

        foreach ($brands as $brand) {
            $slug = Str::slug($brand['name']);
            Brand::firstOrCreate(
                ['name' => $brand['name']],
                ['description' => $brand['description'] ?? null, 'slug' => $slug]
            );
        }
    }
}
