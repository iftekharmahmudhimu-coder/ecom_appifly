<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Social Links'],
    ]" />

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Social Link List</h1>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-4 py-3 text-left">SL</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Link</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($links as $index => $link)
                        <tr class="border-b border-slate-100">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3"><i class="{{ $link['icon'] ?? 'fas fa-link' }} mr-2"></i>{{ $link['name'] ?? '' }}</td>
                            <td class="px-4 py-3">{{ $link['link'] ?: '--' }}</td>
                            <td class="px-4 py-3">{{ !empty($link['is_active']) ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3">
                                <details>
                                    <summary class="cursor-pointer rounded bg-sky-50 px-2 py-1 text-sky-700">Edit</summary>
                                    <form method="POST" action="{{ route('admin.business_settings.social_links.update', $link['id']) }}" class="mt-2 grid gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $link['name'] }}" class="rounded border border-slate-300 px-2 py-1 text-sm">
                                        <input type="url" name="link" value="{{ $link['link'] }}" class="rounded border border-slate-300 px-2 py-1 text-sm">
                                        <input type="hidden" name="is_active" value="0">
                                        <label class="inline-flex items-center gap-1 text-xs"><input type="checkbox" name="is_active" value="1" @checked(!empty($link['is_active']))>Active</label>
                                        <button type="submit" class="rounded bg-indigo-600 px-2 py-1 text-xs text-white">Save</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
