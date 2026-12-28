<?php

namespace Database\Seeders;

use App\Models\AffiliateAuditLog;
use App\Models\AffiliateCampaign;
use App\Models\AffiliateClick;
use App\Models\AffiliateConversion;
use App\Models\AffiliateLink;
use App\Models\AffiliatePartner;
use App\Models\AffiliatePayout;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AffiliateDemoSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');
        $postId = Post::query()->value('id');

        $amazon = AffiliatePartner::query()->firstOrCreate(
            ['company_name' => 'Amazon Associates (Demo)'],
            [
                'network_name' => 'Amazon India',
                'dashboard_url' => 'https://affiliate-program.amazon.in/',
                'account_id' => 'DEMO-AMZ-01',
                'tracking_id' => 'gyanorbit-demo-21',
                'commission_type' => 'percentage',
                'default_commission_rate' => 4.50,
                'payment_threshold' => 1000.00,
                'payment_frequency' => 'Monthly',
                'currency' => 'INR',
                'status' => 'active',
                'notes' => 'DEMO DATA — safe to delete before live launch.',
            ]
        );

        $flipkart = AffiliatePartner::query()->firstOrCreate(
            ['company_name' => 'Flipkart Affiliate (Demo)'],
            [
                'network_name' => 'Flipkart',
                'dashboard_url' => 'https://affiliate.flipkart.com/',
                'account_id' => 'DEMO-FK-01',
                'tracking_id' => 'gyanorbit-fk-demo',
                'commission_type' => 'percentage',
                'default_commission_rate' => 5.00,
                'payment_threshold' => 2500.00,
                'payment_frequency' => 'Monthly',
                'currency' => 'INR',
                'status' => 'active',
                'notes' => 'DEMO DATA — safe to delete before live launch.',
            ]
        );

        $hostinger = AffiliatePartner::query()->firstOrCreate(
            ['company_name' => 'Hostinger Affiliate (Demo)'],
            [
                'network_name' => 'Hostinger Partner',
                'dashboard_url' => 'https://www.hostinger.in/affiliates',
                'account_id' => 'DEMO-HST-01',
                'tracking_id' => 'gyanorbit-hst-demo',
                'commission_type' => 'percentage',
                'default_commission_rate' => 40.00,
                'payment_threshold' => 5000.00,
                'payment_frequency' => 'Monthly',
                'currency' => 'INR',
                'status' => 'active',
                'notes' => 'DEMO DATA — safe to delete before live launch.',
            ]
        );

        $campaign = AffiliateCampaign::query()->firstOrCreate(
            ['slug' => 'demo-student-guides-2026'],
            [
                'affiliate_partner_id' => $amazon->id,
                'name' => 'Student Tech Guides (Demo)',
                'description' => 'Sample campaign for checking affiliate UI analytics.',
                'starts_at' => now()->subDays(20)->toDateString(),
                'ends_at' => now()->addDays(40)->toDateString(),
                'status' => 'active',
            ]
        );

        $linkDefs = [
            ['code' => 'demo-hp-laptop', 'partner' => $amazon, 'title' => 'HP 15s Student Laptop', 'url' => 'https://www.amazon.in/', 'price' => 42990, 'cat' => 'Laptops', 'clicks' => 48],
            ['code' => 'demo-sony-buds', 'partner' => $amazon, 'title' => 'Sony WF-C500 Earbuds', 'url' => 'https://www.amazon.in/', 'price' => 4490, 'cat' => 'Audio', 'clicks' => 31],
            ['code' => 'demo-redmi-tab', 'partner' => $flipkart, 'title' => 'Redmi Pad SE Study Tablet', 'url' => 'https://www.flipkart.com/', 'price' => 13999, 'cat' => 'Tablets', 'clicks' => 27],
            ['code' => 'demo-hostinger-web', 'partner' => $hostinger, 'title' => 'Hostinger Premium Web Hosting', 'url' => 'https://www.hostinger.in/', 'price' => 2999, 'cat' => 'Hosting', 'clicks' => 19],
            ['code' => 'demo-logitech-kb', 'partner' => $flipkart, 'title' => 'Logitech K380 Bluetooth Keyboard', 'url' => 'https://www.flipkart.com/', 'price' => 2495, 'cat' => 'Accessories', 'clicks' => 14],
        ];

        $links = [];
        foreach ($linkDefs as $def) {
            $link = AffiliateLink::query()->firstOrCreate(
                ['code' => $def['code']],
                [
                    'affiliate_partner_id' => $def['partner']->id,
                    'affiliate_campaign_id' => $campaign->id,
                    'post_id' => $postId,
                    'title' => $def['title'],
                    'destination_url' => $def['url'],
                    'product_name' => $def['title'],
                    'product_price' => $def['price'],
                    'product_category' => $def['cat'],
                    'description' => 'DEMO affiliate link for local UI preview.',
                    'click_count' => 0,
                    'unique_click_count' => 0,
                    'is_active' => true,
                ]
            );
            $links[$def['code']] = [$link, $def['clicks']];
        }

        // Only insert demo clicks once per link
        $devices = ['mobile', 'desktop', 'tablet'];
        $browsers = ['Chrome', 'Safari', 'Edge'];
        $oses = ['Android', 'Windows', 'iOS'];

        foreach ($links as $code => [$link, $targetClicks]) {
            if ($link->clicks()->count() > 0) {
                continue;
            }
            $uniqueCount = 0;
            for ($i = 0; $i < $targetClicks; $i++) {
                $daysAgo = $i % 14;
                $isUnique = ($i % 3 !== 0);
                if ($isUnique) {
                    $uniqueCount++;
                }
                AffiliateClick::query()->create([
                    'affiliate_link_id' => $link->id,
                    'affiliate_partner_id' => $link->affiliate_partner_id,
                    'post_id' => $postId,
                    'visitor_hash' => hash('sha256', "demo-{$code}-{$i}"),
                    'referrer_url' => url('/'),
                    'campaign' => 'demo-student-guides-2026',
                    'utm_source' => 'gyanorbit',
                    'utm_medium' => 'article',
                    'utm_campaign' => 'demo-student-guides-2026',
                    'device_type' => $devices[$i % 3],
                    'browser' => $browsers[$i % 3],
                    'os' => $oses[$i % 3],
                    'country' => 'IN',
                    'is_unique' => $isUnique,
                    'clicked_at' => Carbon::now()->subDays($daysAgo)->subHours($i % 12),
                ]);
            }
            $link->update([
                'click_count' => $targetClicks,
                'unique_click_count' => $uniqueCount,
            ]);
        }

        // Sample Conversions (approved, pending, rejected)
        $conversions = [
            ['ref' => 'DEMO-TXN-1001', 'partner' => $amazon, 'link' => $links['demo-hp-laptop'][0], 'product' => 'HP 15s Student Laptop', 'order' => 42990.00, 'rate' => 4.50, 'comm' => 1934.55, 'status' => 'approved', 'days' => 6],
            ['ref' => 'DEMO-TXN-1002', 'partner' => $hostinger, 'link' => $links['demo-hostinger-web'][0], 'product' => 'Hostinger Premium Web Hosting', 'order' => 2999.00, 'rate' => 40.00, 'comm' => 1199.60, 'status' => 'approved', 'days' => 4],
            ['ref' => 'DEMO-TXN-1003', 'partner' => $flipkart, 'link' => $links['demo-redmi-tab'][0], 'product' => 'Redmi Pad SE Study Tablet', 'order' => 13999.00, 'rate' => 5.00, 'comm' => 699.95, 'status' => 'pending', 'days' => 2],
            ['ref' => 'DEMO-TXN-1004', 'partner' => $amazon, 'link' => $links['demo-sony-buds'][0], 'product' => 'Sony WF-C500 Earbuds', 'order' => 4490.00, 'rate' => 4.50, 'comm' => 202.05, 'status' => 'pending', 'days' => 1],
            ['ref' => 'DEMO-TXN-1005', 'partner' => $flipkart, 'link' => $links['demo-logitech-kb'][0], 'product' => 'Logitech K380 Keyboard', 'order' => 2495.00, 'rate' => 5.00, 'comm' => 124.75, 'status' => 'rejected', 'days' => 8],
        ];

        foreach ($conversions as $c) {
            AffiliateConversion::query()->firstOrCreate(
                ['transaction_ref' => $c['ref']],
                [
                    'affiliate_partner_id' => $c['partner']->id,
                    'affiliate_link_id' => $c['link']->id,
                    'post_id' => $postId,
                    'product_name' => $c['product'],
                    'order_amount' => $c['order'],
                    'commission_rate' => $c['rate'],
                    'commission_amount' => $c['comm'],
                    'currency' => 'INR',
                    'status' => $c['status'],
                    'source' => 'manual',
                    'transaction_date' => now()->subDays($c['days']),
                    'approved_at' => $c['status'] === 'approved' ? now()->subDays(max(0, $c['days'] - 1)) : null,
                    'notes' => 'DEMO conversion record for UI preview.',
                ]
            );
        }

        AffiliatePayout::query()->firstOrCreate(
            ['payout_ref' => 'DEMO-PAY-2026-01'],
            [
                'affiliate_partner_id' => $amazon->id,
                'amount' => 1934.55,
                'currency' => 'INR',
                'paid_at' => now()->subDays(2)->toDateString(),
                'payment_method' => 'Bank Transfer (NEFT)',
                'transaction_id' => 'DEMO-UTR-88990011',
                'status' => 'paid',
                'notes' => 'DEMO payout received record for UI preview.',
            ]
        );

        if (AffiliateAuditLog::query()->where('action', 'like', 'demo.%')->count() === 0) {
            $logs = [
                ['demo.partner', 'Added demo partner Amazon Associates (Demo)', 4],
                ['demo.link', 'Created demo link /go/demo-hp-laptop', 3],
                ['demo.conversion', 'Imported demo conversion DEMO-TXN-1001 (Approved)', 2],
                ['demo.payout', 'Recorded demo payout DEMO-PAY-2026-01 (₹1,934.55)', 1],
            ];
            foreach ($logs as [$action, $desc, $hrs]) {
                AffiliateAuditLog::query()->create([
                    'user_id' => $adminId,
                    'action' => $action,
                    'description' => $desc,
                    'created_at' => now()->subHours($hrs),
                ]);
            }
        }
    }
}
