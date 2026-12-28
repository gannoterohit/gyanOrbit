<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlatformFoundationSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $modules = [
            ['slug' => 'blog', 'name' => 'Blog & Articles CMS', 'category' => 'core', 'description' => 'Core articles, categories, tags, revisions, and multilingual publishing.', 'is_enabled' => true, 'display_order' => 1],
            ['slug' => 'comments', 'name' => 'Comments & Replies', 'category' => 'engagement', 'description' => 'Reader comments, nested replies, likes, and moderation.', 'is_enabled' => true, 'display_order' => 2],
            ['slug' => 'newsletter', 'name' => 'Newsletter Subscriptions', 'category' => 'engagement', 'description' => 'Inline newsletter boxes, CSV export, and unsubscribe links.', 'is_enabled' => true, 'display_order' => 3],
            ['slug' => 'ads', 'name' => 'Advertising & AdSense', 'category' => 'monetization', 'description' => 'AdSense integration and custom ad placement slots.', 'is_enabled' => true, 'display_order' => 4],
            ['slug' => 'affiliate', 'name' => 'Affiliate Marketing', 'category' => 'monetization', 'description' => 'Partners, /go/ short links, click tracking, conversions, and payouts.', 'is_enabled' => true, 'display_order' => 5],
            ['slug' => 'cookies', 'name' => 'Cookie Consent (CMP)', 'category' => 'privacy', 'description' => 'GDPR/DPDP banner, Consent Mode v2, and cookie catalog.', 'is_enabled' => true, 'display_order' => 6],
            ['slug' => 'analytics', 'name' => 'Built-in Privacy Analytics', 'category' => 'analytics', 'description' => 'Daily aggregated views, devices, and traffic sources.', 'is_enabled' => true, 'display_order' => 7],
            ['slug' => 'onesignal', 'name' => 'Web Push (OneSignal)', 'category' => 'engagement', 'description' => 'Browser push notification prompt and subscriber delivery.', 'is_enabled' => true, 'display_order' => 8],
            ['slug' => 'leads', 'name' => 'Leads, Sponsors & Guest Posts', 'category' => 'business', 'description' => 'Track sponsorship requests, advertisers, donations, and guest post leads.', 'is_enabled' => true, 'display_order' => 9],
            ['slug' => 'ai_assistant', 'name' => 'AI Content Assistant', 'category' => 'future', 'description' => 'Optional provider-agnostic AI tools (awaiting API configuration).', 'is_enabled' => false, 'display_order' => 10],
        ];
        foreach ($modules as $m) {
            DB::table('platform_modules')->updateOrInsert(['slug' => $m['slug']], array_merge($m, ['updated_at' => $now, 'created_at' => $now]));
        }

        $types = [
            ['slug' => 'standard-blog', 'name' => 'Standard Blog', 'description' => 'Everyday informational and educational blog article.', 'display_order' => 1],
            ['slug' => 'tutorial', 'name' => 'Tutorial / How-to Guide', 'description' => 'Step-by-step instructional guide.', 'display_order' => 2],
            ['slug' => 'product-review', 'name' => 'Product Review', 'description' => 'In-depth product review with rating, pros, and cons.', 'display_order' => 3],
            ['slug' => 'product-comparison', 'name' => 'Product Comparison', 'description' => 'Side-by-side comparison of products or services.', 'display_order' => 4],
            ['slug' => 'listicle', 'name' => 'Listicle', 'description' => 'Curated top-N list article.', 'display_order' => 5],
            ['slug' => 'news-article', 'name' => 'News Article', 'description' => 'Timely news updates and announcements.', 'display_order' => 6],
            ['slug' => 'case-study', 'name' => 'Case Study', 'description' => 'Detailed analysis or real-world example.', 'display_order' => 7],
            ['slug' => 'downloadable-resource', 'name' => 'Downloadable Resource', 'description' => 'Guide paired with a PDF, template, or checklist.', 'display_order' => 8],
        ];
        foreach ($types as $t) {
            DB::table('content_types')->updateOrInsert(['slug' => $t['slug']], array_merge($t, ['is_active' => true, 'updated_at' => $now, 'created_at' => $now]));
        }

        $sections = [
            ['key' => 'hero', 'title' => 'Hero Spotlight & Top Stories', 'layout' => 'featured_split', 'display_order' => 1],
            ['key' => 'latest', 'title' => 'Latest Articles Grid', 'layout' => 'grid_3', 'display_order' => 2],
            ['key' => 'newsletter_editors', 'title' => 'Newsletter & Editor\'s Picks', 'layout' => 'dark_band', 'display_order' => 3],
            ['key' => 'category_spotlights', 'title' => 'Category Spotlights', 'layout' => 'alternating', 'display_order' => 4],
            ['key' => 'popular', 'title' => 'Most Read / Popular Articles', 'layout' => 'overlay_list', 'display_order' => 5],
            ['key' => 'categories_trust', 'title' => 'Browse Categories & Trust Strip', 'layout' => 'cards_row', 'display_order' => 6],
        ];
        foreach ($sections as $s) {
            DB::table('homepage_sections')->updateOrInsert(['key' => $s['key']], array_merge($s, ['is_enabled' => true, 'updated_at' => $now, 'created_at' => $now]));
        }

        $sources = [
            ['slug' => 'adsense', 'name' => 'Google AdSense', 'category' => 'advertising', 'tracking_method' => 'manual', 'commission_type' => 'mixed'],
            ['slug' => 'affiliate', 'name' => 'Affiliate Marketing', 'category' => 'affiliate', 'tracking_method' => 'csv', 'commission_type' => 'percentage'],
            ['slug' => 'sponsored', 'name' => 'Sponsored Content', 'category' => 'sponsored', 'tracking_method' => 'manual', 'commission_type' => 'fixed'],
            ['slug' => 'leads', 'name' => 'Lead Generation & Referrals', 'category' => 'leads', 'tracking_method' => 'manual', 'commission_type' => 'fixed'],
            ['slug' => 'donations', 'name' => 'Reader Donations', 'category' => 'support', 'tracking_method' => 'manual', 'commission_type' => 'fixed'],
            ['slug' => 'guest-posts', 'name' => 'Guest Publishing Packages', 'category' => 'publishing', 'tracking_method' => 'manual', 'commission_type' => 'fixed'],
        ];
        foreach ($sources as $r) {
            DB::table('revenue_sources')->updateOrInsert(['slug' => $r['slug']], array_merge($r, ['currency' => 'INR', 'is_active' => true, 'updated_at' => $now, 'created_at' => $now]));
        }

        $automations = [
            ['name' => 'Publish Scheduled Posts', 'trigger_event' => 'schedule.every_minute', 'action_type' => 'posts:publish-scheduled', 'is_active' => true],
            ['name' => 'Daily Database Backup', 'trigger_event' => 'schedule.daily_0230', 'action_type' => 'gyanorbit:backup', 'is_active' => true],
            ['name' => 'Weekly Broken Link Scan', 'trigger_event' => 'schedule.weekly', 'action_type' => 'gyanorbit:check-broken-links', 'is_active' => true],
            ['name' => 'Notify Admin on Contact Inquiry', 'trigger_event' => 'contact.created', 'action_type' => 'email.admin', 'is_active' => true],
            ['name' => 'Notify Admin on Article Review', 'trigger_event' => 'article.submitted', 'action_type' => 'email.admin', 'is_active' => true],
        ];
        foreach ($automations as $a) {
            DB::table('automation_rules')->updateOrInsert(['action_type' => $a['action_type']], array_merge($a, ['updated_at' => $now, 'created_at' => $now]));
        }
    }
}
