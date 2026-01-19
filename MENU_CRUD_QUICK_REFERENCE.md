# Menu CRUD Quick Reference

## Quick Start

### 1. Run Migrations
```bash
php artisan migrate
```

### 2. Seed Database
```bash
php artisan db:seed --class=MenuSeeder
php artisan db:seed --class=UserSeeder
```

### 3. Access Menu Management
```
URL: http://localhost/admin/menus
```

## User Credentials (After Seeding)

| Email | Password | Role | Superadmin | Admin Access |
|-------|----------|------|----------|--------------|
| admin@example.com | password | admin | ✅ Yes | ✅ Yes |
| manager@example.com | password | manager | ❌ No | ✅ Yes |
| user@example.com | password | user | ❌ No | ❌ No |

## Key Features

### ✅ Menu CRUD Operations
- Create new menus with parent-child hierarchy
- Edit menu properties (name, icon, route, URL, order)
- Delete menus with cascade delete
- View menu details and statistics

### ✅ Permission Management
- Assign specific permissions to menus
- Leave empty for public menus
- Restrict access based on user permissions
- Superadmin access to all menus

### ✅ User Access Control
- `is_superadmin = true` → Access all menus
- `is_superadmin = false` → Access only permitted menus
- Permission-based filtering
- Role-based access control via Spatie

### ✅ Routes
```php
GET    /admin/menus                    # List all menus
GET    /admin/menus/create             # Create form
POST   /admin/menus                    # Store menu
GET    /admin/menus/{menu}             # View menu details
GET    /admin/menus/{menu}/edit        # Edit form
PUT    /admin/menus/{menu}             # Update menu
DELETE /admin/menus/{menu}             # Delete menu
GET    /admin/menus/accessible/get     # Get user's menus (JSON)
POST   /admin/menus/{menu}/attach-permissions    # Add permissions
DELETE /admin/menus/{menu}/permissions/{perm}   # Remove permission
```

## Code Examples

### Check if User Can Access Menu
```php
if (auth()->user()->canAccessMenu($menuId)) {
    // Show menu
}
```

### Get All Accessible Menus for User
```php
$menus = auth()->user()->menus()
    ->where('is_active', true)
    ->whereNull('parent_id')
    ->with('children')
    ->get();
```

### Check if User is Superadmin
```php
if (auth()->user()->is_superadmin) {
    // Bypass all permission checks
}
```

### Create Menu with Permissions
```php
$menu = Menu::create([
    'name' => 'Analytics',
    'icon' => 'TrendingUp',
    'route' => 'admin.analytics.index',
    'order' => 7,
    'is_active' => true,
]);

// Attach permissions
$menu->permissions()->sync([3, 5]); // Permission IDs
```

### In Blade Templates
```blade
{{-- Check superadmin --}}
@if(auth()->user()->is_superadmin)
    <p>You are a superadmin</p>
@endif

{{-- Display user's menus --}}
@forelse(auth()->user()->menus()->whereNull('parent_id')->get() as $menu)
    <a href="{{ $menu->getUrl() }}">{{ $menu->name }}</a>
    @if($menu->children->count() > 0)
        <ul>
            @foreach($menu->children as $child)
                <li><a href="{{ $child->getUrl() }}">{{ $child->name }}</a></li>
            @endforeach
        </ul>
    @endif
@empty
    <p>No menus available</p>
@endforelse
```

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── MenuController.php          ← Menu CRUD operations
│   └── Middleware/
│       └── CheckMenuPermission.php     ← Permission validation
├── Models/
│   ├── Menu.php                        ← Menu model with relationships
│   └── User.php                        ← Updated with menu methods
├── Policies/
│   └── MenuPolicy.php                  ← Authorization policies
└── Providers/
    └── AppServiceProvider.php          ← Policy registration

database/
├── migrations/
│   ├── 2026_01_19_000003_create_menus_table.php
│   ├── 2026_01_19_000004_create_menu_has_permissions_table.php
│   └── 2026_01_20_000001_add_is_superadmin_to_users_table.php
└── seeders/
    ├── MenuSeeder.php                  ← Menu data
    └── UserSeeder.php                  ← User data with superadmin

resources/views/admin/menus/
├── index.blade.php                     ← Menu listing
├── create.blade.php                    ← Create menu
├── edit.blade.php                      ← Edit menu
└── show.blade.php                      ← View menu details
```

## Workflow

1. **Login** as admin@example.com with password "password"
2. **Navigate** to `/admin/menus`
3. **Create** a new menu with name, icon, route, and permissions
4. **Edit** menus to adjust properties
5. **Delete** menus as needed
6. **Assign** permissions to control user access
7. **Test** with different user roles

## Default Permissions

```
view_dashboard
manage_users
manage_orders
manage_products
manage_settings
```

Add more permissions in PermissionSeeder.

## Troubleshooting

### "You do not have permission to access this menu"
- Check user's roles and permissions
- Verify menu is assigned permissions
- For full access, set `is_superadmin = true`

### "SQLSTATE[HY000]: General error"
- Run migrations: `php artisan migrate`
- Check database connection

### Menu not showing up
- Verify `is_active` is true
- Check user has assigned permissions
- Confirm user's role has the permission

---

For detailed documentation, see [MENU_CRUD_GUIDE.md](MENU_CRUD_GUIDE.md)
