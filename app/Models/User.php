<?php

namespace App\Models;

use App\Models\Order;
use App\Models\Seller;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected string $guard_name = 'web';

    protected $fillable = [
        'name',
        'userid',
        'email',
        'phone',
        'customer_type',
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

        if ($menu->permissions->isEmpty()) {
            return true;
        }

        return $this->hasAnyPermissionSafe($menu->permissions->pluck('name')->all());
    }

    /**
     * Safe permission check that never throws PermissionDoesNotExist.
     */
    public function hasPermissionSafe(string $permission): bool
    {
        if ($this->is_superadmin || $this->is_superuser) {
            return true;
        }

        if (!Permission::where('name', $permission)->where('guard_name', $this->permissionGuardName())->exists()) {
            return false;
        }

        return $this->hasPermissionTo($permission);
    }

    /**
     * Safe any-permission check that ignores missing permission names.
     */
    public function hasAnyPermissionSafe(array $permissions): bool
    {
        if ($this->is_superadmin || $this->is_superuser) {
            return true;
        }

        $permissions = array_values(array_unique(array_filter($permissions)));
        if (empty($permissions)) {
            return false;
        }

        $existing = Permission::query()
            ->where('guard_name', $this->permissionGuardName())
            ->whereIn('name', $permissions)
            ->pluck('name')
            ->all();

        if (empty($existing)) {
            return false;
        }

        return $this->hasAnyPermission($existing);
    }

    /**
     * Resolve permission guard used by Spatie.
     */
    public function permissionGuardName(): string
    {
        return (string) ($this->guard_name ?? config('auth.defaults.guard', 'web'));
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

    public function orders()
    {
        return $this->hasMany(Order::class)->latest();
    }
}

