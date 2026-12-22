<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('settings.manage'), 403);

        $values = Setting::query()->pluck('value', 'key');

        return view('admin.settings.index', [
            'values' => $values,
        ]);
    }

    public function update(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('settings.manage'), 403);

        $validated = $request->validate([
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable', 'string', 'max:1000'],
            'site_logo_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'site_logo_icon_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'site_favicon_file' => ['nullable', 'file', 'mimes:ico,png', 'max:1024'],
        ]);

        $groupMap = [
            'site_name' => 'general',
            'site_tagline' => 'general',
            'site_description' => 'general',
            'site_logo' => 'general',
            'site_logo_icon' => 'general',
            'site_favicon' => 'general',
            'site_apple_icon' => 'general',
            'default_locale' => 'general',
            'contact_email' => 'contact',
            'contact_phone' => 'contact',
            'office_address' => 'contact',
            'footer_copyright' => 'contact',
            'default_seo_title' => 'seo',
            'default_seo_description' => 'seo',
            'default_seo_keywords' => 'seo',
            'google_analytics_id' => 'seo',
            'google_search_console_meta' => 'seo',
            'adsense_publisher_id' => 'seo',
            'social_facebook' => 'social',
            'social_instagram' => 'social',
            'social_twitter' => 'social',
            'social_youtube' => 'social',
            'social_linkedin' => 'social',
            'social_telegram' => 'social',
            'social_whatsapp' => 'social',
        ];

        foreach ($validated['settings'] ?? [] as $key => $value) {
            if (! array_key_exists($key, $groupMap)) {
                continue;
            }

            Setting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value !== null ? trim($value) : '',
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
            $ext = strtolower($file->getClientOriginalExtension()) ?: 'png';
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

        $logger->log('settings.updated', 'Updated business settings', null, [], $request->user());
        \Illuminate\Support\Facades\Cache::forget(\App\Models\Setting::CACHE_KEY);

        return back()->with('status', 'Business settings saved.');
    }
}
