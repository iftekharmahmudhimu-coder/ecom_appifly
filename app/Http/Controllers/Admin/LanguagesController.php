<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LanguagesController extends Controller
{
    use InteractsWithModuleSettings;

    public function index(Request $request)
    {
        $languages = collect($this->getSettingArray('module_languages', [
            ['title' => 'Arabic', 'name' => 'ar', 'default' => false],
            ['title' => 'Bangla', 'name' => 'bn', 'default' => false],
            ['title' => 'English', 'name' => 'en', 'default' => true],
        ]))->values();

        if ($request->ajax()) {
            return DataTables::of($languages)
                ->addColumn('is_default', fn ($row) => !empty($row['default']) ? 'Yes' : 'No')
                ->addColumn('action', function ($row) {
                    if (!empty($row['default'])) {
                        return '<span class="rounded bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600">Default</span>';
                    }

                    return '<div class="flex items-center gap-2"><form method="POST" action="' . route('admin.languages.default', $row['name']) . '">' . csrf_field() . '<button class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-check"></i><span>Set Default</span></button></form><form method="POST" action="' . route('admin.languages.delete', $row['name']) . '" onsubmit="return confirm(\'Delete this language?\')">' . csrf_field() . '<button class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"><i class="fas fa-trash"></i><span>Delete</span></button></form></div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.languages.index', [
            'title' => 'Languages',
            'page_title' => 'Languages',
            'table_id' => 'languages-table',
            'url' => route('admin.languages.index'),
            'columns' => [
                ['data' => 'title', 'name' => 'title', 'th' => 'Title'],
                ['data' => 'name', 'name' => 'name', 'th' => 'Code'],
                ['data' => 'is_default', 'name' => 'is_default', 'th' => 'Default'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false],
            ],
            'action_button' => '<button type="button" data-modal-trigger="language-create-modal" onclick="window.dispatchEvent(new CustomEvent(\'open-modal\', {detail: \'language-create-modal\'}))" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus-circle"></i><span>Add Language</span></button>',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:20'],
        ]);

        $languages = $this->getSettingArray('module_languages', []);
        $exists = collect($languages)->contains(fn (array $lang) => strtolower($lang['name'] ?? '') === strtolower($validated['name']));
        if ($exists) {
            return back()->with('error', 'Language code already exists.');
        }

        $languages[] = [
            'title' => $validated['title'],
            'name' => strtolower($validated['name']),
            'default' => false,
        ];

        $this->putSettingArray('module_languages', $languages, 'Languages');

        return back()->with('success', 'Language added successfully.');
    }

    public function setDefault(string $code): RedirectResponse
    {
        $code = strtolower($code);
        $languages = collect($this->getSettingArray('module_languages', []))
            ->map(function (array $lang) use ($code) {
                $lang['default'] = strtolower((string) ($lang['name'] ?? '')) === $code;
                return $lang;
            })->values()->all();

        $this->putSettingArray('module_languages', $languages, 'Languages');

        return back()->with('success', 'Default language updated.');
    }

    public function delete(string $code): RedirectResponse
    {
        $code = strtolower($code);
        $languages = collect($this->getSettingArray('module_languages', []))
            ->reject(fn (array $lang) => strtolower((string) ($lang['name'] ?? '')) === $code)
            ->values()->all();

        if (!collect($languages)->contains(fn (array $lang) => (bool) ($lang['default'] ?? false)) && !empty($languages)) {
            $languages[0]['default'] = true;
        }

        $this->putSettingArray('module_languages', $languages, 'Languages');

        return back()->with('success', 'Language removed successfully.');
    }
}

