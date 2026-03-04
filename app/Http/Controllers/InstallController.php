<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InstallController extends Controller
{
    public function index()
    {
        return view('installer.index', [
            'requirements' => $this->requirements(),
            'permissions' => $this->permissions(),
            'purchase' => $this->getPurchaseData(),
            'appConfig' => $this->appConfig(),
            'databaseConfig' => $this->databaseConfig(),
            'status' => $this->installationStatus(),
        ]);
    }

    public function savePurchase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'buyer_email' => ['required', 'email', 'max:190'],
            'domain' => ['required', 'string', 'max:190'],
            'user_name' => ['required', 'string', 'max:120'],
            'purchase_code' => ['required', 'string', 'max:190'],
        ]);

        [$isValid, $message] = $this->verifyPurchaseInExternalDatabase(
            (string) $validated['user_name'],
            (string) $validated['purchase_code']
        );
        if (!$isValid) {
            return back()->with('error', $message ?: 'Purchase code verification failed.');
        }

        $payload = [
            'buyer_email' => (string) $validated['buyer_email'],
            'domain' => (string) $validated['domain'],
            'user_name' => (string) $validated['user_name'],
            'purchase_code' => (string) $validated['purchase_code'],
            'saved_at' => now()->toDateTimeString(),
        ];

        if (!$this->activatePurchaseInExternalDatabase($payload)) {
            return back()->with('error', 'Matched purchase found, but could not mark it active in license database.');
        }

        // Local cache only for installer field prefill.
        $this->writeFileSetting('installation_purchase', $payload);

        return back()->with('success', 'Purchase matched and activated successfully.');
    }

    public function saveApplication(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:120'],
            'app_url' => ['required', 'url', 'max:255'],
            'app_timezone' => ['required', 'string', 'max:120'],
            'app_env' => ['required', 'in:local,production,staging'],
            'app_debug' => ['nullable', 'boolean'],
        ]);

        $written = $this->writeEnv([
            'APP_NAME' => '"' . $validated['app_name'] . '"',
            'APP_URL' => $validated['app_url'],
            'APP_TIMEZONE' => $validated['app_timezone'],
            'APP_ENV' => $validated['app_env'],
            'APP_DEBUG' => $request->boolean('app_debug') ? 'true' : 'false',
        ]);

        if (!$written) {
            return back()->with('error', '.env could not be updated. Check file permissions.');
        }

        Artisan::call('config:clear');

        return back()->with('success', 'Application configuration saved to .env.');
    }

    public function saveDatabase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'db_connection' => ['required', 'in:mysql,pgsql,sqlite,sqlsrv'],
            'db_host' => ['nullable', 'string', 'max:120'],
            'db_port' => ['nullable', 'string', 'max:10'],
            'db_database' => ['required', 'string', 'max:255'],
            'db_username' => ['nullable', 'string', 'max:120'],
            'db_password' => ['nullable', 'string', 'max:190'],
        ]);

        $written = $this->writeEnv([
            'DB_CONNECTION' => $validated['db_connection'],
            'DB_HOST' => $validated['db_host'] ?? '127.0.0.1',
            'DB_PORT' => $validated['db_port'] ?? '3306',
            'DB_DATABASE' => $validated['db_database'],
            'DB_USERNAME' => $validated['db_username'] ?? 'root',
            'DB_PASSWORD' => $validated['db_password'] ?? '',
        ]);

        if (!$written) {
            return back()->with('error', 'Database settings could not be written to .env.');
        }

        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        return back()->with('success', 'Database configuration saved to .env.');
    }

    public function runInstallation(): RedirectResponse
    {
        if (!$this->canInstall()) {
            return back()->with('error', 'Server requirements or file permissions are not ready.');
        }

        try {
            $purchase = $this->getPurchaseData();
            if (empty($purchase['user_name']) || empty($purchase['purchase_code'])) {
                return back()->with('error', 'Purchase information is missing. Submit purchase details first.');
            }

            [$isValid, $message] = $this->verifyPurchaseInExternalDatabase(
                (string) $purchase['user_name'],
                (string) $purchase['purchase_code']
            );
            if (!$isValid) {
                return back()->with('error', $message ?: 'Purchase code verification failed.');
            }

            if (!$this->activatePurchaseInExternalDatabase($purchase)) {
                return back()->with('error', 'Could not mark purchase as active in license database.');
            }

            Artisan::call('key:generate', ['--force' => true]);
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);

            try {
                Artisan::call('storage:link');
            } catch (\Throwable) {
            }

            $this->writeEnv(['APP_INSTALLED' => 'true']);

            Artisan::call('config:clear');
            Artisan::call('cache:clear');

            return back()->with('success', 'Installation completed. Login at /login using admin@example.com / password and change credentials immediately.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Installation failed: ' . $e->getMessage());
        }
    }

    public function completeInstallation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'buyer_email' => ['required', 'email', 'max:190'],
            'domain' => ['required', 'string', 'max:190'],
            'user_name' => ['required', 'string', 'max:120'],
            'purchase_code' => ['required', 'string', 'max:190'],

            'app_name' => ['required', 'string', 'max:120'],
            'app_url' => ['required', 'url', 'max:255'],
            'app_timezone' => ['required', 'string', 'max:120'],
            'app_env' => ['required', 'in:local,production,staging'],
            'app_debug' => ['nullable', 'boolean'],

            'db_connection' => ['required', 'in:mysql,pgsql,sqlite,sqlsrv'],
            'db_host' => ['nullable', 'string', 'max:120'],
            'db_port' => ['nullable', 'string', 'max:10'],
            'db_database' => ['required', 'string', 'max:255'],
            'db_username' => ['nullable', 'string', 'max:120'],
            'db_password' => ['nullable', 'string', 'max:190'],
        ]);

        [$isValid, $message] = $this->verifyPurchaseInExternalDatabase(
            (string) $validated['user_name'],
            (string) $validated['purchase_code']
        );
        if (!$isValid) {
            return back()->withInput()->with('error', $message ?: 'Purchase code verification failed.');
        }

        $purchasePayload = [
            'buyer_email' => (string) $validated['buyer_email'],
            'domain' => (string) $validated['domain'],
            'user_name' => (string) $validated['user_name'],
            'purchase_code' => (string) $validated['purchase_code'],
            'saved_at' => now()->toDateTimeString(),
        ];

        if (!$this->activatePurchaseInExternalDatabase($purchasePayload)) {
            return back()->withInput()->with('error', 'Matched purchase found, but could not mark it active in license database.');
        }

        $this->writeFileSetting('installation_purchase', $purchasePayload);

        $appWritten = $this->writeEnv([
            'APP_NAME' => '"' . $validated['app_name'] . '"',
            'APP_URL' => $validated['app_url'],
            'APP_TIMEZONE' => $validated['app_timezone'],
            'APP_ENV' => $validated['app_env'],
            'APP_DEBUG' => $request->boolean('app_debug') ? 'true' : 'false',
        ]);

        $dbWritten = $this->writeEnv([
            'DB_CONNECTION' => $validated['db_connection'],
            'DB_HOST' => $validated['db_host'] ?? '127.0.0.1',
            'DB_PORT' => $validated['db_port'] ?? '3306',
            'DB_DATABASE' => $validated['db_database'],
            'DB_USERNAME' => $validated['db_username'] ?? 'root',
            'DB_PASSWORD' => (string) ($validated['db_password'] ?? ''),
        ]);

        if (!$appWritten || !$dbWritten) {
            return back()->withInput()->with('error', 'Could not write all environment values to .env.');
        }

        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        if (!$this->canInstall()) {
            return back()->withInput()->with('error', 'Server requirements or file permissions are not ready.');
        }

        try {
            Artisan::call('key:generate', ['--force' => true]);
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);

            try {
                Artisan::call('storage:link');
            } catch (\Throwable) {
            }

            $this->writeEnv(['APP_INSTALLED' => 'true']);
            Artisan::call('config:clear');
            Artisan::call('cache:clear');

            return back()->with('success', 'Installation completed. Login at /login using admin@example.com / password and change credentials immediately.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Installation failed: ' . $e->getMessage());
        }
    }

    private function requirements(): array
    {
        return [
            ['label' => 'PHP >= 8.1', 'status' => version_compare(PHP_VERSION, '8.1.0', '>=')],
            ['label' => 'BCMath Extension', 'status' => extension_loaded('bcmath')],
            ['label' => 'Ctype Extension', 'status' => extension_loaded('ctype')],
            ['label' => 'cURL Extension', 'status' => extension_loaded('curl')],
            ['label' => 'FileInfo Extension', 'status' => extension_loaded('fileinfo')],
            ['label' => 'JSON Extension', 'status' => extension_loaded('json')],
            ['label' => 'Mbstring Extension', 'status' => extension_loaded('mbstring')],
            ['label' => 'OpenSSL Extension', 'status' => extension_loaded('openssl')],
            ['label' => 'PDO Extension', 'status' => extension_loaded('pdo')],
            ['label' => 'Tokenizer Extension', 'status' => extension_loaded('tokenizer')],
            ['label' => 'XML Extension', 'status' => extension_loaded('xml')],
        ];
    }

    private function permissions(): array
    {
        return [
            ['path' => 'storage/', 'status' => is_writable(storage_path())],
            ['path' => 'bootstrap/cache/', 'status' => is_writable(base_path('bootstrap/cache'))],
            ['path' => '.env', 'status' => is_writable(base_path('.env')) || !file_exists(base_path('.env'))],
        ];
    }

    private function appConfig(): array
    {
        return [
            'app_name' => config('app.name', ''),
            'app_url' => config('app.url', ''),
            'app_timezone' => config('app.timezone', 'UTC'),
            'app_env' => config('app.env', 'local'),
            'app_debug' => (bool) config('app.debug', false),
        ];
    }

    private function databaseConfig(): array
    {
        return [
            'db_connection' => (string) config('database.default', 'mysql'),
            'db_host' => (string) env('DB_HOST', '127.0.0.1'),
            'db_port' => (string) env('DB_PORT', '3306'),
            'db_database' => (string) env('DB_DATABASE', ''),
            'db_username' => (string) env('DB_USERNAME', 'root'),
            'db_password' => (string) env('DB_PASSWORD', ''),
        ];
    }

    private function installationStatus(): array
    {
        try {
            if (!Schema::hasTable('users')) {
                return ['installed' => false];
            }

            return ['installed' => User::query()->exists()];
        } catch (\Throwable) {
            return ['installed' => false];
        }
    }

    private function canInstall(): bool
    {
        $requirementsReady = collect($this->requirements())->every(fn(array $row) => (bool) ($row['status'] ?? false));
        $permissionsReady = collect($this->permissions())->every(fn(array $row) => (bool) ($row['status'] ?? false));

        return $requirementsReady && $permissionsReady;
    }

    private function getPurchaseData(): array
    {
        $cached = $this->readFileSetting('installation_purchase', []);
        if (!empty($cached)) {
            return $cached;
        }

        $enabled = filter_var((string) env('LICENSE_DB_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN);
        if (!$enabled) {
            return [];
        }

        $table = (string) env('LICENSE_DB_TABLE', 'purchases');
        $userColumn = (string) env('LICENSE_DB_USER_COLUMN', 'user_name');
        $codeColumn = (string) env('LICENSE_DB_CODE_COLUMN', 'purchase_code');
        $statusColumn = (string) env('LICENSE_DB_STATUS_COLUMN', 'status');
        $statusValue = (string) env('LICENSE_DB_STATUS_VALUE', '1');

        try {
            $query = DB::connection('license')->table($table);
            if ($statusColumn !== '') {
                $query->where($statusColumn, $statusValue);
            }
            $row = $query->orderByDesc('id')->first();
            if (!$row) {
                return [];
            }

            return [
                'buyer_email' => (string) ($row->buyer_email ?? ''),
                'domain' => (string) ($row->domain ?? ''),
                'user_name' => (string) ($row->{$userColumn} ?? ''),
                'purchase_code' => (string) ($row->{$codeColumn} ?? ''),
                'saved_at' => now()->toDateTimeString(),
            ];
        } catch (\Throwable) {
            return [];
        }
    }

    private function writeEnv(array $pairs): bool
    {
        $envPath = base_path('.env');
        if (!file_exists($envPath)) {
            if (!file_exists(base_path('.env.example'))) {
                return false;
            }
            copy(base_path('.env.example'), $envPath);
        }

        $content = file_get_contents($envPath);
        if ($content === false) {
            return false;
        }

        foreach ($pairs as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $content)) {
                $updated = preg_replace($pattern, $replacement, $content);
                if ($updated === null) {
                    return false;
                }
                $content = $updated;
            } else {
                $content .= PHP_EOL . $replacement;
            }
        }

        return file_put_contents($envPath, $content) !== false;
    }

    private function installerSettingsPath(): string
    {
        return storage_path('app/installer/settings.json');
    }

    private function readFileSetting(string $key, array $default): array
    {
        $path = $this->installerSettingsPath();
        if (!file_exists($path)) {
            return $default;
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return $default;
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $default;
        }

        $value = $decoded[$key] ?? $default;
        return is_array($value) ? $value : $default;
    }

    private function writeFileSetting(string $key, array $value): bool
    {
        $path = $this->installerSettingsPath();
        $dir = dirname($path);
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return false;
        }

        $payload = [];
        if (file_exists($path)) {
            $raw = file_get_contents($path);
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }

        $payload[$key] = $value;
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return false;
        }

        return file_put_contents($path, $json) !== false;
    }

    private function verifyPurchaseInExternalDatabase(string $userName, string $purchaseCode): array
    {
        $enabled = filter_var((string) env('LICENSE_DB_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN);
        if (!$enabled) {
            return [true, null];
        }

        $table = (string) env('LICENSE_DB_TABLE', 'purchases');
        $userColumn = (string) env('LICENSE_DB_USER_COLUMN', 'user_name');
        $codeColumn = (string) env('LICENSE_DB_CODE_COLUMN', 'purchase_code');
        try {
            $query = DB::connection('license')
                ->table($table)
                ->where($userColumn, $userName)
                ->where($codeColumn, $purchaseCode);

            $exists = $query->exists();

            if (!$exists) {
                return [false, 'Purchase code not found for this user in license database.'];
            }

            return [true, null];
        } catch (\Throwable $e) {
            return [false, 'Could not verify purchase code in external license database: ' . $e->getMessage()];
        }
    }

    private function activatePurchaseInExternalDatabase(array $payload): bool
    {
        $enabled = filter_var((string) env('LICENSE_DB_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN);
        if (!$enabled) {
            return true;
        }

        $table = (string) env('LICENSE_DB_TABLE', 'purchases');
        $userColumn = (string) env('LICENSE_DB_USER_COLUMN', 'user_name');
        $codeColumn = (string) env('LICENSE_DB_CODE_COLUMN', 'purchase_code');
        $statusColumn = (string) env('LICENSE_DB_STATUS_COLUMN', 'status');
        $statusValue = (string) env('LICENSE_DB_STATUS_VALUE', '1');

        try {
            $connection = DB::connection('license');
            $query = $connection->table($table)
                ->where($userColumn, (string) ($payload['user_name'] ?? ''))
                ->where($codeColumn, (string) ($payload['purchase_code'] ?? ''));

            if (!$query->exists()) {
                return false;
            }

            $updateData = [];
            if ($statusColumn !== '') {
                $updateData[$statusColumn] = $statusValue;
            }

            try {
                $columns = Schema::connection('license')->getColumnListing($table);
                if (in_array('buyer_email', $columns, true)) {
                    $updateData['buyer_email'] = (string) ($payload['buyer_email'] ?? '');
                }
                if (in_array('domain', $columns, true)) {
                    $updateData['domain'] = (string) ($payload['domain'] ?? '');
                }
                if (in_array('activated_at', $columns, true)) {
                    $updateData['activated_at'] = now();
                }
            } catch (\Throwable) {
            }

            if (!empty($updateData)) {
                $query->update($updateData);
            }

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
