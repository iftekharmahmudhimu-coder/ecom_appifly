<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BrandsController extends Controller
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

        if (request()->ajax()) {
            $query = Brand::query()->select('brands.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('is_active', function ($brand) {
                    return $brand->is_active ? '<span class="text-green-600">Active</span>' : '<span class="text-red-600">Inactive</span>';
                })
                ->addColumn('created_at', function ($brand) {
                    return $brand->created_at?->format('M d, Y');
                })
                ->addColumn('action', function ($brand) {
                    $show = route('admin.brands.show', $brand->id);
                    $edit = route('admin.brands.edit', $brand->id);
                    return '<a href="' . $show . '" class="text-indigo-600">View</a> | <a href="' . $edit . '" class="text-blue-600">Edit</a>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('admin.brands.index', [
            'title' => 'Brands',
            'page_title' => 'Brands Management',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Brands']
            ],
            'columns' => $columns,
            'url' => route('admin.brands.index'),
            'table_id' => 'brands_table',
            'server_side' => true,
            'action_button' => '<a href="' . route('admin.brands.create') . '" class="btn btn-sm btn-primary"><i class="fas fa-plus me-2"></i>Add Brand</a>'
        ]);
    }

    /**
     * Get brands data
     */
    public function get_data(Request $request)
    {
        $query = Brand::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $brands = $query->latest()->paginate($request->get('per_page', 10));

        return response()->json($brands);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brands.create', [
            'title' => 'Create Brand',
            'page_title' => 'Create Brand',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Brands', 'url' => route('admin.brands.index')],
                ['title' => 'Create']
            ],
            'form_title' => 'Add New Brand',
            'action' => route('admin.brands.store'),
            'method' => 'POST'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:brands,name',
            'slug' => 'string|unique:brands,slug',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $brand = Brand::create($validated);

        return redirect()->route('admin.brands.show', $brand)
            ->with('success', 'Brand created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        return view('admin.brands.show', [
            'title' => $brand->name,
            'page_title' => 'Brand Details',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Brands', 'url' => route('admin.brands.index')],
                ['title' => $brand->name]
            ],
            'brand' => $brand
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', [
            'title' => 'Edit Brand',
            'page_title' => 'Edit Brand',
            'breadcrumb' => [
                ['title' => 'Settings'],
                ['title' => 'Brands', 'url' => route('admin.brands.index')],
                ['title' => 'Edit']
            ],
            'form_title' => 'Edit Brand',
            'action' => route('admin.brands.update', $brand),
            'method' => 'PUT',
            'brand' => $brand
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:brands,name,' . $brand->id,
            'slug' => 'string|unique:brands,slug,' . $brand->id,
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $brand->update($validated);

        return redirect()->route('admin.brands.show', $brand)
            ->with('success', 'Brand updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()->route('admin.brands.index')
            ->with('success', 'Brand deleted successfully.');
    }
}
