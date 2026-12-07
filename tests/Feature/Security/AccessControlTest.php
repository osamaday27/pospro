<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\Concerns\BuildsPosFixtures;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use BuildsPosFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedSecurity();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('pos.create'))->assertRedirect(route('login'));
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_cashier_cannot_open_security_or_finance_screens(): void
    {
        $this->actingAs($this->userWithRole('cashier'));

        $this->get(route('security.users.index'))->assertForbidden();
        $this->get(route('security.roles.create'))->assertForbidden();
        $this->get(route('finance_settings.create'))->assertForbidden();
    }

    public function test_cashier_lands_on_pos_after_login(): void
    {
        $this->actingAs($this->userWithRole('cashier'));

        $this->get(route('home'))->assertRedirect(route('pos.create'));
    }

    public function test_user_manager_cannot_grant_super_admin(): void
    {
        $manager = $this->userWithRole('cashier');
        $manager->givePermissionTo('security.users.manage');
        $this->actingAs($manager);

        $this->post(route('security.users.store'), [
            'name' => 'Escalated',
            'email' => 'escalated@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => ['super_admin'],
        ])->assertSessionHasErrors('roles.0');

        $this->assertDatabaseMissing('users', ['email' => 'escalated@test.local']);
    }

    public function test_role_manager_cannot_grant_permissions_they_lack(): void
    {
        $manager = $this->userWithRole('cashier');
        $manager->givePermissionTo('security.roles.manage');
        $this->actingAs($manager);

        $this->post(route('security.roles.store'), [
            'name' => 'sneaky',
            'permissions' => ['security.users.manage'],
        ])->assertSessionHasErrors('permissions.0');

        $this->assertNull(Role::where('name', 'sneaky')->first());
    }

    public function test_cannot_delete_self(): void
    {
        $admin = $this->userWithRole('super_admin');
        $this->actingAs($admin);

        $this->delete(route('security.users.destroy', $admin->id))->assertRedirect(route('security.users.index'));
        $this->assertModelExists($admin);
    }
}
