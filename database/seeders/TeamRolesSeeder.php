<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeamRolesSeeder extends Seeder
{
    /**
     * Creates 2 balanced blog-operations roles + 2 staff users so the site
     * runs smoothly even when Super Admin is away (without exposing RBAC,
     * user management, or sensitive Business/SMTP settings).
     */
    public function run(): void
    {
        $allPermissions = Permission::query()->pluck('id', 'slug');

        $teamRoles = [
            'content-manager' => [
                'name' => 'Content Manager',
                'description' => 'Handles articles, reviews, publishing, categories, tags, and media library.',
                'permissions' => [
                    'dashboard.view',
                    'articles.view',
                    'articles.create',
                    'articles.update',
                    'articles.delete',
                    'articles.submit',
                    'articles.review',
                    'articles.publish',
                    'categories.manage',
                    'tags.manage',
                    'media.manage',
                ],
                'user' => [
                    'name' => 'Content Manager',
                    'email' => 'content@gyanorbit.test',
                    'job_title' => 'Content Manager',
                    'bio' => 'Manages editorial workflow, articles, categories, tags, and media on GyanOrbit.',
                ],
            ],
            'growth-ops-manager' => [
                'name' => 'Growth & Operations Manager',
                'description' => 'Handles static pages, SEO redirects, comments, newsletter, messages, AdSense slots, and activity monitoring.',
                'permissions' => [
                    'dashboard.view',
                    'articles.view',
                    'pages.manage',
                    'seo.manage',
                    'comments.manage',
                    'newsletter.manage',
                    'contacts.manage',
                    'ads.manage',
                    'activity.view',
                ],
                'user' => [
                    'name' => 'Operations Manager',
                    'email' => 'ops@gyanorbit.test',
                    'job_title' => 'Growth & Operations Manager',
                    'bio' => 'Handles SEO, reader engagement, newsletter, monetization, and day-to-day site operations.',
                ],
            ],
        ];

        foreach ($teamRoles as $slug => $config) {
            $role = Role::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $config['name'],
                    'description' => $config['description'],
                    'is_system' => false,
                    'is_active' => true,
                ],
            );

            $permissionIds = $allPermissions->only($config['permissions'])->values()->all();
            $role->permissions()->sync($permissionIds);

            $userData = $config['user'];
            $user = User::query()->firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('12345678'),
                    'status' => 'active',
                    'job_title' => $userData['job_title'],
                    'bio' => $userData['bio'],
                    'email_verified_at' => now(),
                ],
            );

            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}
