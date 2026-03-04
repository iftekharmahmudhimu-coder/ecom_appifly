<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Promotion Management', 'url' => route('admin.promotion_management.flash_deals.index')],
        ['label' => 'Create Flash Deal'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create New Flash Deal</h1>
    </div>

    <form method="POST" action="{{ route('admin.promotion_management.flash_deals.store') }}" enctype="multipart/form-data" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <x-form-input label="Name" name="name" :value="old('name')" placeholder="Enter name" required />
                <x-form-input label="Minimum Discount" name="minimum_discount" type="number" min="0" step="0.01" :value="old('minimum_discount')" placeholder="Enter discount" required />

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-form-input label="Start Date" name="start_date" type="date" :value="old('start_date')" required />
                    <x-form-input label="Start Time" name="start_time" type="time" :value="old('start_time')" required />
                    <x-form-input label="End Date" name="end_date" type="date" :value="old('end_date')" required />
                    <x-form-input label="End Time" name="end_time" type="time" :value="old('end_time')" required />
                </div>

                <x-form-input label="Description" name="description" type="textarea" rows="5" :value="old('description')" placeholder="Enter short description" required />

                <input type="hidden" name="is_active" value="0">
                <x-checkbox name="is_active" label="Active" :checked="(bool) old('is_active', true)" />
            </div>

            <div class="space-y-2">
                <p class="text-lg font-semibold text-gray-900">Thumbnail Ratio 3:2 (600 x 400 px)</p>
                <div class="flex h-64 items-center justify-center overflow-hidden rounded-lg border border-dashed border-slate-300 bg-slate-100">
                    <img id="thumbnail_preview" src="{{ \App\Services\FileUploadService::getFileUrl() }}" alt="Thumbnail preview" class="h-full w-full object-cover">
                </div>
                <x-form-input id="thumbnail_file" label="Thumbnail" name="thumbnail_file" type="file" required accept=".jpg,.jpeg,.png,.webp" />
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-gray-200 pt-4">
            <a href="{{ route('admin.promotion_management.flash_deals.index') }}" class="inline-flex items-center rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                Save Flash Deal
            </button>
        </div>
    </form>

    <script>
        const thumbnailInput = document.getElementById('thumbnail_file');
        const thumbnailPreview = document.getElementById('thumbnail_preview');
        if (thumbnailInput && thumbnailPreview) {
            thumbnailInput.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    thumbnailPreview.src = e.target?.result;
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</x-admin-layout>
