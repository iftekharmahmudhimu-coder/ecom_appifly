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
use App\Http\Controllers\Admin\FlashDealsController;
use App\Http\Controllers\Admin\BannerSetupsController;
use App\Http\Controllers\Admin\AdsCampaignsController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\RefundManagementController;
use App\Http\Controllers\Admin\WithdrawsController;
use App\Http\Controllers\Admin\SubscriptionPlansController;
use App\Http\Controllers\Admin\CustomPagesController;
use App\Http\Controllers\Admin\SiteMenusController;
use App\Http\Controllers\Admin\FooterBuilderController;
use App\Http\Controllers\Admin\PaymentGatewaysController;
use App\Http\Controllers\Admin\SmsConfigurationsController;
use App\Http\Controllers\Admin\PusherConfigurationsController;
use App\Http\Controllers\Admin\MailConfigurationsController;
use App\Http\Controllers\Admin\FirebaseConfigurationsController;
use App\Http\Controllers\Admin\AddonsController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\LanguagesController;
use App\Http\Controllers\Admin\BusinessSettingsController;
use App\Http\Controllers\Admin\BusinessGeneralSettingsController;
use App\Http\Controllers\Admin\BusinessSetupSettingsController;
use App\Http\Controllers\Admin\BusinessVerificationSettingsController;
use App\Http\Controllers\Admin\BusinessAiPromptSettingsController;
use App\Http\Controllers\Admin\BusinessCurrencySettingsController;
use App\Http\Controllers\Admin\BusinessVatTaxSettingsController;
use App\Http\Controllers\Admin\BusinessThemeColorsSettingsController;
use App\Http\Controllers\Admin\BusinessSocialLinksSettingsController;
use App\Http\Controllers\Admin\BusinessTicketIssueTypesSettingsController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CountriesController;

Route::prefix('install')->name('installer.')->group(function () {
    Route::get('/', [InstallController::class, 'index'])->name('index');
    Route::post('/complete', [InstallController::class, 'completeInstallation'])->name('complete');
    Route::post('/purchase', [InstallController::class, 'savePurchase'])->name('purchase');
    Route::post('/application', [InstallController::class, 'saveApplication'])->name('application');
    Route::post('/database', [InstallController::class, 'saveDatabase'])->name('database');
    Route::post('/run', [InstallController::class, 'runInstallation'])->name('run');
});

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

            Route::resource('flash-deals', FlashDealsController::class)
                ->except(['show'])
                ->names('flash_deals');
            Route::get('flash-deals-data', [FlashDealsController::class, 'get_data'])->name('flash_deals.get_data');

            Route::resource('banner-setups', BannerSetupsController::class)
                ->except(['show'])
                ->names('banner_setups');
            Route::get('banner-setups-data', [BannerSetupsController::class, 'get_data'])->name('banner_setups.get_data');

            Route::resource('ads-campaigns', AdsCampaignsController::class)
                ->except(['show'])
                ->names('ads_campaigns');
            Route::get('ads-campaigns-data', [AdsCampaignsController::class, 'get_data'])->name('ads_campaigns.get_data');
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

        // Business modules
        Route::get('refunds', [RefundManagementController::class, 'index'])->name('refunds.index');
        Route::get('withdraws', [WithdrawsController::class, 'index'])->name('withdraws.index');
        Route::post('withdraws', [WithdrawsController::class, 'store'])->name('withdraws.store');
        Route::post('withdraws/status', [WithdrawsController::class, 'updateStatus'])->name('withdraws.status');

        Route::get('subscription-plans', [SubscriptionPlansController::class, 'index'])->name('subscription_plans.index');
        Route::get('subscription-plans/create', [SubscriptionPlansController::class, 'create'])->name('subscription_plans.create');
        Route::post('subscription-plans', [SubscriptionPlansController::class, 'store'])->name('subscription_plans.store');
        Route::post('subscription-plans/{id}/delete', [SubscriptionPlansController::class, 'delete'])->name('subscription_plans.delete');

        Route::get('custom-pages', [CustomPagesController::class, 'index'])->name('custom_pages.index');
        Route::get('custom-pages/create', [CustomPagesController::class, 'create'])->name('custom_pages.create');
        Route::post('custom-pages', [CustomPagesController::class, 'store'])->name('custom_pages.store');
        Route::get('custom-pages/{id}/edit', [CustomPagesController::class, 'edit'])->name('custom_pages.edit');
        Route::put('custom-pages/{id}', [CustomPagesController::class, 'update'])->name('custom_pages.update');
        Route::delete('custom-pages/{id}', [CustomPagesController::class, 'destroy'])->name('custom_pages.destroy');

        Route::get('site-menus', [SiteMenusController::class, 'index'])->name('site_menus.index');
        Route::get('site-menus/create', [SiteMenusController::class, 'create'])->name('site_menus.create');
        Route::post('site-menus', [SiteMenusController::class, 'store'])->name('site_menus.store');
        Route::get('site-menus/{id}/edit', [SiteMenusController::class, 'edit'])->name('site_menus.edit');
        Route::put('site-menus/{id}', [SiteMenusController::class, 'update'])->name('site_menus.update');
        Route::delete('site-menus/{id}', [SiteMenusController::class, 'destroy'])->name('site_menus.destroy');
        Route::get('footer-builder', [FooterBuilderController::class, 'index'])->name('footer_builder.index');
        Route::post('footer-builder', [FooterBuilderController::class, 'update'])->name('footer_builder.update');

        Route::get('payment-gateways', [PaymentGatewaysController::class, 'index'])->name('payment_gateways.index');
        Route::post('payment-gateways/{gateway}', [PaymentGatewaysController::class, 'update'])->name('payment_gateways.update');

        Route::get('sms-configurations', [SmsConfigurationsController::class, 'index'])->name('sms_config.index');
        Route::post('sms-configurations/{provider}', [SmsConfigurationsController::class, 'update'])->name('sms_config.update');
        Route::get('pusher-configurations', [PusherConfigurationsController::class, 'index'])->name('pusher_config.index');
        Route::post('pusher-configurations', [PusherConfigurationsController::class, 'update'])->name('pusher_config.update');
        Route::get('mail-configurations', [MailConfigurationsController::class, 'index'])->name('mail_config.index');
        Route::post('mail-configurations', [MailConfigurationsController::class, 'update'])->name('mail_config.update');
        Route::post('mail-configurations/test', [MailConfigurationsController::class, 'test'])->name('mail_config.test');

        Route::get('firebase-configurations', [FirebaseConfigurationsController::class, 'index'])->name('firebase_config.index');
        Route::post('firebase-configurations', [FirebaseConfigurationsController::class, 'update'])->name('firebase_config.update');
        Route::get('push-notifications', [FirebaseConfigurationsController::class, 'pushIndex'])->name('push_notifications.index');
        Route::post('push-notifications', [FirebaseConfigurationsController::class, 'sendPush'])->name('push_notifications.send');

        Route::get('addons', [AddonsController::class, 'index'])->name('addons.index');
        Route::post('addons/upload', [AddonsController::class, 'upload'])->name('addons.upload');
        Route::post('addons/{id}/toggle', [AddonsController::class, 'toggle'])->name('addons.toggle');
        Route::get('contact-us', [ContactUsController::class, 'index'])->name('contact_us.index');
        Route::post('contact-us', [ContactUsController::class, 'update'])->name('contact_us.update');

        Route::get('languages', [LanguagesController::class, 'index'])->name('languages.index');
        Route::post('languages', [LanguagesController::class, 'store'])->name('languages.store');
        Route::post('languages/{code}/default', [LanguagesController::class, 'setDefault'])->name('languages.default');
        Route::post('languages/{code}/delete', [LanguagesController::class, 'delete'])->name('languages.delete');

        Route::prefix('business-settings')->name('business_settings.')->group(function () {
            Route::get('general', [BusinessGeneralSettingsController::class, 'index'])->name('general');
            Route::post('general', [BusinessGeneralSettingsController::class, 'update'])->name('general.update');

            Route::get('setup', [BusinessSetupSettingsController::class, 'index'])->name('setup');
            Route::post('setup', [BusinessSetupSettingsController::class, 'update'])->name('setup.update');

            Route::get('verification', [BusinessVerificationSettingsController::class, 'index'])->name('verification');
            Route::post('verification', [BusinessVerificationSettingsController::class, 'update'])->name('verification.update');

            Route::get('ai-prompt', [BusinessAiPromptSettingsController::class, 'index'])->name('ai_prompt');
            Route::post('ai-prompt', [BusinessAiPromptSettingsController::class, 'update'])->name('ai_prompt.update');

            Route::get('currency', [BusinessCurrencySettingsController::class, 'index'])->name('currency.index');
            Route::get('currency/create', [BusinessCurrencySettingsController::class, 'create'])->name('currency.create');
            Route::post('currency', [BusinessCurrencySettingsController::class, 'store'])->name('currency.store');
            Route::get('currency/{id}/edit', [BusinessCurrencySettingsController::class, 'edit'])->name('currency.edit');
            Route::put('currency/{id}', [BusinessCurrencySettingsController::class, 'update'])->name('currency.update');
            Route::delete('currency/{id}', [BusinessCurrencySettingsController::class, 'destroy'])->name('currency.delete');

            Route::get('vat-tax', [BusinessVatTaxSettingsController::class, 'index'])->name('vat_tax');
            Route::post('vat-tax', [BusinessVatTaxSettingsController::class, 'store'])->name('vat_tax.store');
            Route::get('vat-tax/{id}/edit', [BusinessVatTaxSettingsController::class, 'edit'])->name('vat_tax.edit');
            Route::put('vat-tax/{id}', [BusinessVatTaxSettingsController::class, 'update'])->name('vat_tax.update');
            Route::delete('vat-tax/{id}', [BusinessVatTaxSettingsController::class, 'destroy'])->name('vat_tax.delete');

            Route::get('theme-colors', [BusinessThemeColorsSettingsController::class, 'index'])->name('theme_colors');
            Route::post('theme-colors', [BusinessThemeColorsSettingsController::class, 'update'])->name('theme_colors.update');
            Route::post('theme-colors/palette', [BusinessThemeColorsSettingsController::class, 'paletteStore'])->name('theme_colors.palette.store');
            Route::get('theme-colors/palette/{id}/edit', [BusinessThemeColorsSettingsController::class, 'paletteEdit'])->name('theme_colors.palette.edit');
            Route::put('theme-colors/palette/{id}', [BusinessThemeColorsSettingsController::class, 'paletteUpdate'])->name('theme_colors.palette.update');
            Route::delete('theme-colors/palette/{id}', [BusinessThemeColorsSettingsController::class, 'paletteDelete'])->name('theme_colors.palette.delete');

            Route::get('social-links', [BusinessSocialLinksSettingsController::class, 'index'])->name('social_links');
            Route::post('social-links', [BusinessSocialLinksSettingsController::class, 'store'])->name('social_links.store');
            Route::get('social-links/{id}/edit', [BusinessSocialLinksSettingsController::class, 'edit'])->name('social_links.edit');
            Route::put('social-links/{id}', [BusinessSocialLinksSettingsController::class, 'update'])->name('social_links.update');
            Route::delete('social-links/{id}', [BusinessSocialLinksSettingsController::class, 'destroy'])->name('social_links.delete');

            Route::get('ticket-issue-types', [BusinessTicketIssueTypesSettingsController::class, 'index'])->name('ticket_issue_types');
            Route::post('ticket-issue-types', [BusinessTicketIssueTypesSettingsController::class, 'store'])->name('ticket_issue_types.store');
            Route::get('ticket-issue-types/{id}/edit', [BusinessTicketIssueTypesSettingsController::class, 'edit'])->name('ticket_issue_types.edit');
            Route::put('ticket-issue-types/{id}', [BusinessTicketIssueTypesSettingsController::class, 'update'])->name('ticket_issue_types.update');
            Route::delete('ticket-issue-types/{id}', [BusinessTicketIssueTypesSettingsController::class, 'destroy'])->name('ticket_issue_types.delete');
        });

        Route::get('countries/get_data', [CountriesController::class, 'get_data'])->name('countries.get_data');
        Route::resource('countries', CountriesController::class);
    });
});

require __DIR__ . '/auth.php';
