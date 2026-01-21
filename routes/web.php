<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\PermissionsController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect home to dashboard
Route::redirect('/', 'dashboard');

// Protected Routes with Auth and Password Verification  ', 'password_change_verify'
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/get-data', [DashboardController::class, 'get_data'])->name('dashboard.get-data');

    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        // Users Management
        Route::resource('users', UsersController::class);
        Route::get('users/search', [UsersController::class, 'search'])->name('users.search');
        Route::get('users-data', [UsersController::class, 'getData'])->name('users.getData');

        // Orders Management
        Route::resource('orders', OrdersController::class);
        Route::get('orders-data', [OrdersController::class, 'getData'])->name('orders.getData');
        Route::patch('orders/{order}/status', [OrdersController::class, 'updateStatus'])->name('orders.updateStatus');

        // Products Management
        Route::resource('products', ProductsController::class);
        Route::get('products-data', [ProductsController::class, 'getData'])->name('products.getData');

        // Settings
        Route::get('settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clearCache');
        Route::get('settings/health', [SettingsController::class, 'getHealthStatus'])->name('settings.health');

        // Permissions Management
        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [PermissionsController::class, 'index'])->name('index');
            Route::get('data', [PermissionsController::class, 'getData'])->name('getData');
            Route::get('roles', [PermissionsController::class, 'roles'])->name('roles');
            Route::get('roles/{role}/edit', [PermissionsController::class, 'editRolePermissions'])->name('edit-role');
            Route::put('roles/{role}', [PermissionsController::class, 'updateRolePermissions'])->name('update-role');
            Route::get('scan', [PermissionsController::class, 'scan'])->name('scan');
            Route::match(['get', 'post'], 'refresh', [PermissionsController::class, 'refresh'])->name('refresh');
            Route::get('grouped', [PermissionsController::class, 'getGrouped'])->name('grouped');
        });

        // Menu Management
        Route::resource('menus', MenuController::class);
        Route::get('menus-data', [MenuController::class, 'getData'])->name('menus.getData');
        Route::get('menus/accessible/get', [MenuController::class, 'getAccessibleMenus'])->name('menus.accessible');
        Route::post('menus/{menu}/attach-permissions', [MenuController::class, 'attachPermissions'])->name('menus.attachPermissions');
        Route::delete('menus/{menu}/permissions/{permission}', [MenuController::class, 'detachPermission'])->name('menus.detachPermission');
    });
});

require __DIR__ . '/auth.php';
