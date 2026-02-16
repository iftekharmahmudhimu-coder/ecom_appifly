<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use App\Models\Unit;
use App\Models\Seller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductsController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index()
    {
        if (request()->ajax()) {
            return $this->get_data();
        }

        // provide columns and url for blade component
        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name'],
            ['data' => 'sku', 'name' => 'sku'],
            ['data' => 'price', 'name' => 'price'],
            ['data' => 'quantity', 'name' => 'quantity'],
            ['data' => 'status', 'name' => 'is_active', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.products.index', [
            'columns' => $columns,
            'url' => route('admin.products.index'),
            'table_id' => 'productsTable',
            'server_side' => true,
        ]);
    }

    /**
     * Get products data for DataTable
     */
    public function get_data()
    {
        $products = Product::with(['category', 'sub_category', 'brand', 'color', 'size', 'unit', 'seller'])
            ->latest();

        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('name', function (Product $product) {
                return '<strong>' . htmlspecialchars($product->name) . '</strong>';
            })
            ->addColumn('sku', function (Product $product) {
                return '<code>' . htmlspecialchars($product->sku) . '</code>';
            })
            ->addColumn('category', function (Product $product) {
                return $product->category?->name ?? '-';
            })
            ->addColumn('brand', function (Product $product) {
                return $product->brand?->name ?? '-';
            })
            ->addColumn('price', function (Product $product) {
                return '$' . number_format($product->price, 2);
            })
            ->addColumn('quantity', function (Product $product) {
                $badge = $product->quantity > 0
                    ? '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">' . $product->quantity . '</span>'
                    : '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Out</span>';
                return $badge;
            })
            ->addColumn('status', function (Product $product) {
                $status_color = $product->is_active
                    ? 'bg-green-100 text-green-800'
                    : 'bg-red-100 text-red-800';
                $status_text = $product->is_active ? 'Active' : 'Inactive';
                return '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' . $status_color . '">' . $status_text . '</span>';
            })
            ->addColumn('created_at', function (Product $product) {
                return $product->created_at->format('M d, Y');
            })
            ->addColumn('action', function (Product $product) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.products.show', $product) . '" class="text-sky-600 hover:text-sky-900 font-medium text-sm">View</a>
                    <a href="' . route('admin.products.edit', $product) . '" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">Edit</a>
                    <button type="button" onclick="deleteProduct(' . $product->id . ')" class="text-red-600 hover:text-red-900 font-medium text-sm">Delete</button>
                </div>';
            })
            ->rawColumns(['name', 'sku', 'quantity', 'status', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::active()->get();
        $brands = Brand::active()->get();
        $colors = Color::active()->get();
        $sizes = Size::active()->get();
        $units = Unit::active()->get();
        $sellers = Seller::active()->get();

        return view('admin.products.create', compact('categories', 'brands', 'colors', 'sizes', 'units', 'sellers'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sku' => ['required', 'string', 'unique:products'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sub_category_id' => ['nullable', 'exists:sub_categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'color_id' => ['nullable', 'exists:colors,id'],
            'size_id' => ['nullable', 'exists:sizes,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'seller_id' => ['nullable', 'exists:sellers,id'],
            'image_url' => ['nullable', 'url'],
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active');
            Product::create($validated);
            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create product: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'sub_category', 'brand', 'color', 'size', 'unit']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $product->load(['category', 'sub_category', 'brand', 'color', 'size', 'unit', 'seller']);
        $categories = Category::active()->get();
        $sub_categories = $product->category_id
            ? SubCategory::where('category_id', $product->category_id)->active()->get()
            : [];
        $brands = Brand::active()->get();
        $colors = Color::active()->get();
        $sizes = Size::active()->get();
        $units = Unit::active()->get();
        $sellers = Seller::active()->get();

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'sub_categories',
            'brands',
            'colors',
            'sizes',
            'units',
            'sellers'
        ));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sku' => ['required', 'string', 'unique:products,sku,' . $product->id],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sub_category_id' => ['nullable', 'exists:sub_categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'color_id' => ['nullable', 'exists:colors,id'],
            'size_id' => ['nullable', 'exists:sizes,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'seller_id' => ['nullable', 'exists:sellers,id'],
            'image_url' => ['nullable', 'url'],
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active');
            $product->update($validated);
            return redirect()->route('admin.products.show', $product)
                ->with('success', 'Product updated successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        try {
            $product->delete();

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Product deleted successfully',
                ]);
            }

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully');
        } catch (\Exception $e) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete product: ' . $e->getMessage(),
                ], 500);
            }

            return back()
                ->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    /**
     * Toggle product active status via AJAX
     */
    public function toggle_active(Request $request, Product $product)
    {
        try {
            $product->update(['is_active' => !$product->is_active]);
            return response()->json([
                'success' => true,
                'message' => 'Product status updated successfully',
                'is_active' => $product->is_active,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get subcategories for a category
     */
    public function get_sub_categories(Request $request)
    {
        $category_id = $request->get('category_id');

        if (!$category_id) {
            return response()->json([]);
        }

        $sub_categories = SubCategory::where('category_id', $category_id)
            ->active()
            ->get(['id', 'name']);

        return response()->json($sub_categories);
    }
}
