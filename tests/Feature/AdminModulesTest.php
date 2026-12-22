<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_manage_users_end_to_end(): void
    {
        $admin = $this->createSuperAdmin();
        $authorRole = Role::query()->create([
            'name' => 'Author',
            'slug' => 'author',
            'is_system' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($admin->email);

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Add user');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Riya Verma',
                'email' => 'riya@example.com',
                'password' => 'secret1234',
                'password_confirmation' => 'secret1234',
                'status' => 'active',
                'roles' => [$authorRole->id],
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'riya@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $created))
            ->assertOk()
            ->assertSee('Riya Verma');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $created), [
                'name' => 'Riya Sharma',
                'email' => 'riya@example.com',
                'status' => 'inactive',
                'roles' => [$authorRole->id],
            ])
            ->assertRedirect(route('admin.users.edit', $created));

        $this->assertDatabaseHas('users', [
            'id' => $created->id,
            'name' => 'Riya Sharma',
            'status' => 'inactive',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));

        $this->assertSoftDeleted('users', ['id' => $created->id]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['trashed' => 1]))
            ->assertOk()
            ->assertSee('Riya Sharma');

        $this->actingAs($admin)
            ->post(route('admin.users.restore', $created->id))
            ->assertRedirect(route('admin.users.index'));

        $this->assertNotSoftDeleted('users', ['id' => $created->id]);
    }

    public function test_super_admin_can_manage_roles_and_permissions(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)
            ->get(route('admin.permissions.index'))
            ->assertOk()
            ->assertSee('Permissions');

        $this->actingAs($admin)
            ->post(route('admin.permissions.store'), [
                'name' => 'Export Reports',
                'slug' => 'reports.export',
                'group' => 'reports',
                'description' => 'Allow downloading report exports',
            ])
            ->assertRedirect(route('admin.permissions.index'));

        $permission = Permission::query()->where('slug', 'reports.export')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Super Admin');

        $this->actingAs($admin)
            ->get(route('admin.roles.create'))
            ->assertOk()
            ->assertSee('Add role');

        $this->actingAs($admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Analyst',
                'slug' => 'analyst',
                'description' => 'Views analytics',
                'permissions' => [$permission->id],
            ])
            ->assertRedirect();

        $role = Role::query()->where('slug', 'analyst')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.roles.edit', $role))
            ->assertOk()
            ->assertSee('Analyst');

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $role), [
                'name' => 'Senior Analyst',
                'slug' => 'analyst',
                'description' => 'Updated note',
                'permissions' => [$permission->id],
            ])
            ->assertRedirect(route('admin.roles.edit', $role));

        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'Senior Analyst',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.roles.destroy', $role))
            ->assertRedirect(route('admin.roles.index'));

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);

        $this->actingAs($admin)
            ->delete(route('admin.permissions.destroy', $permission))
            ->assertRedirect(route('admin.permissions.index'));

        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
    }

    public function test_super_admin_can_view_and_search_activity_logs(): void
    {
        $admin = $this->createSuperAdmin();

        ActivityLog::query()->create([
            'user_id' => $admin->id,
            'action' => 'auth.login',
            'description' => 'Admin signed in successfully',
            'ip_address' => '127.0.0.1',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.activity.index', ['q' => 'signed in']))
            ->assertOk()
            ->assertSee('Admin signed in successfully')
            ->assertSee('auth.login');
    }

    public function test_user_without_module_permissions_is_forbidden(): void
    {
        $user = User::factory()->create();
        $role = Role::query()->create([
            'name' => 'Viewer',
            'slug' => 'viewer',
            'is_system' => false,
        ]);
        $dashboard = Permission::query()->create([
            'name' => 'View Dashboard',
            'slug' => 'dashboard.view',
            'group' => 'dashboard',
        ]);
        $role->permissions()->attach($dashboard);
        $user->roles()->attach($role);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.roles.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.permissions.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.activity.index'))->assertForbidden();
    }

    private function createSuperAdmin(): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $role = Role::query()->create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'is_system' => true,
        ]);

        $slugs = [
            'dashboard.view',
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'roles.view',
            'roles.manage',
            'activity.view',
        ];

        foreach ($slugs as $slug) {
            $permission = Permission::query()->create([
                'name' => $slug,
                'slug' => $slug,
                'group' => explode('.', $slug)[0],
            ]);
            $role->permissions()->attach($permission);
        }

        $user->roles()->attach($role);

        return $user;
    }
}
