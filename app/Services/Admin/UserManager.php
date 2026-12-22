<?php

namespace App\Services\Admin;

use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserManager
{
    public function __construct(private ActivityLogger $activity) {}

    /**
     * @param  array{name: string, email: string, password: string, status: string, roles: array<int, int>}  $data
     */
    public function create(array $data): User
    {
        $user = DB::transaction(function () use ($data) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'status' => $data['status'],
                'email_verified_at' => now(),
            ]);

            $user->roles()->sync($data['roles']);

            return $user;
        });

        $this->activity->log('user.created', 'Created a staff account.', $user, [
            'email' => $user->email,
        ]);

        return $user;
    }

    /**
     * @param  array{name: string, email: string, password?: string|null, status: string, roles: array<int, int>}  $data
     */
    public function update(User $actor, User $user, array $data): User
    {
        $this->guardSelf($actor, $user, $data);
        $this->guardLastSuperAdmin($user, $data['roles'], $data['status']);

        DB::transaction(function () use ($user, $data) {
            $changes = [
                'name' => $data['name'],
                'email' => $data['email'],
                'status' => $data['status'],
            ];

            if (! empty($data['password'])) {
                $changes['password'] = $data['password'];
            }

            $user->update($changes);
            $user->roles()->sync($data['roles']);
        });

        $this->activity->log('user.updated', 'Updated a staff account.', $user, [
            'email' => $user->email,
        ]);

        return $user;
    }

    public function delete(User $actor, User $user): void
    {
        if ($actor->is($user)) {
            throw ValidationException::withMessages([
                'user' => 'You cannot delete your own account.',
            ]);
        }

        $this->guardLastSuperAdmin($user, [], 'inactive');

        $email = $user->email;
        $user->delete();

        $this->activity->log('user.deleted', 'Deleted a staff account.', $user, [
            'email' => $email,
        ]);
    }

    public function restore(User $user): void
    {
        $user->restore();

        $this->activity->log('user.restored', 'Restored a staff account.', $user, [
            'email' => $user->email,
        ]);
    }

    /**
     * @param  array{status: string, roles: array<int, int>}  $data
     */
    private function guardSelf(User $actor, User $user, array $data): void
    {
        if (! $actor->is($user)) {
            return;
        }

        $current = $user->roles()->pluck('roles.id')->sort()->values()->all();
        $incoming = collect($data['roles'])->map(fn ($id) => (int) $id)->sort()->values()->all();

        if ($data['status'] !== 'active' || $current !== $incoming) {
            throw ValidationException::withMessages([
                'roles' => 'You cannot change your own role or deactivate your own account.',
            ]);
        }
    }

    /**
     * @param  array<int, int>  $roleIds
     */
    private function guardLastSuperAdmin(User $user, array $roleIds, string $status): void
    {
        if (! $this->isLastActiveSuperAdmin($user)) {
            return;
        }

        $keepsRole = $roleIds !== [] && Role::query()
            ->whereIn('id', $roleIds)
            ->where('slug', 'super-admin')
            ->exists();

        if ($keepsRole && $status === 'active') {
            return;
        }

        throw ValidationException::withMessages([
            'roles' => 'The last active super admin must keep that role and stay active.',
        ]);
    }

    private function isLastActiveSuperAdmin(User $user): bool
    {
        if ($user->status !== 'active' || ! $user->hasRole('super-admin')) {
            return false;
        }

        return User::query()
            ->where('status', 'active')
            ->whereHas('roles', fn ($query) => $query->where('slug', 'super-admin'))
            ->count() === 1;
    }
}
