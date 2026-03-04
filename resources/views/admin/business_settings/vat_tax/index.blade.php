<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'VAT & Tax'],
    ]" />

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">VAT & Tax</h1>
    </div>

    <div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 p-4 text-sky-800">
        <p><strong>Important Information:</strong> VAT and Taxes are calculated based on your order. If you have multiple rates active, totals will be shown in checkout.</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <div class="mb-5">
            <h2 class="text-2xl font-semibold">Add Tax</h2>
        </div>
        <form method="POST" action="{{ route('admin.business_settings.vat_tax.store') }}" class="grid gap-4 md:grid-cols-3">
            @csrf
            <x-form-input label="Name" name="name" :value="old('name')" placeholder="VAT, GST" required />
            <x-form-input label="Percentage" name="percentage" type="number" min="0" step="0.01" :value="old('percentage')" required />
            <div class="flex items-end">
                <button type="submit" class="inline-flex items-center rounded-lg bg-pink-600 px-6 py-2 font-medium text-white hover:bg-pink-700">
                    <i class="fas fa-plus-circle mr-2"></i>Add Tax
                </button>
            </div>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-4 py-3 text-left">SL</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Percentage</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($taxes as $index => $tax)
                        <tr class="border-b border-slate-100">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">{{ $tax['name'] }}</td>
                            <td class="px-4 py-3">{{ $tax['percentage'] }}%</td>
                            <td class="px-4 py-3">{{ !empty($tax['is_active']) ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3">
                                <details>
                                    <summary class="cursor-pointer rounded bg-sky-50 px-2 py-1 text-sky-700">Edit</summary>
                                    <form method="POST" action="{{ route('admin.business_settings.vat_tax.update', $tax['id']) }}" class="mt-2 flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $tax['name'] }}" class="rounded border border-slate-300 px-2 py-1 text-sm">
                                        <input type="number" name="percentage" min="0" step="0.01" value="{{ $tax['percentage'] }}" class="w-24 rounded border border-slate-300 px-2 py-1 text-sm">
                                        <input type="hidden" name="is_active" value="0">
                                        <label class="inline-flex items-center gap-1 text-xs"><input type="checkbox" name="is_active" value="1" @checked(!empty($tax['is_active']))>Active</label>
                                        <button type="submit" class="rounded bg-indigo-600 px-2 py-1 text-xs text-white">Save</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.business_settings.vat_tax.delete', $tax['id']) }}" onsubmit="return confirm('Delete this tax?')" class="mt-1">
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
