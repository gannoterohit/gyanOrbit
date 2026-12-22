<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General & Branding
            ['key' => 'site_name', 'value' => 'GyanOrbit', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Explore Knowledge. Discover More.', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'GyanOrbit publishes original, useful articles for readers in India and around the world.', 'group' => 'general'],
            ['key' => 'site_logo', 'value' => 'images/brand/gyanorbit-logo-720x180.png', 'group' => 'general'],
            ['key' => 'site_logo_icon', 'value' => 'images/brand/gyanorbit-icon-512.png', 'group' => 'general'],
            ['key' => 'site_favicon', 'value' => 'images/brand/favicon.ico', 'group' => 'general'],
            ['key' => 'site_apple_icon', 'value' => 'images/brand/favicon-180x180.png', 'group' => 'general'],
            ['key' => 'default_locale', 'value' => 'en', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'hello@gyanorbit.test', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '', 'group' => 'contact'],
            ['key' => 'office_address', 'value' => '', 'group' => 'contact'],
            ['key' => 'footer_copyright', 'value' => 'All rights reserved.', 'group' => 'contact'],

            // SEO & Google Integrations
            ['key' => 'default_seo_title', 'value' => 'GyanOrbit — Explore Knowledge. Discover More.', 'group' => 'seo'],
            ['key' => 'default_seo_description', 'value' => 'Explore original articles on Technology, AI, Education, Career, Finance, Banking, and Digital Guides in English, Hindi, and Hinglish.', 'group' => 'seo'],
            ['key' => 'default_seo_keywords', 'value' => 'gyanorbit, knowledge blog, technology, AI guides, education, career, finance, hindi blog, hinglish blog', 'group' => 'seo'],
            ['key' => 'google_analytics_id', 'value' => '', 'group' => 'seo'],
            ['key' => 'google_search_console_meta', 'value' => '', 'group' => 'seo'],
            ['key' => 'adsense_publisher_id', 'value' => '', 'group' => 'seo'],

            // Social Media Links
            ['key' => 'social_facebook', 'value' => '', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => '', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => '', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => '', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value' => '', 'group' => 'social'],
            ['key' => 'social_telegram', 'value' => '', 'group' => 'social'],
            ['key' => 'social_whatsapp', 'value' => '', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(
                ['key' => $setting['key']],
                ['group' => $setting['group']] + (
                    Setting::query()->where('key', $setting['key'])->exists() ? [] : ['value' => $setting['value']]
                ),
            );
        }
    }
}
