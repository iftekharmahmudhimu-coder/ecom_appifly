<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Mail Config']]" />
    <h1 class="text-4xl font-semibold">Mail Configuration</h1>

    <div class="space-y-4">
        <form method="POST" action="{{ route('admin.mail_config.test') }}" class="rounded-xl border border-blue-200 bg-blue-50 p-4">
            @csrf
            <h2 class="mb-3 text-2xl">Send Test Mail</h2>
            <x-form-input label="To / Recipient Email" name="recipient" type="email" placeholder="Recipient's Email" required />
            <x-form-input label="Message" name="message" type="textarea" rows="2" placeholder="Message to be sent" required />
            <div class="text-right"><button class="rounded bg-rose-600 px-5 py-2 text-white">Send Email</button></div>
        </form>

        <form method="POST" action="{{ route('admin.mail_config.update') }}" class="rounded-xl border border-slate-200 bg-white p-5">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <x-form-input label="Mail Mailer" name="mailer" :value="$mail['mailer']" required />
                <x-form-input label="Mail Host" name="host" :value="$mail['host']" required />
                <x-form-input label="Mail Port" name="port" type="number" :value="$mail['port']" required />
                <x-form-input label="Mail User Name" name="username" :value="$mail['username']" placeholder="ex: example@gmail.com" />
                <x-form-input label="Mail Password" name="password" :value="$mail['password']" placeholder="Your app password" />
                <x-form-input label="Mail Encryption" name="encryption" :value="$mail['encryption']" placeholder="tls or ssl" />
                <x-form-input label="Mail From Address" name="from_address" type="email" :value="$mail['from_address']" required />
            </div>
            <button class="mt-4 rounded bg-rose-600 px-5 py-2 text-white">Save And Update</button>
        </form>
    </div>
</x-admin-layout>


