<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = config('gyanorbit.permissions', []);

        $permissions = collect($definitions)->mapWithKeys(function (array $definition) {
            $permission = Permission::query()->updateOrCreate(
                ['slug' => $definition['slug']],
                $definition,
            );

            return [$permission->slug => $permission];
        });

        $roles = [
            'super-admin' => [
                'name' => 'Super Admin',
                'description' => 'Full access to the application.',
                'permissions' => $permissions->keys()->all(),
            ],
            'editor' => [
                'name' => 'Editor',
                'description' => 'Reviews, edits, and publishes articles.',
                'permissions' => [
                    'dashboard.view',
                    'articles.view',
                    'articles.update',
                    'articles.review',
                    'articles.publish',
                    'categories.manage',
                    'tags.manage',
                    'media.manage',
                    'comments.manage',
                ],
            ],
            'author' => [
                'name' => 'Author',
                'description' => 'Creates and edits their own articles.',
                'permissions' => [
                    'dashboard.view',
                    'articles.view',
                    'articles.create',
                    'articles.update',
                    'articles.submit',
                    'media.manage',
                ],
            ],
        ];

        foreach ($roles as $slug => $role) {
            $model = Role::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                    'is_system' => true,
                ],
            );

            $model->permissions()->sync(
                $permissions->only($role['permissions'])->pluck('id')->all()
            );
        }
    }
}
