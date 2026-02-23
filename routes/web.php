<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\ColorsController;
use App\Http\Controllers\Admin\SizesController;
use App\Http\Controllers\Admin\UnitsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\SubCategoriesController;
use App\Http\Controllers\Admin\SellersController;
use App\Http\Controllers\Admin\CmsSettingsController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\PermissionsController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\PromoCodesController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CountriesController;

// Redirect home to dashboard
Route::redirect('/', 'dashboard');

// Protected Routes with Auth and Password Verification
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/get-data', [DashboardController::class, 'get_data'])->name('dashboard.get_data');

    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('check_controller_permission')->group(function () {
        // Users Management
        Route::resource('users', UsersController::class)->except(['show']);
        Route::get('users/search', [UsersController::class, 'search'])->name('users.search');
        Route::get('users/{user}', [UsersController::class, 'show'])->name('users.show');
        Route::get('users-data', [UsersController::class, 'get_data'])->name('users.get_data');
        Route::resource('customers', CustomersController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::get('customers-data', [CustomersController::class, 'get_data'])->name('customers.get_data');

        // Orders Management
        Route::resource('orders', OrdersController::class);
        Route::get('orders-data', [OrdersController::class, 'get_data'])->name('orders.get_data');
        Route::patch('orders/{order}/status', [OrdersController::class, 'update_status'])->name('orders.update_status');
        Route::patch('orders/{order}/payment', [OrdersController::class, 'update_payment'])->name('orders.update_payment');
        Route::get('orders/{order}/invoice', [OrdersController::class, 'invoice_pdf'])->name('orders.invoice');
        Route::get('orders/{order}/payment-slip', [OrdersController::class, 'payment_slip_pdf'])->name('orders.payment_slip');

        // POS
        Route::get('pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('pos/products', [PosController::class, 'products'])->name('pos.products');
        Route::get('pos/customers', [PosController::class, 'customers'])->name('pos.customers');
        Route::post('pos/customers', [PosController::class, 'storeCustomer'])->name('pos.customers.store');
        Route::post('pos/apply-promo', [PosController::class, 'applyPromo'])->name('pos.apply_promo');
        Route::post('pos/confirm', [PosController::class, 'confirmOrder'])->name('pos.confirm');

        // Promotion Management
        Route::prefix('promotion-management')->name('promotion_management.')->group(function () {
            Route::resource('promo-codes', PromoCodesController::class)->names('promo_codes');
            Route::get('promo-codes-data', [PromoCodesController::class, 'get_data'])->name('promo_codes.get_data');
        });

        // Products Management
        Route::get('products-requests', [ProductsController::class, 'requests'])->name('products.requests');
        Route::get('products-requests-data', [ProductsController::class, 'requests_data'])->name('products.requests_data');
        Route::patch('products/{product}/approve-request', [ProductsController::class, 'approve_request'])->name('products.requests.approve');
        Route::patch('products/{product}/reject-request', [ProductsController::class, 'reject_request'])->name('products.requests.reject');
        Route::resource('products', ProductsController::class);
        Route::get('products-data', [ProductsController::class, 'get_data'])->name('products.get_data');
        Route::get('products/sub-categories', [ProductsController::class, 'get_sub_categories'])->name('products.get_sub_categories');

        // Brands Management
        Route::resource('brands', BrandsController::class);
        Route::get('brands-data', [BrandsController::class, 'get_data'])->name('brands.get_data');

        // Colors Management
        Route::resource('colors', ColorsController::class);
        Route::get('colors-data', [ColorsController::class, 'get_data'])->name('colors.get_data');

        // Sizes Management
        Route::resource('sizes', SizesController::class);
        Route::get('sizes-data', [SizesController::class, 'get_data'])->name('sizes.get_data');

        // Units Management
        Route::resource('units', UnitsController::class);
        Route::get('units-data', [UnitsController::class, 'get_data'])->name('units.get_data');

        // Categories Management
        Route::resource('categories', CategoriesController::class);
        Route::get('categories-data', [CategoriesController::class, 'get_data'])->name('categories.get_data');

        // Sub Categories Management
        Route::resource('sub_categories', SubCategoriesController::class);
        Route::get('sub-categories-data', [SubCategoriesController::class, 'get_data'])->name('sub_categories.get_data');

        // Sellers Management
        Route::resource('sellers', SellersController::class);
        Route::get('sellers-data', [SellersController::class, 'get_data'])->name('sellers.get_data');

        // CMS Settings Management
        Route::prefix('cms_settings')->name('cms_settings.')->group(function () {
            Route::get('/', [CmsSettingsController::class, 'index'])->name('index');
            Route::get('{group}/edit', [CmsSettingsController::class, 'edit'])->name('edit');
            Route::put('{group}', [CmsSettingsController::class, 'update'])->name('update');
            Route::get('setting/{key}', [CmsSettingsController::class, 'get_setting'])->name('get_setting');
            Route::get('group/{group}', [CmsSettingsController::class, 'get_group_settings'])->name('get_group');
        });

        // Settings
        Route::get('settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/clear-cache', [SettingsController::class, 'clear_cache'])->name('settings.clear_cache');
        Route::get('settings/health', [SettingsController::class, 'get_health_status'])->name('settings.get_health_status');

        // Permissions Management
        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [PermissionsController::class, 'index'])->name('index');
            Route::get('data', [PermissionsController::class, 'get_data'])->name('get_data');
            Route::get('roles', [PermissionsController::class, 'roles'])->name('roles');
            Route::get('roles/{role}/edit', [PermissionsController::class, 'edit_role_permissions'])->name('edit_role');
            Route::put('roles/{role}', [PermissionsController::class, 'update_role_permissions'])->name('update_role');
            Route::get('scan', [PermissionsController::class, 'scan'])->name('scan');
            Route::match(['get', 'post'], 'refresh', [PermissionsController::class, 'refresh'])->name('refresh');
            Route::get('grouped', [PermissionsController::class, 'get_grouped'])->name('get_grouped');
        });

        // Menu Management
        Route::resource('menus', MenuController::class);
        Route::get('menus-data', [MenuController::class, 'get_data'])->name('menus.get_data');
        Route::get('menus/accessible/get', [MenuController::class, 'get_accessible_menus'])->name('menus.accessible');
        Route::post('menus/{menu}/attach-permissions', [MenuController::class, 'attach_permissions'])->name('menus.attach_permissions');
        Route::delete('menus/{menu}/permissions/{permission}', [MenuController::class, 'detach_permission'])->name('menus.detach_permission');

        Route::get('countries/get_data', [CountriesController::class, 'get_data'])->name('countries.get_data');
        Route::resource('countries', CountriesController::class);
    });
});

require __DIR__ . '/auth.php';
