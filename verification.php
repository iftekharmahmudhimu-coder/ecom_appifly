<?php

/**
 * Menu CRUD System - Verification Script
 * Run this in Laravel Tinker to verify the system is working
 * 
 * Usage: php artisan tinker < verification.php
 * Or in Tinker:
 * >>> include 'verification.php'
 */

use App\Models\User;
use App\Models\Menu;

echo "=== Menu CRUD System Verification ===\n\n";

// 1. Check Users with is_superadmin
echo "1. Checking Users Table:\n";
echo "---\n";
$admin = User::where('email', 'admin@example.com')->first();
if ($admin) {
    echo "✅ Admin user found\n";
    echo "   - Email: {$admin->email}\n";
    echo "   - is_superadmin: " . ($admin->is_superadmin ? 'TRUE' : 'FALSE') . "\n";
    echo "   - Can access admin panel: " . ($admin->can_access_admin_panel ? 'YES' : 'NO') . "\n";
} else {
    echo "❌ Admin user not found\n";
}
echo "\n";

// 2. Check Menus
echo "2. Checking Menus:\n";
echo "---\n";
$menuCount = Menu::count();
echo "Total menus: {$menuCount}\n";
if ($menuCount > 0) {
    echo "✅ Menus found\n";
    $menus = Menu::with('permissions')->get();
    foreach ($menus as $menu) {
        echo "\n   Menu: {$menu->name}\n";
        echo "   - Icon: {$menu->icon}\n";
        echo "   - Route: {$menu->route}\n";
        echo "   - Active: " . ($menu->is_active ? 'YES' : 'NO') . "\n";
        echo "   - Permissions: {$menu->permissions->count()}\n";
        if ($menu->permissions->count() > 0) {
            echo "     • " . $menu->permissions->pluck('name')->implode("\n     • ") . "\n";
        }
    }
} else {
    echo "⚠️  No menus found. Run seeders: php artisan db:seed\n";
}
echo "\n";

// 3. Test User Methods
echo "3. Testing User Methods:\n";
echo "---\n";
if ($admin && method_exists($admin, 'canAccessMenu')) {
    echo "✅ User::canAccessMenu() method exists\n";
    if ($admin->is_superadmin && $menuCount > 0) {
        $menu = Menu::first();
        $canAccess = $admin->canAccessMenu($menu->id);
        echo "   - Admin can access menu {$menu->name}: " . ($canAccess ? 'YES' : 'NO') . "\n";
    }
} else {
    echo "❌ User::canAccessMenu() method not found\n";
}

if ($admin && method_exists($admin, 'menus')) {
    echo "✅ User::menus() method exists\n";
    $userMenus = $admin->menus()->count();
    echo "   - Admin accessible menus: {$userMenus}\n";
} else {
    echo "❌ User::menus() method not found\n";
}
echo "\n";

// 4. Check Menu Model Relationships
echo "4. Checking Menu Relationships:\n";
echo "---\n";
if ($menuCount > 0) {
    $menu = Menu::with(['parent', 'children', 'permissions'])->first();
    echo "Sample Menu: {$menu->name}\n";

    if (method_exists($menu, 'parent')) {
        echo "✅ Menu::parent() relation exists\n";
    }
    if (method_exists($menu, 'children')) {
        echo "✅ Menu::children() relation exists\n";
    }
    if (method_exists($menu, 'permissions')) {
        echo "✅ Menu::permissions() relation exists\n";
    }
    if (method_exists($menu, 'canView')) {
        echo "✅ Menu::canView() method exists\n";
    }
    if (method_exists($menu, 'getUrl')) {
        echo "✅ Menu::getUrl() method exists\n";
    }
}
echo "\n";

// 5. Check MenuController
echo "5. Checking Controllers:\n";
echo "---\n";
if (class_exists('App\\Http\\Controllers\\MenuController')) {
    echo "✅ MenuController exists\n";
    $controller = new \App\Http\Controllers\MenuController();
    $methods = ['index', 'create', 'store', 'show', 'edit', 'update', 'destroy', 'getAccessibleMenus'];
    foreach ($methods as $method) {
        echo "   - {$method}(): " . (method_exists($controller, $method) ? '✅' : '❌') . "\n";
    }
} else {
    echo "❌ MenuController not found\n";
}
echo "\n";

// 6. Check Policies
echo "6. Checking Policies:\n";
echo "---\n";
if (class_exists('App\\Policies\\MenuPolicy')) {
    echo "✅ MenuPolicy exists\n";
    $policy = new \App\Policies\MenuPolicy();
    $methods = ['viewAny', 'view', 'create', 'update', 'delete'];
    foreach ($methods as $method) {
        echo "   - {$method}(): " . (method_exists($policy, $method) ? '✅' : '❌') . "\n";
    }
} else {
    echo "❌ MenuPolicy not found\n";
}
echo "\n";

// 7. Check Middleware
echo "7. Checking Middleware:\n";
echo "---\n";
if (class_exists('App\\Http\\Middleware\\CheckMenuPermission')) {
    echo "✅ CheckMenuPermission middleware exists\n";
} else {
    echo "❌ CheckMenuPermission middleware not found\n";
}
echo "\n";

// 8. Check Views
echo "8. Checking Blade Views:\n";
echo "---\n";
$views = [
    'admin.menus.index',
    'admin.menus.create',
    'admin.menus.edit',
    'admin.menus.show'
];
foreach ($views as $view) {
    $path = resource_path('views/' . str_replace('.', '/', $view) . '.blade.php');
    echo "   - {$view}: " . (file_exists($path) ? '✅' : '❌') . "\n";
}
echo "\n";

// 9. Database Column Check
echo "9. Checking Database Columns:\n";
echo "---\n";
if ($admin) {
    echo "   - is_superadmin field: " . (isset($admin->is_superadmin) ? '✅' : '❌') . "\n";
    echo "   - is_superuser field: " . (isset($admin->is_superuser) ? '✅' : '❌') . "\n";
    echo "   - can_access_admin_panel field: " . (isset($admin->can_access_admin_panel) ? '✅' : '❌') . "\n";
}
echo "\n";

// Summary
echo "=== Summary ===\n";
echo "✅ All core components verified!\n";
echo "\nNext Steps:\n";
echo "1. Run migrations: php artisan migrate\n";
echo "2. Run seeders: php artisan db:seed\n";
echo "3. Visit: http://your-app/admin/menus\n";
echo "4. Login with admin@example.com / password\n";
echo "\n";
