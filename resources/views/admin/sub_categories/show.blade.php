<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Sub Categories', 'url' => route('admin.sub_categories.index')],
        ['label' => $sub_category->name],
    ]" />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $sub_category->name }}</h1>
            <p class="mt-1 text-sm text-gray-600">Sub category details and metadata.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.sub_categories.edit', $sub_category) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Edit</a>
            <a href="{{ route('admin.sub_categories.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Details</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Name</dt><dd class="font-medium text-slate-900">{{ $sub_category->name }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Category</dt><dd class="font-medium text-slate-900">{{ $sub_category->category?->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Slug</dt><dd class="font-medium text-slate-900">{{ $sub_category->slug }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Status</dt><dd>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $sub_category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $sub_category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd></div>
            </dl>

            @if($sub_category->description)
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <h3 class="text-sm font-semibold text-slate-700">Description</h3>
                    <p class="mt-2 text-sm text-slate-700">{{ $sub_category->description }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Meta</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Created</dt><dd class="font-medium text-slate-900">{{ $sub_category->created_at->format('M d, Y H:i') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Updated</dt><dd class="font-medium text-slate-900">{{ $sub_category->updated_at->format('M d, Y H:i') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Products</dt><dd class="font-medium text-slate-900">{{ $products->total() }}</dd></div>
            </dl>
        </div>
    </div>
</x-admin-layout>
