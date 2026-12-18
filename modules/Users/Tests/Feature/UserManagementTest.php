<?php

namespace Modules\Users\Tests\Feature;

use App\Models\User;
use App\Support\Authorization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesUsersWithRoles;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use CreatesUsersWithRoles, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRoles();
    }

    public function test_guests_are_sent_to_login()
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_plain_users_cannot_open_the_users_page()
    {
        $this->actingAs($this->member())
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admins_see_a_paginated_list()
    {
        $admin = $this->admin();
        User::factory(15)->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Users::users/index')
                ->has('users.data', 10)
                ->where('users.total', 16)
                ->where('can.create', true));
    }

    public function test_the_list_can_be_searched_and_filtered_by_role()
    {
        $admin = $this->admin(['name' => 'Ada Admin']);
        $this->member(['name' => 'Linh Tran', 'email' => 'linh@example.com']);
        $this->member(['name' => 'Minh Pham']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['search' => 'linh']))
            ->assertInertia(fn ($page) => $page
                ->has('users.data', 1)
                ->where('users.data.0.email', 'linh@example.com'));

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => Authorization::ADMIN]))
            ->assertInertia(fn ($page) => $page
                ->has('users.data', 1)
                ->where('users.data.0.name', 'Ada Admin'));
    }

    public function test_admins_can_create_a_user_with_roles()
    {
        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => 'New Person',
                'email' => 'new@example.com',
                'password' => 'secret-password',
                'password_confirmation' => 'secret-password',
                'verified' => '1',
                'roles' => [Authorization::USER],
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'new@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole(Authorization::USER));
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('secret-password', $user->password));
    }

    public function test_creating_a_user_validates_input()
    {
        $existing = $this->member();

        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => $existing->email,
                'password' => 'a',
                'password_confirmation' => 'b',
                'roles' => ['does-not-exist'],
            ])
            ->assertSessionHasErrors(['name', 'email', 'password', 'roles.0']);
    }

    public function test_only_a_super_admin_can_grant_the_super_admin_role()
    {
        $payload = [
            'name' => 'Climber',
            'email' => 'climber@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'roles' => [Authorization::SUPER_ADMIN],
        ];

        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), $payload)
            ->assertSessionHasErrors('roles.0');

        $this->actingAs($this->superAdmin())
            ->post(route('admin.users.store'), $payload)
            ->assertSessionHasNoErrors();

        $this->assertTrue(User::where('email', 'climber@example.com')->first()->isSuperAdmin());
    }

    public function test_admins_can_update_a_user_and_keep_the_password()
    {
        $user = $this->member();
        $oldHash = $user->password;

        $this->actingAs($this->admin())
            ->put(route('admin.users.update', $user), [
                'name' => 'Renamed',
                'email' => $user->email,
                'password' => '',
                'password_confirmation' => '',
                'roles' => [Authorization::ADMIN],
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('Renamed', $user->name);
        $this->assertSame($oldHash, $user->password);
        $this->assertTrue($user->hasRole(Authorization::ADMIN));
        $this->assertFalse($user->hasRole(Authorization::USER));
    }

    public function test_changing_the_email_clears_verification()
    {
        $user = $this->member();

        $this->actingAs($this->admin())
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => 'changed@example.com',
                'roles' => [Authorization::USER],
            ]);

        $this->assertNull($user->refresh()->email_verified_at);
    }

    public function test_people_cannot_change_their_own_roles()
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'roles' => [],
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue($admin->refresh()->hasRole(Authorization::ADMIN));
    }

    public function test_admins_cannot_edit_or_delete_a_super_admin()
    {
        $boss = $this->superAdmin();
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.users.edit', $boss))->assertForbidden();
        $this->actingAs($admin)->put(route('admin.users.update', $boss), [
            'name' => 'Hacked', 'email' => $boss->email,
        ])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $boss))->assertForbidden();

        $this->assertNotSame('Hacked', $boss->refresh()->name);
    }

    public function test_admins_can_delete_a_user()
    {
        $user = $this->member();

        $this->actingAs($this->admin())
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect();

        $this->assertModelMissing($user);
    }

    public function test_nobody_can_delete_themselves_from_the_users_page()
    {
        $boss = $this->superAdmin();

        $this->actingAs($boss)
            ->delete(route('admin.users.destroy', $boss))
            ->assertRedirect();

        $this->assertModelExists($boss);
    }

    public function test_a_super_admin_can_delete_another_super_admin()
    {
        $boss = $this->superAdmin();
        $other = $this->superAdmin();

        $this->actingAs($boss)->delete(route('admin.users.destroy', $other));

        $this->assertModelMissing($other);
    }
}
