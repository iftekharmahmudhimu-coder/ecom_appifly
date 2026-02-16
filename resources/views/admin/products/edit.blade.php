<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Products', 'url' => route('admin.products.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="max-w-6xl">
        <h1 class="text-3xl font-bold text-gray-900">Edit Product</h1>
        <p class="mt-1 text-sm text-gray-600">Update product details, pricing and inventory.</p>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Product Name <span class="text-red-600">*</span></label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $product->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="sku" class="mb-1 block text-sm font-semibold text-slate-700">SKU <span class="text-red-600">*</span></label>
                    <input id="sku" name="sku" type="text" required value="{{ old('sku', $product->sku) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-4">
                <div>
                    <label for="category_id" class="mb-1 block text-sm font-semibold text-slate-700">Category</label>
                    <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sub_category_id" class="mb-1 block text-sm font-semibold text-slate-700">Sub Category</label>
                    <select id="sub_category_id" name="sub_category_id" data-selected="{{ old('sub_category_id', $product->sub_category_id) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select sub category</option>
                        @foreach($sub_categories as $sub_category)
                            <option value="{{ $sub_category->id }}" @selected(old('sub_category_id', $product->sub_category_id) == $sub_category->id)>{{ $sub_category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="brand_id" class="mb-1 block text-sm font-semibold text-slate-700">Brand</label>
                    <select id="brand_id" name="brand_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="seller_id" class="mb-1 block text-sm font-semibold text-slate-700">Seller</label>
                    <select id="seller_id" name="seller_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select seller</option>
                        @foreach($sellers as $seller)
                            <option value="{{ $seller->id }}" @selected(old('seller_id', $product->seller_id) == $seller->id)>{{ $seller->shop_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="color_id" class="mb-1 block text-sm font-semibold text-slate-700">Color</label>
                    <select id="color_id" name="color_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select color</option>
                        @foreach($colors as $color)
                            <option value="{{ $color->id }}" @selected(old('color_id', $product->color_id) == $color->id)>{{ $color->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="size_id" class="mb-1 block text-sm font-semibold text-slate-700">Size</label>
                    <select id="size_id" name="size_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select size</option>
                        @foreach($sizes as $size)
                            <option value="{{ $size->id }}" @selected(old('size_id', $product->size_id) == $size->id)>{{ $size->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="unit_id" class="mb-1 block text-sm font-semibold text-slate-700">Unit</label>
                    <select id="unit_id" name="unit_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select unit</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_id', $product->unit_id) == $unit->id)>{{ $unit->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="quantity" class="mb-1 block text-sm font-semibold text-slate-700">Quantity <span class="text-red-600">*</span></label>
                    <input id="quantity" name="quantity" type="number" min="0" required value="{{ old('quantity', $product->quantity) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div>
                    <label for="price" class="mb-1 block text-sm font-semibold text-slate-700">Price <span class="text-red-600">*</span></label>
                    <input id="price" name="price" type="number" step="0.01" min="0" required value="{{ old('price', $product->price) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="cost_price" class="mb-1 block text-sm font-semibold text-slate-700">Cost Price <span class="text-red-600">*</span></label>
                    <input id="cost_price" name="cost_price" type="number" step="0.01" min="0" required value="{{ old('cost_price', $product->cost_price) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="profit_margin" class="mb-1 block text-sm font-semibold text-slate-700">Profit Margin</label>
                    <input id="profit_margin" type="text" readonly class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                </div>
            </div>

            <div>
                <label for="image_url" class="mb-1 block text-sm font-semibold text-slate-700">Image URL</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $product->image_url) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                Active
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Update Product</button>
                <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>

@push('scripts')
<script>
$(function () {
    function loadSubCategories(categoryId, selectedId = '') {
        const $sub = $('#sub_category_id');
        $sub.html('<option value="">Select sub category</option>');

        if (!categoryId) {
            return;
        }

        $.get('{{ route('admin.products.get_sub_categories') }}', { category_id: categoryId }, function (data) {
            data.forEach(function (item) {
                const selected = String(selectedId) === String(item.id) ? ' selected' : '';
                $sub.append('<option value="' + item.id + '"' + selected + '>' + item.name + '</option>');
            });
        });
    }

    $('#category_id').on('change', function () {
        loadSubCategories($(this).val());
    });

    function calculateMargin() {
        const price = parseFloat($('#price').val()) || 0;
        const cost = parseFloat($('#cost_price').val()) || 0;
        if (cost <= 0) {
            $('#profit_margin').val('0%');
            return;
        }
        const margin = ((price - cost) / cost * 100).toFixed(2);
        $('#profit_margin').val(margin + '%');
    }

    $('#price, #cost_price').on('input', calculateMargin);
    calculateMargin();
});
</script>
@endpush
