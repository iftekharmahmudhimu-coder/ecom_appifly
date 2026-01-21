<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller
{
    /**
     * Display a listing of the menus.
     */
    public function index()
    {
        // Gate::authorize('viewAny', Menu::class);

        $menus = Menu::with(['parent', 'permissions'])->get();

        return view('admin.menus.index', compact('menus'));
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
    public function getAccessibleMenus()
    {
        $user = auth()->user();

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
    public function attachPermissions(Request $request, Menu $menu)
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
    public function detachPermission(Menu $menu, Permission $permission)
    {
        Gate::authorize('update', $menu);

        $menu->permissions()->detach($permission);

        return redirect()->back()->with('success', 'Permission removed successfully.');
    }
}
