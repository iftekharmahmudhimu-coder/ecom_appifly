# Quick Start Guide - Multiseller & CMS System

## 🚀 Getting Started

### 1. Access Admin Panel
```
URL: http://your-domain.com/admin/sellers
URL: http://your-domain.com/admin/cms_settings
```

### 2. Create Your First Seller

**Path:** Admin → Sellers → Add Seller

```
Step 1: Select User
- Choose an existing user from dropdown
- System prevents assigning same user twice

Step 2: General Information
- Shop Name: "John's Electronics" (unique)
- Shop Description: "Premium electronics and gadgets"
- Commission Rate: 10 (percentage)
- Active: Toggle ON

Step 3: Contact Information
- Contact Person: "John Doe"
- Phone: "+1-555-1234"
- Email: "john@electronics.com"
- Address: "123 Main Street"
- City: "New York"
- State: "NY"
- Postal Code: "10001"
- Country: "USA"

Step 4: Banking Information
- Account Holder: "John Doe"
- Bank Name: "Bank of America"
- Account Number: "123456789"

Click "Create Seller" to save
```

### 3. Assign Products to Sellers

**Path:** Admin → Products → Edit Product

```
Select a seller from the "Seller" dropdown:
- Leave blank: Admin manages (no commission)
- Select seller: Product belongs to seller
```

### 4. Configure CMS Settings

**Path:** Admin → CMS Settings

#### General Settings
```
- App Name: "My E-Commerce Store"
- Description: "Welcome to our store!"
- Support Email: "support@store.com"
- Support Phone: "+1-800-123-4567"
```

#### Email Settings
```
- Mail Driver: "smtp"
- From Address: "noreply@store.com"
- From Name: "My Store"
```

#### System Settings
```
- Items Per Page: 15
- Enable Registration: Enabled
- Maintenance Mode: Disabled
```

#### Store Settings
```
- Currency: "USD"
- Currency Symbol: "$"
- Tax Percentage: 5
- Free Shipping Threshold: $100
```

### 5. View Seller Performance

**Path:** Admin → Sellers → View Seller

```
Displays:
- Shop Information (name, slug, owner)
- Contact Details
- Banking Information
- Performance Metrics:
  - Total Products
  - Total Orders
  - Total Earnings
  - Rating (0-5 stars)
- Status (Active/Inactive, Verified/Unverified)
- Creation & Update Timestamps
```

---

## 💻 Programmatic Usage

### Accessing Settings in Code

```php
// In controllers, services, or views
use App\Models\CmsSetting;

// Get setting with default
$app_name = CmsSetting::get_setting('app_name', 'My Store');
$tax_rate = CmsSetting::get_setting('tax_percentage', 0);
$is_maintenance = CmsSetting::get_setting('maintenance_mode', false);

// Get all settings in a group
$store_settings = CmsSetting::where('setting_group', 'store')->get();

// Update setting
CmsSetting::set_setting('app_name', 'New App Name', 'general', 'text');

// Access settings in Blade
{{ App\Models\CmsSetting::get_setting('app_name') }}
```

### Working with Sellers

```php
// In controllers
use App\Models\Seller;

// Get all active sellers
$sellers = Seller::active()->get();

// Get verified sellers
$verified_sellers = Seller::verified()->get();

// Get products for a seller
$products = $seller->products;

// Calculate seller earnings
$earnings = $seller->total_earnings;

// Update seller information
$seller->update([
    'shop_name' => 'New Shop Name',
    'commission_rate' => 15,
    'is_active' => true,
]);
```

### Working with Products

```php
use App\Models\Product;

// Get seller info for product
$seller = $product->seller;

// Get all products for a seller
$seller_products = Product::where('seller_id', $seller->id)->get();

// Filter products by seller
$seller_id = 5;
$products = Product::where('seller_id', $seller_id)->active()->get();
```

---

## 📊 Database Queries

### Common Queries

```sql
-- All sellers (not deleted)
SELECT * FROM sellers WHERE deleted_at IS NULL ORDER BY created_at DESC;

-- Active sellers
SELECT * FROM sellers WHERE is_active = 1 AND deleted_at IS NULL;

-- Seller with most products
SELECT s.*, COUNT(p.id) as product_count 
FROM sellers s 
LEFT JOIN products p ON s.id = p.seller_id 
GROUP BY s.id 
ORDER BY product_count DESC LIMIT 1;

-- All CMS settings by group
SELECT * FROM cms_settings WHERE setting_group = 'general';

-- Total earnings by seller
SELECT seller_id, SUM(earnings) as total 
FROM orders 
GROUP BY seller_id;
```

---

## 🔧 API Endpoints

### REST Endpoints

```
Sellers:
GET    /admin/sellers              - List sellers
GET    /admin/sellers/{id}         - View seller
GET    /admin/sellers/create       - Create form
POST   /admin/sellers              - Store seller
GET    /admin/sellers/{id}/edit    - Edit form
PUT    /admin/sellers/{id}         - Update seller
DELETE /admin/sellers/{id}         - Delete seller
GET    /admin/sellers-data         - DataTables AJAX

CMS Settings:
GET    /admin/cms_settings         - Settings overview
GET    /admin/cms_settings/{group}/edit - Edit group
PUT    /admin/cms_settings/{group} - Update group
GET    /admin/cms_settings/setting/{key} - Get setting (JSON)
GET    /admin/cms_settings/group/{group} - Get group (JSON)
```

### AJAX API

```javascript
// Get single setting
fetch('/admin/cms_settings/setting/app_name')
  .then(r => r.json())
  .then(data => console.log(data.value));

// Get settings group
fetch('/admin/cms_settings/group/general')
  .then(r => r.json())
  .then(data => console.log(data));

// Get DataTables data
fetch('/admin/sellers-data')
  .then(r => r.json())
  .then(data => console.log(data));
```

---

## 📋 Data Validation Rules

### Seller Creation

```
user_id:                Required, unique in sellers table
shop_name:              Required, unique, max 255 chars
shop_description:       Optional, text field
contact_person:         Optional, max 255 chars
phone:                  Optional, max 20 chars
email:                  Optional, must be valid email
address:                Optional, text field
city:                   Optional, max 100 chars
state:                  Optional, max 100 chars
postal_code:            Optional, max 20 chars
country:                Optional, max 100 chars
bank_account_name:      Optional, max 255 chars
bank_account_number:    Optional, max 50 chars
bank_name:              Optional, max 255 chars
commission_rate:        Optional, numeric, 0-100
is_active:              Boolean (default: true)
is_verified:            Boolean (default: false)
```

### Product Update with Seller

```
seller_id:              Optional, must exist in sellers table
All other product fields remain the same
```

---

## 🎨 Frontend Components

### DataTables Integration

All list views use DataTables for:
- Server-side processing
- Sorting and filtering
- Pagination
- Search functionality
- AJAX loading

### Form Features

All CRUD forms include:
- Input validation with error messages
- Flash messages (success/error)
- CSRF protection
- Bootstrap styling
- Responsive design

### Navigation

Settings are organized in:
- Sellers: Full CRUD with show/list
- CMS Settings: Group-based editing with tabs

---

## 🚨 Troubleshooting

### Issue: "User already has seller account"
**Solution:** Check database for existing seller record:
```sql
SELECT * FROM sellers WHERE user_id = {user_id};
```

### Issue: "SQLSTATE[42S22]: Column not found"
**Solution:** Ensure migrations ran correctly:
```bash
php artisan migrate:status
php artisan migrate
```

### Issue: Settings not updating
**Solution:** Check if setting is marked as editable:
```sql
SELECT * FROM cms_settings WHERE is_editable = 0;
```

### Issue: Sellers not appearing in dropdown
**Solution:** Make sure sellers are marked as active:
```sql
SELECT * FROM sellers WHERE is_active = 1;
```

---

## 📞 Support Features

### DataTables Actions
- **View**: See full seller details
- **Edit**: Modify seller information
- **Delete**: Soft delete with confirmation

### Form Navigation
- **Tabs**: Organize related fields
- **Validation**: Real-time error messages
- **Defaults**: Pre-filled values on edit

### Performance Metrics
- **Live counters**: Total products, orders, earnings
- **Rating display**: Visual progress bars
- **Status badges**: Active/Verified indicators

---

## 🔐 Security Reminders

1. **Always validate** seller data server-side
2. **Use middleware** to protect routes
3. **Implement authorization** policies for sellers
4. **Enable CSRF** on all forms
5. **Validate commission rates** to prevent fraud
6. **Audit seller activities** in logs
7. **Require verification** before payout

---

## 📈 Next Steps

1. **Create test sellers** to verify system works
2. **Assign products** to sellers
3. **Configure CMS settings** for your store
4. **Set up seller dashboard** (future feature)
5. **Implement commission payouts** (future feature)
6. **Add seller ratings** system (future feature)

---

**Last Updated:** January 24, 2026
**Version:** 1.0
