<?php

namespace Database\Seeders;

use App\Models\CookieCategory;
use App\Models\CookieItem;
use Illuminate\Database\Seeder;

class CookieCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'essential', 'name' => 'Essential Cookies', 'description' => 'Required for core site functionality, login sessions, security, and CSRF protection.', 'is_essential' => true, 'display_order' => 1],
            ['slug' => 'analytics', 'name' => 'Analytics Cookies', 'description' => 'Google Analytics 4 (GA4) for page views, reading statistics, and traffic analysis.', 'is_essential' => false, 'display_order' => 2],
            ['slug' => 'functional', 'name' => 'Functional Cookies', 'description' => 'Remembers your language preference and interface settings across visits.', 'is_essential' => false, 'display_order' => 3],
            ['slug' => 'performance', 'name' => 'Performance Cookies', 'description' => 'Helps monitor page loading speed and reliability across devices.', 'is_essential' => false, 'display_order' => 4],
            ['slug' => 'advertising', 'name' => 'Advertising & Marketing Cookies', 'description' => 'Google AdSense for displaying relevant advertisements and measuring performance.', 'is_essential' => false, 'display_order' => 5],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $model = CookieCategory::query()->updateOrCreate(['slug' => $cat['slug']], $cat);
            $catMap[$cat['slug']] = $model->id;
        }

        $items = [
            ['cat' => 'essential', 'name' => 'gyanorbit_session', 'provider' => 'GyanOrbit', 'domain' => 'Current host', 'duration' => '2 hours', 'party_type' => 'first_party', 'purpose' => 'Maintains secure user session and login state.'],
            ['cat' => 'essential', 'name' => 'XSRF-TOKEN', 'provider' => 'GyanOrbit', 'domain' => 'Current host', 'duration' => '2 hours', 'party_type' => 'first_party', 'purpose' => 'Protects forms and requests against Cross-Site Request Forgery attacks.'],
            ['cat' => 'essential', 'name' => 'gyanorbit_cmp_v', 'provider' => 'GyanOrbit', 'domain' => 'Current host', 'duration' => '180 days', 'party_type' => 'first_party', 'purpose' => 'Stores accepted cookie policy version for consent management.'],
            ['cat' => 'analytics', 'name' => '_ga', 'provider' => 'Google Analytics 4', 'domain' => '.google.com / host', 'duration' => '2 years', 'party_type' => 'third_party', 'purpose' => 'Distinguishes unique visitors (loaded only after Analytics consent).'],
            ['cat' => 'analytics', 'name' => '_ga_*', 'provider' => 'Google Analytics 4', 'domain' => '.google.com / host', 'duration' => '2 years', 'party_type' => 'third_party', 'purpose' => 'Maintains GA4 session state (loaded only after Analytics consent).'],
            ['cat' => 'advertising', 'name' => '__gads', 'provider' => 'Google AdSense', 'domain' => 'Current host', 'duration' => '13 months', 'party_type' => 'third_party', 'purpose' => 'Measures ad interactions and serves relevant ads (only after Advertising consent).'],
            ['cat' => 'advertising', 'name' => '__gpi', 'provider' => 'Google AdSense', 'domain' => 'Current host', 'duration' => '13 months', 'party_type' => 'third_party', 'purpose' => 'Supports AdSense ad serving and frequency capping (only after Advertising consent).'],
        ];

        foreach ($items as $item) {
            CookieItem::query()->updateOrCreate(
                ['name' => $item['name'], 'provider' => $item['provider']],
                [
                    'cookie_category_id' => $catMap[$item['cat']],
                    'domain' => $item['domain'],
                    'duration' => $item['duration'],
                    'party_type' => $item['party_type'],
                    'purpose' => $item['purpose'],
                    'is_active' => true,
                ],
            );
        }
    }
}
