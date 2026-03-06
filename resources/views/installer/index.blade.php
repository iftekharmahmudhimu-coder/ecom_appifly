<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Installer | {{ config('app.name', 'Ready eCommerce') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900">
    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold">Ready eCommerce Installer</h1>
            <p class="mt-2 text-sm text-slate-600">Complete all steps and submit once at the end.</p>
            @if(($status['installed'] ?? false) === true)
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    Installation looks complete. Login at <code>/login</code> with <code>admin@example.com</code> / <code>password</code> (change it immediately).
                </div>
            @endif
        </div>

        @include('partials.alerts')

        <div class="mb-6 grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Server Requirements</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach($requirements as $row)
                        <li class="flex items-center justify-between rounded-md border px-3 py-2">
                            <span>{{ $row['label'] }}</span>
                            <span class="{{ $row['status'] ? 'text-emerald-700' : 'text-rose-700' }}">{{ $row['status'] ? 'OK' : 'Missing' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">File Permissions</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach($permissions as $row)
                        <li class="flex items-center justify-between rounded-md border px-3 py-2">
                            <span>{{ $row['path'] }}</span>
                            <span class="{{ $row['status'] ? 'text-emerald-700' : 'text-rose-700' }}">{{ $row['status'] ? 'Writable' : 'Not Writable' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <form id="installer-form" method="POST" action="{{ route('installer.complete') }}" class="rounded-xl bg-white p-6 shadow-sm" novalidate>
            @csrf

            <div class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold">
                <span class="step-pill rounded-full bg-indigo-600 px-3 py-1 text-white ring-2 ring-indigo-200" data-pill="1">1. Purchase</span>
                <span class="step-pill rounded-full bg-slate-200 px-3 py-1 text-slate-700" data-pill="2">2. App</span>
                <span class="step-pill rounded-full bg-slate-200 px-3 py-1 text-slate-700" data-pill="3">3. Database</span>
                <span class="step-pill rounded-full bg-slate-200 px-3 py-1 text-slate-700" data-pill="4">4. Complete</span>
            </div>

            <section class="step-section space-y-3" data-step="1">
                <h3 class="text-base font-semibold">Purchase Verification</h3>
                <input type="email" name="buyer_email" value="{{ old('buyer_email', $purchase['buyer_email'] ?? '') }}" placeholder="Buyer Email" class="w-full rounded-md border-slate-300 text-sm" required>
                <input type="text" name="domain" value="{{ old('domain', $purchase['domain'] ?? request()->getHost()) }}" placeholder="Domain" class="w-full rounded-md border-slate-300 text-sm" required>
                <input type="text" name="user_name" value="{{ old('user_name', $purchase['user_name'] ?? '') }}" placeholder="User Name" class="w-full rounded-md border-slate-300 text-sm" required>
                <input type="text" name="purchase_code" value="{{ old('purchase_code', $purchase['purchase_code'] ?? '') }}" placeholder="Purchase Code" class="w-full rounded-md border-slate-300 text-sm" required>
            </section>

            <section class="step-section hidden space-y-3" data-step="2">
                <h3 class="text-base font-semibold">Application Setup</h3>
                <input type="text" name="app_name" value="{{ old('app_name', $appConfig['app_name']) }}" placeholder="App Name" class="w-full rounded-md border-slate-300 text-sm" required>
                <input type="url" name="app_url" value="{{ old('app_url', $appConfig['app_url']) }}" placeholder="App URL" class="w-full rounded-md border-slate-300 text-sm" required>
                <input type="text" name="app_timezone" value="{{ old('app_timezone', $appConfig['app_timezone']) }}" placeholder="Timezone" class="w-full rounded-md border-slate-300 text-sm" required>
                <select name="app_env" class="w-full rounded-md border-slate-300 text-sm" required>
                    @foreach(['local', 'production', 'staging'] as $env)
                        <option value="{{ $env }}" @selected(old('app_env', $appConfig['app_env']) === $env)>{{ ucfirst($env) }}</option>
                    @endforeach
                </select>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="app_debug" value="1" @checked(old('app_debug', $appConfig['app_debug']))>
                    Enable debug mode
                </label>
            </section>

            <section class="step-section hidden space-y-3" data-step="3">
                <h3 class="text-base font-semibold">Database Setup</h3>
                <select name="db_connection" class="w-full rounded-md border-slate-300 text-sm" required>
                    @foreach(['mysql', 'pgsql', 'sqlite', 'sqlsrv'] as $conn)
                        <option value="{{ $conn }}" @selected(old('db_connection', $databaseConfig['db_connection']) === $conn)>{{ strtoupper($conn) }}</option>
                    @endforeach
                </select>
                <input type="text" name="db_host" value="{{ old('db_host', $databaseConfig['db_host']) }}" placeholder="DB Host" class="w-full rounded-md border-slate-300 text-sm">
                <input type="text" name="db_port" value="{{ old('db_port', $databaseConfig['db_port']) }}" placeholder="DB Port" class="w-full rounded-md border-slate-300 text-sm">
                <input type="text" name="db_database" value="{{ old('db_database', $databaseConfig['db_database']) }}" placeholder="Database Name" class="w-full rounded-md border-slate-300 text-sm" required>
                <input type="text" name="db_username" value="{{ old('db_username', $databaseConfig['db_username']) }}" placeholder="DB Username" class="w-full rounded-md border-slate-300 text-sm">
                <input type="password" name="db_password" value="{{ old('db_password', $databaseConfig['db_password']) }}" placeholder="DB Password" class="w-full rounded-md border-slate-300 text-sm">
            </section>

            <section class="step-section hidden space-y-3" data-step="4">
                <h3 class="text-base font-semibold">Final Submit</h3>
                <p class="text-sm text-slate-600">This will verify purchase, save config, migrate and seed database, then finish installation.</p>
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">Change default credentials immediately after login.</div>
            </section>

            <div class="mt-6 flex items-center justify-between">
                <button type="button" id="prev-btn" class="rounded-md border border-indigo-200 bg-white px-4 py-2 text-sm font-medium text-indigo-700">Previous</button>
                <button type="button" id="next-btn" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Next</button>
                <button type="submit" id="submit-btn" class="hidden rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60">
                    Complete Installation
                </button>
            </div>
        </form>
    </main>

    <script>
        (function () {
            const form = document.getElementById('installer-form');
            const sections = Array.from(document.querySelectorAll('.step-section'));
            const pills = Array.from(document.querySelectorAll('.step-pill'));
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const submitBtn = document.getElementById('submit-btn');
            let step = 1;

            function render() {
                sections.forEach((section) => {
                    section.classList.toggle('hidden', Number(section.dataset.step) !== step);
                });

                pills.forEach((pill) => {
                    const pillStep = Number(pill.dataset.pill);
                    const active = pillStep === step;
                    pill.classList.toggle('bg-indigo-600', active);
                    pill.classList.toggle('text-white', active);
                    pill.classList.toggle('ring-2', active);
                    pill.classList.toggle('ring-indigo-200', active);
                    pill.classList.toggle('bg-slate-200', !active);
                    pill.classList.toggle('text-slate-700', !active);
                    pill.classList.toggle('ring-0', !active);
                });

                prevBtn.disabled = step === 1;
                prevBtn.classList.toggle('opacity-50', step === 1);
                nextBtn.classList.toggle('hidden', step === 4);
                submitBtn.classList.toggle('hidden', step !== 4);
            }

            nextBtn.addEventListener('click', function () {
                if (step < 4) step += 1;
                render();
            });

            prevBtn.addEventListener('click', function () {
                if (step > 1) step -= 1;
                render();
            });

            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
            });

            render();
        })();
    </script>
</body>
</html>
