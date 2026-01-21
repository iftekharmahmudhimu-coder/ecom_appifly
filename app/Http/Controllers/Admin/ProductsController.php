<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductsController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index()
    {
        return view('admin.products.index');
    }

    /**
     * Get products data for DataTable
     */
    public function getData()
    {
        $products = Product::query()->latest();

        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('name', function (Product $product) {
                return '<strong>' . htmlspecialchars($product->name) . '</strong>';
            })
            ->addColumn('sku', function (Product $product) {
                return '<code>' . htmlspecialchars($product->sku) . '</code>';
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
                $statusColor = $product->is_active
                    ? 'bg-green-100 text-green-800'
                    : 'bg-red-100 text-red-800';
                $statusText = $product->is_active ? 'Active' : 'Inactive';
                return '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' . $statusColor . '">' . $statusText . '</span>';
            })
            ->addColumn('created_at', function (Product $product) {
                return $product->created_at->format('M d, Y');
            })
            ->addColumn('action', function (Product $product) {
                $viewBtn = '<a href="' . route('admin.products.show', $product) . '" class="text-blue-600 hover:text-blue-900 font-medium text-sm">View</a>';
                $editBtn = '<a href="' . route('admin.products.edit', $product) . '" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm ml-3">Edit</a>';
                $deleteBtn = '<button type="button" onclick="deleteProduct(' . $product->id . ')" class="text-red-600 hover:text-red-900 font-medium text-sm ml-3">Delete</button>';
                return $viewBtn . $editBtn . $deleteBtn;
            })
            ->rawColumns(['name', 'sku', 'quantity', 'status', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('admin.products.create');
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
            'category_id' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        try {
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
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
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
            'category_id' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        try {
            $product->update($validated);
            return redirect()->route('admin.products.index')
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
            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    /**
     * Toggle product active status via AJAX
     */
    public function toggleActive(Request $request, Product $product)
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
}
