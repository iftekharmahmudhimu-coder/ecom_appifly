<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UnitsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $columns = [
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'slug', 'name' => 'slug', 'th' => 'Slug'],
            ['data' => 'is_active', 'name' => 'is_active', 'searchable' => false, 'th' => 'Status'],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Actions']
        ];

        // If AJAX, return Yajra DataTables server-side JSON
        if (request()->ajax()) {
            $query = Unit::query()->select('units.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('is_active', function ($unit) {
                    return $unit->is_active ? '<span class="text-green-600">Active</span>' : '<span class="text-red-600">Inactive</span>';
                })
                ->addColumn('created_at', function ($unit) {
                    return $unit->created_at?->format('M d, Y');
                })
                ->addColumn('action', function ($unit) {
                    return '<div class="flex gap-2">
                        <button type="button" onclick="editUnit(' . $unit->id . ')" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i>Edit
                        </button>
                        <button type="button" onclick="deleteUnit(' . $unit->id . ', this)" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                            <i class="fas fa-trash"></i>Delete
                        </button>
                    </div>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('admin.units.index', [
            'title' => 'Units',
            'page_title' => 'Units Management',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Units']
            ],
            'columns' => $columns,
            'url' => route('admin.units.index'),
            'table_id' => 'units_table',
            'server_side' => true,
            'action_button' => ''
        ]);
    }

    /**
     * Get units data
     */
    public function get_data(Request $request)
    {
        $query = Unit::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $units = $query->latest()->paginate($request->get('per_page', 10));

        return response()->json($units);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.units.create', [
            'title' => 'Create Unit',
            'page_title' => 'Create Unit',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Units', 'url' => route('admin.units.index')],
                ['title' => 'Create']
            ],
            'form_title' => 'Add New Unit',
            'action' => route('admin.units.store'),
            'method' => 'POST'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:units,name',
            'slug' => 'string|unique:units,slug',
            'symbol' => 'nullable|string|unique:units,symbol',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $unit = Unit::create($validated);

        return redirect()->route('admin.units.show', $unit)
            ->with('success', 'Unit created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Unit $unit)
    {
        return view('admin.units.show', [
            'title' => $unit->name,
            'page_title' => 'Unit Details',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Units', 'url' => route('admin.units.index')],
                ['title' => $unit->name]
            ],
            'unit' => $unit
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Unit $unit)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($unit);
        }

        return view('admin.units.edit', [
            'title' => 'Edit Unit',
            'page_title' => 'Edit Unit',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Units', 'url' => route('admin.units.index')],
                ['title' => 'Edit']
            ],
            'form_title' => 'Edit Unit',
            'action' => route('admin.units.update', $unit),
            'method' => 'PUT',
            'unit' => $unit
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:units,name,' . $unit->id,
            'slug' => 'string|unique:units,slug,' . $unit->id,
            'symbol' => 'nullable|string|unique:units,symbol,' . $unit->id,
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $unit->update($validated);

        return redirect()->route('admin.units.index')
            ->with('success', 'Unit updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Unit $unit)
    {
        $unit->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Unit deleted successfully.']);
        }

        return redirect()->route('admin.units.index')
            ->with('success', 'Unit deleted successfully.');
    }
}

