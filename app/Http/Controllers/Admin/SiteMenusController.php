<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SiteMenusController extends Controller
{
    use InteractsWithModuleSettings;

    public function index(Request $request)
    {
        $menus = collect($this->getSettingArray('module_menu_items', []))->values();
        $pages = collect($this->getSettingArray('module_custom_pages', []))
            ->keyBy('id');

        if ($request->ajax()) {
            return DataTables::of($menus)
                ->addColumn('page', function ($row) use ($pages) {
                    $pageId = (int) data_get($row, 'page_id');
                    $pageUrl = (string) data_get($row, 'page', '#');

                    if ($pageId > 0 && $pages->has($pageId)) {
                        return $pages[$pageId]['name'] . ' (' . $pageUrl . ')';
                    }

                    return $pageUrl;
                })
                ->addColumn('status', fn ($row) => (bool) data_get($row, 'is_active', false) ? 'Active' : 'Inactive')
                ->addColumn('action', function ($row) {
                    $id = (int) data_get($row, 'id');
                    $editUrl = route('admin.site_menus.edit', $id);
                    $deleteUrl = route('admin.site_menus.destroy', $id);

                    return '<div class="flex items-center gap-2">'
                        . '<a href="' . $editUrl . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>'
                        . '<form method="POST" action="' . $deleteUrl . '" onsubmit="return confirm(\'Delete this menu item?\')" class="inline-block">'
                        . csrf_field()
                        . method_field('DELETE')
                        . '<button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"><i class="fas fa-trash"></i><span>Delete</span></button>'
                        . '</form>'
                        . '</div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.site_menus.index', [
            'title' => 'Menu Builder',
            'page_title' => 'Menu Builder',
            'table_id' => 'site-menus-table',
            'url' => route('admin.site_menus.index'),
            'columns' => [
                ['data' => 'label', 'name' => 'label', 'th' => 'Label'],
                ['data' => 'page', 'name' => 'page', 'th' => 'Link'],
                ['data' => 'target', 'name' => 'target', 'th' => 'Open In'],
                ['data' => 'status', 'name' => 'status', 'th' => 'Status'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false],
            ],
            'action_button' => '<a href="' . route('admin.site_menus.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus-circle"></i><span>Add Menu</span></a>',
        ]);
    }

    public function create()
    {
        $pages = collect($this->getSettingArray('module_custom_pages', []))->values();

        return view('admin.site_menus.create', compact('pages'));
    }

    public function edit(int $id)
    {
        $menu = collect($this->getSettingArray('module_menu_items', []))
            ->firstWhere('id', $id);

        abort_if(!$menu, 404);

        $pages = collect($this->getSettingArray('module_custom_pages', []))->values();

        return view('admin.site_menus.edit', compact('menu', 'pages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'target' => ['required', 'in:_self,_blank'],
            'page_id' => ['nullable', 'integer'],
            'custom_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['page_id']) && empty($validated['custom_url'])) {
            return back()->withErrors(['page_id' => 'Select a page or provide a custom URL.'])->withInput();
        }

        $resolved = $this->resolveMenuLink($validated['page_id'] ?? null, $validated['custom_url'] ?? null);

        $menus = $this->getSettingArray('module_menu_items', []);
        $menus[] = [
            'id' => (int) collect($menus)->max('id') + 1,
            'label' => $validated['label'],
            'target' => $validated['target'],
            'link_type' => $resolved['link_type'],
            'page_id' => $resolved['page_id'],
            'page' => $resolved['page'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];

        $this->putSettingArray('module_menu_items', $menus, 'Menu items');

        return redirect()->route('admin.site_menus.index')->with('success', 'Menu item added successfully.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'target' => ['required', 'in:_self,_blank'],
            'page_id' => ['nullable', 'integer'],
            'custom_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['page_id']) && empty($validated['custom_url'])) {
            return back()->withErrors(['page_id' => 'Select a page or provide a custom URL.'])->withInput();
        }

        $resolved = $this->resolveMenuLink($validated['page_id'] ?? null, $validated['custom_url'] ?? null);

        $menus = collect($this->getSettingArray('module_menu_items', []));
        $index = $menus->search(fn (array $menu) => (int) ($menu['id'] ?? 0) === $id);
        abort_if($index === false, 404);

        $current = $menus->get($index);
        $current['label'] = $validated['label'];
        $current['target'] = $validated['target'];
        $current['link_type'] = $resolved['link_type'];
        $current['page_id'] = $resolved['page_id'];
        $current['page'] = $resolved['page'];
        $current['is_active'] = (bool) ($validated['is_active'] ?? false);

        $menus->put($index, $current);
        $this->putSettingArray('module_menu_items', $menus->values()->all(), 'Menu items');

        return redirect()->route('admin.site_menus.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $menus = collect($this->getSettingArray('module_menu_items', []))
            ->reject(fn (array $menu) => (int) ($menu['id'] ?? 0) === $id)
            ->values()
            ->all();

        $this->putSettingArray('module_menu_items', $menus, 'Menu items');

        return redirect()->route('admin.site_menus.index')->with('success', 'Menu item deleted successfully.');
    }

    private function resolveMenuLink(?int $pageId, ?string $customUrl): array
    {
        $customUrl = $customUrl ? trim($customUrl) : null;

        if ($customUrl) {
            return [
                'link_type' => 'custom',
                'page_id' => null,
                'page' => $customUrl,
            ];
        }

        $pages = collect($this->getSettingArray('module_custom_pages', []));
        $matchedPage = $pages->first(fn (array $page) => (int) ($page['id'] ?? 0) === (int) $pageId);

        if ($matchedPage) {
            return [
                'link_type' => 'page',
                'page_id' => (int) $matchedPage['id'],
                'page' => '/' . ltrim((string) ($matchedPage['url'] ?? ''), '/'),
            ];
        }

        return [
            'link_type' => 'custom',
            'page_id' => null,
            'page' => '#',
        ];
    }
}

