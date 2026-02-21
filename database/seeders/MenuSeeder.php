<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionMap = $this->seedPermissions();

        $structure = [
            [
                'name' => 'Dashboard',
                'icon' => 'LayoutDashboard',
                'route' => 'dashboard',
                'order' => 1,
                'permission' => 'view_dashboard',
            ],
            [
                'name' => 'User Management',
                'icon' => 'Users',
                'order' => 2,
                'permission' => 'manage_users',
                'children' => [
                    [
                        'name' => 'Users',
                        'icon' => 'UserCog',
                        'route' => 'admin.users.index',
                        'order' => 1,
                        'permission' => 'manage_users',
                    ],
                    [
                        'name' => 'Customers',
                        'icon' => 'UserRound',
                        'route' => 'admin.customers.index',
                        'order' => 2,
                        'permission' => 'view_customers',
                    ],
                ],
            ],
            [
                'name' => 'Order Management',
                'icon' => 'ShoppingCart',
                'order' => 3,
                'permission' => 'manage_orders',
                'children' => [
                    [
                        'name' => 'Orders',
                        'icon' => 'ReceiptText',
                        'route' => 'admin.orders.index',
                        'order' => 1,
                        'permission' => 'manage_orders',
                    ],
                    [
                        'name' => 'POS',
                        'icon' => 'MonitorSmartphone',
                        'route' => 'admin.pos.index',
                        'order' => 2,
                        'permission' => 'view_pos',
                    ],
                ],
            ],
            [
                'name' => 'Product Management',
                'icon' => 'Package',
                'order' => 4,
                'permission' => 'manage_products',
                'children' => [
                    [
                        'name' => 'Products',
                        'icon' => 'Package2',
                        'route' => 'admin.products.index',
                        'order' => 1,
                        'permission' => 'manage_products',
                    ],
                ],
            ],
            [
                'name' => 'Settings',
                'icon' => 'Settings',
                'route' => 'admin.settings',
                'order' => 5,
                'permission' => 'manage_settings',
                'children' => [
                    [
                        'name' => 'Brands',
                        'icon' => 'BadgeCent',
                        'route' => 'admin.brands.index',
                        'order' => 1,
                        'permission' => 'view_brands',
                    ],
                    [
                        'name' => 'Colors',
                        'icon' => 'Palette',
                        'route' => 'admin.colors.index',
                        'order' => 2,
                        'permission' => 'view_colors',
                    ],
                    [
                        'name' => 'Sizes',
                        'icon' => 'Ruler',
                        'route' => 'admin.sizes.index',
                        'order' => 3,
                        'permission' => 'view_sizes',
                    ],
                    [
                        'name' => 'Units',
                        'icon' => 'Scale',
                        'route' => 'admin.units.index',
                        'order' => 4,
                        'permission' => 'view_units',
                    ],
                ],
            ],
            [
                'name' => 'Categories',
                'icon' => 'Layers3',
                'route' => 'admin.categories.index',
                'order' => 6,
                'permission' => 'view_categories',
            ],
            [
                'name' => 'Sub Categories',
                'icon' => 'ListTree',
                'route' => 'admin.sub_categories.index',
                'order' => 7,
                'permission' => 'view_sub_categories',
            ],
            [
                'name' => 'Sellers',
                'icon' => 'Store',
                'route' => 'admin.sellers.index',
                'order' => 8,
                'permission' => 'view_sellers',
            ],
            [
                'name' => 'Countries',
                'icon' => 'Globe2',
                'route' => 'admin.countries.index',
                'order' => 9,
                'permission' => 'view_countries',
            ],
            [
                'name' => 'Promotion Management',
                'icon' => 'BadgePercent',
                'route' => 'admin.promotion_management.promo_codes.index',
                'order' => 10,
                'permission' => 'view_promo_codes',
            ],
            [
                'name' => 'CMS Settings',
                'icon' => 'LayoutTemplate',
                'route' => 'admin.cms_settings.index',
                'order' => 11,
                'permission' => 'view_cms_settings',
            ],
            [
                'name' => 'Permissions',
                'icon' => 'ShieldCheck',
                'route' => 'admin.permissions.index',
                'order' => 12,
                'permission' => 'manage_permissions',
                'children' => [
                    [
                        'name' => 'Roles & Permissions',
                        'icon' => 'UserCheck',
                        'route' => 'admin.permissions.roles',
                        'order' => 1,
                        'permission' => 'manage_permissions',
                    ],
                    [
                        'name' => 'Scan Controllers',
                        'icon' => 'Search',
                        'route' => 'admin.permissions.scan',
                        'order' => 2,
                        'permission' => 'manage_permissions',
                    ],
                ],
            ],
            [
                'name' => 'Menus',
                'icon' => 'SquareMenu',
                'route' => 'admin.menus.index',
                'order' => 13,
                'permission' => 'manage_menus',
            ],
        ];

        foreach ($structure as $item) {
            $this->upsertMenuTree($item, null, $permissionMap);
        }

        // Keep legacy submenu items out of the sidebar after restructuring.
        Menu::query()
            ->whereIn('name', ['Create User', 'Create Order', 'Create Product'])
            ->update(['is_active' => false]);
    }

    /**
     * Create/update menu and all its children.
     */
    private function upsertMenuTree(array $item, ?int $parentId, array $permissionMap): Menu
    {
        $menu = Menu::query()->updateOrCreate(
            ['name' => $item['name']],
            [
                'icon' => $item['icon'] ?? null,
                'route' => $item['route'] ?? null,
                'url' => $item['url'] ?? null,
                'parent_id' => $parentId,
                'order' => $item['order'] ?? 0,
                'is_active' => true,
            ]
        );

        if (!empty($item['permission']) && isset($permissionMap[$item['permission']])) {
            $menu->permissions()->sync([$permissionMap[$item['permission']]->id]);
        }

        foreach ($item['children'] ?? [] as $child) {
            $this->upsertMenuTree($child, $menu->id, $permissionMap);
        }

        return $menu;
    }

    /**
     * Seed menu-related permissions if missing.
     */
    private function seedPermissions(): array
    {
        $permissionNames = [
            'view_dashboard',
            'manage_users',
            'view_customers',
            'manage_orders',
            'view_pos',
            'manage_products',
            'manage_settings',
            'view_brands',
            'view_colors',
            'view_sizes',
            'view_units',
            'view_categories',
            'view_sub_categories',
            'view_sellers',
            'view_countries',
            'view_promo_codes',
            'view_cms_settings',
            'manage_menus',
            'manage_permissions',
        ];

        $permissions = [];
        foreach ($permissionNames as $name) {
            $permissions[$name] = Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        return $permissions;
    }
}
