<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckPurchaseInstallation
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeName = (string) ($request->route()?->getName() ?? '');
        $isInstallerRoute = str_starts_with($routeName, 'installer.');
        $hasPurchase = $this->hasPurchaseData();

        if (!$hasPurchase && !$isInstallerRoute) {
            return redirect()->route('installer.index');
        }

        if ($hasPurchase && $isInstallerRoute) {
            if (Auth::check()) {
                return redirect()->route('dashboard');
            }

            return redirect()->route('login');
        }

        return $next($request);
    }

    private function hasPurchaseData(): bool
    {
        $enabled = filter_var((string) env('LICENSE_DB_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN);

        // Primary source: external license database active purchase.
        try {
            if ($enabled) {
                $table = (string) env('LICENSE_DB_TABLE', 'purchases');
                $statusColumn = (string) env('LICENSE_DB_STATUS_COLUMN', 'status');
                $statusValue = (string) env('LICENSE_DB_STATUS_VALUE', '1');

                $query = DB::connection('license')->table($table);
                if ($statusColumn !== '') {
                    $query->where($statusColumn, $statusValue);
                }

                $query->whereNotNull('activated_at');

                if ($query->exists()) {
                    return true;
                }
            }
        } catch (\Throwable) {
            // Fall through to installer file fallback.
        }

        // Fallback source: pre-install temporary file.
        try {
            $path = storage_path('app/installer/settings.json');
            if (!file_exists($path)) {
                return false;
            }

            $decoded = json_decode((string) file_get_contents($path), true);
            if (!is_array($decoded)) {
                return false;
            }

            $purchase = $decoded['installation_purchase'] ?? [];
            return is_array($purchase) && !empty(trim((string) ($purchase['purchase_code'] ?? '')));
        } catch (\Throwable) {
            return false;
        }
    }
}
