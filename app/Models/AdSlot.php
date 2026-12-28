<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'placement',
    'provider',
    'label',
    'device_visibility',
    'min_height',
    'target_pages',
    'excluded_categories',
    'excluded_posts',
    'ad_code',
    'is_active',
    'is_dismissible',
    'is_test_mode',
    'priority',
])]
class AdSlot extends Model
{
    public const PLACEMENTS = [
        'header_top' => 'Header Top Banner',
        'homepage_top' => 'Homepage Top',
        'homepage_between' => 'Homepage Between Sections',
        'category_top' => 'Category Page Top',
        'article_below_title' => 'Article Below Title',
        'article_middle' => 'Article Middle (Between Paragraphs)',
        'article_bottom' => 'Article Bottom',
        'related_posts' => 'Below Related Posts',
        'sidebar' => 'Sidebar',
        'mobile_sticky' => 'Mobile Sticky Bottom Bar',
    ];

    public const PROVIDERS = [
        'adsense' => 'Google AdSense',
        'gam' => 'Google Ad Manager',
        'custom' => 'Custom Ad Script',
        'direct_banner' => 'Direct Advertiser Banner',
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
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_dismissible' => 'boolean',
            'is_test_mode' => 'boolean',
            'min_height' => 'integer',
            'priority' => 'integer',
            'target_pages' => 'array',
            'excluded_categories' => 'array',
            'excluded_posts' => 'array',
        ];
    }
}
