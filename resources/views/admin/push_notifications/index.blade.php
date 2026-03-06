<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Push Notification'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Push Notification</h1>
        <p class="mt-2 text-gray-600">Send push notifications to selected users.</p>
    </div>

    @if (empty($firebase['json_path']))
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
            <div class="flex items-center justify-between">
                <div>
                    <div class="font-semibold">Firebase Configuration Incomplete</div>
                    <div>Please complete Firebase configuration to enable notifications. Notifications will not be sent without it.</div>
                </div>
                <a href="{{ route('admin.firebase_config.index') }}" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Go to Config</a>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.push_notifications.send') }}" class="rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        <div class="grid grid-cols-1 gap-4">
            <x-form-input label="Title" name="title" placeholder="Notification Title" required />
            <x-form-input label="Message" name="message" type="textarea" rows="4" placeholder="Notification Message..." required />
        </div>

        <div class="mt-4">
            <x-datatable title="Recipients" :id="$table_id" data-url="{{ $url }}" :data-columns="json_encode($columns)" data-server-side="true" :data-order="json_encode($order ?? [[1, 'desc']])">
                <thead class="bg-gray-50"><tr>@foreach($columns as $column)<th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ $column['th'] ?? ucfirst($column['data'] ?? '') }}</th>@endforeach</tr></thead>
            </x-datatable>
        </div>

        <button class="mt-4 rounded bg-indigo-600 px-5 py-2 text-white">Send Notification</button>
    </form>
</x-admin-layout>
