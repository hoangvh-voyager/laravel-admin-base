<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Modules\ModuleManager;
use App\Support\Authorization;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ModuleManager $modules): Response
    {
        // The user figures belong to the Users module, so they only show
        // while that module is on.
        $canSeeUsers = $modules->isEnabled('Users') && $request->user()->can('users.view');

        return Inertia::render('dashboard', [
            'stats' => $canSeeUsers ? [
                'users' => User::count(),
                'newThisWeek' => User::where('created_at', '>=', now()->subDays(7))->count(),
                'unverified' => User::whereNull('email_verified_at')->count(),
                'roles' => Role::count(),
            ] : null,
            'recentUsers' => $canSeeUsers
                ? User::query()->with('roles:id,name')->latest()->limit(5)->get()
                    ->map(fn (User $user) => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'roles' => $user->roles->pluck('name'),
                        'created_at' => $user->created_at?->toIso8601String(),
                    ])
                : [],
            'roleNames' => Authorization::SYSTEM_ROLES,
        ]);
    }
}
