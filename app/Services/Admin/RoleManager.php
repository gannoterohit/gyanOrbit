<?php

namespace App\Services\Admin;

use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoleManager
{
    public function __construct(private ActivityLogger $activity) {}

    /**
     * @param  array{name: string, slug: string, description?: string|null, permissions?: array<int, int>}  $data
     */
    public function create(array $data): Role
    {
        $role = DB::transaction(function () use ($data) {
            $role = Role::query()->create([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'is_system' => false,
            ]);

            $role->permissions()->sync($data['permissions'] ?? []);

            return $role;
        });

        $this->activity->log('role.created', 'Created a role.', $role, [
            'slug' => $role->slug,
        ]);

        return $role;
    }

    /**
     * @param  array{name: string, slug: string, description?: string|null, permissions?: array<int, int>}  $data
     */
    public function update(Role $role, array $data): Role
    {
        DB::transaction(function () use ($role, $data) {
            $role->update([
                'name' => $data['name'],
                'slug' => $role->is_system ? $role->slug : $data['slug'],
                'description' => $data['description'] ?? null,
            ]);

            $role->permissions()->sync($data['permissions'] ?? []);
        });

        $this->activity->log('role.updated', 'Updated a role.', $role, [
            'slug' => $role->slug,
        ]);

        return $role;
    }

    public function delete(Role $role): void
    {
        if ($role->is_system) {
            throw ValidationException::withMessages([
                'role' => 'Built-in roles cannot be deleted.',
            ]);
        }

        if ($role->users()->exists()) {
            throw ValidationException::withMessages([
                'role' => 'Remove this role from every user before deleting it.',
            ]);
        }

        $slug = $role->slug;
        $role->delete();

        $this->activity->log('role.deleted', 'Deleted a role.', properties: [
            'slug' => $slug,
        ]);
    }
}
