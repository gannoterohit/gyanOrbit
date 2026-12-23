<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_sends_reset_link_using_admin_route(): void
    {
        Notification::fake();

        $user = User::factory()->create(['status' => 'active']);

        $this->post(route('admin.password.email'), [
            'email' => $user->email,
        ])->assertRedirect();

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $mail = $notification->toMail($user);

            return str_contains($mail->actionUrl, '/admin/reset-password/'.$notification->token)
                && str_contains($mail->actionUrl, urlencode($user->email));
        });
    }
}
