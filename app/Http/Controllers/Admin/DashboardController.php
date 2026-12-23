<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdSlot;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\CookieConsent;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Redirect;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalArticles = Post::query()->count();
        $publishedTranslations = PostTranslation::query()->where('status', 'published')->count();
        $draftTranslations = PostTranslation::query()->where('status', 'draft')->count();
        $pendingReviews = PostTranslation::query()->where('status', 'in_review')->count();
        $scheduledTranslations = PostTranslation::query()->where('status', 'scheduled')->count();
        $pendingComments = Comment::query()->where('status', 'pending')->count();
        $unreadMessages = ContactMessage::query()->where('is_read', false)->count();
        $totalSubscribers = NewsletterSubscriber::query()->where('status', 'active')->count();
        $totalViews = (int) Post::query()->sum('views_count');

        $localeCounts = collect(config('gyanorbit.locales', []))->map(function (array $meta, string $code) {
            $total = PostTranslation::query()->where('locale', $code)->count();
            $published = PostTranslation::query()->where('locale', $code)->where('status', 'published')->count();

            return [
                'code' => $code,
                'label' => $meta['native'] ?? $meta['label'],
                'total' => $total,
                'published' => $published,
            ];
        })->values();

        return view('admin.dashboard', [
            'primaryStats' => [
                [
                    'label' => 'Total Articles',
                    'value' => $totalArticles,
                    'meta' => number_format($publishedTranslations).' published versions',
                    'icon' => 'file-text',
                    'tone' => 'bg-navy/10 text-navy',
                    'route' => route('admin.articles.index'),
                ],
                [
                    'label' => 'Total Views',
                    'value' => $totalViews,
                    'meta' => 'Across all published posts',
                    'icon' => 'eye',
                    'tone' => 'bg-orange-100 text-brand',
                    'route' => route('admin.articles.index'),
                ],
                [
                    'label' => 'Subscribers',
                    'value' => $totalSubscribers,
                    'meta' => 'Active newsletter readers',
                    'icon' => 'mail',
                    'tone' => 'bg-emerald-100 text-emerald-700',
                    'route' => route('admin.newsletter.index'),
                ],
                [
                    'label' => 'Needs Attention',
                    'value' => $pendingReviews + $pendingComments + $unreadMessages,
                    'meta' => "{$pendingReviews} review · {$pendingComments} comments · {$unreadMessages} msgs",
                    'icon' => 'bell',
                    'tone' => ($pendingReviews + $pendingComments + $unreadMessages) > 0
                        ? 'bg-rose-100 text-rose-700'
                        : 'bg-sky-100 text-sky-700',
                    'route' => $unreadMessages > 0 ? route('admin.contacts.index') : route('admin.comments.index'),
                ],
            ],
            'miniStats' => [
                ['label' => 'Drafts', 'value' => $draftTranslations, 'icon' => 'file-edit', 'tone' => 'text-amber-700 bg-amber-50'],
                ['label' => 'Scheduled', 'value' => $scheduledTranslations, 'icon' => 'calendar', 'tone' => 'text-purple-700 bg-purple-50'],
                ['label' => 'Categories', 'value' => Category::query()->count(), 'icon' => 'folder', 'tone' => 'text-brand bg-orange-50'],
                ['label' => 'Tags', 'value' => Tag::query()->count(), 'icon' => 'tag', 'tone' => 'text-teal-700 bg-teal-50'],
                ['label' => 'Authors', 'value' => User::query()->count(), 'icon' => 'users', 'tone' => 'text-indigo-700 bg-indigo-50'],
                ['label' => 'Comments', 'value' => Comment::query()->count(), 'icon' => 'message-square', 'tone' => 'text-sky-700 bg-sky-50'],
            ],
            'pending' => [
                'reviews' => $pendingReviews,
                'comments' => $pendingComments,
                'messages' => $unreadMessages,
            ],
            'localeCounts' => $localeCounts,
            'totalArticles' => max(1, $totalArticles),
            'recentArticles' => Post::query()
                ->with(['author', 'category.translations', 'featuredMedia', 'translations'])
                ->latest('id')
                ->limit(6)
                ->get(),
            'topArticles' => Post::query()
                ->with(['translations', 'featuredMedia'])
                ->orderByDesc('views_count')
                ->limit(5)
                ->get(),
            'activities' => ActivityLog::query()
                ->with('user')
                ->latest('id')
                ->limit(6)
                ->get(),
            'categoryBreakdown' => Category::query()
                ->with('translations')
                ->withCount('posts')
                ->orderByDesc('posts_count')
                ->limit(5)
                ->get(),
            'cookieStats' => Schema::hasTable('cookie_consents')
                ? [
                    'total' => CookieConsent::query()->count(),
                    'accepted' => CookieConsent::query()->where('status', 'accepted_all')->count(),
                    'essential' => CookieConsent::query()->where('status', 'essential_only')->count(),
                    'custom' => CookieConsent::query()->where('status', 'custom')->count(),
                ]
                : ['total' => 0, 'accepted' => 0, 'essential' => 0, 'custom' => 0],
            'seoHealth' => [
                'indexable' => PostTranslation::query()->where('status', 'published')->where('no_index', false)->count(),
                'noindex' => PostTranslation::query()->where('no_index', true)->count(),
                'missing_image' => Post::query()->whereNull('featured_media_id')->count(),
                'redirects' => Schema::hasTable('redirects') ? Redirect::query()->count() : 0,
                'active_ads' => Schema::hasTable('ad_slots') ? AdSlot::query()->where('is_active', true)->count() : 0,
            ],
            'recentMessages' => ContactMessage::query()->latest('id')->limit(4)->get(),
            'recentSubscribers' => NewsletterSubscriber::query()->latest('id')->limit(5)->get(),
            'locales' => config('gyanorbit.locales', []),
        ]);
    }
}
