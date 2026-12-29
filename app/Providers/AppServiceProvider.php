<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Policies\ActivityLogPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
        Gate::policy(ActivityLog::class, ActivityLogPolicy::class);

        ResetPassword::createUrlUsing(function (object $notifiable, string $token): string {
            return route('admin.password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);
        });

        $this->configureMailFromSettings();
    }

    private function configureMailFromSettings(): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }

            $mail = Setting::allCached();
            $mailer = trim((string) ($mail['mail_mailer'] ?? ''));

            if ($mailer === 'log') {
                config(['mail.default' => 'log']);

                return;
            }

            $host = trim((string) ($mail['mail_host'] ?? ''));
            if ($mailer !== 'smtp' || $host === '') {
                return;
            }

            $password = '';
            if (! empty($mail['mail_password'])) {
                try {
                    $password = Crypt::decryptString($mail['mail_password']);
                } catch (Throwable) {
                    $password = '';
                }
            }

            $encryption = strtolower(trim((string) ($mail['mail_encryption'] ?? 'tls')));
            $scheme = match ($encryption) {
                'ssl', 'smtps' => 'smtps',
                'tls', 'starttls' => 'smtp',
                default => null,
            };

            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => (int) ($mail['mail_port'] ?? 587),
                'mail.mailers.smtp.scheme' => $scheme,
                'mail.mailers.smtp.username' => trim((string) ($mail['mail_username'] ?? '')) ?: null,
                'mail.mailers.smtp.password' => $password !== '' ? $password : null,
            ]);

            if (! empty($mail['mail_from_address'])) {
                config([
                    'mail.from.address' => trim((string) $mail['mail_from_address']),
                    'mail.from.name' => trim((string) ($mail['mail_from_name'] ?? config('app.name'))),
                ]);
            }
        } catch (Throwable) {
            // Never block CLI / initial setup if database is unavailable.
        }
    }
}
