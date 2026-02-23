<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'route',
        'url',
        'parent_id',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the parent menu item.
     */
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * Get all child menu items.
     */
    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    /**
     * Get all child menu items recursively.
     */
    public function childrenRecursive()
    {
        return $this->children()->with(['permissions', 'childrenRecursive.permissions']);
    }

    /**
     * Get all permissions for this menu.
     */
    public function permissions()
    {
        return $this->belongsToMany(
            \Spatie\Permission\Models\Permission::class,
            'menu_has_permissions',
            'menu_id',
            'permission_id'
        );
    }

    /**
     * Get all parent menus recursively.
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id')->orderBy('order');
    }

    /**
     * Scope for active menus only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if user has permission to view this menu.
     */
    public function canView($user)
    {
        if (!$user) {
            return false;
        }

        if ($user->is_superadmin || $user->is_superuser) {
            return true;
        }

        if ($this->permissions->isEmpty()) {
            return true; // No permission required
        }

        return $user->hasAnyPermissionSafe($this->permissions->pluck('name')->all());
    }

    /**
     * Get URL for the menu item.
     */
    public function getUrl()
    {
        if ($this->route) {
            if (!\Route::has($this->route)) {
                return $this->url ?: '#';
            }
            return route($this->route);
        }
        return $this->url ?: '#';
    }

    /**
     * Check if menu is currently active
     */
    public function isActive()
    {
        if (!$this->route) {
            return false;
        }

        if (!\Route::has($this->route)) {
            return false;
        }

        return request()->routeIs($this->route . '*') ||
            request()->routeIs($this->route);
    }
}
