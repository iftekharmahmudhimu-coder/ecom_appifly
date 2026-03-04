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
                'permission' => 'menu.view_dashboard',
            ],
            [
                'name' => 'User Management',
                'icon' => 'Users',
                'order' => 2,
                'permission' => 'menu.manage_users',
                'children' => [
                    [
                        'name' => 'Users',
                        'icon' => 'UserCog',
                        'route' => 'admin.users.index',
                        'order' => 1,
                        'permission' => 'menu.manage_users',
                    ],
                    [
                        'name' => 'Customers',
                        'icon' => 'UserRound',
                        'route' => 'admin.customers.index',
                        'order' => 2,
                        'permission' => 'menu.view_customers',
                    ],
                ],
            ],
            [
                'name' => 'Order Management',
                'icon' => 'shopping-cart',
                'order' => 3,
                'permission' => 'menu.manage_orders',
                'children' => [
                    [
                        'name' => 'Orders',
                        'icon' => 'ReceiptText',
                        'route' => 'admin.orders.index',
                        'order' => 1,
                        'permission' => 'menu.manage_orders',
                    ],
                    [
                        'name' => 'POS',
                        'icon' => 'MonitorSmartphone',
                        'route' => 'admin.pos.index',
                        'order' => 2,
                        'permission' => 'menu.view_pos',
                    ],
                ],
            ],
            [
                'name' => 'Product Management',
                'icon' => 'Package',
                'order' => 4,
                'permission' => 'menu.manage_products',
                'children' => [
                    [
                        'name' => 'Products',
                        'icon' => 'Package2',
                        'route' => 'admin.products.index',
                        'order' => 1,
                        'permission' => 'menu.manage_products',
                    ],
                    [
                        'name' => 'Product Requests',
                        'icon' => 'ClipboardCheck',
                        'route' => 'admin.products.requests',
                        'order' => 2,
                        'permission' => 'menu.manage_products',
                    ],
                ],
            ],
            [
                'name' => 'Settings',
                'icon' => 'Settings',
                'route' => '',
                'order' => 5,
                'permission' => 'menu.manage_settings',
                'children' => [
                    [
                        'name' => 'Brands',
                        'icon' => 'BadgeCent',
                        'route' => 'admin.brands.index',
                        'order' => 1,
                        'permission' => 'menu.view_brands',
                    ],
                    [
                        'name' => 'Colors',
                        'icon' => 'Palette',
                        'route' => 'admin.colors.index',
                        'order' => 2,
                        'permission' => 'menu.view_colors',
                    ],
                    [
                        'name' => 'Sizes',
                        'icon' => 'Ruler',
                        'route' => 'admin.sizes.index',
                        'order' => 3,
                        'permission' => 'menu.view_sizes',
                    ],
                    [
                        'name' => 'Units',
                        'icon' => 'Scale',
                        'route' => 'admin.units.index',
                        'order' => 4,
                        'permission' => 'menu.view_units',
                    ],
                ],
            ],
            [
                'name' => 'Business Settings',
                'icon' => 'Settings2',
                'order' => 6,
                'permission' => 'menu.view_cms_settings',
                'children' => [
                    [
                        'name' => 'General Settings',
                        'icon' => 'SlidersHorizontal',
                        'route' => 'admin.business_settings.general',
                        'order' => 1,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Business Setup',
                        'icon' => 'Building2',
                        'route' => 'admin.business_settings.setup',
                        'order' => 2,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Manage Verification',
                        'icon' => 'ShieldCheck',
                        'route' => 'admin.business_settings.verification',
                        'order' => 3,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    // [
                    //     'name' => 'Ai Prompt',
                    //     'icon' => 'Bot',
                    //     'route' => 'admin.business_settings.ai_prompt',
                    //     'order' => 4,
                    //     'permission' => 'menu.view_cms_settings',
                    // ],
                    [
                        'name' => 'Currency',
                        'icon' => 'Coins',
                        'route' => 'admin.business_settings.currency.index',
                        'order' => 5,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'VAT & Tax',
                        'icon' => 'Percent',
                        'route' => 'admin.business_settings.vat_tax',
                        'order' => 6,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Theme Colors',
                        'icon' => 'Palette',
                        'route' => 'admin.business_settings.theme_colors',
                        'order' => 7,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Social Links',
                        'icon' => 'Share2',
                        'route' => 'admin.business_settings.social_links',
                        'order' => 8,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Ticket Issue Types',
                        'icon' => 'Ticket',
                        'route' => 'admin.business_settings.ticket_issue_types',
                        'order' => 9,
                        'permission' => 'menu.view_cms_settings',
                    ],
                ],
            ],
            [
                'name' => 'Categories',
                'icon' => 'Layers3',
                'route' => 'admin.categories.index',
                'order' => 7,
                'permission' => 'menu.view_categories',
            ],
            [
                'name' => 'Sub Categories',
                'icon' => 'Layers3',
                'route' => 'admin.sub_categories.index',
                'order' => 8,
                'permission' => 'menu.view_sub_categories',
            ],
            [
                'name' => 'Sellers',
                'icon' => 'Store',
                'route' => 'admin.sellers.index',
                'order' => 9,
                'permission' => 'menu.view_sellers',
            ],
            [
                'name' => 'Countries',
                'icon' => 'Globe2',
                'route' => 'admin.countries.index',
                'order' => 10,
                'permission' => 'menu.view_countries',
            ],
            [
                'name' => 'Promotion Management',
                'icon' => 'ticket-plus',
                'order' => 11,
                'permission' => 'menu.view_promo_codes',
                'children' => [
                    [
                        'name' => 'Flash Deals',
                        'icon' => 'Zap',
                        'route' => 'admin.promotion_management.flash_deals.index',
                        'order' => 1,
                        'permission' => 'menu.view_promo_codes',
                    ],
                    [
                        'name' => 'Banner Setup',
                        'icon' => 'ImagePlus',
                        'route' => 'admin.promotion_management.banner_setups.index',
                        'order' => 2,
                        'permission' => 'menu.view_promo_codes',
                    ],
                    [
                        'name' => 'Ads Campaign',
                        'icon' => 'Megaphone',
                        'route' => 'admin.promotion_management.ads_campaigns.index',
                        'order' => 3,
                        'permission' => 'menu.view_promo_codes',
                    ],
                    [
                        'name' => 'Promo Code',
                        'icon' => 'TicketPercent',
                        'route' => 'admin.promotion_management.promo_codes.index',
                        'order' => 4,
                        'permission' => 'menu.view_promo_codes',
                    ],
                ],
            ],
            [
                'name' => 'CMS',
                'icon' => 'component',
                'order' => 12,
                'permission' => 'menu.view_cms_settings',
                'children' => [
                    // [
                    //     'name' => 'CMS Settings',
                    //     'icon' => 'Settings2',
                    //     'route' => 'admin.cms_settings.index',
                    //     'order' => 1,
                    //     'permission' => 'menu.view_cms_settings',
                    // ],
                    [
                        'name' => 'Pages',
                        'icon' => 'FileText',
                        'route' => 'admin.custom_pages.index',
                        'order' => 2,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Menu',
                        'icon' => 'ListTree',
                        'route' => 'admin.site_menus.index',
                        'order' => 3,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Footer',
                        'icon' => 'LayoutPanelBottom',
                        'route' => 'admin.footer_builder.index',
                        'order' => 4,
                        'permission' => 'menu.view_cms_settings',
                    ],
                ],
            ],
            [
                'name' => '3rd Party Config',
                'icon' => 'Plug',
                'order' => 13,
                'permission' => 'menu.view_cms_settings',
                'children' => [
                    [
                        'name' => 'Payment Gateways',
                        'icon' => 'CreditCard',
                        'route' => 'admin.payment_gateways.index',
                        'order' => 1,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Pusher Configuration',
                        'icon' => 'BellRing',
                        'route' => 'admin.pusher_config.index',
                        'order' => 2,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'SMS Gateway',
                        'icon' => 'MessageSquare',
                        'route' => 'admin.sms_config.index',
                        'order' => 3,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Mail Config',
                        'icon' => 'Mail',
                        'route' => 'admin.mail_config.index',
                        'order' => 4,
                        'permission' => 'menu.view_cms_settings',
                    ],
                    [
                        'name' => 'Firebase Notification',
                        'icon' => 'Flame',
                        'route' => 'admin.firebase_config.index',
                        'order' => 5,
                        'permission' => 'menu.view_cms_settings',
                    ],
                ],
            ],
            [
                'name' => 'Refund Management',
                'icon' => 'banknote-arrow-down',
                'route' => 'admin.refunds.index',
                'order' => 14,
                'permission' => 'menu.view_cms_settings',
            ],
            [
                'name' => 'Withdraws',
                'icon' => 'Wallet',
                'route' => 'admin.withdraws.index',
                'order' => 15,
                'permission' => 'menu.manage_products',
            ],
            [
                'name' => 'Subscription Plans',
                'icon' => 'notepad-text',
                'route' => 'admin.subscription_plans.index',
                'order' => 16,
                'permission' => 'menu.view_cms_settings',
            ],
            [
                'name' => 'Push Notification',
                'icon' => 'Send',
                'route' => 'admin.push_notifications.index',
                'order' => 17,
                'permission' => 'menu.view_cms_settings',
            ],
            [
                'name' => 'Addons & Plugins',
                'icon' => 'Puzzle',
                'route' => 'admin.addons.index',
                'order' => 18,
                'permission' => 'menu.view_cms_settings',
            ],
            [
                'name' => 'Contact Us',
                'icon' => 'Phone',
                'route' => 'admin.contact_us.index',
                'order' => 19,
                'permission' => 'menu.view_cms_settings',
            ],
            [
                'name' => 'Languages',
                'icon' => 'Languages',
                'route' => 'admin.languages.index',
                'order' => 20,
                'permission' => 'menu.view_cms_settings',
            ],
            [
                'name' => 'Permissions',
                'icon' => 'refresh-cw',
                'route' => 'admin.permissions.index',
                'order' => 21,
                'permission' => 'menu.manage_permissions',
                'children' => [
                    [
                        'name' => 'Roles & Permissions',
                        'icon' => 'UserCheck',
                        'route' => 'admin.permissions.roles',
                        'order' => 1,
                        'permission' => 'menu.manage_permissions',
                    ],
                    [
                        'name' => 'Scan Controllers',
                        'icon' => 'Search',
                        'route' => 'admin.permissions.scan',
                        'order' => 2,
                        'permission' => 'menu.manage_permissions',
                    ],
                ],
            ],
            [
                'name' => 'Menus',
                'icon' => 'menu',
                'route' => 'admin.menus.index',
                'order' => 22,
                'permission' => 'menu.manage_menus',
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
            'menu.view_dashboard',
            'menu.manage_users',
            'menu.view_customers',
            'menu.manage_orders',
            'menu.view_pos',
            'menu.manage_products',
            'menu.manage_settings',
            'menu.view_brands',
            'menu.view_colors',
            'menu.view_sizes',
            'menu.view_units',
            'menu.view_categories',
            'menu.view_sub_categories',
            'menu.view_sellers',
            'menu.view_countries',
            'menu.view_promo_codes',
            'menu.view_cms_settings',
            'menu.manage_menus',
            'menu.manage_permissions',
            'menu.view_menus',
            'menu.create_menus',
            'menu.edit_menus',
            'menu.delete_menus',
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
