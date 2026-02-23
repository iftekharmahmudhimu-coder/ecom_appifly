<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    private function canManage(User $user, array $permissions): bool
    {
        return $user->hasAnyPermissionSafe($permissions)
            || (bool) ($user->is_superadmin ?? false)
            || (bool) ($user->is_superuser ?? false);
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $this->canManage($user, ['menu.manage_menus', 'menu.view_menus']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Menu $menu): bool
    {
        return $this->canManage($user, ['menu.manage_menus', 'menu.view_menus']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->canManage($user, ['menu.manage_menus', 'menu.create_menus']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Menu $menu): bool
    {
        return $this->canManage($user, ['menu.manage_menus', 'menu.edit_menus']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Menu $menu): bool
    {
        return $this->canManage($user, ['menu.manage_menus', 'menu.delete_menus']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Menu $menu): bool
    {
        return $this->canManage($user, ['menu.manage_menus']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Menu $menu): bool
    {
        return $this->canManage($user, ['menu.manage_menus']);
    }
}
