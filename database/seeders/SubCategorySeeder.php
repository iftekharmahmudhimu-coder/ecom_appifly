<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subcategories = [
            // Electronics
            [
                'category_name' => 'Electronics',
                'subcategories' => [
                    ['name' => 'Mobile Phones', 'description' => 'Smartphones and mobile devices'],
                    ['name' => 'Laptops', 'description' => 'Laptop computers'],
                    ['name' => 'Tablets', 'description' => 'Tablet devices'],
                    ['name' => 'Cameras', 'description' => 'Digital cameras'],
                ]
            ],
            // Clothing
            [
                'category_name' => 'Clothing',
                'subcategories' => [
                    ['name' => 'Mens', 'description' => 'Mens clothing'],
                    ['name' => 'Womens', 'description' => 'Womens clothing'],
                    ['name' => 'Kids', 'description' => 'Kids clothing'],
                ]
            ],
            // Home & Garden
            [
                'category_name' => 'Home & Garden',
                'subcategories' => [
                    ['name' => 'Furniture', 'description' => 'Furniture items'],
                    ['name' => 'Kitchen', 'description' => 'Kitchen products'],
                    ['name' => 'Bedding', 'description' => 'Bedding and linens'],
                ]
            ],
            // Sports & Outdoors
            [
                'category_name' => 'Sports & Outdoors',
                'subcategories' => [
                    ['name' => 'Athletic Shoes', 'description' => 'Sports shoes'],
                    ['name' => 'Sportswear', 'description' => 'Sports clothing'],
                    ['name' => 'Equipment', 'description' => 'Sports equipment'],
                ]
            ],
        ];

        foreach ($subcategories as $category_group) {
            $category = Category::where('name', $category_group['category_name'])->first();

            if ($category) {
                foreach ($category_group['subcategories'] as $sub) {
                    SubCategory::firstOrCreate(
                        ['category_id' => $category->id, 'name' => $sub['name']],
                        ['description' => $sub['description'], 'slug' => Str::slug($sub['name'])]
                    );
                }
            }
        }
    }
}
