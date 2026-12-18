<?php

namespace Modules\Roles\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\ModuleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Roles\Exceptions\RoleActionNotAllowed;
use Modules\Roles\Http\Requests\RoleRequest;
use Modules\Roles\Repositories\Contracts\RoleRepository;
use Modules\Roles\Services\RoleService;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(
        private readonly RoleRepository $roles,
        private readonly RoleService $service,
        private readonly ModuleManager $modules,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Role::class);

        $actor = $request->user();
        $permissionCount = count($this->modules->allPermissions());

        $roles = $this->roles->allWithCounts()->map(fn (Role $role) => [
            'id' => $role->id,
            'name' => $role->name,
            'permissions_count' => $this->service->isSuperAdmin($role) ? $permissionCount : $role->permissions_count,
            'users_count' => $role->users_count,
            'is_system' => $this->service->isSystemRole($role),
            'can' => [
                'update' => ! $this->service->isSuperAdmin($role) && $actor->can('update', $role),
                'delete' => ! $this->service->isSystemRole($role) && $actor->can('delete', $role),
            ],
        ]);

        return Inertia::render('Roles::roles/index', [
            'roles' => $roles,
            'can' => ['create' => $actor->can('create', Role::class)],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Role::class);

        return Inertia::render('Roles::roles/form', [
            'role' => null,
            'permissionGroups' => $this->modules->permissionGroups(),
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $this->service->create($request->string('name')->value(), $this->permissions($request));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role created.')]);

        return to_route('admin.roles.index');
    }

    public function edit(Role $role): Response
    {
        $this->guard(fn () => $this->service->ensureEditable($role));
        Gate::authorize('update', $role);

        return Inertia::render('Roles::roles/form', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'is_system' => $this->service->isSystemRole($role),
                'permissions' => $role->permissions->pluck('name'),
            ],
            'permissionGroups' => $this->modules->permissionGroups(),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $this->guard(fn () => $this->service->update($role, $request->string('name')->value(), $this->permissions($request)));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role updated.')]);

        return to_route('admin.roles.index');
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('delete', $role);

        $this->guard(fn () => $this->service->delete($role));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role deleted.')]);

        return back();
    }

    /**
     * @return list<string>
     */
    private function permissions(RoleRequest $request): array
    {
        /** @var list<string> $permissions */
        $permissions = array_values((array) $request->validated('permissions', []));

        return $permissions;
    }

    /**
     * Turns a broken business rule into a 403 with its message.
     */
    private function guard(callable $action): void
    {
        try {
            $action();
        } catch (RoleActionNotAllowed $e) {
            abort(403, $e->getMessage());
        }
    }
}
