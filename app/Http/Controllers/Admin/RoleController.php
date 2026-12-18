<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use App\Support\Authorization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Role::class);

        $actor = $request->user();

        $roles = Role::query()
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions_count' => $role->name === Authorization::SUPER_ADMIN
                    ? count(Authorization::allPermissions())
                    : $role->permissions_count,
                'users_count' => $role->users_count,
                'is_system' => in_array($role->name, Authorization::SYSTEM_ROLES, true),
                'can' => [
                    'update' => $role->name !== Authorization::SUPER_ADMIN && $actor->can('update', $role),
                    'delete' => ! in_array($role->name, Authorization::SYSTEM_ROLES, true) && $actor->can('delete', $role),
                ],
            ]);

        return Inertia::render('admin/roles/index', [
            'roles' => $roles,
            'can' => ['create' => $actor->can('create', Role::class)],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Role::class);

        return Inertia::render('admin/roles/form', [
            'role' => null,
            'permissionGroups' => Authorization::PERMISSIONS,
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $role = Role::create(['name' => $request->validated('name'), 'guard_name' => 'web']);
        $role->syncPermissions($request->validated('permissions', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role created.')]);

        return to_route('admin.roles.index');
    }

    public function edit(Role $role): Response
    {
        $this->guardSuperAdmin($role);
        Gate::authorize('update', $role);

        return Inertia::render('admin/roles/form', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'is_system' => in_array($role->name, Authorization::SYSTEM_ROLES, true),
                'permissions' => $role->permissions->pluck('name'),
            ],
            'permissionGroups' => Authorization::PERMISSIONS,
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $this->guardSuperAdmin($role);

        // System roles keep their names, since code refers to them.
        if (! in_array($role->name, Authorization::SYSTEM_ROLES, true)) {
            $role->update(['name' => $request->validated('name')]);
        }

        $role->syncPermissions($request->validated('permissions', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role updated.')]);

        return to_route('admin.roles.index');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_if(in_array($role->name, Authorization::SYSTEM_ROLES, true), 403, __('System roles can\'t be deleted.'));
        Gate::authorize('delete', $role);

        $role->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role deleted.')]);

        return back();
    }

    /**
     * The super admin role passes every check through Gate::before, so its
     * permission list means nothing. Editing it would only confuse people.
     */
    private function guardSuperAdmin(Role $role): void
    {
        abort_if($role->name === Authorization::SUPER_ADMIN, 403, __('The super admin role can\'t be edited.'));
    }
}
