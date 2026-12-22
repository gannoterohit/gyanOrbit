<?php

namespace Tests\Feature;

use App\Models\AdSlot;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EngagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(SettingSeeder::class);
        $this->seed(PageSeeder::class);
    }

    public function test_newsletter_subscribe_prevents_duplicates_and_supports_unsubscribe(): void
    {
        $this->post(route('newsletter.subscribe'), ['email' => 'Reader@Example.com'])->assertRedirect();
        $this->post(route('newsletter.subscribe'), ['email' => 'reader@example.com'])->assertRedirect();

        $this->assertDatabaseCount('newsletter_subscribers', 1);
        $sub = NewsletterSubscriber::query()->firstOrFail();
        $this->assertSame('active', $sub->status);

        $this->get(route('newsletter.unsubscribe', $sub->unsubscribe_token))->assertRedirect(route('home'));
        $this->assertSame('unsubscribed', $sub->fresh()->status);
    }

    public function test_contact_form_and_admin_inbox_work(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->post(route('contact.store'), [
            'name' => 'Karan Mehta',
            'email' => 'karan@example.com',
            'inquiry_type' => 'business_advertising',
            'subject' => 'Ad Partnership',
            'message' => 'Interested in advertising on GyanOrbit.',
        ])->assertRedirect();

        $msg = ContactMessage::query()->firstOrFail();
        $this->assertFalse($msg->is_read);

        $this->actingAs($admin)->get(route('admin.contacts.index'))->assertOk()->assertSee('Ad Partnership');
        $this->actingAs($admin)->post(route('admin.contacts.toggle', $msg))->assertRedirect();
        $this->assertTrue($msg->fresh()->is_read);
    }

    public function test_comments_require_moderation_before_display(): void
    {
        $admin = $this->makeSuperAdmin();
        $post = Post::query()->create(['author_id' => $admin->id, 'allow_comments' => true]);
        $post->translations()->create([
            'locale' => 'en',
            'title' => 'Test Article',
            'slug' => 'test-article',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->post(route('comments.store', $post), [
            'name' => 'Sonia',
            'email' => 'sonia@example.com',
            'body' => 'Very helpful guide!',
        ])->assertRedirect();

        $comment = Comment::query()->firstOrFail();
        $this->assertSame('pending', $comment->status);

        // Hidden while pending
        $this->get(route('article.show', ['locale' => 'en', 'slug' => 'test-article']))
            ->assertOk()
            ->assertDontSee('Very helpful guide!');

        // Admin approves -> now visible
        $this->actingAs($admin)->put(route('admin.comments.update', $comment), ['status' => 'approved'])
            ->assertRedirect();

        $this->get(route('article.show', ['locale' => 'en', 'slug' => 'test-article']))
            ->assertOk()
            ->assertSee('Very helpful guide!');
    }

    public function test_ad_slot_renders_only_when_active_and_non_empty(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)->post(route('admin.ads.store'), [
            'name' => 'Home Top Banner',
            'placement' => 'homepage_top',
            'ad_code' => '<div data-ad="gyanorbit-top">Ad Placeholder</div>',
            'is_active' => 0,
            'priority' => 1,
        ])->assertRedirect();

        $slot = AdSlot::query()->firstOrFail();

        // Inactive slot renders nothing
        $this->get(route('home'))->assertOk()->assertDontSee('data-ad="gyanorbit-top"', false);

        // Active slot renders snippet
        $this->actingAs($admin)->put(route('admin.ads.update', $slot), [
            'name' => 'Home Top Banner',
            'placement' => 'homepage_top',
            'ad_code' => '<div data-ad="gyanorbit-top">Ad Placeholder</div>',
            'is_active' => 1,
            'priority' => 1,
        ])->assertRedirect();

        $this->get(route('home'))->assertOk()->assertSee('data-ad="gyanorbit-top"', false);
    }

    public function test_admin_can_update_website_settings(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk();
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'settings' => [
                'site_tagline' => 'Learn Smarter Every Day.',
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('settings', [
            'key' => 'site_tagline',
            'value' => 'Learn Smarter Every Day.',
        ]);
    }

    private function makeSuperAdmin(): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->roles()->attach(Role::query()->where('slug', 'super-admin')->firstOrFail());

        return $user;
    }
}
