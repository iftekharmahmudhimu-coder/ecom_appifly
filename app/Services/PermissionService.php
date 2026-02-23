<?php

namespace App\Services;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use ReflectionClass;
use ReflectionMethod;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class PermissionService
{
    /**
     * Get all controller methods and generate permissions
     */
    public function extractPermissionsFromControllers(): array
    {
        $permissions = [];
        $controllersPath = app_path('Http/Controllers');

        foreach ($this->getControllerFiles($controllersPath) as $file) {
            $className = $this->getClassNameFromFile($file);
            if ($className && class_exists($className)) {
                try {
                    $reflection = new ReflectionClass($className);

                    // Skip abstract classes and base controller
                    if ($reflection->isAbstract() || $reflection->getShortName() === 'Controller') {
                        continue;
                    }

                    // Get all public methods
                    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);

                    foreach ($methods as $method) {
                        // Skip magic methods and inherited methods
                        if (strpos($method->getName(), '__') === 0 || $method->class !== $className) {
                            continue;
                        }

                        $permission = $this->generatePermissionName($className, $method->getName());
                        if ($permission) {
                            $permissions[$permission] = [
                                'name' => $permission,
                                'description' => $this->generatePermissionDescription($className, $method->getName()),
                                'controller' => $className,
                                'method' => $method->getName(),
                                'resource' => $this->getResourceName($className),
                                'action' => $this->getActionType($method->getName()),
                            ];
                        }
                    }
                } catch (\Exception $e) {
                    // Skip problematic classes
                    continue;
                }
            }
        }

        return $permissions;
    }

    /**
     * Get all controller files recursively
     */
    protected function getControllerFiles(string $path): array
    {
        $files = [];

        if (!is_dir($path)) {
            return $files;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }

    /**
     * Get full class name from file path
     */
    protected function getClassNameFromFile(string $filePath): ?string
    {
        $content = file_get_contents($filePath);
        $namespace = '';
        $className = '';

        // Extract namespace
        if (preg_match('/namespace\s+([^;]+);/', $content, $matches)) {
            $namespace = trim($matches[1]);
        }

        // Extract class name
        if (preg_match('/class\s+(\w+)/', $content, $matches)) {
            $className = trim($matches[1]);
        }

        return $namespace && $className ? $namespace . '\\' . $className : null;
    }

    /**
     * Generate permission name from controller and method
     */
    protected function generatePermissionName(string $controller, string $method): ?string
    {
        $resource = $this->getResourceName($controller);
        $action = $this->getActionType($method);

        if (!$resource || !$action) {
            return null;
        }

        return "controller.{$resource}.{$action}";
    }

    /**
     * Get resource name from controller class
     */
    protected function getResourceName(string $controller): ?string
    {
        // Extract controller name from full namespace
        $parts = explode('\\', $controller);
        $controllerName = end($parts);

        // Remove "Controller" suffix and convert to snake_case
        $resourceName = str_replace('Controller', '', $controllerName);

        // Skip if it's the base Controller
        if (empty($resourceName)) {
            return null;
        }

        return strtolower(preg_replace('/(.)([A-Z][a-z]+)/', '$1_$2', $resourceName));
    }

    /**
     * Determine action type from method name
     */
    protected function getActionType(string $method): ?string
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

        foreach ($actions as $methodName => $action) {
            if (strpos($method, $methodName) !== false || $method === $methodName) {
                return $action;
            }
        }

        // Default to 'manage' for other methods
        return 'manage';
    }

    /**
     * Generate human-readable permission description
     */
    protected function generatePermissionDescription(string $controller, string $method): string
    {
        $resource = $this->getResourceName($controller);
        $action = $this->getActionType($method);

        $descriptions = [
            'view' => 'Can view',
            'create' => 'Can create',
            'edit' => 'Can edit',
            'delete' => 'Can delete',
            'restore' => 'Can restore',
            'search' => 'Can search',
            'manage' => 'Can manage',
        ];

        $actionLabel = $descriptions[$action] ?? 'Can manage';
        $resourceLabel = ucwords(str_replace('_', ' ', $resource));

        return "{$actionLabel} {$resourceLabel} (controller access)";
    }

    /**
     * Sync permissions in database
     */
    public function syncPermissionsToDatabase(): void
    {
        $extractedPermissions = $this->extractPermissionsFromControllers();

        foreach ($extractedPermissions as $permissionData) {
            Permission::firstOrCreate([
                'name' => $permissionData['name'],
                'guard_name' => 'web',
            ], [
                'description' => $permissionData['description'] ?? null,
            ]);
        }

        // Delete old controller permissions that no longer exist.
        // Keep menu-level and static/system permissions.
        $validPermissions = array_keys($extractedPermissions);
        Permission::whereNotIn('name', $validPermissions)
            ->where('name', 'like', 'controller.%')
            ->delete();
    }

    /**
     * Get permissions grouped by resource
     */
    public function getPermissionsGrouped(): array
    {
        $permissions = Permission::all();
        $grouped = [];

        foreach ($permissions as $permission) {
            $resource = $this->resolvePermissionGroup($permission->name);

            if (!isset($grouped[$resource])) {
                $grouped[$resource] = [];
            }

            $grouped[$resource][] = $permission;
        }

        return $grouped;
    }

    private function resolvePermissionGroup(string $permissionName): string
    {
        if (str_starts_with($permissionName, 'menu.')) {
            return 'menu_access';
        }

        if (str_starts_with($permissionName, 'controller.')) {
            $parts = explode('.', $permissionName);
            return $parts[1] ?? 'controller_other';
        }

        $parts = explode('_', $permissionName);
        return implode('_', array_slice($parts, 1)) ?: 'system';
    }

    /**
     * Assign multiple permissions to a role
     */
    public function assignPermissionsToRole(Role $role, array $permissionNames): void
    {
        $role->syncPermissions($permissionNames);
    }

    /**
     * Get permissions for a specific resource
     */
    public function getResourcePermissions(string $resource): array
    {
        return Permission::where('name', 'LIKE', "controller.{$resource}.%")
            ->orWhere('name', 'LIKE', "menu.{$resource}.%")
            ->get()
            ->toArray();
    }
}
