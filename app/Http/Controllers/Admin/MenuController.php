<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\MenuService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller
{
    /**
     * Display a listing of menus.
     */
    public function index()
    {
        $menus = Menu::parents()->with('children', 'permissions')->paginate(15);
        return view('admin.menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new menu.
     */
    public function create()
    {
        $parentMenus = Menu::parents()->where('is_active', true)->get();
        $permissions = Permission::all();
        return view('admin.menus.create', compact('parentMenus', 'permissions'));
    }

    /**
     * Store a newly created menu in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:menus'],
            'icon' => ['nullable', 'string', 'max:50'],
            'route' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'url'],
            'parent_id' => ['nullable', 'exists:menus,id'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        try {
            $validated['is_active'] = $validated['is_active'] ?? true;
            $validated['order'] = $validated['order'] ?? 0;

            $menu = Menu::create($validated);

            if (!empty($validated['permissions'])) {
                $menu->permissions()->sync($validated['permissions']);
            }

            MenuService::rebuildCache();

            return redirect()->route('admin.menus.index')
                ->with('success', 'Menu created successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create menu: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified menu.
     */
    public function edit(Menu $menu)
    {
        $parentMenus = Menu::where('id', '!=', $menu->id)
            ->whereNull('parent_id')
            ->where('is_active', true)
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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:menus,name,' . $menu->id],
            'icon' => ['nullable', 'string', 'max:50'],
            'route' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'url'],
            'parent_id' => ['nullable', 'exists:menus,id'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        try {
            $validated['is_active'] = $validated['is_active'] ?? true;

            $menu->update($validated);

            if (isset($validated['permissions'])) {
                $menu->permissions()->sync($validated['permissions']);
            }

            MenuService::rebuildCache();

            return redirect()->route('admin.menus.index')
                ->with('success', 'Menu updated successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update menu: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified menu from storage.
     */
    public function destroy(Menu $menu)
    {
        try {
            $menu->delete();
            MenuService::rebuildCache();

            return redirect()->route('admin.menus.index')
                ->with('success', 'Menu deleted successfully');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete menu: ' . $e->getMessage());
        }
    }

    /**
     * Get menus for current user (API endpoint)
     */
    public function getMenus()
    {
        $menus = MenuService::getMenusForUser();
        return response()->json($menus);
    }
}
