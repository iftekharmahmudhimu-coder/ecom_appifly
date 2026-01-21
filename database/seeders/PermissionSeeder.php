<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Services\PermissionService;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use PermissionService to dynamically extract permissions from controllers
        $permissionService = new PermissionService();

        // Sync all permissions from controllers
        $permissionService->syncPermissionsToDatabase();

        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $managerRole = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        $userRole = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web',
        ]);

        // Get all permissions
        $allPermissions = Permission::pluck('name')->toArray();

        // Assign all permissions to admin
        $adminRole->syncPermissions($allPermissions);

        // Assign selected permissions to manager
        $managerPermissions = [
            'view_dashboard',
            'view_users',
            'view_orders',
            'create_orders',
            'edit_orders',
            'update_order_status',
            'view_products',
            'view_settings',
        ];
        // Filter to only existing permissions
        $managerPermissions = array_filter($managerPermissions, function ($permission) use ($allPermissions) {
            return in_array($permission, $allPermissions);
        });
        $managerRole->syncPermissions($managerPermissions);

        // Assign limited permissions to user
        $userPermissions = [
            'view_dashboard',
            'view_orders',
        ];
        // Filter to only existing permissions
        $userPermissions = array_filter($userPermissions, function ($permission) use ($allPermissions) {
            return in_array($permission, $allPermissions);
        });
        $userRole->syncPermissions($userPermissions);
    }
}
