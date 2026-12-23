<?php

namespace Tests\Feature;

use App\Models\CookieConsent;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\PageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CookieConsentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(PageSeeder::class);
    }

    public function test_homepage_sets_consent_mode_v2_defaults_and_blocks_optional_scripts_before_consent(): void
    {
        Setting::query()->updateOrCreate(['key' => 'google_analytics_id'], ['value' => 'G-TEST123456', 'group' => 'seo']);
        Setting::query()->updateOrCreate(['key' => 'adsense_publisher_id'], ['value' => 'ca-pub-1234567890123456', 'group' => 'seo']);

        $response = $this->get(route('home'))->assertOk();

        $response->assertSee("gtag('consent', 'default'", false);
        $response->assertSee("analytics_storage: 'denied'", false);
        $response->assertSee("ad_storage: 'denied'", false);
        $response->assertSee('data-cookie-banner', false);
        $response->assertSee('data-cookie-modal', false);
        $response->assertSee('Cookie Settings', false);

        // Must NOT include eager <script src="...gtag/js"> or <script src="...adsbygoogle.js"> in initial HTML
        $response->assertDontSee('<script async src="https://www.googletagmanager.com/gtag/js', false);
        $response->assertDontSee('<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js', false);
    }

    public function test_visitor_can_accept_all_reject_optional_and_save_custom_preferences(): void
    {
        Setting::query()->updateOrCreate(['key' => 'cookie_policy_version'], ['value' => '2.0', 'group' => 'privacy']);

        // 1. Accept All
        $res1 = $this->postJson(route('cookie.consent.store'), [
            'visitor_id' => 'test-visitor-1',
            'analytics' => true,
            'functional' => true,
            'advertising' => true,
            'performance' => true,
        ])->assertOk();

        $res1->assertJsonPath('status', 'accepted_all')
            ->assertJsonPath('policy_version', '2.0')
            ->assertJsonPath('categories.essential', true);

        // 2. Custom (Analytics only)
        $res2 = $this->postJson(route('cookie.consent.store'), [
            'visitor_id' => 'test-visitor-1',
            'analytics' => true,
            'functional' => false,
            'advertising' => false,
            'performance' => false,
        ])->assertOk();

        $res2->assertJsonPath('status', 'custom')
            ->assertJsonPath('categories.analytics', true)
            ->assertJsonPath('categories.advertising', false);

        // 3. Withdraw / Essential Only
        $res3 = $this->postJson(route('cookie.consent.store'), [
            'visitor_id' => 'test-visitor-1',
            'analytics' => false,
            'functional' => false,
            'advertising' => false,
            'performance' => false,
        ])->assertOk();

        $res3->assertJsonPath('status', 'essential_only');

        // Full history recorded anonymously
        $this->assertSame(3, CookieConsent::query()->where('visitor_id', 'test-visitor-1')->count());
    }

    public function test_cookie_policy_page_is_accessible(): void
    {
        $this->get(route('page.show', 'cookie-policy'))->assertOk()->assertSee('Cookie Policy');
    }

    public function test_admin_can_manage_cookie_settings_and_export_csv(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->roles()->attach(\App\Models\Role::query()->where('slug', 'super-admin')->firstOrFail()->id);

        $limited = User::factory()->create(['status' => 'active']);
        $limited->roles()->attach(\App\Models\Role::query()->where('slug', 'author')->firstOrFail()->id);

        $this->actingAs($limited)->get(route('admin.cookies.index'))->assertForbidden();

        CookieConsent::query()->create([
            'visitor_id' => 'anon-abc-123',
            'status' => 'accepted_all',
            'analytics' => true,
            'functional' => true,
            'advertising' => true,
            'performance' => true,
            'policy_version' => '1.0',
            'consented_at' => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.cookies.index'))
            ->assertOk()
            ->assertSee('Cookie Consent Management')
            ->assertSee('anon-abc-123');

        $this->actingAs($admin)->put(route('admin.cookies.settings'), [
            'cookie_banner_enabled' => '1',
            'cookie_policy_version' => '2.1',
            'cookie_banner_text' => 'Updated privacy notice.',
        ])->assertRedirect();

        $this->assertSame('2.1', Setting::value('cookie_policy_version'));

        $csv = $this->actingAs($admin)->get(route('admin.cookies.export'))->assertOk();
        $csv->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('anon-abc-123', $csv->streamedContent());
    }
}
