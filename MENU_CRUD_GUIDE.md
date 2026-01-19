# Menu CRUD with Permission Management System

This document describes the complete menu management system with permission-based access control for your e-commerce application.

## Overview

The menu system allows you to:
1. Create, read, update, and delete menus
2. Organize menus hierarchically with parent-child relationships
3. Assign permissions to menus for fine-grained access control
4. Handle superadmin users who have access to all menus
5. Display user-specific menus based on permissions

## Database Structure

### Users Table Updates
- **is_superadmin** (boolean): Indicates if user is a superadmin (can access all menus)
- **is_superuser** (boolean): General superuser flag
- **can_access_admin_panel** (boolean): Can access the admin panel

### Menus Table
- **id**: Primary key
- **name**: Menu name (unique)
- **icon**: Lucide icon name (e.g., 'LayoutDashboard')
- **route**: Laravel route name (e.g., 'admin.users.index')
- **url**: Custom URL (alternative to route)
- **parent_id**: Parent menu ID for hierarchical structure
- **order**: Display order
- **is_active**: Active/inactive status
- **timestamps**: Created/updated timestamps

### Menu Permissions (Pivot Table)
- **menu_id**: Reference to menu
- **permission_id**: Reference to permission
- Establishes which permissions can access a menu

## Key Components

### Models

#### User Model (`app/Models/User.php`)
```php
// Check if user can access a specific menu
$user->canAccessMenu($menuId); // Returns boolean

// Get all accessible menus
$user->menus(); // Returns query of accessible menus

// Automatically allows all menus for superadmins
```

#### Menu Model (`app/Models/Menu.php`)
```php
// Relationships
$menu->parent(); // Parent menu
$menu->children(); // Child menus
$menu->permissions(); // Associated permissions

// Methods
$menu->canView($user); // Check if user can view this menu
$menu->isActive(); // Check if menu matches current route
$menu->getUrl(); // Get menu URL or route
```

### Controllers

#### MenuController (`app/Http/Controllers/MenuController.php`)

**Available Actions:**
- `index()` - List all menus
- `create()` - Show create form
- `store()` - Save new menu
- `show()` - View menu details
- `edit()` - Show edit form
- `update()` - Update menu
- `destroy()` - Delete menu
- `getAccessibleMenus()` - Get menus for current user (API)
- `attachPermissions()` - Add permissions to menu
- `detachPermission()` - Remove permission from menu

### Middleware

#### CheckMenuPermission (`app/Http/Middleware/CheckMenuPermission.php`)
Validates user has access to specific menus before proceeding with request.

```php
Route::get('admin/special-page', function () {
    // ...
})->middleware('menu-permission:menu-id');
```

### Policies

#### MenuPolicy (`app/Policies/MenuPolicy.php`)
Gate-based authorization for menu operations:
- `viewAny()` - View all menus
- `view()` - View specific menu
- `create()` - Create menu
- `update()` - Update menu
- `delete()` - Delete menu

## Routes

```php
// All routes are protected with auth middleware
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Menu CRUD
    Route::resource('menus', MenuController::class);
    
    // Get menus accessible to current user (JSON API)
    Route::get('menus/accessible/get', [MenuController::class, 'getAccessibleMenus'])
        ->name('menus.accessible');
    
    // Attach permissions to menu
    Route::post('menus/{menu}/attach-permissions', [MenuController::class, 'attachPermissions'])
        ->name('menus.attachPermissions');
    
    // Detach permission from menu
    Route::delete('menus/{menu}/permissions/{permission}', [MenuController::class, 'detachPermission'])
        ->name('menus.detachPermission');
});
```

## Usage Examples

### Creating a Menu

```php
// Via controller
POST /admin/menus

// Payload
{
    "name": "Reports",
    "icon": "BarChart3",
    "route": "admin.reports.index",
    "order": 6,
    "is_active": true,
    "permissions": [3, 5, 7] // Permission IDs
}
```

### Checking User Access

```php
// In controller
if (auth()->user()->canAccessMenu($menuId)) {
    // Show menu
}

// In blade template
@if(auth()->user()->canAccessMenu($menuId))
    <a href="{{ route('menu.route') }}">Menu Name</a>
@endif

// Superadmin check
if (auth()->user()->is_superadmin) {
    // User has access to all menus
}
```

### Displaying User's Menus

```php
// Get all accessible menus for current user
$menus = auth()->user()->menus()->get();

// Or fetch via API endpoint
GET /admin/menus/accessible/get
// Returns JSON with menus

// Filter only active menus
$activeMenus = auth()->user()
    ->menus()
    ->where('is_active', true)
    ->whereNull('parent_id')
    ->with('children')
    ->get();
```

## Blade Templates

### Menu Management Views

#### List Menus (`resources/views/admin/menus/index.blade.php`)
- Displays all menus in a table format
- Shows parent-child hierarchy
- Displays associated permissions
- Edit and delete actions

#### Create Menu (`resources/views/admin/menus/create.blade.php`)
- Form to create new menu
- Select parent menu (optional)
- Assign permissions via checkboxes
- Set order and active status

#### Edit Menu (`resources/views/admin/menus/edit.blade.php`)
- Update menu properties
- Manage permissions
- Edit hierarchy

#### Show Menu (`resources/views/admin/menus/show.blade.php`)
- View menu details
- See associated permissions
- Manage submenu structure
- Statistics and actions

## Permission Examples

Common permissions to use with menus:
```php
'view_dashboard'
'manage_users'
'manage_orders'
'manage_products'
'manage_settings'
'manage_reports'
'manage_analytics'
```

## Seeding Data

### UserSeeder
Creates test users with different roles and `is_superadmin` status:
```php
// Admin (Superadmin - can access all menus)
admin@example.com / password
is_superadmin: true

// Manager (Limited access)
manager@example.com / password
is_superadmin: false

// Regular User (Limited access)
user@example.com / password
is_superadmin: false

// Demo Users (10 additional users)
user1@example.com - user10@example.com
```

### MenuSeeder
Creates default menus with permission assignments:
- Dashboard (view_dashboard)
- Users (manage_users)
- Orders (manage_orders)
- Products (manage_products)
- Settings (manage_settings)

Plus submenus for Create actions.

## Security Considerations

1. **Superadmin Bypass**: Users with `is_superadmin = true` bypass all permission checks
2. **Permission Checking**: Always validate user permissions before displaying sensitive menus
3. **Route Protection**: Use middleware to protect routes at the application level
4. **Policy Authorization**: Use Gate checks in controllers for additional security

```php
// In controller action
Gate::authorize('create', Menu::class);
```

## Advanced Usage

### Custom Menu Filtering

```php
// Get menus for specific role
$roleMenus = Menu::with('permissions')
    ->whereHas('permissions', function ($query) {
        $query->whereIn('id', auth()->user()->roles->first()->permissions->pluck('id'));
    })
    ->where('is_active', true)
    ->get();
```

### Dynamic Menu Rendering

```php
// Build sidebar from database
@forelse(auth()->user()->menus()->whereNull('parent_id')->get() as $menu)
    <li class="@if($menu->isActive()) active @endif">
        <a href="{{ $menu->getUrl() }}">
            @if($menu->icon)
                <i data-lucide="{{ $menu->icon }}"></i>
            @endif
            {{ $menu->name }}
        </a>
        @if($menu->children->count() > 0)
            <ul>
                @foreach($menu->children as $child)
                    <li>
                        <a href="{{ $child->getUrl() }}">{{ $child->name }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </li>
@empty
    <p>No menus available</p>
@endforelse
```

## Troubleshooting

### Users can't see menus
1. Check if `is_superadmin` is true for unlimited access
2. Verify permissions are attached to menus
3. Check user's roles have required permissions
4. Ensure menu `is_active` is true

### Permission errors
1. Verify policy is registered in AppServiceProvider
2. Check Gate::authorize() calls have correct permission names
3. Ensure migrations have run: `php artisan migrate`

### Seeding issues
```bash
# Re-run seeders
php artisan db:seed --class=MenuSeeder
php artisan db:seed --class=UserSeeder

# Or refresh entire database
php artisan migrate:fresh --seed
```

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── MenuController.php
│   └── Middleware/
│       └── CheckMenuPermission.php
├── Models/
│   ├── Menu.php (updated)
│   └── User.php (updated)
└── Policies/
    └── MenuPolicy.php

database/
├── migrations/
│   └── 2026_01_20_000001_add_is_superadmin_to_users_table.php
└── seeders/
    ├── MenuSeeder.php
    └── UserSeeder.php (updated)

resources/views/admin/menus/
├── index.blade.php
├── create.blade.php
├── edit.blade.php
└── show.blade.php
```

## Next Steps

1. Run migrations: `php artisan migrate`
2. Run seeders: `php artisan db:seed`
3. Test menu CRUD at: `/admin/menus`
4. Assign permissions to your roles
5. Test user access with different roles
6. Integrate menus into your application sidebar

---

**Created on**: January 20, 2026
**Last Updated**: January 20, 2026
