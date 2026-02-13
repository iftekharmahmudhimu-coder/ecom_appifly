<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CategoriesController extends Controller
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
            $query = Category::query()->select('categories.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('is_active', function ($category) {
                    return $category->is_active
                        ? '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>'
                        : '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>';
                })
                ->addColumn('created_at', function ($category) {
                    return $category->created_at?->format('M d, Y');
                })
                ->addColumn('action', function ($category) {
                    return '<div class="flex gap-2">
                        <button type="button" onclick="editCategory(' . $category->id . ')" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fas fa-edit"></i>Edit
                        </button>
                        <button type="button" onclick="deleteCategory(' . $category->id . ')" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                            <i class="fas fa-trash"></i>Delete
                        </button>
                    </div>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('admin.categories.index', [
            'title' => 'Categories',
            'page_title' => 'Categories Management',
            'breadcrumb' => [
                ['title' => 'Catalog'],
                ['title' => 'Categories']
            ],
            'columns' => $columns,
            'url' => route('admin.categories.index'),
            'table_id' => 'categories_table',
            'server_side' => true,
            'action_button' => '<a href="' . route('admin.categories.create') . '" class="btn btn-sm btn-primary"><i class="fas fa-plus me-2"></i>Add Category</a>'
        ]);
    }

    /**
     * Get categories data
     */
    public function get_data(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $categories = $query->withCount('sub_categories', 'products')
            ->latest()
            ->paginate($request->get('per_page', 10));

        return response()->json($categories);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create', [
            'title' => 'Create Category',
            'page_title' => 'Create Category',
            'breadcrumb' => [
                ['title' => 'Catalog'],
                ['title' => 'Categories', 'url' => route('admin.categories.index')],
                ['title' => 'Create']
            ],
            'form_title' => 'Add New Category',
            'action' => route('admin.categories.store'),
            'method' => 'POST'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name',
            'slug' => 'string|unique:categories,slug',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $category = Category::create($validated);

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $sub_categories = $category->sub_categories()
            ->withCount('products')
            ->get();

        return view('admin.categories.show', [
            'title' => $category->name,
            'page_title' => 'Category Details',
            'breadcrumb' => [
                ['title' => 'Catalog'],
                ['title' => 'Categories', 'url' => route('admin.categories.index')],
                ['title' => $category->name]
            ],
            'category' => $category,
            'sub_categories' => $sub_categories
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        if (request()->ajax()) {
            return response()->json($category);
        }

        return view('admin.categories.edit', [
            'title' => 'Edit Category',
            'page_title' => 'Edit Category',
            'breadcrumb' => [
                ['title' => 'Catalog'],
                ['title' => 'Categories', 'url' => route('admin.categories.index')],
                ['title' => 'Edit']
            ],
            'form_title' => 'Edit Category',
            'action' => route('admin.categories.update', $category),
            'method' => 'PUT',
            'category' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name,' . $category->id,
            'slug' => 'string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $category->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Category updated successfully.']);
        }

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();

            if (request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
            }

            return redirect()->route('admin.categories.index')
                ->with('success', 'Category deleted successfully.');
        } catch (\Throwable $e) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete category.'], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to delete category.');
        }
    }
}
