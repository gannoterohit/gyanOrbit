<?php

namespace Tests\Feature;

use App\Models\DailyPageView;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
    }

    public function test_public_page_visit_tracks_device_and_referrer(): void
    {
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile',
            'Referer' => 'https://www.google.com/search?q=gyanorbit',
        ])->get('/')->assertOk();

        $row = DailyPageView::query()->where('path', '/')->first();
        $this->assertNotNull($row);
        $this->assertSame(1, $row->views);
        $this->assertSame(1, $row->device_mobile);
        $this->assertSame(1, $row->ref_search);
    }

    public function test_bots_are_not_tracked(): void
    {
        $this->withHeaders([
            'User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)',
        ])->get('/')->assertOk();

        $this->assertSame(0, DailyPageView::query()->count());
    }

    public function test_admin_can_view_analytics_dashboard(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $role = Role::query()->where('slug', 'super-admin')->first();
        $admin->roles()->sync([$role->id]);

        DailyPageView::query()->create([
            'date' => now()->toDateString(),
            'path' => '/',
            'views' => 42,
            'device_mobile' => 30,
            'device_desktop' => 12,
            'ref_search' => 25,
            'ref_social' => 10,
            'ref_direct' => 7,
            'ref_other' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.analytics.index', ['range' => '7d']))
            ->assertOk()
            ->assertSee('Traffic &amp; Analytics', false)
            ->assertSee('42');
    }

    public function test_guest_is_redirected_from_analytics(): void
    {
        $this->get(route('admin.analytics.index'))
            ->assertRedirect(route('admin.login'));
    }
}
