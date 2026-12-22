<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_the_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_sign_in_and_see_live_counts(): void
    {
        $user = $this->userWithPermissions('super-admin', ['dashboard.view']);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Users');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'auth.login',
        ]);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_account_cannot_sign_in(): void
    {
        $user = User::factory()->create(['status' => 'inactive']);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_without_dashboard_permission_receives_forbidden(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_homepage_renders_the_brand(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('GyanOrbit')
            ->assertSee('Explore Knowledge. Discover More.');
    }

    public function test_locale_switch_is_limited_to_supported_languages(): void
    {
        $this->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'hi'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'hi');

        $this->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'fr'])
            ->assertSessionHasErrors('locale');
    }

    private function userWithPermissions(string $roleSlug, array $permissionSlugs): User
    {
        $user = User::factory()->create();
        $role = Role::query()->create([
            'name' => 'Super Admin',
            'slug' => $roleSlug,
            'is_system' => true,
        ]);

        foreach ($permissionSlugs as $slug) {
            $permission = Permission::query()->create([
                'name' => $slug,
                'slug' => $slug,
                'group' => 'test',
            ]);
            $role->permissions()->attach($permission);
        }

        $user->roles()->attach($role);

        return $user;
    }
}
