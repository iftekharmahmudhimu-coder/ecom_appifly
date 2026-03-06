<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class CustomPagesController extends Controller
{
    use InteractsWithModuleSettings;

    public function index(Request $request)
    {
        $pages = collect($this->getSettingArray('module_custom_pages', []))->values();

        if ($request->ajax()) {
            return DataTables::of($pages)
                ->addColumn('action', function ($row) {
                    $id = (int) data_get($row, 'id');
                    $editUrl = route('admin.custom_pages.edit', $id);
                    $deleteUrl = route('admin.custom_pages.destroy', $id);

                    return '<div class="flex items-center gap-2">'
                        . '<a href="' . $editUrl . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>'
                        . '<form method="POST" action="' . $deleteUrl . '" onsubmit="return confirm(\'Delete this page?\')" class="inline-block">'
                        . csrf_field()
                        . method_field('DELETE')
                        . '<button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"><i class="fas fa-trash"></i><span>Delete</span></button>'
                        . '</form>'
                        . '</div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.custom_pages.index', [
            'title' => 'All Pages',
            'page_title' => 'All Pages',
            'table_id' => 'custom-pages-table',
            'url' => route('admin.custom_pages.index'),
            'columns' => [
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'url', 'name' => 'url', 'th' => 'URL'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false],
            ],
            'action_button' => '<a href="' . route('admin.custom_pages.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus-circle"></i><span>Add Page</span></a>',
        ]);
    }

    public function create()
    {
        return view('admin.custom_pages.create');
    }

    public function edit(int $id)
    {
        $page = collect($this->getSettingArray('module_custom_pages', []))
            ->firstWhere('id', $id);

        abort_if(!$page, 404);

        return view('admin.custom_pages.edit', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'content' => ['nullable', 'string'],
        ]);

        $pages = $this->getSettingArray('module_custom_pages', []);
        $validated['id'] = (int) collect($pages)->max('id') + 1;
        $validated['url'] = Str::slug($validated['name']);
        $pages[] = Arr::only($validated, ['id', 'name', 'url', 'content']);

        $this->putSettingArray('module_custom_pages', $pages, 'Custom pages');

        return redirect()->route('admin.custom_pages.index')->with('success', 'Page created successfully.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'content' => ['nullable', 'string'],
        ]);

        $pages = collect($this->getSettingArray('module_custom_pages', []));
        $index = $pages->search(fn (array $page) => (int) ($page['id'] ?? 0) === $id);
        abort_if($index === false, 404);

        $updated = $pages->get($index);
        $updated['name'] = $validated['name'];
        $updated['content'] = $validated['content'] ?? null;
        $updated['url'] = Str::slug($validated['name']);

        $pages->put($index, Arr::only($updated, ['id', 'name', 'url', 'content']));

        $this->putSettingArray('module_custom_pages', $pages->values()->all(), 'Custom pages');

        // Sync menu links that are tied to this page.
        $menus = collect($this->getSettingArray('module_menu_items', []))
            ->map(function (array $menu) use ($id, $updated) {
                if ((int) ($menu['page_id'] ?? 0) === $id) {
                    $menu['page'] = '/' . ltrim((string) ($updated['url'] ?? ''), '/');
                }

                return $menu;
            })
            ->values()
            ->all();

        $this->putSettingArray('module_menu_items', $menus, 'Menu items');

        return redirect()->route('admin.custom_pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $pages = collect($this->getSettingArray('module_custom_pages', []))
            ->reject(fn (array $page) => (int) ($page['id'] ?? 0) === $id)
            ->values()
            ->all();

        $this->putSettingArray('module_custom_pages', $pages, 'Custom pages');

        // Also cleanup menu items that were linked to this page.
        $menus = collect($this->getSettingArray('module_menu_items', []))
            ->map(function (array $menu) use ($id) {
                if ((int) ($menu['page_id'] ?? 0) === $id) {
                    $menu['page_id'] = null;
                    $menu['link_type'] = 'custom';
                    $menu['page'] = '#';
                }

                return $menu;
            })
            ->values()
            ->all();

        $this->putSettingArray('module_menu_items', $menus, 'Menu items');

        return redirect()->route('admin.custom_pages.index')->with('success', 'Page deleted successfully.');
    }
}

