# Product Management System - Migration & Implementation Guide

## Overview
This document summarizes the complete setup of the product management system with snake_case naming conventions and comprehensive product attributes including Brand, Color, Size, Unit, Category, and SubCategory.

## Database Migrations

### New Tables Created

#### 1. **Brands Table** (`2026_01_19_000002_create_brands_table.php`)
- `id` - Primary key
- `name` - Unique brand name
- `slug` - URL-friendly slug
- `description` - Brand description
- `image_url` - Brand image URL
- `is_active` - Status flag
- Timestamps and soft deletes

#### 2. **Colors Table** (`2026_01_19_000003_create_colors_table.php`)
- `id` - Primary key
- `name` - Unique color name
- `slug` - URL-friendly slug
- `hex_code` - Hex color code
- `is_active` - Status flag
- Timestamps and soft deletes

#### 3. **Sizes Table** (`2026_01_19_000004_create_sizes_table.php`)
- `id` - Primary key
- `name` - Unique size name
- `slug` - URL-friendly slug
- `code` - Size code (e.g., XS, S, M, L, XL)
- `is_active` - Status flag
- Timestamps and soft deletes

#### 4. **Units Table** (`2026_01_19_000005_create_units_table.php`)
- `id` - Primary key
- `name` - Unique unit name
- `slug` - URL-friendly slug
- `symbol` - Unit symbol (e.g., kg, L, pc)
- `is_active` - Status flag
- Timestamps and soft deletes

#### 5. **Categories Table** (`2026_01_19_000006_create_categories_table.php`)
- `id` - Primary key
- `name` - Category name
- `slug` - URL-friendly slug
- `description` - Category description
- `image_url` - Category image
- `is_active` - Status flag
- Timestamps and soft deletes

#### 6. **SubCategories Table** (`2026_01_19_000007_create_sub_categories_table.php`)
- `id` - Primary key
- `category_id` - Foreign key to categories (cascade delete)
- `name` - Subcategory name
- `slug` - URL-friendly slug
- `description` - Subcategory description
- `image_url` - Subcategory image
- `is_active` - Status flag
- Unique constraints on (category_id, name) and (category_id, slug)
- Timestamps and soft deletes

#### 7. **Products Table** (`2026_01_19_000008_create_products_table.php`)
- `id` - Primary key
- `name` - Product name
- `slug` - URL-friendly slug
- `description` - Product description
- `sku` - Unique SKU
- `price` - Selling price (decimal)
- `cost_price` - Cost price (decimal)
- `quantity` - Stock quantity
- `category_id` - Foreign key to categories (set null on delete)
- `sub_category_id` - Foreign key to sub_categories (set null on delete)
- `brand_id` - Foreign key to brands (set null on delete)
- `color_id` - Foreign key to colors (set null on delete)
- `size_id` - Foreign key to sizes (set null on delete)
- `unit_id` - Foreign key to units (set null on delete)
- `is_active` - Status flag
- `image_url` - Product image
- Timestamps and soft deletes

## Models

### Brand Model
- Location: `app/Models/Brand.php`
- Relationships:
  - `hasMany()` products
- Features:
  - Auto-slug generation
  - Active scope
  - Soft deletes

### Color Model
- Location: `app/Models/Color.php`
- Relationships:
  - `hasMany()` products
- Features:
  - Auto-slug generation
  - Active scope
  - Soft deletes

### Size Model
- Location: `app/Models/Size.php`
- Relationships:
  - `hasMany()` products
- Features:
  - Auto-slug generation
  - Active scope
  - Soft deletes

### Unit Model
- Location: `app/Models/Unit.php`
- Relationships:
  - `hasMany()` products
- Features:
  - Auto-slug generation
  - Active scope
  - Soft deletes

### Category Model
- Location: `app/Models/Category.php`
- Relationships:
  - `hasMany()` sub_categories
  - `hasMany()` products
- Features:
  - Auto-slug generation
  - Active scope
  - Soft deletes

### SubCategory Model
- Location: `app/Models/SubCategory.php`
- Relationships:
  - `belongsTo()` category
  - `hasMany()` products
- Features:
  - Auto-slug generation
  - Active scope
  - Soft deletes
  - Table name: `sub_categories`

### Product Model (Updated)
- Location: `app/Models/Product.php`
- New relationships:
  - `belongsTo()` category
  - `belongsTo()` sub_category
  - `belongsTo()` brand
  - `belongsTo()` color
  - `belongsTo()` size
  - `belongsTo()` unit
- Updated fillable fields to include all new relationships
- Active scope
- Profit margin calculation

## Controllers

### BrandsController
- Location: `app/Http/Controllers/Admin/BrandsController.php`
- Methods:
  - `index()` - List brands
  - `create()` - Show create form
  - `store()` - Store new brand
  - `show()` - Display brand
  - `edit()` - Show edit form
  - `update()` - Update brand
  - `destroy()` - Delete brand
  - `get_data()` - Get brands data with search and pagination

### ColorsController
- Location: `app/Http/Controllers/Admin/ColorsController.php`
- Same method structure as BrandsController
- Hex code validation

### SizesController
- Location: `app/Http/Controllers/Admin/SizesController.php`
- Same method structure as BrandsController
- Unique code validation

### UnitsController
- Location: `app/Http/Controllers/Admin/UnitsController.php`
- Same method structure as BrandsController
- Unique symbol validation

### CategoriesController
- Location: `app/Http/Controllers/Admin/CategoriesController.php`
- Includes subcategory and product counts in data retrieval
- Show method displays related subcategories with product counts

### SubCategoriesController
- Location: `app/Http/Controllers/Admin/SubCategoriesController.php`
- Category selection in create/edit views
- Filters by category_id
- Shows products in subcategory detail

### ProductsController (Updated)
- Location: `app/Http/Controllers/Admin/ProductsController.php`
- Updated `get_data()` method:
  - Loads related brand, category, sub_category, color, size, unit
  - Displays category and brand in data table
- Updated `create()` and `edit()`:
  - Passes all new relationships data to views
- Updated `store()` and `update()`:
  - Validates all new fields
  - Proper foreign key validation
- New method `get_sub_categories()`:
  - Returns subcategories for a category via AJAX

## Routes

### Admin Routes Structure
All routes follow snake_case naming convention:

#### Products
- `admin/products` - Index, Create, Store, Show, Edit, Update, Destroy
- `admin/products-data` - Get data for DataTable
- `admin/products/sub-categories` - Get subcategories for category

#### Brands
- `admin/brands` - CRUD operations
- `admin/brands-data` - Get data with search

#### Colors
- `admin/colors` - CRUD operations
- `admin/colors-data` - Get data with search

#### Sizes
- `admin/sizes` - CRUD operations
- `admin/sizes-data` - Get data with search

#### Units
- `admin/units` - CRUD operations
- `admin/units-data` - Get data with search

#### Categories
- `admin/categories` - CRUD operations
- `admin/categories-data` - Get data with search and counts

#### SubCategories
- `admin/sub_categories` - CRUD operations
- `admin/sub-categories-data` - Get data with search

## Seeders

### BrandSeeder
- Adds 8 popular brands
- Location: `database/seeders/BrandSeeder.php`

### ColorSeeder
- Adds 8 common colors with hex codes
- Location: `database/seeders/ColorSeeder.php`

### SizeSeeder
- Adds 7 standard clothing sizes
- Location: `database/seeders/SizeSeeder.php`

### UnitSeeder
- Adds 8 common measurement units
- Location: `database/seeders/UnitSeeder.php`

### CategorySeeder
- Adds 6 main product categories
- Location: `database/seeders/CategorySeeder.php`

### SubCategorySeeder
- Adds subcategories for each main category
- Location: `database/seeders/SubCategorySeeder.php`

## Installation Steps

1. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

2. **Run Seeders:**
   ```bash
   php artisan db:seed
   ```

3. **Clear Cache:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

## Naming Convention
- All route names: `snake_case` (e.g., `admin.products.get_data`)
- All method names: `snake_case` (e.g., `get_data()`, `update_status()`)
- All database column names: `snake_case`
- Model properties and relationships: `snake_case`

## Features

### Auto Slug Generation
All models with slug fields automatically generate slugs from names:
```php
$brand = Brand::create(['name' => 'Apple Inc']);
// slug will be automatically set to 'apple-inc'
```

### Active Scope
All models support filtering by active status:
```php
$active_brands = Brand::active()->get();
$active_categories = Category::active()->get();
```

### Soft Deletes
All models support soft deletes (records are not permanently removed):
```php
$brand->delete(); // soft delete
$brand->forceDelete(); // permanent delete
$brand->restore(); // restore soft deleted record
```

### Foreign Key Relationships
- Products can belong to multiple attribute types
- Categories have subcategories
- Proper cascade and set null delete strategies

## Next Steps

1. Create Blade views for all CRUD operations
2. Implement image upload handling
3. Add product filtering and advanced search
4. Create public-facing product catalog views
5. Implement shopping cart and checkout functionality
