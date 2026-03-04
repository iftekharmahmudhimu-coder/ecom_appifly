<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Currency'],
    ]" />

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Currencies</h1>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <div class="mb-4 flex justify-end">
            <a href="{{ route('admin.business_settings.currency.create') }}" class="inline-flex items-center rounded-lg bg-pink-600 px-5 py-2 font-semibold text-white hover:bg-pink-700">
                <i class="fas fa-plus-circle mr-2"></i>Add Currency
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Symbol</th>
                        <th class="px-4 py-3 text-left">Rate</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($currencies as $currency)
                        <tr class="border-b border-slate-100">
                            <td class="px-4 py-3">{{ $currency['name'] }}</td>
                            <td class="px-4 py-3">{{ $currency['symbol'] }}</td>
                            <td class="px-4 py-3">{{ $currency['rate'] }} {{ !empty($currency['is_default']) ? '(Default)' : '(From USD)' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.business_settings.currency.edit', $currency['id']) }}" class="inline-flex items-center rounded-md bg-sky-50 px-2 py-1 text-sky-700 hover:bg-sky-100">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.business_settings.currency.delete', $currency['id']) }}" onsubmit="return confirm('Delete this currency?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-red-700 hover:bg-red-100">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
