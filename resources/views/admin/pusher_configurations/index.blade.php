<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Pusher Configuration']]" />
    <h1 class="text-4xl font-semibold">Pusher Configuration</h1>

    <form method="POST" action="{{ route('admin.pusher_config.update') }}" class="mx-auto max-w-5xl rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        <x-form-input label="PUSHER APP ID" name="app_id" :value="$pusher['app_id']" required />
        <x-form-input label="PUSHER APP KEY" name="app_key" :value="$pusher['app_key']" required />
        <x-form-input label="PUSHER APP SECRET" name="app_secret" :value="$pusher['app_secret']" required />
        <x-form-input label="PUSHER APP CLUSTER" name="cluster" :value="$pusher['cluster']" required />
        <button class="mt-4 rounded bg-rose-600 px-5 py-2 text-white">Save And Update</button>
    </form>
</x-admin-layout>


