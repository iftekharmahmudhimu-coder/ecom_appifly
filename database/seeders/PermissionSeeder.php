<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Dashboard permissions
            'view_dashboard',

            // User permissions
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'manage_users',

            // Order permissions
            'view_orders',
            'create_orders',
            'edit_orders',
            'delete_orders',
            'manage_orders',
            'update_order_status',

            // Product permissions
            'view_products',
            'create_products',
            'edit_products',
            'delete_products',
            'manage_products',

            // Settings permissions
            'view_settings',
            'edit_settings',
            'manage_settings',
            'clear_cache',

            // Role & Permission management
            'manage_roles',
            'manage_permissions',
            'manage_menus',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Create roles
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

        // Assign all permissions to admin
        $adminRole->syncPermissions($permissions);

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
        $managerRole->syncPermissions($managerPermissions);

        // Assign limited permissions to user
        $userPermissions = [
            'view_dashboard',
            'view_orders',
        ];
        $userRole->syncPermissions($userPermissions);
    }
}
