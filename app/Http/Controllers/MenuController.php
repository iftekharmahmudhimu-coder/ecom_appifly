<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{
    /**
     * Display a listing of the menus.
     */
    public function index()
    {
        // Gate::authorize('viewAny', Menu::class);

        // If AJAX, return DataTables JSON
        if (request()->ajax()) {
            return $this->get_data();
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name'],
            ['data' => 'icon', 'name' => 'icon'],
            ['data' => 'permissions', 'name' => 'permissions', 'orderable' => false, 'searchable' => false],
            ['data' => 'status', 'name' => 'status', 'orderable' => false, 'searchable' => false],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.menus.index', [
            'columns' => $columns,
            'url' => route('admin.menus.index'),
            'table_id' => 'menusTable',
            'server_side' => true,
        ]);
    }

    /**
     * Get menus data for DataTable
     */
    public function get_data()
    {
        $menus = Menu::with(['parent', 'permissions'])->latest();

        return DataTables::of($menus)
            ->addIndexColumn()
            ->addColumn('name', function (Menu $menu) {
                return $menu->name;
            })
            ->addColumn('icon', function (Menu $menu) {
                return $menu->icon ?? '-';
            })
            ->addColumn('permissions', function (Menu $menu) {
                return $menu->permissions->count();
            })
            ->addColumn('status', function (Menu $menu) {
                $status_color = $menu->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $status_text = $menu->is_active ? 'Active' : 'Inactive';
                return '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' . $status_color . '">' . $status_text . '</span>';
            })
            ->addColumn('action', function (Menu $menu) {
                $view_btn = '<a href="' . route('admin.menus.show', $menu) . '" class="text-blue-600 hover:text-blue-900 font-medium text-sm">View</a>';
                $edit_btn = '<a href="' . route('admin.menus.edit', $menu) . '" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm ml-3">Edit</a>';
                $delete_btn = '<button type="button" onclick="deleteMenu(' . $menu->id . ')" class="text-red-600 hover:text-red-900 font-medium text-sm ml-3">Delete</button>';
                return $view_btn . $edit_btn . $delete_btn;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new menu.
     */
    public function create()
    {
        // Gate::authorize('create', Menu::class);

        $parentMenus = Menu::whereNull('parent_id')->where('is_active', true)->get();
        $permissions = Permission::all();

        return view('admin.menus.create', compact('parentMenus', 'permissions'));
    }

    /**
     * Store a newly created menu in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Menu::class);

        $validated = $request->validate([
            'name' => 'required|string|unique:menus|max:255',
            'icon' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $menu = Menu::create($validated);

        if (!empty($validated['permissions'])) {
            $menu->permissions()->sync($validated['permissions']);
        }

        return redirect()->route('admin.menus.show', $menu)
            ->with('success', 'Menu created successfully.');
    }

    /**
     * Display the specified menu.
     */
    public function show(Menu $menu)
    {
        Gate::authorize('viewAny', Menu::class);

        $menu->load(['parent', 'children', 'permissions']);

        return view('admin.menus.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified menu.
     */
    public function edit(Menu $menu)
    {
        Gate::authorize('update', $menu);

        $parentMenus = Menu::whereNull('parent_id')
            ->where('is_active', true)
            ->where('id', '!=', $menu->id)
            ->get();
        $permissions = Permission::all();
        $selectedPermissions = $menu->permissions->pluck('id')->toArray();

        return view('admin.menus.edit', compact('menu', 'parentMenus', 'permissions', 'selectedPermissions'));
    }

    /**
     * Update the specified menu in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        Gate::authorize('update', $menu);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:menus,name,' . $menu->id,
            'icon' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $menu->update($validated);

        if (isset($validated['permissions'])) {
            $menu->permissions()->sync($validated['permissions']);
        }

        return redirect()->route('admin.menus.show', $menu)
            ->with('success', 'Menu updated successfully.');
    }

    /**
     * Remove the specified menu from storage.
     */
    public function destroy(Menu $menu)
    {
        Gate::authorize('delete', $menu);

        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu deleted successfully.');
    }

    /**
     * Get accessible menus for the current user.
     */
    public function get_accessible_menus()
    {
        $user = Auth::user();

        if ($user->is_superadmin) {
            $menus = Menu::with('children')->whereNull('parent_id')->where('is_active', true)->get();
        } else {
            $menus = Menu::with('children')
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->get()
                ->filter(function ($menu) use ($user) {
                    return $menu->canView($user);
                });
        }

        return response()->json(['menus' => $menus]);
    }

    /**
     * Attach permissions to a menu.
     */
    public function attach_permissions(Request $request, Menu $menu)
    {
        Gate::authorize('update', $menu);

        $validated = $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $menu->permissions()->sync($validated['permissions']);

        return redirect()->back()->with('success', 'Permissions updated successfully.');
    }

    /**
     * Detach permission from a menu.
     */
    public function detach_permission(Menu $menu, Permission $permission)
    {
        Gate::authorize('update', $menu);

        $menu->permissions()->detach($permission);

        return redirect()->back()->with('success', 'Permission removed successfully.');
    }
}
