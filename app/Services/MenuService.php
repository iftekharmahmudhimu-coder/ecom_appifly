<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Collection;

class MenuService
{
    /**
     * Get menu items for authenticated user
     */
    public static function getMenusForUser($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        if (!$user) {
            return collect();
        }

        return Menu::parents()
            ->active()
            ->get()
            ->filter(function ($menu) use ($user) {
                return $menu->canView($user);
            })
            ->map(function ($menu) use ($user) {
                return [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'icon' => $menu->icon,
                    'url' => $menu->getUrl(),
                    'is_active' => $menu->isActive(),
                    'children' => self::getChildMenus($menu, $user),
                ];
            });
    }

    /**
     * Get child menu items
     */
    private static function getChildMenus($parentMenu, $user)
    {
        return $parentMenu->children()
            ->active()
            ->get()
            ->filter(function ($menu) use ($user) {
                return $menu->canView($user);
            })
            ->map(function ($menu) use ($user) {
                return [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'icon' => $menu->icon,
                    'url' => $menu->getUrl(),
                    'is_active' => $menu->isActive(),
                ];
            })
            ->values();
    }

    /**
     * Check if menu route is active
     */
    public static function isMenuActive($route)
    {
        if (!$route) {
            return false;
        }

        return request()->routeIs($route . '*') ||
            request()->routeIs($route);
    }

    /**
     * Get all available permissions for a role
     */
    public static function getPermissionsForRole($role)
    {
        return $role->permissions()
            ->pluck('name')
            ->toArray();
    }

    /**
     * Rebuild menu cache (call after menu/permission changes)
     */
    public static function rebuildCache()
    {
        \Cache::forget('menus_' . auth()->id());
        return true;
    }
}
