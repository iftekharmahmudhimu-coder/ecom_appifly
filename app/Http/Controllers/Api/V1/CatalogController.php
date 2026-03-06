<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\BrandResource;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\ApiResponder;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    use ApiResponder;

    public function products(Request $request)
    {
        $products = Product::query()
            ->with(['category', 'brand'])
            ->where('is_active', true)
            ->when($request->filled('category_id'), fn($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('brand_id'), fn($q) => $q->where('brand_id', $request->integer('brand_id')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->input('search'));
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate((int) $request->input('per_page', 20));

        return $this->success(ProductResource::collection($products)->response()->getData(true)['data'], 'Products fetched', 200, [
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'per_page' => $products->perPage(),
            'total' => $products->total(),
        ]);
    }

    public function productShow(Product $product)
    {
        $product->load(['category', 'brand']);
        return $this->success(new ProductResource($product), 'Product fetched');
    }

    public function categories()
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        return $this->success(CategoryResource::collection($categories), 'Categories fetched');
    }

    public function brands()
    {
        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();
        return $this->success(BrandResource::collection($brands), 'Brands fetched');
    }
}
