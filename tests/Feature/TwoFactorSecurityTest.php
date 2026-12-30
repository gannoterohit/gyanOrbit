<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\TwoFactorAuth;
use App\Models\User;
use App\Support\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoFactorSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        $role = Role::query()->create(['name' => 'Super Admin', 'slug' => 'super-admin', 'is_active' => true]);
        $perm = Permission::query()->create(['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'group' => 'dashboard']);
        $role->permissions()->attach($perm->id);

        $user = User::factory()->create(['status' => 'active']);
        $user->roles()->attach($role->id);

        return $user;
    }

    public function test_admin_with_2fa_cannot_bypass_verify_screen(): void
    {
        $admin = $this->makeAdmin();
        $secret = Totp::generateSecret();

        TwoFactorAuth::query()->create([
            'user_id' => $admin->id,
            'secret' => $secret,
            'is_enabled' => true,
            'recovery_codes' => ['ABCD-1234'],
        ]);

        // Unverified session must be redirected to 2FA verify screen.
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.2fa.verify'));

        // After submitting a valid TOTP code, dashboard is accessible.
        $code = Totp::generateCode($secret);
        $this->actingAs($admin)
            ->withSession(['2fa_user_id' => $admin->id])
            ->post(route('admin.2fa.verify.submit'), ['code' => $code])
            ->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_re_enabling_2fa_after_disable_persists_new_secret_and_allows_unchecked_recovery(): void
    {
        $admin = $this->makeAdmin();

        TwoFactorAuth::query()->create([
            'user_id' => $admin->id,
            'secret' => null,
            'is_enabled' => false,
            'recovery_codes' => null,
        ]);

        $this->actingAs($admin)->get(route('admin.2fa.setup'))->assertOk();

        $tf = TwoFactorAuth::query()->where('user_id', $admin->id)->first();
        $this->assertNotEmpty($tf->secret);

        $code = Totp::generateCode($tf->secret);
        $this->actingAs($admin)
            ->post(route('admin.2fa.enable'), ['code' => $code])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertTrue($tf->fresh()->is_enabled);
    }

    public function test_unreadable_secret_after_app_key_change_recovers_without_500(): void
    {
        $admin = $this->makeAdmin();

        TwoFactorAuth::query()->create([
            'user_id' => $admin->id,
            'secret' => 'TEMPSECRETABCDEF',
            'is_enabled' => true,
            'recovery_codes' => ['RECOV-1234'],
        ]);

        // Simulate a corrupted / wrong-APP_KEY encrypted payload directly in DB
        \Illuminate\Support\Facades\DB::table('two_factor_auth')
            ->where('user_id', $admin->id)
            ->update(['secret' => 'not-a-valid-encrypted-payload']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.2fa.setup'));

        $this->actingAs($admin)
            ->get(route('admin.2fa.setup'))
            ->assertOk();

        $fresh = TwoFactorAuth::query()->where('user_id', $admin->id)->first();
        $this->assertFalse($fresh->is_enabled);
        $this->assertNotNull($fresh->safeSecret());
    }
}
