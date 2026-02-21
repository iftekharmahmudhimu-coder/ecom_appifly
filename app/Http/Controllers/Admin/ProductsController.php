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
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Yajra\DataTables\Facades\DataTables;

class ProductsController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService) {}

    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'thumbnail', 'name' => 'thumbnail', 'th' => 'Image', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name', 'th' => 'Product Name'],
            ['data' => 'sku', 'name' => 'sku', 'th' => 'SKU'],
            ['data' => 'category', 'name' => 'category.name', 'th' => 'Category', 'orderable' => false, 'searchable' => false],
            ['data' => 'brand', 'name' => 'brand.name', 'th' => 'Brand', 'orderable' => false, 'searchable' => false],
            ['data' => 'price', 'name' => 'price', 'th' => 'Price'],
            ['data' => 'discount_price', 'name' => 'discount_price', 'th' => 'Discount'],
            ['data' => 'quantity', 'name' => 'quantity', 'th' => 'Quantity'],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.products.index', [
            'title' => 'Products',
            'page_title' => 'Products Management',
            'breadcrumb' => [
                ['title' => 'Products Management'],
                ['title' => 'Products'],
            ],
            'columns' => $columns,
            'url' => route('admin.products.get_data'),
            'table_id' => 'products_table',
            'server_side' => true,
            'order' => [[10, 'desc']],
            'action_button' => '<a href="' . route('admin.products.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus"></i><span>Add Product</span></a>',
        ]);
    }

    /**
     * Get products data for DataTable
     */
    public function get_data(Request $request)
    {
        $products = Product::with(['category', 'sub_category', 'brand', 'color', 'size', 'colors', 'sizes', 'unit', 'seller'])
            ->latest();

        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('thumbnail', function (Product $product) {
                $path = $product->thumbnail ?: $product->image_url;
                if (!$path) {
                    return '<span class="text-xs text-slate-400">No Image</span>';
                }

                $src = filter_var($path, FILTER_VALIDATE_URL) ? $path : asset('storage/' . ltrim($path, '/'));
                return '<img src="' . $src . '" alt="' . htmlspecialchars($product->name) . '" class="h-10 w-10 rounded-lg object-cover border border-slate-200">';
            })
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
            ->addColumn('discount_price', function (Product $product) {
                return $product->discount_price !== null
                    ? '$' . number_format((float) $product->discount_price, 2)
                    : '-';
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
                $show = route('admin.products.show', $product);
                $edit = route('admin.products.edit', $product);

                return '
                <div class="flex items-center gap-2">
                    <a href="' . $show . '" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-sky-50 text-sky-700 hover:bg-sky-100 transition">
                        <i class="fas fa-eye"></i>View
                    </a> 
                    
                    <a href="' . $edit . '" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                        <i class="fas fa-pen"></i>Edit
                    </a>
                    <button type="button" onclick="deleteProduct(' . $product->id . ')" class="px-3 py-1 inline-flex items-center gap-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                        <i class="fas fa-trash"></i>Delete
                    </button>
                </div>';
            })
            ->rawColumns(['thumbnail', 'name', 'sku', 'quantity', 'status', 'action'])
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
            'short_description' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'sku' => ['required', 'string', 'unique:products'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'min_order_qty' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sub_category_id' => ['nullable', 'exists:sub_categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'color_ids' => ['nullable', 'array'],
            'color_ids.*' => ['integer', 'exists:colors,id'],
            'color_extra_prices' => ['nullable', 'array'],
            'color_extra_prices.*' => ['nullable', 'numeric', 'min:0'],
            'color_id' => ['nullable', 'exists:colors,id'],
            'size_ids' => ['nullable', 'array'],
            'size_ids.*' => ['integer', 'exists:sizes,id'],
            'size_extra_prices' => ['nullable', 'array'],
            'size_extra_prices.*' => ['nullable', 'numeric', 'min:0'],
            'size_id' => ['nullable', 'exists:sizes,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'seller_id' => ['nullable', 'exists:sellers,id'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'additional_thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'video_type' => ['nullable', 'in:upload,url'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,avi,mov,wmv', 'max:51200'],
            'video_url' => ['nullable', 'url'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active');
            $validated['min_order_qty'] = $validated['min_order_qty'] ?? 1;
            $validated['color_ids'] = array_values(array_unique(array_filter($validated['color_ids'] ?? [])));
            $validated['size_ids'] = array_values(array_unique(array_filter($validated['size_ids'] ?? [])));
            $validated['color_id'] = $validated['color_ids'][0] ?? ($validated['color_id'] ?? null);
            $validated['size_id'] = $validated['size_ids'][0] ?? ($validated['size_id'] ?? null);

            $thumbnail = $this->fileUploadService->uploadImage($request->file('thumbnail_file'), 'products/thumbnails');
            if ($thumbnail) {
                $validated['thumbnail'] = $thumbnail;
                $validated['image_url'] = $thumbnail;
            }

            $additionalThumbnail = $this->fileUploadService->uploadImage($request->file('additional_thumbnail_file'), 'products/additional-thumbnails');
            if ($additionalThumbnail) {
                $validated['additional_thumbnail'] = $additionalThumbnail;
            }

            if (($validated['video_type'] ?? null) === 'upload') {
                $videoPath = $this->fileUploadService->uploadVideo($request->file('video_file'));
                if ($videoPath) {
                    $validated['video_url'] = $videoPath;
                }
            }

            unset($validated['thumbnail_file'], $validated['additional_thumbnail_file'], $validated['video_file']);
            $product = Product::create($this->filterByExistingProductColumns($validated));
            $colorSync = [];
            foreach ($validated['color_ids'] as $colorId) {
                $colorSync[$colorId] = [
                    'extra_price' => (float) ($validated['color_extra_prices'][$colorId] ?? 0),
                ];
            }

            $sizeSync = [];
            foreach ($validated['size_ids'] as $sizeId) {
                $sizeSync[$sizeId] = [
                    'extra_price' => (float) ($validated['size_extra_prices'][$sizeId] ?? 0),
                ];
            }

            $product->colors()->sync($colorSync);
            $product->sizes()->sync($sizeSync);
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
        $product->load(['category', 'sub_category', 'brand', 'color', 'size', 'colors', 'sizes', 'unit']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $product->load(['category', 'sub_category', 'brand', 'color', 'size', 'colors', 'sizes', 'unit', 'seller']);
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
            'short_description' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'sku' => ['required', 'string', 'unique:products,sku,' . $product->id],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'min_order_qty' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sub_category_id' => ['nullable', 'exists:sub_categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'color_ids' => ['nullable', 'array'],
            'color_ids.*' => ['integer', 'exists:colors,id'],
            'color_extra_prices' => ['nullable', 'array'],
            'color_extra_prices.*' => ['nullable', 'numeric', 'min:0'],
            'color_id' => ['nullable', 'exists:colors,id'],
            'size_ids' => ['nullable', 'array'],
            'size_ids.*' => ['integer', 'exists:sizes,id'],
            'size_extra_prices' => ['nullable', 'array'],
            'size_extra_prices.*' => ['nullable', 'numeric', 'min:0'],
            'size_id' => ['nullable', 'exists:sizes,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'seller_id' => ['nullable', 'exists:sellers,id'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'additional_thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'video_type' => ['nullable', 'in:upload,url'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,avi,mov,wmv', 'max:51200'],
            'video_url' => ['nullable', 'url'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active');
            $validated['min_order_qty'] = $validated['min_order_qty'] ?? 1;
            $validated['color_ids'] = array_values(array_unique(array_filter($validated['color_ids'] ?? [])));
            $validated['size_ids'] = array_values(array_unique(array_filter($validated['size_ids'] ?? [])));
            $validated['color_id'] = $validated['color_ids'][0] ?? ($validated['color_id'] ?? null);
            $validated['size_id'] = $validated['size_ids'][0] ?? ($validated['size_id'] ?? null);

            $thumbnail = $this->fileUploadService->uploadImage($request->file('thumbnail_file'), 'products/thumbnails');
            if ($thumbnail) {
                $this->fileUploadService->delete($product->thumbnail);
                $validated['thumbnail'] = $thumbnail;
                $validated['image_url'] = $thumbnail;
            }

            $additionalThumbnail = $this->fileUploadService->uploadImage($request->file('additional_thumbnail_file'), 'products/additional-thumbnails');
            if ($additionalThumbnail) {
                $this->fileUploadService->delete($product->additional_thumbnail);
                $validated['additional_thumbnail'] = $additionalThumbnail;
            }

            if (($validated['video_type'] ?? null) === 'upload') {
                $videoPath = $this->fileUploadService->uploadVideo($request->file('video_file'));
                if ($videoPath) {
                    $this->fileUploadService->delete($product->video_url);
                    $validated['video_url'] = $videoPath;
                }
            }

            unset($validated['thumbnail_file'], $validated['additional_thumbnail_file'], $validated['video_file']);
            $product->update($this->filterByExistingProductColumns($validated));
            $colorSync = [];
            foreach ($validated['color_ids'] as $colorId) {
                $colorSync[$colorId] = [
                    'extra_price' => (float) ($validated['color_extra_prices'][$colorId] ?? 0),
                ];
            }

            $sizeSync = [];
            foreach ($validated['size_ids'] as $sizeId) {
                $sizeSync[$sizeId] = [
                    'extra_price' => (float) ($validated['size_extra_prices'][$sizeId] ?? 0),
                ];
            }

            $product->colors()->sync($colorSync);
            $product->sizes()->sync($sizeSync);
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
            $this->fileUploadService->delete($product->thumbnail);
            $this->fileUploadService->delete($product->additional_thumbnail);

            if (($product->video_type ?? null) === 'upload') {
                $this->fileUploadService->delete($product->video_url);
            }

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

    /**
     * Keep writes compatible with schemas that haven't been migrated yet.
     */
    private function filterByExistingProductColumns(array $payload): array
    {
        $existingColumns = array_flip(Schema::getColumnListing('products'));

        return array_filter(
            $payload,
            fn($key) => isset($existingColumns[$key]),
            ARRAY_FILTER_USE_KEY
        );
    }
}
