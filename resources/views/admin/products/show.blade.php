<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Products', 'url' => route('admin.products.index')],
        ['label' => $product->name],
    ]" />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
            <p class="mt-1 text-sm text-gray-600">Product details and inventory overview.</p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Edit</a>
            <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Basic Information</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Name</dt><dd class="font-medium text-slate-900">{{ $product->name }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">SKU</dt><dd class="font-mono text-slate-900">{{ $product->sku }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Slug</dt><dd class="font-medium text-slate-900">{{ $product->slug }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Status</dt><dd><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></dd></div>
            </dl>

            @if($product->description)
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <h3 class="text-sm font-semibold text-slate-700">Description</h3>
                    <p class="mt-2 text-sm text-slate-700">{{ $product->description }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Pricing & Stock</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Price</dt><dd class="font-medium text-slate-900">${{ number_format($product->price, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Cost Price</dt><dd class="font-medium text-slate-900">${{ number_format($product->cost_price, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Profit Margin</dt><dd class="font-medium text-slate-900">{{ number_format($product->profit_margin, 2) }}%</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Quantity</dt><dd class="font-medium text-slate-900">{{ $product->quantity }} {{ $product->unit?->name }}</dd></div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Classification</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Category</dt><dd class="font-medium text-slate-900">{{ $product->category?->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Sub Category</dt><dd class="font-medium text-slate-900">{{ $product->sub_category?->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Brand</dt><dd class="font-medium text-slate-900">{{ $product->brand?->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Colors</dt>
                    <dd class="font-medium text-slate-900 text-right">
                        @if($product->colors->count())
                            {{ $product->colors->pluck('name')->join(', ') }}
                        @else
                            {{ $product->color?->name ?? 'N/A' }}
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Sizes</dt>
                    <dd class="font-medium text-slate-900 text-right">
                        @if($product->sizes->count())
                            {{ $product->sizes->pluck('name')->join(', ') }}
                        @else
                            {{ $product->size?->name ?? 'N/A' }}
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Seller</dt><dd class="font-medium text-slate-900">{{ $product->seller?->shop_name ?? 'N/A' }}</dd></div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Meta</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Image URL</dt><dd class="max-w-[70%] truncate text-right font-medium text-slate-900">{{ $product->image_url ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Created</dt><dd class="font-medium text-slate-900">{{ $product->created_at->format('M d, Y H:i') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Updated</dt><dd class="font-medium text-slate-900">{{ $product->updated_at->format('M d, Y H:i') }}</dd></div>
            </dl>
        </div>
    </div>
</x-admin-layout>
