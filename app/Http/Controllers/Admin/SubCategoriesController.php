<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SubCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::active()->get();
        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'category', 'name' => 'category.name', 'th' => 'Category'],
            ['data' => 'is_active', 'name' => 'is_active', 'th' => 'Status'],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'th' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];

        if (request()->ajax()) {
            $query = SubCategory::with('category')->select('sub_categories.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('category', function ($sub) {
                    return $sub->category?->name ?? '-';
                })
                ->addColumn('is_active', function ($sub) {
                    return $sub->is_active ? '<span class="text-green-600">Active</span>' : '<span class="text-red-600">Inactive</span>';
                })
                ->addColumn('created_at', function ($sub) {
                    return $sub->created_at?->format('M d, Y');
                })
                ->addColumn('action', function ($sub) {
                    $show = route('admin.sub_categories.show', $sub->id);
                    $edit = route('admin.sub_categories.edit', $sub->id);
                    return '<a href="' . $show . '" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition">
                                <i class="fas fa-eye"></i>View
                            </a> 
                            <a href="' . $edit . '" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                <i class="fas fa-edit"></i>Edit
                            </a>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('admin.sub_categories.index', [
            'title' => 'Sub Categories',
            'url' => route('admin.sub_categories.index'),
            'table_id' => 'sub_categories_table',
            'breadcrumb' => [
                ['title' => 'Products Management'],
                ['title' => 'Sub Categories']
            ],
            'columns' => $columns,
            'server_side' => true,
            'action_button' => '<a href="' . route('admin.sub_categories.create') . '" class="btn btn-sm btn-primary"><i class="fas fa-plus me-2"></i>Add Sub Category</a>',
            'categories' => $categories,
        ]);
    }

    /**
     * Get subcategories data
     */
    public function get_data(Request $request)
    {
        $query = SubCategory::with('category');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        $sub_categories = $query->withCount('products')
            ->latest()
            ->paginate($request->get('per_page', 10));

        return response()->json($sub_categories);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.sub_categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string',
            'slug' => 'string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        SubCategory::create($validated);

        return redirect()->route('admin.sub_categories.index')
            ->with('success', 'Sub Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SubCategory $sub_category)
    {
        $sub_category->load('category');
        $products = $sub_category->products()->paginate(15);

        return view('admin.sub_categories.show', compact('sub_category', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SubCategory $sub_category)
    {
        $categories = Category::active()->get();
        return view('admin.sub_categories.edit', compact('sub_category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SubCategory $sub_category)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string',
            'slug' => 'string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $sub_category->update($validated);

        return redirect()->route('admin.sub_categories.show', $sub_category)
            ->with('success', 'Sub Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubCategory $sub_category)
    {
        $sub_category->delete();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Sub Category deleted successfully.',
            ]);
        }

        return redirect()->route('admin.sub_categories.index')
            ->with('success', 'Sub Category deleted successfully.');
    }
}

