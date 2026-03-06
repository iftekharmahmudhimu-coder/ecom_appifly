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

        Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'web',
        ]);

        // Get all permissions
        $allPermissions = Permission::pluck('name')->toArray();

        // Assign all permissions to admin
        $adminRole->syncPermissions($allPermissions);

        // Manager: broad operations, but not full system administration.
        $managerPermissions = [
            // Menu-level permissions
            'menu.view_dashboard',
            'menu.manage_users',
            'menu.manage_orders',
            'menu.view_pos',
            'menu.manage_products',
            'menu.manage_settings',
            'menu.view_categories',
            'menu.view_sub_categories',
            'menu.view_sellers',
            'menu.view_brands',
            'menu.view_colors',
            'menu.view_sizes',
            'menu.view_units',
            'menu.view_countries',
            'menu.view_promo_codes',
            'menu.view_cms_settings',

            // Product/order actions
            'controller.products.view',
            'controller.products.create',
            'controller.products.edit',
            'controller.products.delete',
            'controller.orders.view',
            'controller.orders.create',
            'controller.orders.edit',
            'controller.orders.delete',
            'controller.orders.manage',
        ];
        $managerPermissions = array_values(array_filter($managerPermissions, function ($permission) use ($allPermissions) {
            return in_array($permission, $allPermissions, true);
        }));
        $managerRole->syncPermissions($managerPermissions);

        // User (seller): product-only experience.
        $userPermissions = [
            // Menu-level permission to show Product menus only
            'menu.manage_products',

            // Product actions
            'controller.products.view',
            'controller.products.create',
            'controller.products.edit',
            'controller.products.delete',
            'controller.withdraws.view',
            'controller.withdraws.create',
        ];
        $userPermissions = array_values(array_filter($userPermissions, function ($permission) use ($allPermissions) {
            return in_array($permission, $allPermissions, true);
        }));
        $userRole->syncPermissions($userPermissions);
    }
}
