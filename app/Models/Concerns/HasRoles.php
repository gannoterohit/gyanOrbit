<?php

namespace App\Models\Concerns;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasRoles
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withTimestamps();
    }

    public function hasRole(string $slug): bool
    {
        $this->loadMissing('roles');

        return $this->roles->contains('slug', $slug);
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->hasRole('super-admin')) {
            return true;
        }

        $this->loadMissing('roles.permissions');

        return $this->roles
            ->filter(fn (Role $role) => $role->is_active !== false)
            ->flatMap(fn (Role $role) => $role->permissions)
            ->contains(fn (Permission $permission) => $permission->slug === $slug);
    }
}
