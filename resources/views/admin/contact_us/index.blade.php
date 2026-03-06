<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => 'Contact Us']]" />
    <h1 class="text-4xl font-semibold">Contact Us</h1>

    <form method="POST" action="{{ route('admin.contact_us.update') }}" class="mx-auto max-w-5xl rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        <x-form-input label="Phone Number" name="phone" :value="$contact['phone']" placeholder="Phone Number" />
        <x-form-input label="Whatsapp Number" name="whatsapp" :value="$contact['whatsapp']" placeholder="Whatsapp Number" />
        <x-form-input label="Messenger Link" name="messenger" :value="$contact['messenger']" placeholder="Messenger link" />
        <x-form-input label="Email Address" name="email" type="email" :value="$contact['email']" placeholder="Email Address" />
        <button class="mt-4 rounded bg-rose-600 px-5 py-2 text-white">Save And Update</button>
    </form>
</x-admin-layout>


