# Product Management System - Architecture Overview

## Database Schema

```
┌─────────────────────────────────────────────────────────────────┐
│                      PRODUCTS TABLE                              │
├─────────────────────────────────────────────────────────────────┤
│ id | name | slug | description | sku | price | cost_price | ... │
│ ├─ category_id ──────────→ CATEGORIES.id                        │
│ ├─ sub_category_id ──────→ SUB_CATEGORIES.id                    │
│ ├─ brand_id ─────────────→ BRANDS.id                            │
│ ├─ color_id ─────────────→ COLORS.id                            │
│ ├─ size_id ──────────────→ SIZES.id                             │
│ └─ unit_id ──────────────→ UNITS.id                             │
└─────────────────────────────────────────────────────────────────┘

┌──────────────────────┐  ┌──────────────────────┐
│    CATEGORIES        │  │     BRANDS           │
├──────────────────────┤  ├──────────────────────┤
│ id                   │  │ id                   │
│ name (unique)        │  │ name (unique)        │
│ slug (unique)        │  │ slug (unique)        │
│ description          │  │ description          │
│ image_url            │  │ image_url            │
│ is_active            │  │ is_active            │
└──────────────────────┘  └──────────────────────┘
        │
        │ 1:N
        ↓
┌──────────────────────┐
│  SUB_CATEGORIES      │
├──────────────────────┤
│ id                   │
│ category_id (FK)     │
│ name                 │
│ slug                 │
│ description          │
│ image_url            │
│ is_active            │
└──────────────────────┘

┌──────────────────────┐  ┌──────────────────────┐  ┌──────────────────────┐
│      COLORS          │  │      SIZES           │  │      UNITS           │
├──────────────────────┤  ├──────────────────────┤  ├──────────────────────┤
│ id                   │  │ id                   │  │ id                   │
│ name (unique)        │  │ name (unique)        │  │ name (unique)        │
│ slug (unique)        │  │ slug (unique)        │  │ slug (unique)        │
│ hex_code             │  │ code (XS, S, M, L...)│  │ symbol (kg, L, pc...)│
│ is_active            │  │ is_active            │  │ is_active            │
└──────────────────────┘  └──────────────────────┘  └──────────────────────┘
```

## Model Relationships

```
Product
├── belongsTo(Category)
├── belongsTo(SubCategory)
├── belongsTo(Brand)
├── belongsTo(Color)
├── belongsTo(Size)
└── belongsTo(Unit)

Category
├── hasMany(SubCategory)
└── hasMany(Product)

SubCategory
├── belongsTo(Category)
└── hasMany(Product)

Brand
└── hasMany(Product)

Color
└── hasMany(Product)

Size
└── hasMany(Product)

Unit
└── hasMany(Product)
```

## Route Structure

```
/admin
├── /brands
│   ├── GET    /                  → BrandsController@index
│   ├── POST   /                  → BrandsController@store
│   ├── GET    /{brand}           → BrandsController@show
│   ├── GET    /{brand}/edit      → BrandsController@edit
│   ├── PUT    /{brand}           → BrandsController@update
│   ├── DELETE /{brand}           → BrandsController@destroy
│   └── GET    /brands-data       → BrandsController@get_data
│
├── /colors (same structure as brands)
│
├── /sizes (same structure as brands)
│
├── /units (same structure as brands)
│
├── /categories
│   ├── GET    /                  → CategoriesController@index
│   ├── POST   /                  → CategoriesController@store
│   ├── GET    /{category}        → CategoriesController@show
│   ├── GET    /{category}/edit   → CategoriesController@edit
│   ├── PUT    /{category}        → CategoriesController@update
│   ├── DELETE /{category}        → CategoriesController@destroy
│   └── GET    /categories-data   → CategoriesController@get_data
│
├── /sub_categories
│   ├── GET    /                  → SubCategoriesController@index
│   ├── POST   /                  → SubCategoriesController@store
│   ├── GET    /{sub_category}    → SubCategoriesController@show
│   ├── GET    /{sub_category}/edit → SubCategoriesController@edit
│   ├── PUT    /{sub_category}    → SubCategoriesController@update
│   ├── DELETE /{sub_category}    → SubCategoriesController@destroy
│   └── GET    /sub-categories-data → SubCategoriesController@get_data
│
└── /products
    ├── GET    /                  → ProductsController@index
    ├── POST   /                  → ProductsController@store
    ├── GET    /{product}         → ProductsController@show
    ├── GET    /{product}/edit    → ProductsController@edit
    ├── PUT    /{product}         → ProductsController@update
    ├── DELETE /{product}         → ProductsController@destroy
    ├── GET    /products-data     → ProductsController@get_data
    └── GET    /sub-categories    → ProductsController@get_sub_categories (AJAX)
```

## Controller Methods Summary

### All AttributeControllers (Brands, Colors, Sizes, Units)
```
index()         - Display listing view
create()        - Display create form
store()         - Store new record
show()          - Display record detail
edit()          - Display edit form
update()        - Update record
destroy()       - Delete record
get_data()      - Return JSON data with search/pagination
```

### CategoryController & SubCategoryController
```
Same as above, plus:
- Category counts in get_data()
- SubCategory filtered by category_id
- Related subcategories shown in category detail
- Product counts for organization
```

### ProductController
```
index()         - Display listing view
create()        - Display create form with all attributes
store()         - Store with all relationships validated
show()          - Display with loaded relationships
edit()          - Display edit form with all attributes
update()        - Update with all relationships
destroy()       - Delete product
get_data()      - Return JSON data with related tables loaded
get_sub_categories() - AJAX endpoint for dynamic subcategory loading
```

## Naming Convention
✅ All methods: `snake_case` (get_data, update_status, edit_role_permissions)
✅ All routes: `snake_case` (products.get_data, admin.brands.create)
✅ All database columns: `snake_case`
✅ All model properties: `snake_case`

## Key Features Implemented
- ✅ Auto slug generation from name
- ✅ Active/Inactive status for all items
- ✅ Soft deletion (items can be restored)
- ✅ Search functionality in all data endpoints
- ✅ Pagination support
- ✅ Foreign key constraints
- ✅ Cascade and set null delete strategies
- ✅ Related data loading with relationships
- ✅ Complete validation in all controllers
