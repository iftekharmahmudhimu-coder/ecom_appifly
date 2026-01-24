<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $columns = [
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'hex_code', 'name' => 'hex_code', 'th' => 'Hex Code'],
            ['data' => 'is_active', 'name' => 'is_active', 'searchable' => false, 'th' => 'Status'],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Actions']
        ];

        return view('admin.colors.index', [
            'title' => 'Colors',
            'page_title' => 'Colors Management',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Colors']
            ],
            'columns' => $columns,
            'url' => route('admin.colors.get_data'),
            'table_id' => 'colors_table',
            'action_button' => '<a href="' . route('admin.colors.create') . '" class="btn btn-sm btn-primary"><i class="fas fa-plus me-2"></i>Add Color</a>'
        ]);
    }

    /**
     * Get colors data
     */
    public function get_data(Request $request)
    {
        $query = Color::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $colors = $query->latest()->paginate($request->get('per_page', 10));

        return response()->json($colors);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.colors.create', [
            'title' => 'Create Color',
            'page_title' => 'Create Color',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Colors', 'url' => route('admin.colors.index')],
                ['title' => 'Create']
            ],
            'form_title' => 'Add New Color',
            'action' => route('admin.colors.store'),
            'method' => 'POST'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:colors,name',
            'slug' => 'string|unique:colors,slug',
            'hex_code' => 'nullable|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            'is_active' => 'boolean',
        ]);

        $color = Color::create($validated);

        return redirect()->route('admin.colors.show', $color)
            ->with('success', 'Color created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Color $color)
    {
        return view('admin.colors.show', [
            'title' => $color->name,
            'page_title' => 'Color Details',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Colors', 'url' => route('admin.colors.index')],
                ['title' => $color->name]
            ],
            'color' => $color
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Color $color)
    {
        return view('admin.colors.edit', [
            'title' => 'Edit Color',
            'page_title' => 'Edit Color',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Colors', 'url' => route('admin.colors.index')],
                ['title' => 'Edit']
            ],
            'form_title' => 'Edit Color',
            'action' => route('admin.colors.update', $color),
            'method' => 'PUT',
            'color' => $color
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Color $color)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:colors,name,' . $color->id,
            'slug' => 'string|unique:colors,slug,' . $color->id,
            'hex_code' => 'nullable|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            'is_active' => 'boolean',
        ]);

        $color->update($validated);

        return redirect()->route('admin.colors.show', $color)
            ->with('success', 'Color updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Color $color)
    {
        $color->delete();

        return redirect()->route('admin.colors.index')
            ->with('success', 'Color deleted successfully.');
    }
}
