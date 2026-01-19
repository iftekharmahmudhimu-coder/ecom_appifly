<?php

namespace App\Providers;

use App\Services\MenuService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Share user menus with all views
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $view->with('userMenus', MenuService::getMenusForUser());
            }
        });
    }
}
