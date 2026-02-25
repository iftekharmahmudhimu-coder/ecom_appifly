<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Firebase Notification']]" />
    <div class="flex items-center justify-between">
        <h1 class="text-4xl font-semibold">Firebase Notification</h1>
        <a href="https://firebase.google.com/docs/admin/setup" target="_blank" class="text-slate-700 underline">Get instructions</a>
    </div>

    <div class="rounded-xl border border-rose-200 bg-rose-50 p-5 text-rose-900">
        <div class="text-2xl font-semibold">Firebase Configuration Incomplete</div>
        <div>Please complete Firebase configuration to enable notifications. Notifications will not be sent without it.</div>
    </div>

    <form method="POST" action="{{ route('admin.firebase_config.update') }}" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white p-6 text-center">
        @csrf
        <div class="mb-4 text-5xl font-semibold">Select generated Json File</div>
        <label for="firebase_json" class="mx-auto block max-w-3xl cursor-pointer rounded-xl border-2 border-dashed border-rose-400 p-16 text-slate-500 hover:bg-rose-50">
            <div class="text-7xl text-rose-600">&#8679;</div>
            <div class="mt-4 text-4xl">Drop file here or click to upload</div>
        </label>
        <input id="firebase_json" type="file" name="firebase_json" accept=".json" class="hidden" required>
        @if (!empty($firebase['json_path']))
            <p class="mt-3 text-sm text-slate-600">Current file: {{ $firebase['json_path'] }}</p>
        @endif
        <button class="mt-4 rounded bg-rose-600 px-5 py-2 text-white">Upload Json</button>
    </form>
</x-admin-layout>


