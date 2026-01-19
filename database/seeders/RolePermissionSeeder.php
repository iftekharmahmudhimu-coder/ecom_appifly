<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Call the PermissionSeeder which handles all permissions and roles
        $this->call([
            PermissionSeeder::class,
        ]);
    }
}
