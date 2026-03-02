<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Pusher Configuration']]" />
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Pusher Configuration</h1>
        <p class="mt-2 text-gray-600">Set your Pusher credentials for realtime broadcast events.</p>
    </div>

    <form method="POST" action="{{ route('admin.pusher_config.update') }}" class="mx-auto max-w-5xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input label="Pusher App ID" name="app_id" :value="$pusher['app_id']" required />
            <x-form-input label="Pusher App Key" name="app_key" :value="$pusher['app_key']" required />
            <x-form-input label="Pusher App Secret" name="app_secret" :value="$pusher['app_secret']" required />
            <x-form-input label="Pusher App Cluster" name="cluster" :value="$pusher['cluster']" required />
        </div>
        <button class="mt-5 rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Save And Update</button>
    </form>
</x-admin-layout>


