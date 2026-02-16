<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Sub Categories', 'url' => route('admin.sub_categories.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="max-w-3xl">
        <h1 class="text-3xl font-bold text-gray-900">Edit Sub Category</h1>
        <p class="mt-1 text-sm text-gray-600">Update sub category details.</p>

        <form method="POST" action="{{ route('admin.sub_categories.update', $sub_category) }}" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label for="category_id" class="mb-1 block text-sm font-semibold text-slate-700">Category <span class="text-red-600">*</span></label>
                <select id="category_id" name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    <option value="">Select category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $sub_category->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Sub Category Name <span class="text-red-600">*</span></label>
                <input id="name" name="name" type="text" required value="{{ old('name', $sub_category->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>

            <div>
                <label for="slug" class="mb-1 block text-sm font-semibold text-slate-700">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $sub_category->slug) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('description', $sub_category->description) }}</textarea>
            </div>

            <div>
                <label for="image_url" class="mb-1 block text-sm font-semibold text-slate-700">Image URL</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $sub_category->image_url) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $sub_category->is_active)) class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                Active
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Update Sub Category</button>
                <a href="{{ route('admin.sub_categories.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
