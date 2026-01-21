<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\MenuService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{
    /**
     * Display a listing of menus.
     */
    public function index()
    {
        return view('admin.menus.index');
    }

    /**
     * Get menus data for DataTable
     */
    public function getData()
    {
        $menus = Menu::with('permissions')->latest();

        return DataTables::of($menus)
            ->addIndexColumn()
            ->addColumn('name', function (Menu $menu) {
                $icon = $menu->icon ? '<i class="' . htmlspecialchars($menu->icon) . ' mr-2"></i>' : '';
                return $icon . '<strong>' . htmlspecialchars($menu->name) . '</strong>';
            })
            ->addColumn('route_or_url', function (Menu $menu) {
                if ($menu->route) {
                    return '<code class="bg-gray-100 px-2 py-1 rounded text-xs">' . htmlspecialchars($menu->route) . '</code>';
                } elseif ($menu->url) {
                    return '<a href="' . htmlspecialchars($menu->url) . '" class="text-blue-600 hover:text-blue-900 text-xs">' . htmlspecialchars($menu->url) . '</a>';
                }
                return '<span class="text-gray-500 text-xs">-</span>';
            })
            ->addColumn('permissions', function (Menu $menu) {
                if ($menu->permissions->count() > 0) {
                    $badges = $menu->permissions->map(fn($p) => '<span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs mr-1">' . htmlspecialchars($p->name) . '</span>')->toArray();
                    return implode('', $badges);
                }
                return '<span class="text-gray-500 text-xs">No restrictions</span>';
            })
            ->addColumn('status', function (Menu $menu) {
                $statusColor = $menu->is_active
                    ? 'bg-green-100 text-green-800'
                    : 'bg-red-100 text-red-800';
                $statusText = $menu->is_active ? 'Active' : 'Inactive';
                return '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' . $statusColor . '">' . $statusText . '</span>';
            })
            ->addColumn('action', function (Menu $menu) {
                $editBtn = '<a href="' . route('admin.menus.edit', $menu) . '" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">Edit</a>';
                $deleteBtn = '<button type="button" onclick="deleteMenu(' . $menu->id . ')" class="text-red-600 hover:text-red-900 font-medium text-sm ml-3">Delete</button>';
                return $editBtn . $deleteBtn;
            })
            ->rawColumns(['name', 'route_or_url', 'permissions', 'status', 'action'])
            ->make(true);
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
