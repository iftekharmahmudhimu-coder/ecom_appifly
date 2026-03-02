<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Firebase Notification']]" />
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Firebase Notification</h1>
            <p class="mt-2 text-gray-600">Upload your Firebase service account JSON to enable push notifications.</p>
        </div>
        <a href="https://firebase.google.com/docs/admin/setup" target="_blank" class="text-slate-700 underline">Get instructions</a>
    </div>

    @if (empty($firebase['json_path']))
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-5 text-rose-900">
            <div class="text-2xl font-semibold">Firebase Configuration Incomplete</div>
            <div>Please complete Firebase configuration to enable notifications. Notifications will not be sent without it.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.firebase_config.update') }}" enctype="multipart/form-data" class="rounded-lg border border-gray-200 bg-white p-6 text-center shadow-sm">
        @csrf
        <div class="mb-4 text-2xl font-semibold text-gray-900">Select Generated JSON File</div>
        <label for="firebase_json" class="mx-auto block max-w-3xl cursor-pointer rounded-xl border-2 border-dashed border-indigo-300 p-12 text-slate-500 hover:bg-indigo-50">
            <div class="text-5xl text-indigo-600">&#8679;</div>
            <div class="mt-3 text-xl">Drop file here or click to upload</div>
        </label>
        <input id="firebase_json" type="file" name="firebase_json" accept=".json" class="hidden" required>
        @if (!empty($firebase['json_path']))
            <p class="mt-3 text-sm text-slate-600">Current file: {{ $firebase['json_path'] }}</p>
        @endif
        <button class="mt-5 rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Upload JSON</button>
    </form>
</x-admin-layout>


