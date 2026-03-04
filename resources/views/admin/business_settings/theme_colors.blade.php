<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Theme Colors'],
    ]" />

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Theme Colors Settings</h1>
    </div>

    <form method="POST" action="{{ route('admin.business_settings.theme_colors.update') }}" class="space-y-6">
        @csrf
        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-2xl font-semibold">Current Color</h2>
            </div>
            <div class="grid gap-4 p-5 md:grid-cols-2">
                <x-form-input label="Primary" name="primary" :value="$settings['primary'] ?? '#eb2e61'" required />
                <x-form-input label="Secondary" name="secondary" :value="$settings['secondary'] ?? '#fbd5df'" required />
            </div>
            <div class="px-5 pb-5">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2 font-medium text-white hover:bg-indigo-700">
                    <i data-lucide="save" class="mr-2 h-4 w-4"></i>Save and Update
                </button>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-2xl font-semibold">Available Colors Palette</h2>
            </div>
            <div class="flex flex-wrap gap-3 p-5">
                @foreach (($settings['palette'] ?? []) as $color)
                    <div class="w-24 rounded border border-slate-200 p-2 text-center">
                        <div class="mb-2 h-10 rounded" style="background: {{ $color }}"></div>
                        <p class="text-xs">{{ $color }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</x-admin-layout>
