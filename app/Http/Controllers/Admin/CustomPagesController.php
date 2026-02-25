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
                ->addColumn('action', fn () => '<span class="text-slate-400">No action</span>')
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
}

