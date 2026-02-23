<x-admin-layout>
    @php
        $from = request('from');
        $parentLabel = $from === 'requests' ? 'Product Requests' : 'Products';
        $parentUrl = $from === 'requests' ? route('admin.products.requests') : route('admin.products.index');
    @endphp
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => $parentLabel, 'url' => $parentUrl],
        ['label' => 'Edit'],
    ]" />

    <div class="max-w-7xl">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Edit Product</h1>
                <p class="mt-1 text-sm text-slate-600">Update product details, media, pricing and SEO settings.</p>
            </div>
            <button type="submit" form="productEditForm" class="inline-flex items-center rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-700">Update Product</button>
        </div>

        <form id="productEditForm" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-semibold text-slate-900">Product Info</h2>
                <div class="mt-5 space-y-5">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Product Name <span class="text-red-600">*</span></label>
                        <input id="name" name="name" type="text" required value="{{ old('name', $product->name) }}" placeholder="Enter Product Name" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="short_description" class="mb-1 block text-sm font-semibold text-slate-700">Short Description <span class="text-red-600">*</span></label>
                        <textarea id="short_description" name="short_description" rows="3" required placeholder="Enter short description" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('short_description', $product->short_description) }}</textarea>
                    </div>

                    <div>
                        <label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Description <span class="text-red-600">*</span></label>
                        <textarea id="description" name="description" rows="6" placeholder="Write full product description" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-semibold text-slate-900">General Information</h2>
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div>
                        <label for="category_id" class="mb-1 block text-sm font-semibold text-slate-700">Select Category <span class="text-red-600">*</span></label>
                        <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="sub_category_id" class="mb-1 block text-sm font-semibold text-slate-700">Select Sub Category</label>
                        <select id="sub_category_id" name="sub_category_id" data-selected="{{ old('sub_category_id', $product->sub_category_id) }}" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                            <option value="">Select Sub Category</option>
                            @foreach($sub_categories as $sub_category)
                                <option value="{{ $sub_category->id }}" @selected(old('sub_category_id', $product->sub_category_id) == $sub_category->id)>{{ $sub_category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="brand_id" class="mb-1 block text-sm font-semibold text-slate-700">Select Brand</label>
                        <select id="brand_id" name="brand_id" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3 rounded-xl border border-slate-200 p-4">
                        <details open class="group">
                            <summary class="flex cursor-pointer list-none items-center justify-between">
                                <h3 class="text-lg font-semibold text-slate-900">Color wise extra price</h3>
                                <span class="text-xl font-semibold text-slate-500 group-open:hidden">+</span>
                                <span class="text-xl font-semibold text-slate-500 hidden group-open:inline">-</span>
                            </summary>
                            <div class="mt-3 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-slate-600">
                                        <th class="py-2">Name</th>
                                        <th class="py-2">Extra Price</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @php
                                        $selectedColors = collect(old('color_ids', $product->colors->pluck('id')->toArray()));
                                        if ($selectedColors->isEmpty() && $product->color_id) {
                                            $selectedColors = collect([$product->color_id]);
                                        }
                                        $colorExtraOld = old('color_extra_prices', []);
                                    @endphp
                                    @foreach($colors as $color)
                                        @php
                                            $checked = $selectedColors->contains($color->id);
                                            $pivotExtra = optional($product->colors->firstWhere('id', $color->id)?->pivot)->extra_price ?? 0;
                                            $extraValue = $colorExtraOld[$color->id] ?? $pivotExtra;
                                        @endphp
                                        <tr>
                                            <td class="py-2">
                                                <label class="inline-flex items-center gap-2">
                                                    <input type="checkbox" class="variant-toggle h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500" data-target="color-extra-{{ $color->id }}" name="color_ids[]" value="{{ $color->id }}" @checked($checked)>
                                                    <span>{{ $color->name }}</span>
                                                </label>
                                            </td>
                                            <td class="py-2">
                                                <input id="color-extra-{{ $color->id }}" name="color_extra_prices[{{ $color->id }}]" type="number" min="0" step="0.01" value="{{ $extraValue }}" class="w-40 rounded-lg border border-slate-300 px-3 py-2 text-sm" @disabled(!$checked)>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>
                        </details>
                    </div>

                    <div>
                        <label for="unit_id" class="mb-1 block text-sm font-semibold text-slate-700">Select Unit</label>
                        <select id="unit_id" name="unit_id" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                            <option value="">Select Unit</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" @selected(old('unit_id', $product->unit_id) == $unit->id)>{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3 rounded-xl border border-slate-200 p-4">
                        <details open class="group">
                            <summary class="flex cursor-pointer list-none items-center justify-between">
                                <h3 class="text-lg font-semibold text-slate-900">Size wise extra price</h3>
                                <span class="text-xl font-semibold text-slate-500 group-open:hidden">+</span>
                                <span class="text-xl font-semibold text-slate-500 hidden group-open:inline">-</span>
                            </summary>
                            <div class="mt-3 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-slate-600">
                                        <th class="py-2">Size</th>
                                        <th class="py-2">Extra Price</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @php
                                        $selectedSizes = collect(old('size_ids', $product->sizes->pluck('id')->toArray()));
                                        if ($selectedSizes->isEmpty() && $product->size_id) {
                                            $selectedSizes = collect([$product->size_id]);
                                        }
                                        $sizeExtraOld = old('size_extra_prices', []);
                                    @endphp
                                    @foreach($sizes as $size)
                                        @php
                                            $checked = $selectedSizes->contains($size->id);
                                            $pivotExtra = optional($product->sizes->firstWhere('id', $size->id)?->pivot)->extra_price ?? 0;
                                            $extraValue = $sizeExtraOld[$size->id] ?? $pivotExtra;
                                        @endphp
                                        <tr>
                                            <td class="py-2">
                                                <label class="inline-flex items-center gap-2">
                                                    <input type="checkbox" class="variant-toggle h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500" data-target="size-extra-{{ $size->id }}" name="size_ids[]" value="{{ $size->id }}" @checked($checked)>
                                                    <span>{{ $size->name }}</span>
                                                </label>
                                            </td>
                                            <td class="py-2">
                                                <input id="size-extra-{{ $size->id }}" name="size_extra_prices[{{ $size->id }}]" type="number" min="0" step="0.01" value="{{ $extraValue }}" class="w-40 rounded-lg border border-slate-300 px-3 py-2 text-sm" @disabled(!$checked)>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            </div>
                        </details>
                    </div>

                    <div>
                        <label for="seller_id" class="mb-1 block text-sm font-semibold text-slate-700">Seller</label>
                        <select id="seller_id" name="seller_id" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                            <option value="">Select Seller</option>
                            @foreach($sellers as $seller)
                                <option value="{{ $seller->id }}" @selected(old('seller_id', $product->seller_id) == $seller->id)>{{ $seller->shop_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="mb-1 flex items-center justify-between">
                            <label for="sku" class="block text-sm font-semibold text-slate-700">Product SKU <span class="text-red-600">*</span></label>
                            <button type="button" id="generateSkuBtn" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Generate Code</button>
                        </div>
                        <input id="sku" name="sku" type="text" required value="{{ old('sku', $product->sku) }}" placeholder="Ex: 134543" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-semibold text-slate-900">Price Information</h2>
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div>
                        <label for="cost_price" class="mb-1 block text-sm font-semibold text-slate-700">Buying Price <span class="text-red-600">*</span></label>
                        <input id="cost_price" name="cost_price" type="number" step="0.01" min="0" required value="{{ old('cost_price', $product->cost_price) }}" placeholder="Buying Price" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="price" class="mb-1 block text-sm font-semibold text-slate-700">Selling Price <span class="text-red-600">*</span></label>
                        <input id="price" name="price" type="number" step="0.01" min="0" required value="{{ old('price', $product->price) }}" placeholder="Selling Price" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="discount_price" class="mb-1 block text-sm font-semibold text-slate-700">Discount Price</label>
                        <input id="discount_price" name="discount_price" type="number" step="0.01" min="0" value="{{ old('discount_price', $product->discount_price) }}" placeholder="Discount Price" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="quantity" class="mb-1 block text-sm font-semibold text-slate-700">Current Stock Quantity</label>
                        <input id="quantity" name="quantity" type="number" min="0" value="{{ old('quantity', $product->quantity) }}" placeholder="Current Stock Quantity" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="min_order_qty" class="mb-1 block text-sm font-semibold text-slate-700">Minimum Order Quantity</label>
                        <input id="min_order_qty" name="min_order_qty" type="number" min="1" value="{{ old('min_order_qty', $product->min_order_qty ?? 1) }}" placeholder="Minimum Order Quantity" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>

                    <div>
                        <label for="profit_margin" class="mb-1 block text-sm font-semibold text-slate-700">Profit Margin</label>
                        <input id="profit_margin" type="text" readonly class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700">
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-semibold text-slate-900">Images</h2>
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 p-4">
                        <label for="thumbnail_file" class="mb-2 block text-sm font-semibold text-slate-700">Thumbnail (Ratio 1:1)</label>
                        @if($product->thumbnail || $product->image_url)
                            <img src="{{ filter_var($product->thumbnail ?: $product->image_url, FILTER_VALIDATE_URL) ? ($product->thumbnail ?: $product->image_url) : asset('storage/' . ltrim($product->thumbnail ?: $product->image_url, '/')) }}" alt="Thumbnail" class="mb-3 h-24 w-24 rounded-lg border border-slate-200 object-cover">
                        @endif
                        <input id="thumbnail_file" name="thumbnail_file" type="file" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-700">
                        <p class="mt-2 text-xs text-slate-500">Supported formats: jpg, jpeg, png, webp</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 p-4">
                        <label for="additional_thumbnail_file" class="mb-2 block text-sm font-semibold text-slate-700">Additional Thumbnail (Ratio 1:1)</label>
                        @if($product->additional_thumbnail)
                            <img src="{{ filter_var($product->additional_thumbnail, FILTER_VALIDATE_URL) ? $product->additional_thumbnail : asset('storage/' . ltrim($product->additional_thumbnail, '/')) }}" alt="Additional Thumbnail" class="mb-3 h-24 w-24 rounded-lg border border-slate-200 object-cover">
                        @endif
                        <input id="additional_thumbnail_file" name="additional_thumbnail_file" type="file" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-700">
                        <p class="mt-2 text-xs text-slate-500">Supported formats: jpg, jpeg, png, webp</p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-semibold text-slate-900">Upload or Add Product Video</h2>
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="video_type" class="mb-1 block text-sm font-semibold text-slate-700">Select Video Type</label>
                        <select id="video_type" name="video_type" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                            <option value="">Select Type</option>
                            <option value="upload" @selected(old('video_type', $product->video_type) === 'upload')>Upload Video File</option>
                            <option value="url" @selected(old('video_type', $product->video_type) === 'url')>Video URL</option>
                        </select>
                    </div>

                    <div id="videoFileWrap" class="hidden">
                        <label for="video_file" class="mb-1 block text-sm font-semibold text-slate-700">Upload Product Video</label>
                        <input id="video_file" name="video_file" type="file" accept=".mp4,.avi,.mov,.wmv" class="block w-full text-sm text-slate-700">
                        <p class="mt-2 text-xs text-slate-500">Supported formats: MP4, AVI, MOV, WMV</p>
                    </div>

                    <div id="videoUrlWrap" class="hidden md:col-span-2">
                        <label for="video_url" class="mb-1 block text-sm font-semibold text-slate-700">Video URL</label>
                        <input id="video_url" name="video_url" type="url" value="{{ old('video_url', $product->video_url) }}" placeholder="https://youtube.com/..." class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-semibold text-slate-900">SEO Information</h2>
                <div class="mt-5 space-y-4">
                    <div>
                        <label for="meta_title" class="mb-1 block text-sm font-semibold text-slate-700">Meta Title</label>
                        <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $product->meta_title) }}" placeholder="Meta Title" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>
                    <div>
                        <label for="meta_description" class="mb-1 block text-sm font-semibold text-slate-700">Meta Description</label>
                        <textarea id="meta_description" name="meta_description" rows="3" placeholder="Meta Description" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('meta_description', $product->meta_description) }}</textarea>
                    </div>
                    <div>
                        <label for="meta_keywords" class="mb-1 block text-sm font-semibold text-slate-700">Meta Keywords</label>
                        <input id="meta_keywords" name="meta_keywords" type="text" value="{{ old('meta_keywords', $product->meta_keywords) }}" placeholder="Write keywords separated by commas" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>
                </div>
            </section>

            <div class="sticky bottom-4 z-20 flex items-center justify-between rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    Active Product
                </label>
                <div class="flex gap-3">
                    <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Update Product</button>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryEl = document.getElementById('category_id');
    const subCategoryEl = document.getElementById('sub_category_id');
    const priceEl = document.getElementById('price');
    const costEl = document.getElementById('cost_price');
    const marginEl = document.getElementById('profit_margin');
    const videoTypeEl = document.getElementById('video_type');
    const videoFileWrap = document.getElementById('videoFileWrap');
    const videoUrlWrap = document.getElementById('videoUrlWrap');
    const skuEl = document.getElementById('sku');
    const generateSkuBtn = document.getElementById('generateSkuBtn');
    const videoFileEl = document.getElementById('video_file');
    const videoUrlEl = document.getElementById('video_url');

    async function loadSubCategories(categoryId, selectedId = '') {
        if (!subCategoryEl) return;
        subCategoryEl.innerHTML = '<option value="">Select Sub Category</option>';
        if (!categoryId) return;

        try {
            const url = new URL('{{ route('admin.products.get_sub_categories') }}', window.location.origin);
            url.searchParams.set('category_id', categoryId);
            const response = await fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            if (!response.ok) return;
            const data = await response.json();
            data.forEach(function (item) {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                if (String(selectedId) === String(item.id)) {
                    option.selected = true;
                }
                subCategoryEl.appendChild(option);
            });
        } catch (error) {
            console.error(error);
        }
    }

    function updateMargin() {
        const price = parseFloat(priceEl ? priceEl.value : 0);
        const cost = parseFloat(costEl ? costEl.value : 0);
        if (!marginEl) return;
        if (!cost || cost <= 0) {
            marginEl.value = '0%';
            return;
        }
        marginEl.value = (((price - cost) / cost) * 100).toFixed(2) + '%';
    }

    function toggleVideoInputs() {
        const type = videoTypeEl ? videoTypeEl.value : '';
        if (videoFileWrap) {
            videoFileWrap.classList.toggle('hidden', type !== 'upload');
        }
        if (videoUrlWrap) {
            videoUrlWrap.classList.toggle('hidden', type !== 'url');
        }
        if (videoFileEl) {
            videoFileEl.disabled = type !== 'upload';
        }
        if (videoUrlEl) {
            videoUrlEl.disabled = type !== 'url';
        }
    }

    function generateSku() {
        const ts = Date.now().toString().slice(-8);
        const random = Math.floor(Math.random() * 9000) + 1000;
        const code = 'SKU-' + ts + '-' + random;
        if (skuEl) {
            skuEl.value = code;
            skuEl.dispatchEvent(new Event('input', { bubbles: true }));
        }
    }

    if (categoryEl) {
        categoryEl.addEventListener('change', function (e) {
            loadSubCategories(e.target.value);
        });
    }

    const initialCategory = categoryEl ? categoryEl.value : '';
    const initialSubCategory = subCategoryEl ? (subCategoryEl.dataset.selected || '') : '';
    if (initialCategory) {
        loadSubCategories(initialCategory, initialSubCategory);
    }

    if (priceEl) {
        priceEl.addEventListener('input', updateMargin);
    }
    if (costEl) {
        costEl.addEventListener('input', updateMargin);
    }
    if (videoTypeEl) {
        videoTypeEl.addEventListener('change', toggleVideoInputs);
    }
    if (generateSkuBtn) {
        generateSkuBtn.addEventListener('click', function (e) {
            e.preventDefault();
            generateSku();
        });
    }

    document.querySelectorAll('.variant-toggle').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            const target = document.getElementById(checkbox.dataset.target);
            if (!target) return;
            target.disabled = !checkbox.checked;
            if (!checkbox.checked) target.value = '0';
        });
    });

    updateMargin();
    toggleVideoInputs();
});
</script>
@endpush
