<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_category_seeder_creates_five_multilingual_categories(): void
    {
        $this->seed(CategorySeeder::class);

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseHas('category_translations', ['locale' => 'en', 'name' => 'Technology & AI']);
        $this->assertDatabaseHas('category_translations', ['locale' => 'hi', 'slug' => 'technology-ai-hi']);
        $this->assertDatabaseHas('category_translations', ['locale' => 'hi-Latn', 'slug' => 'technology-aur-ai']);
    }

    public function test_super_admin_can_manage_categories_tags_and_media(): void
    {
        Storage::fake('public');
        $admin = $this->makeUserWithRole('super-admin');

        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'status' => 'active',
            'display_order' => 1,
            'translations' => [
                'en' => ['name' => 'Science & Space'],
                'hi' => ['name' => 'विज्ञान और अंतरिक्ष'],
            ],
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('slug', 'science-space')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Science & Space');

        $this->actingAs($admin)->post(route('admin.tags.store'), ['name' => 'AI Tools'])
            ->assertRedirect(route('admin.tags.index'));
        $tag = Tag::query()->where('slug', 'ai-tools')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.tags.destroy', $tag))
            ->assertRedirect(route('admin.tags.index'));

        $this->actingAs($admin)->get(route('admin.media.index'))->assertOk();

        // SVG must be rejected
        $svg = UploadedFile::fake()->create('icon.svg', 10, 'image/svg+xml');
        $this->actingAs($admin)->post(route('admin.media.store'), ['file' => $svg])
            ->assertSessionHasErrors('file');

        // Valid PNG succeeds
        $png = UploadedFile::fake()->image('cover.png', 800, 450);
        $this->actingAs($admin)->post(route('admin.media.store'), [
            'file' => $png,
            'alt_text' => 'Sample cover image',
        ])->assertRedirect(route('admin.media.index'));

        $expectedMime = function_exists('imagewebp') ? 'image/webp' : 'image/png';
        $this->assertDatabaseHas('media', ['alt_text' => 'Sample cover image', 'mime_type' => $expectedMime]);
    }

    public function test_author_and_editor_workflow_permissions_are_enforced(): void
    {
        $this->seed(CategorySeeder::class);
        $category = Category::query()->firstOrFail();

        $authorA = $this->makeUserWithRole('author');
        $authorB = $this->makeUserWithRole('author');
        $editor = $this->makeUserWithRole('editor');

        // Author A creates an English draft
        $this->actingAs($authorA)->post(route('admin.articles.store'), [
            'locale' => 'en',
            'title' => 'Beginner Guide to AI',
            'excerpt' => 'Short intro',
            'content' => 'Full article content here.',
            'category_id' => $category->id,
            'status' => 'published', // author cannot self-publish; must downgrade to draft
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();
        $en = $post->translation('en');
        $this->assertSame('in_review', $en->status);

        // Author B cannot edit Author A's private draft
        $this->actingAs($authorB)->get(route('admin.articles.edit', $post))->assertForbidden();

        // Author A cannot publish directly
        $this->actingAs($authorA)->post(route('admin.articles.publish', [$post, $en]))->assertForbidden();

        // Author A submits for review
        $this->actingAs($authorA)->post(route('admin.articles.submit', [$post, $en]))
            ->assertRedirect(route('admin.articles.edit', ['article' => $post, 'locale' => 'en']));
        $this->assertSame('in_review', $en->fresh()->status);

        // Editor rejects with feedback
        $this->actingAs($editor)->post(route('admin.articles.reject', [$post, $en]), [
            'rejection_reason' => 'Add more practical examples.',
        ])->assertRedirect();
        $this->assertSame('rejected', $en->fresh()->status);

        // Editor publishes English version; Hindi version is NOT auto-published
        $this->actingAs($editor)->post(route('admin.articles.publish', [$post, $en]))
            ->assertRedirect();
        $this->assertSame('published', $en->fresh()->status);

        // Editor adds independent Hindi draft
        $this->actingAs($editor)->put(route('admin.articles.update', $post), [
            'locale' => 'hi',
            'title' => 'एआई की शुरुआती गाइड',
            'content' => 'हिंदी सामग्री।',
            'status' => 'draft',
            'category_id' => $category->id,
        ])->assertRedirect();

        $this->assertSame('draft', $post->fresh()->translation('hi')->status);
        $this->assertSame('published', $post->fresh()->translation('en')->status);
        $this->assertTrue($en->revisions()->count() >= 3);
    }

    public function test_allow_comments_can_be_disabled_on_create_and_update(): void
    {
        $admin = $this->makeUserWithRole('super-admin');

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'status' => 'published',
            'allow_comments' => '0',
            'translations' => [
                'en' => ['title' => 'No Comments Post', 'content' => 'Body'],
            ],
        ])->assertRedirect();

        $post = Post::query()->whereHas('translations', fn ($q) => $q->where('slug', 'no-comments-post'))->firstOrFail();
        $this->assertFalse($post->allow_comments);

        $this->actingAs($admin)->put(route('admin.articles.update', $post), [
            'locale' => 'en',
            'title' => 'No Comments Post',
            'content' => 'Body updated',
            'allow_comments' => '0',
        ])->assertRedirect();

        $this->assertFalse($post->fresh()->allow_comments);
    }

    public function test_multilingual_tags_and_duplicate_category_slugs_are_handled(): void
    {
        $admin = $this->makeUserWithRole('super-admin');

        $this->actingAs($admin)->post(route('admin.tags.store'), [
            'name' => 'UPI Guide',
            'hi_name' => 'यूपीआई गाइड',
            'hi_latn_name' => 'UPI Guide Hinglish',
        ])->assertRedirect(route('admin.tags.index'));

        $tag = Tag::query()->where('slug', 'upi-guide')->firstOrFail();
        $this->assertDatabaseHas('tag_translations', ['tag_id' => $tag->id, 'locale' => 'hi', 'name' => 'यूपीआई गाइड']);

        $this->actingAs($admin)->put(route('admin.tags.update', $tag), [
            'slug' => 'upi-guide',
            'translations' => [
                'en' => ['name' => 'UPI Payments'],
                'hi' => ['name' => 'यूपीआई पेमेंट्स'],
                'hi-Latn' => ['name' => 'UPI Payments'],
            ],
        ])->assertRedirect(route('admin.tags.index'));

        $this->assertDatabaseHas('tag_translations', ['tag_id' => $tag->id, 'locale' => 'en', 'name' => 'UPI Payments']);

        // Duplicate category name without explicit slug should auto-generate unique slug instead of 500
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'status' => 'active',
            'translations' => ['en' => ['name' => 'Tech Notes']],
        ])->assertRedirect(route('admin.categories.index'));

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'status' => 'active',
            'translations' => ['en' => ['name' => 'Tech Notes']],
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'tech-notes']);
        $this->assertDatabaseHas('categories', ['slug' => 'tech-notes-2']);
    }

    public function test_admin_toggle_switches_hide_items_from_public_site(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(\Database\Seeders\PageSeeder::class);

        $admin = $this->makeUserWithRole('super-admin');
        $category = Category::query()->firstOrFail();
        $page = \App\Models\Page::query()->where('slug', 'about-us')->firstOrFail();
        $tag = Tag::query()->create(['slug' => 'toggle-tag', 'status' => 'active']);
        $tag->translations()->create(['locale' => 'en', 'name' => 'Toggle Tag', 'slug' => 'toggle-tag']);

        $post = Post::query()->create(['author_id' => $admin->id, 'category_id' => $category->id]);
        $post->translations()->create([
            'locale' => 'en',
            'title' => 'Toggle Article',
            'slug' => 'toggle-article',
            'status' => 'published',
            'published_at' => now(),
        ]);

        // Toggle Article OFF -> 404 on public site
        $this->actingAs($admin)->post(route('admin.articles.toggle', $post))->assertRedirect();
        $this->get(route('article.show', ['locale' => 'en', 'slug' => 'toggle-article']))->assertNotFound();

        // Toggle Article ON -> 200 on public site
        $this->actingAs($admin)->post(route('admin.articles.toggle', $post))->assertRedirect();
        $this->get(route('article.show', ['locale' => 'en', 'slug' => 'toggle-article']))->assertOk();

        // Toggle Category OFF -> 404 on public site
        $this->actingAs($admin)->post(route('admin.categories.toggle', $category))->assertRedirect();
        $this->get(route('category.show', $category->slug))->assertNotFound();

        // Toggle Tag OFF -> 404 on public site
        $this->actingAs($admin)->post(route('admin.tags.toggle', $tag))->assertRedirect();
        $this->get(route('tag.show', $tag->slug))->assertNotFound();

        // Toggle Page OFF -> 404 on public site
        $this->actingAs($admin)->post(route('admin.pages.toggle', $page))->assertRedirect();
        $this->get(route('page.show', $page->slug))->assertNotFound();
    }

    public function test_scheduled_posts_command_publishes_only_due_articles(): void
    {
        $editor = $this->makeUserWithRole('editor');
        $postDue = Post::query()->create(['author_id' => $editor->id]);
        $due = $postDue->translations()->create([
            'locale' => 'en',
            'title' => 'Due Now',
            'slug' => 'due-now',
            'status' => 'scheduled',
            'scheduled_at' => now()->subMinute(),
        ]);

        $postFuture = Post::query()->create(['author_id' => $editor->id]);
        $future = $postFuture->translations()->create([
            'locale' => 'en',
            'title' => 'Future Post',
            'slug' => 'future-post',
            'status' => 'scheduled',
            'scheduled_at' => now()->addHour(),
        ]);

        $this->artisan('posts:publish-scheduled')->assertSuccessful();

        $this->assertSame('published', $due->fresh()->status);
        $this->assertNotNull($due->fresh()->published_at);
        $this->assertSame('scheduled', $future->fresh()->status);
    }

    private function makeUserWithRole(string $roleSlug): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $role = Role::query()->where('slug', $roleSlug)->firstOrFail();
        $user->roles()->attach($role);

        return $user;
    }
}
