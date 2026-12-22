<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(PageSeeder::class);
    }

    public function test_static_cms_pages_are_accessible_and_editable_by_admin(): void
    {
        foreach (['about-us', 'contact-us', 'privacy-policy', 'terms-and-conditions', 'disclaimer', 'cookie-policy'] as $slug) {
            $this->get(route('page.show', $slug))->assertOk();
        }

        $admin = User::factory()->create(['status' => 'active']);
        $admin->roles()->attach(Role::query()->where('slug', 'super-admin')->firstOrFail());

        $page = Page::query()->where('slug', 'about-us')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.pages.index'))->assertOk()->assertSee('About Us');
        $this->actingAs($admin)->get(route('admin.pages.edit', $page))->assertOk();

        $this->actingAs($admin)->put(route('admin.pages.update', $page), [
            'status' => 'published',
            'show_in_footer' => 1,
            'display_order' => 1,
            'translations' => [
                'en' => [
                    'title' => 'About GyanOrbit',
                    'content' => 'Updated mission statement.',
                ],
                'hi' => [
                    'title' => 'ज्ञानऑर्बिट के बारे में',
                    'content' => 'हिंदी में जानकारी।',
                ],
            ],
        ])->assertRedirect(route('admin.pages.edit', $page));

        $this->get(route('page.show', 'about-us'))->assertOk()->assertSee('About GyanOrbit');
        $this->withSession(['locale' => 'hi'])->get(route('page.show', 'about-us'))->assertOk()->assertSee('ज्ञानऑर्बिट के बारे में');
    }

    public function test_category_tag_author_and_search_pages_work(): void
    {
        $author = User::factory()->create([
            'name' => 'Aman Verma',
            'job_title' => 'Tech Editor',
            'bio' => 'Writes practical AI guides.',
        ]);
        $category = Category::query()->firstOrFail();
        $tag = Tag::query()->create(['slug' => 'guides']);
        $tag->translations()->create(['locale' => 'en', 'name' => 'Guides', 'slug' => 'guides']);

        $post = Post::query()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'is_featured' => true,
            'is_editors_pick' => true,
        ]);
        $post->tags()->attach($tag);
        $post->translations()->create([
            'locale' => 'en',
            'title' => 'Practical Guide to Search',
            'slug' => 'practical-guide-to-search',
            'excerpt' => 'How search works.',
            'content' => 'Detailed search explanation.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Practical Guide to Search')
            ->assertSee("Editor's Picks");

        $this->get(route('category.show', $category->slug))
            ->assertOk()
            ->assertSee('Practical Guide to Search');

        $this->get(route('tag.show', 'guides'))
            ->assertOk()
            ->assertSee('Practical Guide to Search');

        $this->get(route('author.show', $author))
            ->assertOk()
            ->assertSee('Aman Verma')
            ->assertSee('Writes practical AI guides.')
            ->assertSee('Practical Guide to Search');

        $this->get(route('search', ['q' => 'Practical']))
            ->assertOk()
            ->assertSee('Practical Guide to Search');
    }
}
