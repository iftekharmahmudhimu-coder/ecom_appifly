<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'CMS'],
        ['label' => 'Footer'],
    ]" />

    <div class="mb-2"><h1 class="text-4xl font-semibold">Footer</h1></div>


    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h3 class="text-2xl font-semibold">Menus</h3>
            <p class="text-sm text-slate-500">Drag and Drop to use menu</p>
            @foreach ($menus as $item)
                <div class="mt-2 flex items-center gap-2 rounded border border-slate-200 p-2"><span class="rounded bg-rose-100 px-2 py-1 text-rose-600">&#x2195;</span>{{ $item['label'] }}</div>
            @endforeach
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h3 class="text-2xl font-semibold">Pages</h3>
            <p class="text-sm text-slate-500">Drag and Drop to use page</p>
            @foreach ($pages as $item)
                <div class="mt-2 flex items-center gap-2 rounded border border-slate-200 p-2"><span class="rounded bg-rose-100 px-2 py-1 text-rose-600">&#x2195;</span>{{ $item['name'] }}</div>
            @endforeach
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <h3 class="text-2xl font-semibold">Disabled Items</h3>
            <p class="text-sm text-slate-500">Drag and Drop to enable or disable</p>
            <p class="mt-4 italic text-slate-500">No disabled items</p>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <h3 class="text-3xl font-semibold">Footer Structure</h3>
        <p class="mb-4 text-sm text-slate-500">Drag and Drop to reorder both sections and items</p>
        <div class="grid gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 p-3">
                <div class="mb-2 rounded bg-rose-600 p-3 font-semibold text-white">Ready eCommerce</div>
                <div class="rounded border border-slate-200 p-2">01711257498</div>
                <div class="mt-2 rounded border border-slate-200 p-2">The ultimate all-in-one solution for your eCommerce business worldwide</div>
            </div>
            <div class="rounded-xl border border-slate-200 p-3"><div class="mb-2 text-3xl font-semibold">Quick Links</div><div class="space-y-2"><div class="rounded border p-2">Products</div><div class="rounded border p-2">Most Popular</div><div class="rounded border p-2">Best Deal</div></div></div>
            <div class="rounded-xl border border-slate-200 p-3"><div class="mb-2 text-3xl font-semibold">Company</div><div class="space-y-2"><div class="rounded border p-2">About us</div><div class="rounded border p-2">Contact</div><div class="rounded border p-2">Terms & Conditions</div></div></div>
            <div class="rounded-xl border border-slate-200 p-3"><div class="mb-2 text-3xl font-semibold">Download our app</div><div class="rounded border p-2">App Store / Play Store</div><div class="mt-2 rounded border p-2">Social Icons</div></div>
        </div>
    </div>
</x-admin-layout>


