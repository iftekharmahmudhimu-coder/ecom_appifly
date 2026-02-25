<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;

class PermissionsController extends Controller
{
    protected $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    /**
     * Display all permissions
     */
    public function index()
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        $groupedPermissions = $this->permissionService->getPermissionsGrouped();

        // If AJAX, return DataTables JSON
        if (request()->ajax()) {
            return $this->get_data();
        }

        return view('admin.permissions.index', compact('groupedPermissions'));
    }

    /**
     * Get permissions data for DataTable
     */
    public function get_data()
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        $permissions = Permission::query();

        return DataTables::of($permissions)
            ->addIndexColumn()
            ->addColumn('name', function (Permission $permission) {
                return '<code class="bg-gray-100 px-2 py-1 rounded">' . htmlspecialchars($permission->name) . '</code>';
            })
            ->addColumn('description', function (Permission $permission) {
                return htmlspecialchars($permission->description ?? 'No description');
            })
            ->addColumn('resource', function (Permission $permission) {
                if (str_starts_with($permission->name, 'menu.')) {
                    $resource = 'menu access';
                } elseif (str_starts_with($permission->name, 'controller.')) {
                    $parts = explode('.', $permission->name);
                    $resource = ($parts[1] ?? 'controller') . ' controller';
                } else {
                    $parts = explode('_', $permission->name);
                    $resource = implode(' ', array_slice($parts, 1));
                }
                return '<span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium">' . ucfirst($resource) . '</span>';
            })
            ->addColumn('status', function (Permission $permission) {
                return '<span class="bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-medium">Active</span>';
            })
            ->rawColumns(['name', 'resource', 'status'])
            ->make(true);
    }

    /**
     * Show roles with their permissions
     */
    public function roles()
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        $roles = Role::with('permissions')->paginate(10);
        $allPermissions = Permission::all();

        return view('admin.permissions.roles', compact('roles', 'allPermissions'));
    }

    /**
     * Show permission assignment form for a specific role
     */
    public function edit_role_permissions(Role $role)
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        $groupedPermissions = $this->permissionService->getPermissionsGrouped();
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('admin.permissions.edit-role', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    /**
     * Update role permissions
     */
    public function update_role_permissions(Request $request, Role $role)
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        $validated = $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $permissionIds = collect($validated['permissions'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->values();

        $permissions = Permission::query()
            ->where('guard_name', $role->guard_name)
            ->whereIn('id', $permissionIds)
            ->get();

        $role->syncPermissions($permissions);

        return redirect()->route('admin.permissions.roles')
            ->with('success', "Permissions for role '{$role->name}' updated successfully");
    }

    /**
     * Refresh permissions from controllers
     */
    public function refresh()
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        try {
            $this->permissionService->syncPermissionsToDatabase();

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Permissions refreshed successfully from all controllers');
        } catch (\Exception $e) {
            return redirect()->route('admin.permissions.index')
                ->with('error', 'Error refreshing permissions: ' . $e->getMessage());
        }
    }

    /**
     * Scan and display available controller methods
     */
    public function scan()
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        $availablePermissions = $this->permissionService->extractPermissionsFromControllers();
        $existingPermissions = Permission::pluck('name')->toArray();

        $newPermissions = array_diff_key($availablePermissions, array_flip($existingPermissions));
        $obsoletePermissions = array_diff($existingPermissions, array_keys($availablePermissions));

        return view('admin.permissions.scan', compact(
            'availablePermissions',
            'existingPermissions',
            'newPermissions',
            'obsoletePermissions'
        ));
    }

    /**
     * Get permissions grouped by resource (API endpoint)
     */
    public function get_grouped()
    {
        // if (!auth()->user()->hasRole('admin')) {
        //     abort(403, 'Unauthorized');
        // }

        return response()->json($this->permissionService->getPermissionsGrouped());
    }
}

