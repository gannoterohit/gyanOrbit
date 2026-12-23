<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            AdminUserSeeder::class,
            CategorySeeder::class,
            PageSeeder::class,
            TrustPagesSeeder::class,
            SampleBlogSeeder::class,
        ]);
    }
}
