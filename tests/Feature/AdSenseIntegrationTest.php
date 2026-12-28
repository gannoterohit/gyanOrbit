<?php

namespace Tests\Feature;

use App\Models\AdSlot;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AdSenseIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdminWithAdsPermission(): User
    {
        $role = Role::query()->create(['name' => 'Ad Manager', 'slug' => 'ad-manager', 'is_active' => true]);
        $perm = Permission::query()->create(['name' => 'Manage Ads', 'slug' => 'ads.manage', 'group' => 'monetization']);
        $role->permissions()->attach($perm->id);

        $user = User::factory()->create(['status' => 'active']);
        $user->roles()->attach($role->id);

        return $user;
    }

    public function test_ads_txt_is_publicly_accessible_and_deduplicates_entries(): void
    {
        $this->get('/ads.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');

        $admin = $this->makeAdminWithAdsPermission();
        $this->actingAs($admin)
            ->put(route('admin.ads.ads-txt.update'), [
                'adsense_ads_txt_content' => implode("\n", [
                    '# Official sellers',
                    'google.com, pub-1234567890123456, DIRECT, f08c47fec0942fa0',
                    'google.com, pub-1234567890123456, DIRECT, f08c47fec0942fa0',
                    'example.com, 99999, RESELLER, abcdef1234567890',
                ]),
            ])
            ->assertRedirect();

        Cache::forget(Setting::CACHE_KEY);

        $res = $this->get('/ads.txt')->assertOk();
        $body = $res->getContent();
        $this->assertSame(1, substr_count($body, 'google.com, pub-1234567890123456'));
        $this->assertStringContainsString('example.com, 99999, RESELLER, abcdef1234567890', $body);
    }

    public function test_publisher_id_validation_and_normalization(): void
    {
        $admin = $this->makeAdminWithAdsPermission();

        $this->actingAs($admin)
            ->put(route('admin.ads.settings.update'), [
                'adsense_publisher_id' => 'invalid-id',
                'adsense_verification_method' => 'ads_txt',
            ])
            ->assertSessionHasErrors('adsense_publisher_id');

        $this->actingAs($admin)
            ->put(route('admin.ads.settings.update'), [
                'ads_master_enabled' => '1',
                'adsense_enabled' => '1',
                'adsense_auto_ads_enabled' => '1',
                'adsense_manual_ads_enabled' => '1',
                'adsense_publisher_id' => 'pub-1234567890123456',
                'adsense_paragraph_after' => 3,
                'adsense_verification_method' => 'meta',
            ])
            ->assertRedirect();

        Cache::forget(Setting::CACHE_KEY);
        $this->assertSame('ca-pub-1234567890123456', Setting::value('adsense_publisher_id'));
        $this->assertSame('3', Setting::value('adsense_paragraph_after'));
    }

    public function test_adsense_admin_pages_render_and_respect_permissions(): void
    {
        $regular = User::factory()->create(['status' => 'active']);
        $this->actingAs($regular)->get(route('admin.ads.dashboard'))->assertForbidden();
        $this->actingAs($regular)->get(route('admin.ads.settings'))->assertForbidden();
        $this->actingAs($regular)->get(route('admin.ads.ads-txt'))->assertForbidden();
        $this->actingAs($regular)->get(route('admin.ads.reports'))->assertForbidden();

        $admin = $this->makeAdminWithAdsPermission();
        $this->actingAs($admin)->get(route('admin.ads.dashboard'))->assertOk()->assertSee('Integration Status');
        $this->actingAs($admin)->get(route('admin.ads.settings'))->assertOk()->assertSee('Publisher ID');
        $this->actingAs($admin)->get(route('admin.ads.ads-txt'))->assertOk()->assertSee('Authorized Seller Entries');
        $this->actingAs($admin)->get(route('admin.ads.reports'))->assertOk()->assertSee('Source of Truth');
    }

    public function test_meta_verification_and_consent_config_render_once_when_enabled(): void
    {
        Setting::query()->updateOrCreate(['key' => 'ads_master_enabled'], ['value' => '1', 'group' => 'adsense']);
        Setting::query()->updateOrCreate(['key' => 'adsense_enabled'], ['value' => '1', 'group' => 'adsense']);
        Setting::query()->updateOrCreate(['key' => 'adsense_auto_ads_enabled'], ['value' => '1', 'group' => 'adsense']);
        Setting::query()->updateOrCreate(['key' => 'adsense_publisher_id'], ['value' => 'ca-pub-1234567890123456', 'group' => 'adsense']);
        Setting::query()->updateOrCreate(['key' => 'adsense_verification_method'], ['value' => 'meta', 'group' => 'adsense']);
        Cache::forget(Setting::CACHE_KEY);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'name="google-adsense-account"'));
        $this->assertStringContainsString('ca-pub-1234567890123456', $html);
        $this->assertStringContainsString('adsenseAutoAds: true', $html);
        $this->assertSame(0, substr_count($html, 'pagead2.googlesyndication.com/pagead/js/adsbygoogle.js'));
    }

    public function test_scheduled_ad_slot_hides_outside_date_window(): void
    {
        $expired = AdSlot::query()->create([
            'name' => 'Expired Slot',
            'placement' => 'header_top',
            'provider' => 'adsense',
            'ad_unit_id' => '1111222233',
            'is_active' => true,
            'is_test_mode' => true,
            'starts_at' => now()->subDays(10)->toDateString(),
            'ends_at' => now()->subDay()->toDateString(),
        ]);

        $this->assertFalse($expired->isWithinSchedule());

        $active = AdSlot::query()->create([
            'name' => 'Active Slot',
            'placement' => 'header_top',
            'provider' => 'adsense',
            'ad_unit_id' => '4444555566',
            'is_active' => true,
            'is_test_mode' => true,
            'starts_at' => now()->subDay()->toDateString(),
            'ends_at' => now()->addDays(5)->toDateString(),
        ]);

        $this->assertTrue($active->isWithinSchedule());
    }
}
