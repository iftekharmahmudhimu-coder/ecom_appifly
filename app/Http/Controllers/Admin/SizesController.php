<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SizesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $columns = [
            ['data' => 'id', 'name' => 'id', 'th' => 'ID', 'width' => '5%'],
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'slug', 'name' => 'slug', 'th' => 'Slug'],
            ['data' => 'is_active', 'name' => 'is_active', 'searchable' => false, 'th' => 'Status', 'orderable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Actions', 'width' => '15%']
        ];

        if (request()->ajax()) {
            $query = Size::query()->select('sizes.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('is_active', function ($size) {
                    return $size->is_active
                        ? '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>'
                        : '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>';
                })
                ->addColumn('created_at', function ($size) {
                    return $size->created_at?->format('M d, Y');
                })
                ->addColumn('action', function ($size) {
                    return '<div class="flex gap-2">
                        <button type="button" onclick="editSize(' . $size->id . ')" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i>Edit
                        </button>
                        <button type="button" onclick="deleteSize(' . $size->id . ', this)" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                            <i class="fas fa-trash"></i>Delete
                        </button>
                    </div>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('admin.sizes.index', [
            'title' => 'Sizes',
            'page_title' => 'Sizes Management',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Sizes']
            ],
            'columns' => $columns,
            'url' => route('admin.sizes.index'),
            'table_id' => 'sizes_table',
            'server_side' => true,
            'action_button' => ''
        ]);
    }

    /**
     * Get sizes data
     */
    public function get_data(Request $request)
    {
        $query = Size::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $sizes = $query->latest()->paginate($request->get('per_page', 10));

        return response()->json($sizes);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sizes.create', [
            'title' => 'Create Size',
            'page_title' => 'Create Size',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Sizes', 'url' => route('admin.sizes.index')],
                ['title' => 'Create']
            ],
            'form_title' => 'Add New Size',
            'action' => route('admin.sizes.store'),
            'method' => 'POST'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:sizes,name',
            'slug' => 'string|unique:sizes,slug',
            'code' => 'nullable|string|unique:sizes,code',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $size = Size::create($validated);

        return redirect()->route('admin.sizes.show', $size)
            ->with('success', 'Size created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Size $size)
    {
        return view('admin.sizes.show', [
            'title' => $size->name,
            'page_title' => 'Size Details',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Sizes', 'url' => route('admin.sizes.index')],
                ['title' => $size->name]
            ],
            'size' => $size
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Size $size)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($size);
        }

        return view('admin.sizes.edit', [
            'title' => 'Edit Size',
            'page_title' => 'Edit Size',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Sizes', 'url' => route('admin.sizes.index')],
                ['title' => 'Edit']
            ],
            'form_title' => 'Edit Size',
            'action' => route('admin.sizes.update', $size),
            'method' => 'PUT',
            'size' => $size
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Size $size)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:sizes,name,' . $size->id,
            'slug' => 'string|unique:sizes,slug,' . $size->id,
            'code' => 'nullable|string|unique:sizes,code,' . $size->id,
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $size->update($validated);

        return redirect()->route('admin.sizes.index')
            ->with('success', 'Size updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Size $size)
    {
        $size->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Size deleted successfully.']);
        }

        return redirect()->route('admin.sizes.index')
            ->with('success', 'Size deleted successfully.');
    }
}
