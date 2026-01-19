# Project File Structure

Complete breakdown of the Admin Template project organization.

## 📁 Directory Overview

```
admin-template/
├── app/                          # Application code
│   ├── Http/
│   │   ├── Controllers/          # Controller classes
│   │   │   └── Admin/            # Admin panel controllers
│   │   │       ├── DashboardController.php
│   │   │       ├── UsersController.php
│   │   │       ├── OrdersController.php
│   │   │       ├── ProductsController.php
│   │   │       └── SettingsController.php
│   │   ├── Middleware/           # Custom middleware
│   │   └── Requests/             # Form request validations
│   │       └── Admin/
│   ├── Models/                   # Database models
│   │   ├── User.php
│   │   └── ...other models
│   ├── Providers/                # Service providers
│   │   ├── AppServiceProvider.php
│   │   ├── RouteServiceProvider.php
│   │   └── ...other providers
│   └── View/
│       └── Components/           # View components
├── bootstrap/                    # Framework bootstrap files
│   ├── app.php                   # Bootstrap application
│   ├── providers.php             # Service providers list
│   └── cache/                    # Bootstrap cache files
├── config/                       # Configuration files
│   ├── app.php                   # App configuration
│   ├── auth.php                  # Authentication config
│   ├── cache.php                 # Cache configuration
│   ├── database.php              # Database configuration
│   ├── filesystems.php           # Storage configuration
│   ├── logging.php               # Logging configuration
│   ├── mail.php                  # Mail configuration
│   ├── queue.php                 # Queue configuration
│   ├── session.php               # Session configuration
│   └── services.php              # Third-party services
├── database/                     # Database related files
│   ├── factories/                # Model factories (testing)
│   │   └── UserFactory.php
│   ├── migrations/               # Database migrations
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   └── 2026_01_18_185407_create_permission_tables.php
│   └── seeders/                  # Database seeders (demo data)
│       ├── DatabaseSeeder.php
│       ├── RolePermissionSeeder.php
│       └── UserSeeder.php
├── public/                       # Web root
│   ├── index.php                 # Application entry point
│   ├── robots.txt                # SEO robots configuration
│   ├── assets/                   # Static assets
│   │   └── css/                  # Compiled CSS
│   └── build/                    # Vite build output
│       ├── manifest.json         # Asset manifest
│       └── assets/               # Compiled assets
├── resources/                    # Frontend resources
│   ├── css/
│   │   └── app.css               # Main CSS with Tailwind
│   ├── js/
│   │   ├── app.js                # Main JavaScript entry
│   │   └── bootstrap.js          # Bootstrap/initialization
│   └── views/                    # Blade templates
│       ├── dashboard.blade.php   # Dashboard page
│       ├── welcome.blade.php     # Welcome page
│       ├── admin/                # Admin pages
│       │   ├── dashboard.blade.php
│       │   ├── users/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   └── edit.blade.php
│       │   ├── orders/
│       │   │   └── index.blade.php
│       │   ├── products/
│       │   │   └── index.blade.php
│       │   └── settings/
│       │       └── index.blade.php
│       ├── auth/                 # Authentication pages
│       │   ├── login.blade.php
│       │   ├── register.blade.php
│       │   └── forgot-password.blade.php
│       ├── components/           # Reusable Blade components
│       │   ├── admin-layout.blade.php
│       │   ├── form-input.blade.php
│       │   ├── form-label.blade.php
│       │   └── breadcrumb.blade.php
│       ├── layouts/              # Layout templates
│       │   ├── app.blade.php
│       │   └── admin.blade.php
│       ├── partials/             # Reusable partials
│       │   ├── admin-navbar.blade.php
│       │   └── admin-sidebar.blade.php
│       └── profile/              # User profile pages
│           └── edit.blade.php
├── routes/                       # Application routes
│   ├── web.php                   # Web routes
│   ├── auth.php                  # Authentication routes
│   └── console.php               # Console routes
├── storage/                      # File storage
│   ├── app/                      # Application files
│   │   ├── private/              # Private uploads
│   │   └── public/               # Public uploads
│   ├── framework/                # Framework generated files
│   │   ├── cache/                # Application cache
│   │   ├── sessions/             # Session files
│   │   ├── testing/              # Testing cache
│   │   └── views/                # Compiled views
│   └── logs/                     # Application logs
├── tests/                        # Test files
│   ├── TestCase.php              # Base test class
│   ├── Feature/                  # Feature tests
│   │   ├── ExampleTest.php
│   │   ├── ProfileTest.php
│   │   └── Auth/                 # Auth feature tests
│   └── Unit/                     # Unit tests
│       └── ExampleTest.php
├── vendor/                       # Composer dependencies
│   └── (auto-loaded by Composer)
├── .env.example                  # Environment template
├── .gitignore                    # Git ignore rules
├── artisan                       # Laravel CLI tool
├── composer.json                 # PHP dependencies
├── package.json                  # JavaScript dependencies
├── phpunit.xml                   # PHPUnit configuration
├── postcss.config.js             # PostCSS configuration
├── tailwind.config.js            # Tailwind CSS configuration
├── vite.config.js                # Vite build configuration
├── README.md                     # Project overview
├── INSTALLATION.md               # Setup guide
├── FEATURES.md                   # Feature documentation
└── FILE_STRUCTURE.md             # This file
```

## 📂 Key Directories Explained

### `/app/Http/Controllers/Admin/`
Admin-specific controllers handling business logic:
- **DashboardController** - Dashboard data and statistics
- **UsersController** - User CRUD operations
- **OrdersController** - Order management
- **ProductsController** - Product management
- **SettingsController** - App settings

### `/app/Models/`
Eloquent ORM models for database tables:
- **User** - User model with relationships
- **Order** - Order model (optional)
- **Product** - Product model (optional)

### `/resources/views/`
Blade template files organized by feature:
- **admin/** - Admin panel templates
- **auth/** - Authentication pages
- **components/** - Reusable Blade components
- **layouts/** - Master layouts
- **partials/** - Shared partials (navbar, sidebar)
- **profile/** - User profile pages

### `/resources/views/components/`
Reusable Blade components:
```
<x-admin-layout>          # Main admin wrapper
<x-form-input>            # Form input element
<x-form-label>            # Form label
<x-breadcrumb>            # Breadcrumb navigation
<x-alert>                 # Alert notifications
```

### `/resources/views/partials/`
Reusable template partials:
```
admin-navbar.blade.php    # Top navigation bar
admin-sidebar.blade.php   # Left sidebar menu
```

### `/resources/js/`
JavaScript files:
- **app.js** - Main entry point with Alpine, jQuery, Lucide
- **bootstrap.js** - Bootstrap configuration

### `/resources/css/`
Tailwind CSS configuration:
- **app.css** - Main CSS with `@tailwind` directives

### `/database/migrations/`
Database schema files executed in order:
- Create users table
- Create cache table
- Create jobs table
- Create permission/role tables

### `/database/seeders/`
Demo data population files:
- **DatabaseSeeder** - Main seeder orchestrator
- **UserSeeder** - Create demo users
- **RolePermissionSeeder** - Create roles/permissions

### `/routes/`
Application routing:
- **web.php** - Web routes
- **auth.php** - Authentication routes
- **console.php** - CLI commands

### `/config/`
Configuration files for various services:
- **app.php** - Application settings
- **auth.php** - Authentication driver
- **database.php** - Database connections
- **cache.php** - Cache driver
- **mail.php** - Mail settings
- etc.

## 🔤 Naming Conventions

### Controllers
```
FeatureController.php     # Singular, PascalCase
Example: UsersController, OrdersController
Location: app/Http/Controllers/Admin/
```

### Models
```
ModelName.php             # Singular, PascalCase
Example: User, Order, Product
Location: app/Models/
```

### Views/Blades
```
feature.blade.php         # Lowercase, kebab-case
Example: user-list.blade.php, create-order.blade.php
Location: resources/views/admin/feature-name/
```

### Routes
```
Route::get('/admin/users', [UsersController::class, 'index']);
Pattern: /admin/{resource}/{action}
```

### Components
```
<x-component-name>        # Kebab-case in Blade
File: ComponentName.blade.php in components/
Example: <x-form-input>, <x-breadcrumb>
```

### Database Tables
```
users, orders, products   # Plural, snake_case
```

### Migrations
```
YYYY_MM_DD_HHMMSS_description.php
Example: 2024_01_18_185407_create_users_table.php
```

## 📊 Database Schema

### Users Table
```sql
id, name, email, email_verified_at, password, 
remember_token, created_at, updated_at
```

### Roles Table (via Spatie package)
```sql
id, name, guard_name, created_at, updated_at
```

### Permissions Table (via Spatie package)
```sql
id, name, guard_name, created_at, updated_at
```

### Model_has_roles Table
```sql
role_id, model_type, model_id
```

## 🚀 Build Process

### Vite Configuration
`vite.config.js`:
- Compiles CSS from `resources/css/`
- Bundles JS from `resources/js/`
- Outputs to `public/build/`

### Asset Pipeline
1. Source files: `resources/`
2. Build tool: Vite
3. Output: `public/build/manifest.json`
4. Blade loads via: `@vite(...)`

## 🔄 Request Flow

```
1. User Request
   ↓
2. routes/web.php - Route matching
   ↓
3. Controller Action - Business logic
   ↓
4. Model Query - Database interaction
   ↓
5. View - Render Blade template
   ↓
6. Response - Send to browser
```

## 📝 File Purposes

| File | Purpose |
|------|---------|
| `.env` | Environment variables (NOT in Git) |
| `.env.example` | Environment template |
| `.gitignore` | Git exclusion patterns |
| `artisan` | Laravel CLI tool |
| `composer.json` | PHP dependencies |
| `package.json` | Node.js dependencies |
| `vite.config.js` | Build configuration |
| `tailwind.config.js` | Tailwind settings |
| `phpunit.xml` | Testing configuration |

## 🎯 Quick Navigation

- **Add New Page**: Create controller → Add route → Create view
- **Add New Component**: Create in `resources/views/components/`
- **Add Database**: Create migration → Create model → Create seeder
- **Add Styling**: Update `resources/css/app.css`
- **Add JavaScript**: Update `resources/js/app.js`

## 📦 Dependencies

### PHP (Composer)
- laravel/framework - Core framework
- spatie/laravel-permission - RBAC
- Other packages in `composer.json`

### JavaScript (npm)
- tailwindcss - CSS framework
- alpinejs - Reactive framework
- jquery - DOM manipulation
- datatables.net - Data tables
- lucide - Icon system
- @fontsource/figtree - Font

## 🎨 Asset Organization

```
Compiled CSS/JS → /public/build/
Source files → /resources/
Entry point → resources/js/app.js
Stylesheet → resources/css/app.css
```

## 🔐 Security Files

- `.env` - Keep private (in .gitignore)
- `app/Http/Middleware/` - Request middleware
- Authentication in `routes/auth.php`

## ✨ Summary

The project is organized by:
- **Type** - Controllers, Models, Views
- **Feature** - Admin, Auth, Profile
- **Purpose** - Config, Database, Routes

This structure makes it easy to:
- ✅ Find code quickly
- ✅ Add new features
- ✅ Maintain organization
- ✅ Scale the project

Happy coding! 🚀
