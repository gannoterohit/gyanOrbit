<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('settings.manage'), 403);

        $values = Setting::query()->pluck('value', 'key');

        return view('admin.settings.index', [
            'values' => $values,
            'hasMailPassword' => ! empty($values['mail_password']),
            'adminUser' => $request->user(),
        ]);
    }

    public function update(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('settings.manage'), 403);

        $validated = $request->validate([
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable', 'string', 'max:1000'],
            'settings.adsense_publisher_id' => ['nullable', 'string', 'max:40', 'regex:/^(ca-)?pub-[0-9]{16}$/i'],
            'settings.theme_brand_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'settings.theme_primary_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'settings.theme_paper_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'settings.theme_ink_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'site_logo_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=4096,max_height=4096', 'max:2048'],
            'site_logo_icon_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=4096,max_height=4096', 'max:2048'],
            'site_favicon_file' => ['nullable', 'file', 'mimes:ico,png', 'max:1024'],
            'admin_name' => ['nullable', 'string', 'max:120'],
            'admin_job_title' => ['nullable', 'string', 'max:120'],
            'admin_bio' => ['nullable', 'string', 'max:1000'],
            'admin_avatar_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=4096,max_height=4096', 'max:2048'],
            'remove_admin_avatar' => ['nullable', 'boolean'],
            'mail_password_input' => ['nullable', 'string', 'max:255'],
            'active_tab' => ['nullable', 'in:general,seo,social,contact,profile,mail'],
        ]);

        $groupMap = [
            'site_name' => 'general',
            'site_tagline' => 'general',
            'site_description' => 'general',
            'site_logo' => 'general',
            'site_logo_icon' => 'general',
            'site_favicon' => 'general',
            'site_apple_icon' => 'general',
            'theme_brand_color' => 'general',
            'theme_primary_color' => 'general',
            'theme_paper_color' => 'general',
            'theme_ink_color' => 'general',
            'default_locale' => 'general',
            'require_admin_approval' => 'general',
            'announcement_enabled' => 'general',
            'announcement_text' => 'general',
            'announcement_url' => 'general',
            'maintenance_mode' => 'general',
            'maintenance_message' => 'general',
            'exit_intent_enabled' => 'general',
            'exit_intent_title' => 'general',
            'exit_intent_text' => 'general',
            'contact_email' => 'contact',
            'contact_phone' => 'contact',
            'office_address' => 'contact',
            'footer_copyright' => 'contact',
            'default_seo_title' => 'seo',
            'default_seo_description' => 'seo',
            'default_seo_keywords' => 'seo',
            'google_analytics_id' => 'seo',
            'google_search_console_meta' => 'seo',
            'adsense_publisher_id' => 'adsense',
            'bing_webmaster_id' => 'seo',
            'onesignal_enabled' => 'seo',
            'onesignal_app_id' => 'seo',
            'onesignal_safari_web_id' => 'seo',
            'social_facebook' => 'social',
            'social_instagram' => 'social',
            'social_twitter' => 'social',
            'social_youtube' => 'social',
            'social_linkedin' => 'social',
            'social_telegram' => 'social',
            'social_whatsapp' => 'social',
            'mail_mailer' => 'mail',
            'mail_host' => 'mail',
            'mail_port' => 'mail',
            'mail_encryption' => 'mail',
            'mail_username' => 'mail',
            'mail_from_address' => 'mail',
            'mail_from_name' => 'mail',
        ];

        foreach ($validated['settings'] ?? [] as $key => $value) {
            if (! array_key_exists($key, $groupMap)) {
                continue;
            }

            $cleanValue = $value !== null ? trim($value) : '';
            if ($key === 'adsense_publisher_id' && $cleanValue !== '' && ! str_starts_with(strtolower($cleanValue), 'ca-')) {
                $cleanValue = 'ca-'.strtolower($cleanValue);
            }

            Setting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'value' => $cleanValue,
                    'group' => $groupMap[$key],
                ],
            );
        }

        // Handle dynamic brand asset uploads
        $uploads = [
            'site_logo_file' => 'site_logo',
            'site_logo_icon_file' => 'site_logo_icon',
            'site_favicon_file' => 'site_favicon',
        ];

        foreach ($uploads as $input => $settingKey) {
            if (! $request->hasFile($input)) {
                continue;
            }

            $file = $request->file($input);
            $ext = match ($file->getMimeType()) {
                'image/jpeg' => 'jpg',
                'image/webp' => 'webp',
                'image/x-icon', 'image/vnd.microsoft.icon' => 'ico',
                default => 'png',
            };
            $fileName = $settingKey.'-'.Str::random(10).'.'.$ext;
            Storage::disk('public')->putFileAs('brand', $file, $fileName);

            Setting::query()->updateOrCreate(
                ['key' => $settingKey],
                [
                    'value' => 'storage/brand/'.$fileName,
                    'group' => 'general',
                ],
            );
        }

        // Store SMTP password encrypted at rest (never overwrite if left blank)
        $mailPass = (string) ($validated['mail_password_input'] ?? '');
        if ($mailPass !== '') {
            Setting::query()->updateOrCreate(
                ['key' => 'mail_password'],
                [
                    'value' => Crypt::encryptString($mailPass),
                    'group' => 'mail',
                ],
            );
        }

        // Update Super Admin / logged-in author profile & avatar
        $user = $request->user();
        $userDirty = false;

        if (array_key_exists('admin_name', $validated) && trim((string) $validated['admin_name']) !== '') {
            $user->name = trim((string) $validated['admin_name']);
            $userDirty = true;
        }
        if (array_key_exists('admin_job_title', $validated)) {
            $user->job_title = trim((string) ($validated['admin_job_title'] ?? '')) ?: null;
            $userDirty = true;
        }
        if (array_key_exists('admin_bio', $validated)) {
            $user->bio = trim((string) ($validated['admin_bio'] ?? '')) ?: null;
            $userDirty = true;
        }

        if ($request->boolean('remove_admin_avatar') && $user->avatar_path) {
            if (str_starts_with($user->avatar_path, 'storage/')) {
                Storage::disk('public')->delete(substr($user->avatar_path, strlen('storage/')));
            }
            $user->avatar_path = null;
            $userDirty = true;
        }

        if ($request->hasFile('admin_avatar_file')) {
            if ($user->avatar_path && str_starts_with($user->avatar_path, 'storage/')) {
                Storage::disk('public')->delete(substr($user->avatar_path, strlen('storage/')));
            }
            $avatarFile = $request->file('admin_avatar_file');
            $ext = match ($avatarFile->getMimeType()) {
                'image/jpeg' => 'jpg',
                'image/webp' => 'webp',
                default => 'png',
            };
            $fileName = 'avatar-'.$user->id.'-'.Str::random(10).'.'.$ext;
            Storage::disk('public')->putFileAs('avatars', $avatarFile, $fileName);
            $user->avatar_path = 'storage/avatars/'.$fileName;
            $userDirty = true;
        }

        if ($userDirty) {
            $user->save();
        }

        $logger->log('settings.updated', 'Updated business settings', null, [], $request->user());
        \Illuminate\Support\Facades\Cache::forget(\App\Models\Setting::CACHE_KEY);

        $activeTab = $validated['active_tab'] ?? 'general';

        return back()
            ->with('status', 'Business settings saved.')
            ->with('active_tab', $activeTab);
    }

    public function sendTestEmail(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('settings.manage'), 403);

        $validated = $request->validate([
            'test_email_to' => ['required', 'email', 'max:160'],
        ]);

        try {
            Mail::raw(
                'This is a test email from GyanOrbit Business Settings. If you received this, your email configuration is working properly.',
                function ($message) use ($validated): void {
                    $message->to($validated['test_email_to'])
                        ->subject('GyanOrbit — Test Email');
                },
            );

            $mailer = config('mail.default');
            $msg = $mailer === 'log'
                ? 'Test email logged to storage/logs/laravel.log (mailer is set to Log).'
                : 'Test email sent to '.$validated['test_email_to'].' via SMTP.';

            return back()->with('status', $msg)->with('active_tab', 'mail');
        } catch (Throwable $e) {
            return back()
                ->withErrors(['test_email_to' => 'Email send failed: '.$e->getMessage()])
                ->with('active_tab', 'mail');
        }
    }

    public function downloadBackup(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        abort_unless($request->user()->hasRole('super-admin'), 403);

        $fileName = 'gyanorbit-backup-'.now()->format('Y-m-d-His').'.sql';

        return response()->streamDownload(function (): void {
            $pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();
            $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
            $dbName = \Illuminate\Support\Facades\DB::connection()->getDatabaseName();
            $key = 'Tables_in_'.$dbName;

            echo "-- GyanOrbit SQL Backup (".now()->toDateTimeString().")\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $row) {
                $table = $row->$key ?? array_values((array) $row)[0];
                $create = \Illuminate\Support\Facades\DB::select("SHOW CREATE TABLE `{$table}`");
                $createSql = ((array) $create[0])['Create Table'] ?? '';
                echo "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";

                foreach (\Illuminate\Support\Facades\DB::table($table)->cursor() as $record) {
                    $values = array_map(function ($val) use ($pdo) {
                        return $val === null ? 'NULL' : $pdo->quote((string) $val);
                    }, (array) $record);
                    $cols = implode('`, `', array_keys((array) $record));
                    echo "INSERT INTO `{$table}` (`{$cols}`) VALUES (".implode(', ', $values).");\n";
                }
                echo "\n";
            }

            echo "SET FOREIGN_KEY_CHECKS=1;\n";
        }, $fileName, [
            'Content-Type' => 'application/sql; charset=UTF-8',
        ]);
    }
}
