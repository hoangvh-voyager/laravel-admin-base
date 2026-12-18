<?php

namespace App\Modules;

use App\Models\User;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Route;
use RuntimeException;

/**
 * Finds the modules in the modules folder and knows which are switched on.
 */
class ModuleManager
{
    /** @var array<string, Module>|null */
    private ?array $modules = null;

    /** @var array<string, bool>|null */
    private ?array $statuses = null;

    /**
     * @param  list<string>  $forcedOff  Modules switched off for this server only.
     */
    public function __construct(
        private readonly Filesystem $files,
        private readonly string $path,
        private readonly string $statusesPath,
        private readonly array $forcedOff = [],
    ) {}

    /**
     * Every module, ordered by priority, then name.
     *
     * @return array<string, Module>
     */
    public function all(): array
    {
        if ($this->modules !== null) {
            return $this->modules;
        }

        $modules = [];

        foreach ($this->files->glob($this->path.'/*/module.json') ?: [] as $manifestPath) {
            $manifest = json_decode((string) $this->files->get($manifestPath), true);

            if (! is_array($manifest)) {
                throw new RuntimeException("The module manifest [{$manifestPath}] is not valid JSON.");
            }

            /** @var array<string, mixed> $manifest */
            $module = Module::fromManifest(dirname($manifestPath), $manifest);
            $modules[$module->name] = $module;
        }

        uasort($modules, fn (Module $a, Module $b) => [$a->priority, $a->name] <=> [$b->priority, $b->name]);

        return $this->modules = $modules;
    }

    public function has(string $name): bool
    {
        return isset($this->all()[$name]);
    }

    public function find(string $name): Module
    {
        return $this->all()[$name] ?? throw new RuntimeException("Module [{$name}] does not exist.");
    }

    public function isEnabled(string $name): bool
    {
        if (! $this->has($name) || in_array($name, $this->forcedOff, true)) {
            return false;
        }

        return $this->statuses()[$name] ?? $this->find($name)->enabledByDefault;
    }

    public function isForcedOff(string $name): bool
    {
        return in_array($name, $this->forcedOff, true);
    }

    /**
     * @return array<string, Module>
     */
    public function enabled(): array
    {
        return array_filter($this->all(), fn (Module $module) => $this->isEnabled($module->name));
    }

    /**
     * Switch a module on or off. With $persist false the change lasts for
     * this request only, which is what tests want.
     */
    public function setEnabled(string $name, bool $enabled, bool $persist = true): void
    {
        $this->find($name);

        $statuses = $this->statuses();
        $statuses[$name] = $enabled;
        ksort($statuses);
        $this->statuses = $statuses;

        if ($persist) {
            $this->files->put(
                $this->statusesPath,
                json_encode($statuses, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL,
            );
        }
    }

    /**
     * Enabled modules that list $name in their "requires".
     *
     * @return list<string>
     */
    public function dependentsOf(string $name): array
    {
        return array_values(array_map(
            fn (Module $module) => $module->name,
            array_filter($this->enabled(), fn (Module $module) => in_array($name, $module->requires, true)),
        ));
    }

    /**
     * Required modules of $name that are not switched on.
     *
     * @return list<string>
     */
    public function missingRequirementsOf(string $name): array
    {
        return array_values(array_filter(
            $this->find($name)->requires,
            fn (string $required) => ! $this->isEnabled($required),
        ));
    }

    /**
     * Permissions of every enabled module, grouped the way the role form shows them.
     *
     * @return array<string, list<string>>
     */
    public function permissionGroups(): array
    {
        $groups = [];

        foreach ($this->enabled() as $module) {
            foreach ($module->permissions as $group => $permissions) {
                $groups[$group] = array_values(array_unique([...($groups[$group] ?? []), ...$permissions]));
            }
        }

        return $groups;
    }

    /**
     * @return list<string>
     */
    public function allPermissions(): array
    {
        return array_values(array_unique(array_merge([], ...array_values($this->permissionGroups()))));
    }

    /**
     * Default permissions each role gets from the enabled modules.
     *
     * @return array<string, list<string>>
     */
    public function rolePermissions(): array
    {
        $roles = [];

        foreach ($this->enabled() as $module) {
            foreach ($module->rolePermissions as $role => $permissions) {
                $roles[$role] = array_values(array_unique([...($roles[$role] ?? []), ...$permissions]));
            }
        }

        return $roles;
    }

    /**
     * Sidebar links from the enabled modules that this user may open,
     * grouped by their "group" label.
     *
     * @return list<array{label: string, items: list<array{title: string, href: string, icon: string|null}>}>
     */
    public function navigation(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        $groups = [];

        foreach ($this->enabled() as $module) {
            foreach ($module->navigation as $item) {
                if (! Route::has($item['route'])) {
                    continue;
                }

                if (isset($item['permission']) && ! $user->can($item['permission'])) {
                    continue;
                }

                $label = $item['group'] ?? $module->name;

                $groups[$label][] = [
                    'title' => $item['title'],
                    'href' => route($item['route'], absolute: false),
                    'icon' => $item['icon'] ?? null,
                ];
            }
        }

        return array_values(array_map(
            fn (string $label, array $items) => ['label' => $label, 'items' => $items],
            array_keys($groups),
            $groups,
        ));
    }

    /**
     * Forget what was read from disk, so the next call reads it again.
     */
    public function refresh(): void
    {
        $this->modules = null;
        $this->statuses = null;
    }

    /**
     * The Vite entry for an Inertia page. Module pages are named
     * "Module::path" and live in modules/{Module}/resources/js/pages.
     */
    public function pageEntry(string $component): string
    {
        if (! str_contains($component, '::')) {
            return "resources/js/pages/{$component}.tsx";
        }

        [$module, $page] = explode('::', $component, 2);
        $modules = ltrim(str_replace(base_path(), '', $this->path), DIRECTORY_SEPARATOR);

        return "{$modules}/{$module}/resources/js/pages/{$page}.tsx";
    }

    public function path(string $relative = ''): string
    {
        return $relative === '' ? $this->path : $this->path.DIRECTORY_SEPARATOR.$relative;
    }

    /**
     * @return array<string, bool>
     */
    private function statuses(): array
    {
        if ($this->statuses !== null) {
            return $this->statuses;
        }

        if (! $this->files->exists($this->statusesPath)) {
            return $this->statuses = [];
        }

        $decoded = json_decode((string) $this->files->get($this->statusesPath), true);

        return $this->statuses = is_array($decoded)
            ? array_map(fn (mixed $value) => (bool) $value, array_filter($decoded, 'is_string', ARRAY_FILTER_USE_KEY))
            : [];
    }
}
