# Quick Start Guide - Product Management System

## Installation & Setup (5 minutes)

### Step 1: Run Migrations
```bash
php artisan migrate
```
This creates all 7 tables:
- brands
- colors
- sizes
- units
- categories
- sub_categories
- products

### Step 2: Seed Database (Optional)
```bash
php artisan db:seed
```
This populates the database with sample data:
- 8 Brands
- 8 Colors
- 7 Sizes
- 8 Units
- 6 Categories
- ~15 SubCategories

### Step 3: Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

## Access Routes

All routes are under `/admin` and require authentication.

### Product Attributes Management
- Brands: `/admin/brands`
- Colors: `/admin/colors`
- Sizes: `/admin/sizes`
- Units: `/admin/units`

### Category Management
- Categories: `/admin/categories`
- Sub Categories: `/admin/sub_categories`

### Product Management
- Products: `/admin/products`

## Key Endpoints (API)

### Get Data with Search & Pagination
```
GET /admin/brands-data?search=apple&per_page=10
GET /admin/products-data?search=phone&per_page=10
GET /admin/categories-data?search=electronics
```

### Dynamic Subcategories (for form dropdowns)
```
GET /admin/products/sub-categories?category_id=1
```

## Common Operations

### Create a Brand
```php
POST /admin/brands
{
  "name": "Apple Inc",
  "description": "Premium electronics",
  "image_url": "https://...",
  "is_active": true
}
```

### Create a Category
```php
POST /admin/categories
{
  "name": "Electronics",
  "description": "All electronic devices",
  "image_url": "https://...",
  "is_active": true
}
```

### Create a Product
```php
POST /admin/products
{
  "name": "iPhone 15",
  "description": "Latest Apple smartphone",
  "sku": "IPHONE15",
  "price": 999.99,
  "cost_price": 700.00,
  "quantity": 50,
  "category_id": 1,
  "sub_category_id": 1,
  "brand_id": 1,
  "color_id": 5,        // white
  "size_id": 1,         // standard
  "unit_id": 1,         // piece
  "is_active": true,
  "image_url": "https://..."
}
```

## Database Schema Quick Reference

### Products Table Fields
- id
- name (string)
- slug (unique)
- description (text)
- sku (unique)
- price (decimal)
- cost_price (decimal)
- quantity (integer)
- category_id (FK → categories)
- sub_category_id (FK → sub_categories)
- brand_id (FK → brands)
- color_id (FK → colors)
- size_id (FK → sizes)
- unit_id (FK → units)
- is_active (boolean)
- image_url (nullable)
- created_at, updated_at
- deleted_at (soft delete)

### Brands, Colors, Sizes, Units Common Fields
- id
- name (unique)
- slug (unique, auto-generated)
- is_active (boolean)
- created_at, updated_at
- deleted_at (soft delete)

### Categories Table
- id
- name
- slug (unique, auto-generated)
- description (nullable)
- image_url (nullable)
- is_active (boolean)
- created_at, updated_at
- deleted_at (soft delete)

### SubCategories Table
- id
- category_id (FK → categories)
- name
- slug (unique per category, auto-generated)
- description (nullable)
- image_url (nullable)
- is_active (boolean)
- created_at, updated_at
- deleted_at (soft delete)

## Model Usage in Code

### Get Active Products with Relationships
```php
use App\Models\Product;

$products = Product::active()
    ->with(['brand', 'category', 'color', 'size', 'unit'])
    ->get();

foreach ($products as $product) {
    echo $product->name;           // Product name
    echo $product->brand->name;    // Brand name
    echo $product->category->name; // Category name
}
```

### Get Products by Brand
```php
$brand = Brand::where('slug', 'apple')->first();
$products = $brand->products()->active()->get();
```

### Get Active Categories with Counts
```php
$categories = Category::active()
    ->withCount('sub_categories', 'products')
    ->get();

foreach ($categories as $category) {
    echo $category->name;
    echo $category->sub_categories_count;
    echo $category->products_count;
}
```

### Get Subcategories for a Category
```php
$category = Category::find(1);
$subcategories = $category->sub_categories()->active()->get();
```

## Important Notes

1. **Slug Generation**: Slugs are automatically generated from names when records are created
2. **Active Scope**: Use `.active()` to get only active records (e.g., `Brand::active()->get()`)
3. **Soft Deletes**: Deleted records are not permanently removed; use `->restore()` to bring them back
4. **Foreign Keys**: Products cannot reference non-existent brands, colors, etc.
5. **Search**: All data endpoints support searching by `name` and `slug`
6. **Pagination**: All data endpoints support pagination via `per_page` query parameter

## Troubleshooting

### Migration Error: "Syntax error"
- Run: `php artisan migrate:refresh`
- Then: `php artisan seed`

### Slug Not Generated
- Slugs are auto-generated. If you want to specify one, pass it in the request

### Products Won't Save
- Verify foreign key IDs exist before saving
- Check that category_id, brand_id, etc. are valid

### Data Not Showing
- Verify records are not soft-deleted: check `deleted_at` column
- Verify `is_active` is true for that record

## Next Steps

1. Create Blade views for all CRUD operations
2. Add image upload handling
3. Implement product filtering on frontend
4. Create public product catalog views
5. Integrate with shopping cart system

For detailed documentation, see `PRODUCT_SYSTEM_GUIDE.md`
