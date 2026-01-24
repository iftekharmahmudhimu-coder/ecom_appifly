<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            BrandSeeder::class,
            ColorSeeder::class,
            SizeSeeder::class,
            UnitSeeder::class,
            CategorySeeder::class,
            SubCategorySeeder::class,
            MenuSeeder::class,
            OrderSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
