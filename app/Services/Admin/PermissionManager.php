<?php

namespace App\Services\Admin;

use App\Models\Permission;
use App\Services\ActivityLogger;
use Illuminate\Validation\ValidationException;

class PermissionManager
{
    public function __construct(private ActivityLogger $activity) {}

    /**
     * @param  array{name: string, slug: string, group: string, description?: string|null}  $data
     */
    public function create(array $data): Permission
    {
        $permission = Permission::query()->create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'group' => $data['group'],
            'description' => $data['description'] ?? null,
        ]);

        $this->activity->log('permission.created', 'Created a permission.', $permission, [
            'slug' => $permission->slug,
        ]);

        return $permission;
    }

    public function delete(Permission $permission): void
    {
        $builtIn = collect(config('gyanorbit.permissions', []))->pluck('slug');

        if ($builtIn->contains($permission->slug)) {
            throw ValidationException::withMessages([
                'permission' => 'Built-in permissions cannot be deleted.',
            ]);
        }

        if ($permission->roles()->exists()) {
            throw ValidationException::withMessages([
                'permission' => 'Remove this permission from every role before deleting it.',
            ]);
        }

        $slug = $permission->slug;
        $permission->delete();

        $this->activity->log('permission.deleted', 'Deleted a permission.', properties: [
            'slug' => $slug,
        ]);
    }
}
