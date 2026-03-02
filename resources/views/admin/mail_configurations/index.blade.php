<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Mail Config']]" />
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Mail Configuration</h1>
        <p class="mt-2 text-gray-600">Save SMTP details and send a test email to verify delivery.</p>
    </div>

    <div class="space-y-6">
        <form method="POST" action="{{ route('admin.mail_config.test') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            <h2 class="mb-4 text-xl font-semibold text-gray-900">Send Test Mail</h2>
            <x-form-input label="To / Recipient Email" name="recipient" type="email" placeholder="Recipient's Email" required />
            <x-form-input label="Message" name="message" type="textarea" rows="2" placeholder="Message to be sent" required />
            <div class="text-right"><button class="rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Send Email</button></div>
        </form>

        <form method="POST" action="{{ route('admin.mail_config.update') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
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
            <button class="mt-5 rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Save And Update</button>
        </form>
    </div>
</x-admin-layout>


