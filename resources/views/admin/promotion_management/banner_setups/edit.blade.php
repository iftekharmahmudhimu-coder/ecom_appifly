<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Promotion Management', 'url' => route('admin.promotion_management.banner_setups.index')],
        ['label' => 'Edit Banner'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Banner</h1>
    </div>

    <form method="POST" action="{{ route('admin.promotion_management.banner_setups.update', $banner_setup) }}" enctype="multipart/form-data" class="max-w-4xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <x-form-input label="Title" name="title" :value="old('title', $banner_setup->title)" placeholder="Enter Short Title" required />

            <div class="space-y-2">
                <div class="flex h-56 items-center justify-center overflow-hidden rounded-lg border border-slate-300 bg-slate-100">
                    <img id="banner_preview" src="{{ $banner_setup->image_url }}" alt="Banner preview" class="h-full w-full object-cover">
                </div>
                <x-form-input id="banner_file" label="Banner Ratio 4:1 (2000 x 500 px)" name="banner_file" type="file" accept=".jpg,.jpeg,.png,.webp" />
            </div>

            <input type="hidden" name="is_for_own_shop" value="0">
            <x-checkbox name="is_for_own_shop" label="This Banner For Own Shop" :checked="(bool) old('is_for_own_shop', $banner_setup->is_for_own_shop)" />

            <input type="hidden" name="is_active" value="0">
            <x-checkbox name="is_active" label="Active" :checked="(bool) old('is_active', $banner_setup->is_active)" />

            <div class="flex justify-end pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Update Banner
                </button>
            </div>
        </div>
    </form>

    <script>
        const bannerInput = document.getElementById('banner_file');
        const bannerPreview = document.getElementById('banner_preview');
        if (bannerInput && bannerPreview) {
            bannerInput.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    bannerPreview.src = e.target?.result;
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</x-admin-layout>
