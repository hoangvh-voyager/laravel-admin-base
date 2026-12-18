<?php

namespace App\Modules;

/**
 * One module, as described by its module.json file.
 */
final readonly class Module
{
    /**
     * @param  list<class-string>  $providers
     * @param  list<string>  $requires
     * @param  array<string, list<string>>  $permissions
     * @param  array<string, list<string>>  $rolePermissions
     * @param  list<array{title: string, route: string, icon?: string, permission?: string, group?: string}>  $navigation
     */
    public function __construct(
        public string $name,
        public string $path,
        public string $description = '',
        public int $priority = 0,
        public bool $enabledByDefault = true,
        public array $providers = [],
        public array $requires = [],
        public array $permissions = [],
        public array $rolePermissions = [],
        public array $navigation = [],
    ) {}

    /**
     * @param  array<string, mixed>  $manifest
     */
    public static function fromManifest(string $path, array $manifest): self
    {
        /** @var array<string, mixed> $manifest */
        return new self(
            name: (string) ($manifest['name'] ?? basename($path)),
            path: $path,
            description: (string) ($manifest['description'] ?? ''),
            priority: (int) ($manifest['priority'] ?? 0),
            enabledByDefault: (bool) ($manifest['enabled'] ?? true),
            providers: array_values((array) ($manifest['providers'] ?? [])),
            requires: array_values((array) ($manifest['requires'] ?? [])),
            permissions: (array) ($manifest['permissions'] ?? []),
            rolePermissions: (array) ($manifest['role_permissions'] ?? []),
            navigation: array_values((array) ($manifest['navigation'] ?? [])),
        );
    }

    public function path(string $relative = ''): string
    {
        return $relative === '' ? $this->path : $this->path.DIRECTORY_SEPARATOR.ltrim($relative, '/\\');
    }

    /**
     * @return list<string>
     */
    public function allPermissions(): array
    {
        return array_values(array_merge(...array_values($this->permissions ?: [[]])));
    }
}
