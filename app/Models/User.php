<?php

namespace App\Models;

use App\Models\Seller;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'userid',
        'email',
        'password',
        'is_active',
        'is_superadmin',
        'is_superuser',
        'can_access_admin_panel',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_superadmin' => 'boolean',
            'is_superuser' => 'boolean',
            'can_access_admin_panel' => 'boolean',
        ];
    }

    /**
     * Get all menus this user has access to.
     */
    public function menus()
    {
        if ($this->is_superadmin) {
            // Superadmin can access all menus
            return Menu::query();
        }

        // Get menus through permissions assigned to this user's roles
        return Menu::whereHas('permissions', function ($query) {
            $query->whereIn('id', $this->getAllPermissions()->pluck('id'));
        })->orWhereHas('permissions', function ($query) {
            $query->whereIn('id', \Spatie\Permission\Models\Permission::whereIn('name', $this->getAllPermissions()->pluck('name'))->pluck('id'));
        });
    }

    /**
     * Check if user can access a specific menu.
     */
    public function canAccessMenu($menuId): bool
    {
        if ($this->is_superadmin) {
            return true;
        }

        $menu = Menu::find($menuId);
        if (!$menu) {
            return false;
        }

        // Check if user has any permission required by this menu
        return $menu->permissions->intersect($this->getAllPermissions())->count() > 0;
    }

    /**
     * Seller profile linked to this user.
     */
    public function seller()
    {
        return $this->hasOne(Seller::class);
    }

    public function addresses()
    {
        return $this->hasMany(CustomerAddress::class)->latest();
    }
}
