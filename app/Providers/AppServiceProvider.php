<?php

namespace App\Providers;

use App\Models\Menu;
use App\Policies\MenuPolicy;
use App\Policies\RolePolicy;
use App\Services\MenuService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(Menu::class, MenuPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);

        // Share user menus with all views
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $view->with('userMenus', MenuService::getMenusForUser());
            }
        });
    }
}
