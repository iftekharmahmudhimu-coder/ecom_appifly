<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Don't truncate - just insert if not exists
        if (Menu::count() > 0) {
            return; // Already seeded
        }

        // Get or create permissions
        $permissions = [
            'view_dashboard' => Permission::firstOrCreate(['name' => 'view_dashboard', 'guard_name' => 'web']),
            'manage_users' => Permission::firstOrCreate(['name' => 'manage_users', 'guard_name' => 'web']),
            'manage_orders' => Permission::firstOrCreate(['name' => 'manage_orders', 'guard_name' => 'web']),
            'manage_products' => Permission::firstOrCreate(['name' => 'manage_products', 'guard_name' => 'web']),
            'manage_settings' => Permission::firstOrCreate(['name' => 'manage_settings', 'guard_name' => 'web']),
            'manage_menus' => Permission::firstOrCreate(['name' => 'manage_menus', 'guard_name' => 'web']),
            'manage_permissions' => Permission::firstOrCreate(['name' => 'manage_permissions', 'guard_name' => 'web']),
        ];

        // Create main menu items
        $dashboard = Menu::create([
            'name' => 'Dashboard',
            'icon' => 'LayoutDashboard',
            'route' => 'dashboard',
            'order' => 1,
            'is_active' => true,
        ]);
        $dashboard->permissions()->sync([$permissions['view_dashboard']->id]);

        $users = Menu::create([
            'name' => 'Users',
            'icon' => 'Users',
            'route' => 'admin.users.index',
            'order' => 2,
            'is_active' => true,
        ]);
        $users->permissions()->sync([$permissions['manage_users']->id]);

        $orders = Menu::create([
            'name' => 'Orders',
            'icon' => 'ShoppingCart',
            'route' => 'admin.orders.index',
            'order' => 3,
            'is_active' => true,
        ]);
        $orders->permissions()->sync([$permissions['manage_orders']->id]);

        $pos = Menu::create([
            'name' => 'POS',
            'icon' => 'MonitorSmartphone',
            'route' => 'admin.pos.index',
            'order' => 4,
            'is_active' => true,
        ]);
        $pos->permissions()->sync([$permissions['manage_orders']->id]);

        $products = Menu::create([
            'name' => 'Products',
            'icon' => 'Package',
            'route' => 'admin.products.index',
            'order' => 5,
            'is_active' => true,
        ]);
        $products->permissions()->sync([$permissions['manage_products']->id]);

        $settings = Menu::create([
            'name' => 'Settings',
            'icon' => 'Settings',
            'route' => 'admin.settings',
            'order' => 6,
            'is_active' => true,
        ]);
        $settings->permissions()->sync([$permissions['manage_settings']->id]);

        // Create submenu for users
        $userCreate = Menu::create([
            'name' => 'Create User',
            'icon' => 'UserPlus',
            'route' => 'admin.users.create',
            'parent_id' => $users->id,
            'order' => 1,
            'is_active' => true,
        ]);
        $userCreate->permissions()->sync([$permissions['manage_users']->id]);

        // Create submenu for orders
        $orderCreate = Menu::create([
            'name' => 'Create Order',
            'icon' => 'Plus',
            'route' => 'admin.orders.create',
            'parent_id' => $orders->id,
            'order' => 1,
            'is_active' => true,
        ]);
        $orderCreate->permissions()->sync([$permissions['manage_orders']->id]);

        // Create submenu for products
        $productCreate = Menu::create([
            'name' => 'Create Product',
            'icon' => 'Plus',
            'route' => 'admin.products.create',
            'parent_id' => $products->id,
            'order' => 1,
            'is_active' => true,
        ]);
        $productCreate->permissions()->sync([$permissions['manage_products']->id]);

        // Create Menus menu
        $menus = Menu::create([
            'name' => 'Menus',
            'icon' => 'Settings',
            'route' => 'admin.menus.index',
            'order' => 7,
            'is_active' => true,
        ]);
        $menus->permissions()->sync([$permissions['manage_menus']->id]);

        // Create Permissions & Roles menu
        $permissions_menu = Menu::create([
            'name' => 'Permissions',
            'icon' => 'ShieldCheck',
            'route' => 'admin.permissions.index',
            'order' => 8,
            'is_active' => true,
        ]);
        $permissions_menu->permissions()->sync([$permissions['manage_permissions']->id]);

        // Create submenu for permissions
        $permissions_roles = Menu::create([
            'name' => 'Roles & Permissions',
            'icon' => 'UserCheck',
            'route' => 'admin.permissions.roles',
            'parent_id' => $permissions_menu->id,
            'order' => 1,
            'is_active' => true,
        ]);
        $permissions_roles->permissions()->sync([$permissions['manage_permissions']->id]);

        // Create submenu for scanning
        $permissions_scan = Menu::create([
            'name' => 'Scan Controllers',
            'icon' => 'Search',
            'route' => 'admin.permissions.scan',
            'parent_id' => $permissions_menu->id,
            'order' => 2,
            'is_active' => true,
        ]);
        $permissions_scan->permissions()->sync([$permissions['manage_permissions']->id]);
    }
}
