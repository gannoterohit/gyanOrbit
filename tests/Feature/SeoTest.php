<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(PageSeeder::class);
    }

    public function test_sitemap_includes_only_published_content_with_hreflang(): void
    {
        $author = User::factory()->create();
        $category = Category::query()->firstOrFail();

        $post = Post::query()->create(['author_id' => $author->id, 'category_id' => $category->id]);
        $post->translations()->create([
            'locale' => 'en',
            'title' => 'SEO Guide',
            'slug' => 'seo-guide',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $post->translations()->create([
            'locale' => 'hi',
            'title' => 'एसईओ गाइड',
            'slug' => 'seo-guide-hi',
            'status' => 'published',
            'published_at' => now(),
        ]);

        // Draft must NEVER appear in sitemap
        $draft = Post::query()->create(['author_id' => $author->id, 'category_id' => $category->id]);
        $draft->translations()->create([
            'locale' => 'en',
            'title' => 'Secret Draft',
            'slug' => 'secret-draft',
            'status' => 'draft',
        ]);

        $response = $this->get(route('seo.sitemap'));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('/en/seo-guide');
        $response->assertSee('/hi/seo-guide-hi');
        $response->assertSee('hreflang="hi"', false);
        $response->assertDontSee('secret-draft');
    }

    public function test_robots_txt_disallows_admin_and_links_sitemap(): void
    {
        $this->get(route('seo.robots'))
            ->assertOk()
            ->assertSee('Disallow: /admin/')
            ->assertSee('Sitemap:')
            ->assertSee('/sitemap.xml');
    }

    public function test_article_page_renders_canonical_hreflang_og_and_schema(): void
    {
        $author = User::factory()->create(['name' => 'Priya Singh']);
        $post = Post::query()->create(['author_id' => $author->id]);
        $post->translations()->create([
            'locale' => 'en',
            'title' => 'Learn Technical SEO',
            'slug' => 'learn-technical-seo',
            'excerpt' => 'Complete technical SEO guide.',
            'content' => 'Full content.',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $post->translations()->create([
            'locale' => 'hi',
            'title' => 'टेक्निकल एसईओ सीखें',
            'slug' => 'technical-seo-seekhein',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get(route('article.show', ['locale' => 'en', 'slug' => 'learn-technical-seo']))
            ->assertOk()
            ->assertSee('rel="canonical"', false)
            ->assertSee('hreflang="en"', false)
            ->assertSee('hreflang="hi"', false)
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_search_page_has_noindex_meta_tag(): void
    {
        $this->get(route('search', ['q' => 'ai']))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_redirects_middleware_and_admin_crud_work(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->roles()->attach(Role::query()->where('slug', 'super-admin')->firstOrFail());

        $this->actingAs($admin)->get(route('admin.redirects.index'))->assertOk();
        $this->actingAs($admin)->post(route('admin.redirects.store'), [
            'source_path' => '/old-url',
            'target_url' => '/page/about-us',
            'status_code' => 301,
        ])->assertRedirect(route('admin.redirects.index'));

        $this->get('/old-url')->assertRedirect('/page/about-us')->assertStatus(301);

        $redirect = Redirect::query()->where('source_path', '/old-url')->firstOrFail();
        $this->assertSame(1, $redirect->hits);

        $this->actingAs($admin)->delete(route('admin.redirects.destroy', $redirect))
            ->assertRedirect(route('admin.redirects.index'));
    }
}
