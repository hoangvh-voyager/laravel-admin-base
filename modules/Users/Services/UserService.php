<?php

namespace Modules\Users\Services;

use App\Models\User;
use App\Support\Authorization;
use Illuminate\Support\Facades\DB;
use Modules\Users\Exceptions\UserActionNotAllowed;
use Modules\Users\Repositories\Contracts\UserRepository;
use Spatie\Permission\Models\Role;

/**
 * The rules for creating, changing and removing users. Controllers call
 * this class; it talks to the database only through the repository.
 */
class UserService
{
    public function __construct(private readonly UserRepository $users) {}

    /**
     * @param  array{name: string, email: string, password: string, roles?: list<string>}  $data
     */
    public function create(array $data, bool $verified = false): User
    {
        return DB::transaction(function () use ($data, $verified) {
            $user = $this->users->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            if ($verified) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            $user->syncRoles($data['roles'] ?? []);

            return $user;
        });
    }

    /**
     * An empty password keeps the current one. A new email address has to be
     * verified again unless $verified is true. You can't change your own
     * roles, so you can't lock yourself out.
     *
     * @param  array{name: string, email: string, password?: string|null, roles?: list<string>}  $data
     */
    public function update(User $user, array $data, User $actor, bool $verified = false): User
    {
        return DB::transaction(function () use ($user, $data, $actor, $verified) {
            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            if ($verified && $user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()]);
            }

            $user->save();

            if (! $actor->is($user)) {
                $user->syncRoles($data['roles'] ?? []);
            }

            return $user;
        });
    }

    /**
     * @throws UserActionNotAllowed
     */
    public function delete(User $user, User $actor): void
    {
        if ($actor->is($user)) {
            throw UserActionNotAllowed::deleteSelf();
        }

        if ($user->isSuperAdmin() && $this->users->countWithRole(Authorization::SUPER_ADMIN) <= 1) {
            throw UserActionNotAllowed::deleteLastSuperAdmin();
        }

        $this->users->delete($user);
    }

    /**
     * Roles this actor may hand out. Only a super admin can grant super admin.
     *
     * @return list<string>
     */
    public function assignableRoles(User $actor): array
    {
        /** @var list<string> $roles */
        $roles = Role::query()
            ->when(! $actor->isSuperAdmin(), fn ($q) => $q->where('name', '!=', Authorization::SUPER_ADMIN))
            ->orderBy('name')
            ->pluck('name')
            ->values()
            ->all();

        return $roles;
    }
}
