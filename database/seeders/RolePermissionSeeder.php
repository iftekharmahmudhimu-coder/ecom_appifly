<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ---- Permissions (minimal, extend later) ----
        $permissions = [
            'dashboard.view',

            'user.manage',
            'role.manage',

            'product.manage',
            'category.manage',
            'brand.manage',

            'order.manage',
            'order.view',

            'vendor.manage',
            'vendor.view',

            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // ---- Roles ----
        $superAdmin = Role::firstOrCreate([
            'name' => 'superadmin',
            'guard_name' => 'web',
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $vendor = Role::firstOrCreate([
            'name' => 'vendor',
            'guard_name' => 'web',
        ]);

        // ---- Assign Permissions ----
        $superAdmin->syncPermissions(Permission::all());

        $admin->syncPermissions([
            'dashboard.view',
            'user.manage',
            'product.manage',
            'category.manage',
            'brand.manage',
            'order.manage',
            'vendor.view',
        ]);

        $vendor->syncPermissions([
            'dashboard.view',
            'product.manage',
            'order.view',
        ]);
    }
}
