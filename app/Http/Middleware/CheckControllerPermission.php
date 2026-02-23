<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\Response;

class CheckControllerPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if (!$user) {
            return redirect('/login');
        }

        if ($user->is_superadmin || $user->is_superuser) {
            return $next($request);
        }

        $permission = $this->resolvePermissionName($request);
        if ($permission === null) {
            return $next($request);
        }

        $exists = Permission::query()
            ->where('name', $permission)
            ->where('guard_name', method_exists($user, 'permissionGuardName') ? $user->permissionGuardName() : 'web')
            ->exists();

        if (!$exists) {
            return $next($request);
        }

        if (!$user->hasPermissionSafe($permission)) {
            abort(403, 'Unauthorized: You do not have controller access permission.');
        }

        return $next($request);
    }

    private function resolvePermissionName(Request $request): ?string
    {
        $route = $request->route();
        if (!$route) {
            return null;
        }

        $controllerAction = $route->getActionName();
        if (!is_string($controllerAction) || !str_contains($controllerAction, '@')) {
            return null;
        }

        [$class, $method] = explode('@', $controllerAction);
        if (!str_contains($class, '\\Admin\\') || !str_ends_with($class, 'Controller')) {
            return null;
        }

        $controllerName = class_basename($class);
        $resource = str_replace('Controller', '', $controllerName);
        $resource = strtolower((string) preg_replace('/(.)([A-Z][a-z]+)/', '$1_$2', $resource));

        return sprintf('controller.%s.%s', $resource, $this->mapAction($method));
    }

    private function mapAction(string $method): string
    {
        $method = strtolower($method);

        $actions = [
            'index' => 'view',
            'show' => 'view',
            'create' => 'create',
            'store' => 'create',
            'edit' => 'edit',
            'update' => 'edit',
            'destroy' => 'delete',
            'restore' => 'restore',
            'search' => 'search',
            'get' => 'view',
            'fetch' => 'view',
        ];

        foreach ($actions as $pattern => $action) {
            if (str_contains($method, $pattern) || $method === $pattern) {
                return $action;
            }
        }

        return 'manage';
    }
}
