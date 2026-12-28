<?php

namespace Tests\Feature;

use App\Models\AffiliateConversion;
use App\Models\AffiliateLink;
use App\Models\AffiliatePartner;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AffiliateSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);

        $this->admin = User::factory()->create(['status' => 'active']);
        $role = Role::query()->where('slug', 'super-admin')->first();
        $this->admin->roles()->sync([$role->id]);
    }

    public function test_guest_cannot_access_affiliate_admin_pages(): void
    {
        $this->get(route('admin.affiliate.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.affiliate.partners'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.affiliate.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_partner_and_link_and_view_dashboard(): void
    {
        $this->actingAs($this->admin)->post(route('admin.affiliate.partners.store'), [
            'company_name' => 'Amazon Associates',
            'tracking_id' => 'gyanorbit-21',
            'commission_type' => 'percentage',
            'default_commission_rate' => 4.0,
            'currency' => 'INR',
            'status' => 'active',
        ])->assertRedirect();

        $partner = AffiliatePartner::query()->first();
        $this->assertNotNull($partner);

        $this->actingAs($this->admin)->post(route('admin.affiliate.store'), [
            'affiliate_partner_id' => $partner->id,
            'title' => 'HP Student Laptop',
            'code' => 'hp-laptop',
            'destination_url' => 'https://www.amazon.in/dp/B09XYZ123?tag=gyanorbit-21',
            'is_active' => 1,
        ])->assertRedirect(route('admin.affiliate.index'));

        $this->actingAs($this->admin)
            ->get(route('admin.affiliate.dashboard'))
            ->assertOk()
            ->assertSee('Affiliate Marketing Dashboard');
    }

    public function test_short_url_redirects_and_tracks_unique_clicks(): void
    {
        $link = AffiliateLink::query()->create([
            'title' => 'Hostinger Plan',
            'code' => 'hostinger',
            'destination_url' => 'https://www.hostinger.in/?ref=test',
            'is_active' => true,
        ]);

        // Public visitor click #1
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Mobile'])
            ->get(route('affiliate.go', $link->code))
            ->assertRedirect('https://www.hostinger.in/?ref=test');

        // Same visitor repeat click #2
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Mobile'])
            ->get(route('affiliate.go', $link->code))
            ->assertRedirect('https://www.hostinger.in/?ref=test');

        $link->refresh();
        $this->assertSame(2, $link->click_count);
        $this->assertSame(1, $link->unique_click_count);
    }

    public function test_inactive_or_expired_link_returns_410(): void
    {
        $inactive = AffiliateLink::query()->create([
            'title' => 'Paused Deal',
            'code' => 'paused-deal',
            'destination_url' => 'https://example.com/deal',
            'is_active' => false,
        ]);

        $expired = AffiliateLink::query()->create([
            'title' => 'Expired Deal',
            'code' => 'expired-deal',
            'destination_url' => 'https://example.com/old',
            'is_active' => true,
            'expires_at' => now()->subDay(),
        ]);

        $this->get(route('affiliate.go', $inactive->code))->assertStatus(410);
        $this->get(route('affiliate.go', $expired->code))->assertStatus(410);
    }

    public function test_csv_conversion_import_prevents_duplicates(): void
    {
        $csv = "transaction_ref,product_name,order_amount,commission_amount,currency,status,transaction_date\n";
        $csv .= "AMZ-1001,HP Laptop,40000,1200,INR,approved,2026-12-20\n";
        $csv .= "AMZ-1001,HP Laptop,40000,1200,INR,approved,2026-12-20\n";

        $file = UploadedFile::fake()->createWithContent('conversions.csv', $csv);

        $this->actingAs($this->admin)->post(route('admin.affiliate.conversions.import'), [
            'csv_file' => $file,
        ])->assertRedirect();

        $this->assertSame(1, AffiliateConversion::query()->count());
        $this->assertSame('1200.00', AffiliateConversion::query()->first()->commission_amount);
    }

    public function test_destination_update_preserves_short_code(): void
    {
        $link = AffiliateLink::query()->create([
            'title' => 'Old Offer',
            'code' => 'best-hosting',
            'destination_url' => 'https://example.com/old',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->put(route('admin.affiliate.update', $link), [
            'title' => 'New Offer',
            'destination_url' => 'https://example.com/new',
            'is_active' => 1,
        ])->assertRedirect();

        $link->refresh();
        $this->assertSame('best-hosting', $link->code);
        $this->assertSame('https://example.com/new', $link->destination_url);
    }
}
