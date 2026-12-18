<?php

namespace Tests\Concerns;

use App\Models\User;
use App\Support\Authorization;
use Database\Seeders\RolesAndPermissionsSeeder;

trait CreatesUsersWithRoles
{
    protected function seedRoles(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    protected function userWithRole(string $role, array $attributes = []): User
    {
        return User::factory()->create($attributes)->assignRole($role);
    }

    protected function superAdmin(array $attributes = []): User
    {
        return $this->userWithRole(Authorization::SUPER_ADMIN, $attributes);
    }

    protected function admin(array $attributes = []): User
    {
        return $this->userWithRole(Authorization::ADMIN, $attributes);
    }

    protected function member(array $attributes = []): User
    {
        return $this->userWithRole(Authorization::USER, $attributes);
    }
}
