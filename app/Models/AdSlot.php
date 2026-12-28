<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'placement',
    'provider',
    'ad_unit_id',
    'ad_format',
    'is_responsive',
    'label',
    'device_visibility',
    'show_tablet',
    'min_height',
    'target_pages',
    'excluded_categories',
    'excluded_posts',
    'ad_code',
    'is_active',
    'is_dismissible',
    'is_test_mode',
    'priority',
    'starts_at',
    'ends_at',
])]
class AdSlot extends Model
{
    public const PLACEMENTS = [
        'header_top' => 'Header Top Banner',
        'below_nav' => 'Below Navigation',
        'homepage_top' => 'Homepage Featured Top',
        'homepage_between' => 'Homepage Between Sections',
        'category_top' => 'Category Page Top',
        'category_between' => 'Category Between Articles',
        'article_below_title' => 'Blog Details Before Content',
        'article_middle' => 'Blog Details Between Paragraphs',
        'article_bottom' => 'Blog Details After Content',
        'sidebar' => 'Blog Sidebar Top',
        'sidebar_middle' => 'Blog Sidebar Middle',
        'sidebar_bottom' => 'Blog Sidebar Bottom',
        'related_posts' => 'Below Related Posts',
        'before_footer' => 'Before Footer',
        'mobile_sticky' => 'Mobile Sticky Bottom Bar',
    ];

    public const PROVIDERS = [
        'adsense' => 'Google AdSense',
        'gam' => 'Google Ad Manager',
        'custom' => 'Custom Ad Script',
        'direct_banner' => 'Direct Advertiser Banner',
    ];

    public const AD_FORMATS = [
        'auto' => 'Responsive (Auto)',
        'rectangle' => 'Rectangle',
        'horizontal' => 'Horizontal Banner',
        'vertical' => 'Vertical / Sidebar',
        'in_article' => 'In-Article Fluid',
        'in_feed' => 'In-Feed Fluid',
    ];

    public const RECOMMENDED_SIZES = [
        'header_top' => '728 × 90 px (or 970 × 90 px Leaderboard)',
        'below_nav' => '970 × 90 px / 1200 × 120 px Wide Banner',
        'homepage_top' => '1200 × 250 px (Desktop) · 320 × 100 px (Mobile)',
        'homepage_between' => '970 × 250 px Billboard / 1200 × 200 px',
        'category_top' => '728 × 90 px or 1200 × 200 px Banner',
        'category_between' => '728 × 90 px or 336 × 280 px Rectangle',
        'article_below_title' => '728 × 90 px Horizontal Banner',
        'article_middle' => '728 × 90 px or 336 × 280 px Rectangle',
        'article_bottom' => '728 × 90 px or 336 × 280 px Rectangle',
        'sidebar' => '300 × 250 px Medium Rectangle',
        'sidebar_middle' => '300 × 250 px or 300 × 600 px Half Page',
        'sidebar_bottom' => '300 × 250 px Medium Rectangle',
        'related_posts' => '728 × 90 px or 970 × 250 px Banner',
        'before_footer' => '970 × 90 px / 1200 × 150 px Wide Banner',
        'mobile_sticky' => '320 × 50 px or 320 × 100 px Mobile Banner',
    ];

    public const DEVICES = [
        'all' => 'All Devices',
        'desktop' => 'Desktop Only',
        'mobile' => 'Mobile & Tablet Only',
    ];

    public const PAGES = [
        'home' => 'Homepage',
        'category' => 'Category Pages',
        'article' => 'Blog Details',
        'page' => 'Static Pages',
        'search' => 'Search Results',
        'author' => 'Author Pages',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_responsive' => 'boolean',
            'show_tablet' => 'boolean',
            'is_dismissible' => 'boolean',
            'is_test_mode' => 'boolean',
            'min_height' => 'integer',
            'priority' => 'integer',
            'target_pages' => 'array',
            'excluded_categories' => 'array',
            'excluded_posts' => 'array',
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    public function isWithinSchedule(): bool
    {
        $today = now()->toDateString();

        if ($this->starts_at && $today < $this->starts_at->toDateString()) {
            return false;
        }

        if ($this->ends_at && $today > $this->ends_at->toDateString()) {
            return false;
        }

        return true;
    }

    public function visibilityClasses(): string
    {
        if ($this->device_visibility === 'desktop') {
            return $this->show_tablet ? 'hidden md:block' : 'hidden lg:block';
        }

        if ($this->device_visibility === 'mobile') {
            return $this->show_tablet ? 'block lg:hidden' : 'block md:hidden';
        }

        return $this->show_tablet ? 'block' : 'block md:hidden lg:block';
    }
}
