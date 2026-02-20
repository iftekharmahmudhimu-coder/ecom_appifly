<?php

namespace App\Services;

use App\Models\Menu;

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

        $menus = Menu::parents()
            ->active()
            ->with(['permissions', 'childrenRecursive'])
            ->get()
            ->map(function ($menu) use ($user) {
                return self::buildMenuTree($menu, $user);
            })
            ->filter()
            ->values();

        return $menus;
    }

    /**
     * Build recursive menu tree with permission checks.
     */
    private static function buildMenuTree($menu, $user)
    {
        $children = $menu->children
            ->filter(function ($child) {
                return (bool) $child->is_active;
            })
            ->sortBy('order')
            ->map(function ($child) use ($user) {
                return self::buildMenuTree($child, $user);
            })
            ->filter()
            ->values();

        $canView = $menu->canView($user);
        if (!$canView && $children->isEmpty()) {
            return null;
        }

        return [
            'id' => $menu->id,
            'name' => $menu->name,
            'icon' => $menu->icon,
            'url' => $menu->getUrl(),
            'is_active' => $menu->isActive(),
            'children' => $children,
        ];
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
