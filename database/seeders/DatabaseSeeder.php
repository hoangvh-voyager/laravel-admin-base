<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Authorization;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => config('admin.seed.email')],
            [
                'name' => config('admin.seed.name'),
                'password' => config('admin.seed.password'),
                'email_verified_at' => now(),
            ],
        );

        $admin->assignRole(Authorization::SUPER_ADMIN);

        if (app()->isLocal()) {
            User::factory(24)->create()->each(
                fn (User $user) => $user->assignRole(Authorization::USER),
            );
        }
    }
}
