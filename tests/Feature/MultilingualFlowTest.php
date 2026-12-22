<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultilingualFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CategorySeeder::class);
    }

    public function test_admin_can_create_article_with_only_hindi_tab_and_it_shows_on_public_site(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'status' => 'published',
            'translations' => [
                'en' => ['title' => ''],
                'hi' => [
                    'title' => 'ऑनलाइन सुरक्षा गाइड',
                    'slug' => 'online-suraksha-guide',
                    'excerpt' => 'इंटरनेट पर सुरक्षित रहने के आसान तरीके।',
                    'content' => 'मजबूत पासवर्ड का उपयोग करें।',
                ],
                'hi-Latn' => ['title' => ''],
            ],
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();
        $this->assertDatabaseCount('post_translations', 1);
        $this->assertDatabaseHas('post_translations', [
            'post_id' => $post->id,
            'locale' => 'hi',
            'status' => 'published',
        ]);

        // Visitor on English locale still sees the Hindi article in its original format
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ऑनलाइन सुरक्षा गाइड')
            ->assertSee('हिन्दी');

        $this->get(route('article.show', ['locale' => 'hi', 'slug' => 'online-suraksha-guide']))
            ->assertOk()
            ->assertSee('ऑनलाइन सुरक्षा गाइड')
            ->assertSee('मजबूत पासवर्ड का उपयोग करें।');
    }

    public function test_admin_can_create_article_with_all_three_tabs_and_public_site_switches_language(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'status' => 'published',
            'translations' => [
                'en' => [
                    'title' => 'Smart Saving Tips',
                    'slug' => 'smart-saving-tips',
                    'content' => 'Save every month.',
                ],
                'hi' => [
                    'title' => 'स्मार्ट बचत टिप्स',
                    'slug' => 'smart-bachat-tips-hi',
                    'content' => 'हर महीने बचत करें।',
                ],
                'hi-Latn' => [
                    'title' => 'Smart Bachat Tips',
                    'slug' => 'smart-bachat-tips',
                    'content' => 'Har mahine bachat karein.',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseCount('post_translations', 3);

        // English UI + EN title
        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Latest Articles')
            ->assertSee('Smart Saving Tips');

        // Hindi UI + HI title
        $this->withSession(['locale' => 'hi'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('नवीनतम लेख')
            ->assertSee('स्मार्ट बचत टिप्स');

        // Hinglish UI + Hinglish title
        $this->withSession(['locale' => 'hi-Latn'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Naye Articles')
            ->assertSee('Smart Bachat Tips');
    }

    public function test_create_article_requires_at_least_one_language_title(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)
            ->from(route('admin.articles.create'))
            ->post(route('admin.articles.store'), [
                'status' => 'draft',
                'translations' => [
                    'en' => ['title' => ''],
                    'hi' => ['title' => ''],
                    'hi-Latn' => ['title' => ''],
                ],
            ])
            ->assertRedirect(route('admin.articles.create'))
            ->assertSessionHasErrors('translations');
    }

    private function makeSuperAdmin(): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $role = Role::query()->where('slug', 'super-admin')->firstOrFail();
        $user->roles()->attach($role);

        return $user;
    }
}
