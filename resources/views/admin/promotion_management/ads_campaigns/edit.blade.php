<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Promotion Management', 'url' => route('admin.promotion_management.ads_campaigns.index')],
        ['label' => 'Edit Ad'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Ad</h1>
    </div>

    <form method="POST" action="{{ route('admin.promotion_management.ads_campaigns.update', $ads_campaign) }}" enctype="multipart/form-data" class="max-w-4xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <x-form-input label="Title" name="title" :value="old('title', $ads_campaign->title)" placeholder="Enter Short Title" required />

            <div class="space-y-2">
                <div class="flex h-80 items-center justify-center overflow-hidden rounded-lg border border-slate-300 bg-slate-100">
                    <img id="ad_preview" src="{{ $ads_campaign->image_url }}" alt="Ad preview" class="h-full w-full object-cover">
                </div>
                <x-form-input id="ad_file" label="Ad Ratio (400 x 250 px)" name="ad_file" type="file" accept=".jpg,.jpeg,.png,.webp" />
            </div>

            <input type="hidden" name="is_active" value="0">
            <x-checkbox name="is_active" label="Active" :checked="(bool) old('is_active', $ads_campaign->is_active)" />

            <div class="flex justify-end pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Update Ad
                </button>
            </div>
        </div>
    </form>

    <script>
        const adInput = document.getElementById('ad_file');
        const adPreview = document.getElementById('ad_preview');
        if (adInput && adPreview) {
            adInput.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    adPreview.src = e.target?.result;
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</x-admin-layout>
