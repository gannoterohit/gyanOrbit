<?php

namespace Tests\Feature;

use App\Models\ContentType;
use App\Models\FinancialTransaction;
use App\Models\PlatformModule;
use App\Models\RevenueSource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformFoundationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\PlatformFoundationSeeder::class);

        $this->admin = User::factory()->create(['status' => 'active']);
        $role = Role::query()->where('slug', 'super-admin')->first();
        $this->admin->roles()->sync([$role->id]);
    }

    public function test_admin_can_toggle_platform_module(): void
    {
        $module = PlatformModule::query()->where('slug', 'ai_assistant')->firstOrFail();
        $this->assertFalse($module->is_enabled);

        $this->actingAs($this->admin)
            ->post(route('admin.platform.modules.toggle', $module))
            ->assertRedirect();

        $this->assertTrue($module->refresh()->is_enabled);
    }

    public function test_admin_can_create_content_type_and_custom_field(): void
    {
        $this->actingAs($this->admin)->post(route('admin.platform.content-types.store'), [
            'name' => 'Software Review',
            'description' => 'Review SaaS tools',
        ])->assertRedirect();

        $type = ContentType::query()->where('slug', 'software-review')->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.platform.content-fields.store', $type), [
            'label' => 'Monthly Price',
            'field_type' => 'number',
            'is_required' => 1,
        ])->assertRedirect();

        $this->assertSame(1, $type->fields()->count());
    }

    public function test_admin_can_add_custom_revenue_source_and_ledger_transaction(): void
    {
        $this->actingAs($this->admin)->post(route('admin.platform.revenue-sources.store'), [
            'name' => 'AI Tool Referral',
            'category' => 'custom',
            'tracking_method' => 'manual',
            'commission_type' => 'percentage',
            'currency' => 'INR',
        ])->assertRedirect();

        $source = RevenueSource::query()->where('slug', 'ai-tool-referral')->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.platform.transactions.store'), [
            'revenue_source_id' => $source->id,
            'transaction_ref' => 'TXN-TEST-001',
            'type' => 'income',
            'description' => 'Referral payout',
            'gross_amount' => 1000,
            'tax_amount' => 100,
            'fee_amount' => 50,
            'currency' => 'INR',
            'status' => 'received',
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect();

        $txn = FinancialTransaction::query()->where('transaction_ref', 'TXN-TEST-001')->firstOrFail();
        $this->assertSame('850.00', $txn->net_amount);

        $this->actingAs($this->admin)
            ->get(route('admin.platform.finance'))
            ->assertOk()
            ->assertSee('850.00');
    }

    public function test_all_platform_pages_load_for_admin(): void
    {
        foreach ([
            'admin.platform.modules',
            'admin.platform.content-types',
            'admin.platform.homepage',
            'admin.platform.finance',
            'admin.platform.leads',
            'admin.platform.automations',
        ] as $route) {
            $this->actingAs($this->admin)->get(route($route))->assertOk();
        }
    }
}
