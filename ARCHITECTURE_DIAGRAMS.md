# Menu CRUD System Architecture & Flow Diagrams

## System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                     User Authentication                         │
│              (auth middleware, password_change_verify)          │
└────────────────────────────┬──────────────────────────────────┘
                             │
          ┌──────────────────┼──────────────────┐
          │                  │                  │
          ▼                  ▼                  ▼
    ┌──────────┐      ┌──────────┐      ┌──────────┐
    │ Superadmin│     │ Manager  │     │   User   │
    │is_superadmin    │is_superadmin│   │is_superadmin
    │= true           │= false       │   │= false
    └────┬────┘       └────┬─────┘    └────┬─────┘
         │                 │               │
         │                 ▼               ▼
         │          ┌──────────────┐  ┌─────────┐
         │          │ Check Role   │  │ No      │
         │          │ Permissions  │  │ Access  │
         │          └──────┬───────┘  └─────────┘
         │                 │
         └─────────────────┼──────────────────┐
                           │                  │
                      ┌────▼────┐      ┌────────────┐
                      │Allow All │      │Check Menu  │
                      │Menus     │      │Permissions│
                      └──────────┘      └────────────┘
```

## User Access Flow

```
                        Request to /admin/menus
                              │
                              ▼
                    ┌──────────────────┐
                    │ Auth Middleware  │
                    │ Check if logged  │
                    └────────┬─────────┘
                             │
                    ┌────────┴────────┐
                    │                 │
              No ─► │ ◄─ Yes          │
                    │                 │
                    ▼                 ▼
              Login Page      MenuController@index
                                    │
                             ┌──────▼──────┐
                             │Gate Check   │
                             │view-menu?   │
                             └──────┬──────┘
                                    │
                         ┌──────────┴──────────┐
                         │                     │
                    No ◄─┘                  Yes│
                         │                     ▼
                    ┌─────▼────────┐    ┌─────────────┐
                    │ 403 Error    │    │Is Superadmin
                    │Unauthorized  │    │= true?
                    └──────────────┘    └──────┬──────┘
                                          ┌────┴────┐
                                       Yes│         │No
                                       ┌──▼──┐   ┌──▼──┐
                                       │Show │   │Check│
                                       │All  │   │Perm │
                                       │Menu │   │issio│
                                       │s    │   │ns   │
                                       └─────┘   └──┬──┘
                                                    │
                                            ┌───────▼─────┐
                                            │Show Allowed │
                                            │Menus Only   │
                                            └─────────────┘
```

## Database Relationships

```
┌─────────────────────────────────────────────────────────┐
│                      Users                               │
├─────────────────────────────────────────────────────────┤
│ id (PK)                                                 │
│ name                                                    │
│ email (unique)                                          │
│ userid (unique)                                         │
│ password                                                │
│ is_active (boolean)                                     │
│ is_superadmin (boolean) ◄── NEW FIELD                  │
│ is_superuser (boolean)                                  │
│ can_access_admin_panel (boolean)                        │
│ created_at / updated_at                                 │
└─────────────────────────────────────────────────────────┘
          │                    │
    ┌─────┘                    └─────┐
    │                                 │
    │                    ┌────────────▼──────────────────┐
    │                    │      Model Relationships      │
    │                    ├───────────────────────────────┤
    │                    │ HasMany relationships         │
    │                    │ - Orders                      │
    │                    │ - Roles (Spatie)            │
    │                    │ - Permissions (Spatie)      │
    │                    │ - Menus (Custom method)     │
    │                    │ - canAccessMenu() method    │
    │                    └───────────────────────────────┘
    │
    │
    └──► User::menus()  ─────────────────┐
         User::canAccessMenu()            │
         User::is_superadmin              │
                                          │
                                          ▼
                    ┌─────────────────────────────────────┐
                    │           Menus                      │
                    ├──────────────────────────────────────┤
                    │ id (PK)                              │
                    │ name (unique)                        │
                    │ icon (Lucide icon name)             │
                    │ route (Laravel route)               │
                    │ url (Custom URL)                    │
                    │ parent_id (FK) ◄── Hierarchical    │
                    │ order (Integer)                     │
                    │ is_active (Boolean)                 │
                    │ created_at / updated_at            │
                    └──────────────────────────────────────┘
                              │
                    ┌─────────┴──────────┐
                    │                    │
                    ▼                    ▼
          ┌──────────────────┐  ┌──────────────────────┐
          │ BelongsTo (Parent)│  │ HasMany (Children)   │
          │ parent()          │  │ children()           │
          └──────────────────┘  └──────────────────────┘
                                          │
                                          ▼
                    ┌─────────────────────────────────────┐
                    │ menu_has_permissions (Pivot)        │
                    ├──────────────────────────────────────┤
                    │ menu_id (FK)                         │
                    │ permission_id (FK)                   │
                    │ unique(menu_id, permission_id)      │
                    └──────────────────────────────────────┘
                              │
                              ▼
                    ┌──────────────────────┐
                    │ Permissions (Spatie) │
                    ├──────────────────────┤
                    │ id                   │
                    │ name                 │
                    │ guard_name           │
                    │ created_at           │
                    └──────────────────────┘
```

## Request Flow for Menu Management

```
                    Request to /admin/menus
                            │
                    ┌───────▼────────┐
                    │ routes/web.php │
                    │ Route::resource│
                    └───────┬────────┘
                            │
                ┌───────────┼───────────┐
                │           │           │
                ▼           ▼           ▼
             GET       POST         PUT/DELETE
         ┌────────┐  ┌────────┐  ┌──────────┐
         │ index  │  │ store  │  │ update/  │
         │ create │  │        │  │ destroy  │
         │ edit   │  └────────┘  └──────────┘
         │ show   │
         └────┬───┘
              │
              ▼
         ┌──────────────────────┐
         │ MenuController       │
         ├──────────────────────┤
         │ - Gate authorization │
         │ - Policy checks      │
         │ - CRUD operations    │
         │ - Permission sync    │
         │ - Validation         │
         └──────────┬───────────┘
                    │
                    ▼
         ┌──────────────────────┐
         │ Menu Model           │
         ├──────────────────────┤
         │ - Find/Create        │
         │ - Update/Delete      │
         │ - Load relationships │
         │ - Sync permissions   │
         └──────────┬───────────┘
                    │
                    ▼
         ┌──────────────────────┐
         │ Database (MySQL)     │
         ├──────────────────────┤
         │ - menus table        │
         │ - menu_has_permissions
         │ - permissions table  │
         └──────────┬───────────┘
                    │
                    ▼
         ┌──────────────────────┐
         │ Blade View Template  │
         ├──────────────────────┤
         │ - Display data       │
         │ - Form rendering     │
         │ - Permission display │
         │ - Error messages     │
         └──────────────────────┘
```

## Permission Check Flow

```
                    User Accesses Resource
                            │
                            ▼
                ┌─────────────────────────┐
                │ Is is_superadmin = true?│
                └────────────┬────────────┘
                             │
                    ┌────────┴────────┐
                 Yes│                 │No
                    │                 │
                    ▼                 ▼
            ┌──────────────┐  ┌───────────────────┐
            │ ALLOW ACCESS │  │ Get User Roles    │
            │ (All Menus)  │  │ Get Role Permissions
            └──────────────┘  └────────┬──────────┘
                                       │
                                       ▼
                            ┌──────────────────────┐
                            │ Check if Permission  │
                            │ exists in User       │
                            │ Permissions          │
                            └────────┬─────────────┘
                                     │
                            ┌────────┴────────┐
                         Yes│                 │No
                            │                 │
                            ▼                 ▼
                    ┌─────────────────┐  ┌──────────────┐
                    │ ALLOW           │  │ DENY ACCESS  │
                    │ (Show Resource) │  │ (403 Error)  │
                    └─────────────────┘  └──────────────┘
```

## File Organization

```
Project Root
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── MenuController.php ◄── CRUD Operations
│   │   └── Middleware/
│   │       └── CheckMenuPermission.php ◄── Permission Validation
│   │
│   ├── Models/
│   │   ├── Menu.php ◄── Menu model with relationships
│   │   └── User.php ◄── Updated with menu methods
│   │
│   ├── Policies/
│   │   └── MenuPolicy.php ◄── Authorization policies
│   │
│   └── Providers/
│       └── AppServiceProvider.php ◄── Policy registration
│
├── database/
│   ├── migrations/
│   │   ├── 2026_01_19_000003_create_menus_table.php
│   │   ├── 2026_01_19_000004_create_menu_has_permissions_table.php
│   │   └── 2026_01_20_000001_add_is_superadmin_to_users_table.php ◄── NEW
│   │
│   └── seeders/
│       ├── MenuSeeder.php ◄── Menu seed data
│       ├── UserSeeder.php ◄── User seed data (updated)
│       └── PermissionSeeder.php
│
├── resources/views/admin/menus/
│   ├── index.blade.php ◄── Menu list
│   ├── create.blade.php ◄── Create form
│   ├── edit.blade.php ◄── Edit form
│   └── show.blade.php ◄── Detail view (NEW)
│
├── routes/
│   └── web.php ◄── Menu routes (updated)
│
├── Documentation/ (Root level)
│   ├── MENU_CRUD_GUIDE.md ◄── Comprehensive guide
│   ├── MENU_CRUD_QUICK_REFERENCE.md ◄── Quick reference
│   ├── IMPLEMENTATION_SUMMARY.md ◄── Full summary
│   ├── CHECKLIST.md ◄── Implementation checklist
│   └── verification.php ◄── Verification script
│
└── FEATURES.md (Project root)
```

## State Management Flow

```
┌─────────────────────────────────────────────────────────┐
│                    Application State                     │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  ┌──────────────────────────────────────────────────┐   │
│  │ User State (Session)                             │   │
│  ├──────────────────────────────────────────────────┤   │
│  │ - id                                             │   │
│  │ - is_superadmin ◄── Controls menu access       │   │
│  │ - roles (HasMany via Spatie)                     │   │
│  │ - permissions (HasMany via Spatie)              │   │
│  │ - menus() ◄── Custom relationship method        │   │
│  └────────────┬─────────────────────────────────────┘   │
│               │                                          │
│               ▼                                          │
│  ┌──────────────────────────────────────────────────┐   │
│  │ Menu State (Database)                            │   │
│  ├──────────────────────────────────────────────────┤   │
│  │ - id, name, icon, route, parent_id, is_active  │   │
│  │ - permissions (BelongsToMany)                    │   │
│  │ - canView($user)                                │   │
│  │ - getUrl()                                      │   │
│  └────────────┬─────────────────────────────────────┘   │
│               │                                          │
│               ▼                                          │
│  ┌──────────────────────────────────────────────────┐   │
│  │ Permission State (Database)                      │   │
│  ├──────────────────────────────────────────────────┤   │
│  │ - id, name (view_x, create_x, edit_x, etc)    │   │
│  │ - Linked to menus via pivot table              │   │
│  │ - Linked to roles via Spatie tables            │   │
│  └──────────────────────────────────────────────────┘   │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

## CRUD Operation Matrix

```
┌──────────┬─────────┬──────────────┬───────────────┬───────────────┐
│ Operation│ Method  │ Authorization│ Validation    │ Result        │
├──────────┼─────────┼──────────────┼───────────────┼───────────────┤
│ Read     │ GET     │ viewAny()    │ None          │ List/Show Menu│
│ Create   │ GET/POST│ create()     │ Name unique   │ New Menu Form │
│          │         │              │ Required      │ Create Menu   │
│ Update   │ GET/PUT │ update()     │ Name unique   │ Edit Form     │
│          │         │              │ Required      │ Update Menu   │
│ Delete   │ DELETE  │ delete()     │ Confirm       │ Remove Menu   │
│ Attach   │ POST    │ update()     │ Valid Perms   │ Sync Perms    │
│ Detach   │ DELETE  │ update()     │ Perm exists   │ Remove Perm   │
└──────────┴─────────┴──────────────┴───────────────┴───────────────┘
```

## Security Layers

```
┌─────────────────────────────────────────────────────────┐
│              Request Security Layers                     │
├─────────────────────────────────────────────────────────┤
│                                                          │
│ Layer 1: Route Middleware (auth)                        │
│          ├─ Checks if user is authenticated            │
│          └─ Redirects to login if not                  │
│                                                          │
│ Layer 2: Authorization Policy (MenuPolicy)             │
│          ├─ Gate checks (can view, create, etc)        │
│          ├─ Superadmin bypass                          │
│          └─ Returns 403 if denied                      │
│                                                          │
│ Layer 3: Permission Middleware (CheckMenuPermission)   │
│          ├─ Validates specific menu access             │
│          ├─ Checks user permissions                    │
│          └─ Returns 403 if no permission              │
│                                                          │
│ Layer 4: Model Validation                              │
│          ├─ Database constraints                       │
│          ├─ Foreign keys                               │
│          └─ Unique constraints                         │
│                                                          │
│ Layer 5: CSRF Protection (Laravel default)             │
│          ├─ Token validation on POST/PUT/DELETE       │
│          └─ Prevents cross-site attacks               │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

## Deployment Flow

```
┌─────────────────────────────────────────┐
│ 1. Run Migrations                       │
│    php artisan migrate                  │
│    └─ Adds is_superadmin column         │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 2. Run Seeders                          │
│    php artisan db:seed                  │
│    ├─ MenuSeeder (creates menus)       │
│    ├─ UserSeeder (creates users)       │
│    └─ PermissionSeeder (permissions)   │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 3. Test Application                     │
│    ├─ Visit /admin/menus                │
│    ├─ Login with admin credentials      │
│    ├─ Create/Edit/Delete menus         │
│    └─ Verify permissions work           │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ 4. Production Ready                     │
│    ├─ All features working              │
│    ├─ Security validated                │
│    ├─ Performance optimized             │
│    └─ Ready for deployment              │
└─────────────────────────────────────────┘
```

---

**Diagram Legend:**
- `◄──` Points to important feature or location
- `┌─ ─┐` Boxes represent components/tables
- `│` Vertical connections
- `─` Horizontal connections
- `└─►` Flow direction

**Date**: January 20, 2026
**Status**: ✅ Complete Architecture
