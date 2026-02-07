<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sizes = [
            ['name' => 'Extra Small', 'code' => 'XS'],
            ['name' => 'Small', 'code' => 'S'],
            ['name' => 'Medium', 'code' => 'M'],
            ['name' => 'Large', 'code' => 'L'],
            ['name' => 'Extra Large', 'code' => 'XL'],
            ['name' => '2X Large', 'code' => '2XL'],
            ['name' => '3X Large', 'code' => '3XL'],
        ];

        foreach ($sizes as $size) {
            $slug = Str::slug($size['name']);
            Size::firstOrCreate(
                ['name' => $size['name']],
                ['code' => $size['code'] ?? null, 'slug' => $slug]
            );
        }
    }
}
