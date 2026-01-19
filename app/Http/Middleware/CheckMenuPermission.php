<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMenuPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $menuId): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect('/login');
        }

        // Superadmin has access to all menus
        if ($user->is_superadmin) {
            return $next($request);
        }

        // Check if user can access this specific menu
        if (!$user->canAccessMenu($menuId)) {
            abort(403, 'You do not have permission to access this menu.');
        }

        return $next($request);
    }
}
