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

        if ($request->ajax()) {
            return DataTables::of($menus)
                ->addColumn('status', fn ($row) => !empty($row['is_active']) ? 'Active' : 'Inactive')
                ->addColumn('action', fn () => '<span class="text-slate-400">No action</span>')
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
            'action_button' => '<button type="button" data-modal-trigger="menu-create-modal" onclick="window.dispatchEvent(new CustomEvent(\'open-modal\', {detail: \'menu-create-modal\'}))" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus-circle"></i><span>Add Menu</span></button>',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'target' => ['required', 'in:_self,_blank'],
            'page' => ['nullable', 'string', 'max:180'],
            'custom_url' => ['nullable', 'url'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $menus = $this->getSettingArray('module_menu_items', []);
        $menus[] = [
            'id' => (int) collect($menus)->max('id') + 1,
            'label' => $validated['label'],
            'target' => $validated['target'],
            'page' => $validated['custom_url'] ?: ($validated['page'] ?: '#'),
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];

        $this->putSettingArray('module_menu_items', $menus, 'Menu items');

        return back()->with('success', 'Menu item added successfully.');
    }
}

