<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect home to dashboard
Route::redirect('/', 'dashboard');

// Protected Routes with Auth and Password Verification
Route::middleware(['auth', 'password_change_verify'])->group(function () {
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

        // Orders Management
        Route::resource('orders', OrdersController::class);
        Route::patch('orders/{order}/status', [OrdersController::class, 'updateStatus'])->name('orders.updateStatus');

        // Products Management
        Route::resource('products', ProductsController::class);

        // Settings
        Route::get('settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clearCache');
        Route::get('settings/health', [SettingsController::class, 'getHealthStatus'])->name('settings.health');

        // Menu Management (Admin only)
        Route::resource('menus', MenuController::class)->middleware('permission:manage_roles');
        Route::get('menus/user/get', [MenuController::class, 'getMenus'])->name('menus.getMenus');
    });
});

require __DIR__ . '/auth.php';
