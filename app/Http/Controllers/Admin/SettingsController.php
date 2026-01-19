<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Show the admin settings page.
     */
    public function index()
    {
        $settings = [
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'mail_driver' => config('mail.default'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_driver' => config('queue.default'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update application settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'setting_type' => ['required', 'in:general,email,security,advanced'],
            'app_name' => ['nullable', 'string', 'max:255'],
            'smtp_host' => ['nullable', 'string'],
            'smtp_port' => ['nullable', 'integer'],
            'smtp_username' => ['nullable', 'string'],
            'smtp_password' => ['nullable', 'string'],
            'session_timeout' => ['nullable', 'integer', 'min:1'],
            'max_login_attempts' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            // In a real app, you'd save these to a settings table or cache
            session()->put('app_settings', $validated);

            return redirect()->back()
                ->with('success', 'Settings updated successfully');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage());
        }
    }

    /**
     * Clear application cache.
     */
    public function clearCache(Request $request)
    {
        try {
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');

            return redirect()->back()
                ->with('success', 'Application cache cleared successfully');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    /**
     * Get system health status
     */
    public function getHealthStatus()
    {
        $health = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'storage' => $this->checkStorage(),
            'permissions' => $this->checkPermissions(),
        ];

        return response()->json($health);
    }

    /**
     * Check database connection
     */
    private function checkDatabase()
    {
        try {
            \DB::connection()->getPdo();
            return ['status' => 'success', 'message' => 'Database connected'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()];
        }
    }

    /**
     * Check cache driver
     */
    private function checkCache()
    {
        try {
            \Cache::put('health_check', 'ok', 60);
            $value = \Cache::get('health_check');
            \Cache::forget('health_check');

            return ['status' => 'success', 'message' => 'Cache driver working'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Cache driver failed: ' . $e->getMessage()];
        }
    }

    /**
     * Check storage write permissions
     */
    private function checkStorage()
    {
        try {
            $path = storage_path('logs/health-check.log');
            file_put_contents($path, 'Health check: ' . now());
            unlink($path);

            return ['status' => 'success', 'message' => 'Storage writable'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Storage not writable: ' . $e->getMessage()];
        }
    }

    /**
     * Check file permissions
     */
    private function checkPermissions()
    {
        $permissions = [
            'storage' => is_writable(storage_path()),
            'bootstrap_cache' => is_writable(bootstrap_path('cache')),
        ];

        if (in_array(false, $permissions)) {
            return ['status' => 'error', 'message' => 'Some directories are not writable'];
        }

        return ['status' => 'success', 'message' => 'All permissions correct'];
    }
}
