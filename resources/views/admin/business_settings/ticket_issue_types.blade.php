<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Ticket Issue Types'],
    ]" />

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-slate-900">Ticket Issue Types</h1>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <div class="mb-4">
            <form method="POST" action="{{ route('admin.business_settings.ticket_issue_types.store') }}" class="flex gap-2">
                @csrf
                <input type="text" name="name" placeholder="Create Ticket Issue Type" class="w-full rounded border border-slate-300 px-3 py-2 text-sm" required>
                <button type="submit" class="inline-flex items-center rounded-lg bg-pink-600 px-5 py-2 font-semibold text-white hover:bg-pink-700">
                    <i class="fas fa-plus-circle mr-2"></i>Add Ticket Issue Type
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-4 py-3 text-left">SL</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($types as $index => $type)
                        <tr class="border-b border-slate-100">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">{{ $type['name'] }}</td>
                            <td class="px-4 py-3">{{ !empty($type['is_active']) ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3">
                                <details>
                                    <summary class="cursor-pointer rounded bg-sky-50 px-2 py-1 text-sky-700">Edit</summary>
                                    <form method="POST" action="{{ route('admin.business_settings.ticket_issue_types.update', $type['id']) }}" class="mt-2 flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $type['name'] }}" class="rounded border border-slate-300 px-2 py-1 text-sm">
                                        <input type="hidden" name="is_active" value="0">
                                        <label class="inline-flex items-center gap-1 text-xs"><input type="checkbox" name="is_active" value="1" @checked(!empty($type['is_active']))>Active</label>
                                        <button type="submit" class="rounded bg-indigo-600 px-2 py-1 text-xs text-white">Save</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.business_settings.ticket_issue_types.delete', $type['id']) }}" onsubmit="return confirm('Delete this issue type?')" class="mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded bg-red-50 px-2 py-1 text-xs text-red-700">Delete</button>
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
