<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdSlotController;
use App\Http\Controllers\Admin\AffiliateController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\PasswordResetController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CookieManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SeoHealthController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CookieConsentController;
use App\Http\Controllers\EngagementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/sitemap', [SeoController::class, 'htmlSitemap'])->name('seo.html-sitemap');
Route::get('/feed.xml', [SeoController::class, 'feed'])->name('seo.feed');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/ads.txt', [SeoController::class, 'adsTxt'])->name('seo.ads-txt');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/api/search-suggest', [HomeController::class, 'searchSuggest'])
    ->middleware('throttle:60,1')
    ->name('search.suggest');
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');
Route::post('/cookie-consent', [CookieConsentController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('cookie.consent.store');
Route::post('/newsletter/subscribe', [EngagementController::class, 'subscribe'])
    ->middleware('throttle:10,1')
    ->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{token}', [EngagementController::class, 'unsubscribe'])
    ->name('newsletter.unsubscribe');
Route::get('/thank-you', [PublicPageController::class, 'thankYou'])->name('thank-you');
Route::post('/contact', [EngagementController::class, 'contact'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::post('/articles/{post}/comments', [EngagementController::class, 'comment'])
    ->middleware('throttle:5,1')
    ->name('comments.store');
Route::get('/go/{code}', [App\Http\Controllers\PublicPageController::class, 'goAffiliate'])
    ->middleware('throttle:60,1')
    ->name('affiliate.go');
Route::post('/comments/{comment}/like', [EngagementController::class, 'commentLike'])
    ->middleware('throttle:20,1')
    ->name('comments.like');
Route::post('/articles/{post}/feedback', [EngagementController::class, 'feedback'])
    ->middleware('throttle:20,1')
    ->name('articles.feedback');
Route::get('/category/{slug}', [PublicPageController::class, 'category'])->name('category.show');
Route::get('/tag/{slug}', [PublicPageController::class, 'tag'])->name('tag.show');
Route::get('/author/{author}', [PublicPageController::class, 'author'])->name('author.show');
Route::get('/page/{slug}', [PublicPageController::class, 'page'])->name('page.show');
Route::get('/{locale}/{slug}', [PublicArticleController::class, 'show'])
    ->where('locale', 'en|hi|hi-latn|hi-Latn')
    ->name('article.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');
        Route::get('forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
            ->middleware('throttle:5,1')
            ->name('password.email');
        Route::get('reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
        Route::post('reset-password', [PasswordResetController::class, 'reset'])
            ->middleware('throttle:5,1')
            ->name('password.update');
    });

    Route::middleware(['auth', 'active', '2fa'])->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');
        Route::get('2fa/setup', [TwoFactorController::class, 'setup'])->name('2fa.setup');
        Route::post('2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
        Route::post('2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
        Route::get('2fa/verify', [TwoFactorController::class, 'verifyForm'])->name('2fa.verify');
        Route::post('2fa/verify', [TwoFactorController::class, 'verify'])
            ->middleware('throttle:6,1')
            ->name('2fa.verify.submit');
        Route::get('2fa/recovery', [TwoFactorController::class, 'recovery'])->name('2fa.recovery');
        Route::get('analytics', [AnalyticsController::class, 'index'])
            ->middleware('permission:analytics.view')
            ->name('analytics.index');

        Route::middleware('permission:pages.manage')->group(function () {
            Route::get('pages', [AdminPageController::class, 'index'])->name('pages.index');
            Route::get('pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
            Route::put('pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
            Route::post('pages/{page}/toggle', [AdminPageController::class, 'toggle'])->name('pages.toggle');
        });

        Route::middleware('permission:seo.manage')->group(function () {
            Route::get('redirects', [RedirectController::class, 'index'])->name('redirects.index');
            Route::post('redirects', [RedirectController::class, 'store'])->name('redirects.store');
            Route::delete('redirects/{redirect}', [RedirectController::class, 'destroy'])->name('redirects.destroy');
            Route::get('seo-health', [SeoHealthController::class, 'index'])->name('seo.health');
        });

        Route::middleware('permission:comments.manage')->group(function () {
            Route::get('comments', [CommentController::class, 'index'])->name('comments.index');
            Route::put('comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
            Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
        });
        Route::middleware('permission:newsletter.manage')->group(function () {
            Route::get('newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
            Route::get('newsletter/export', [NewsletterController::class, 'export'])->name('newsletter.export');
            Route::post('newsletter/{subscriber}/toggle', [NewsletterController::class, 'toggle'])->name('newsletter.toggle');
            Route::delete('newsletter/{subscriber}', [NewsletterController::class, 'destroy'])->name('newsletter.destroy');
        });
        Route::middleware('permission:contacts.manage')->group(function () {
            Route::get('contacts', [ContactMessageController::class, 'index'])->name('contacts.index');
            Route::post('contacts/{contact}/toggle', [ContactMessageController::class, 'toggleRead'])->name('contacts.toggle');
            Route::post('contacts/{contact}/replied', [ContactMessageController::class, 'toggleReplied'])->name('contacts.replied');
            Route::delete('contacts/{contact}', [ContactMessageController::class, 'destroy'])->name('contacts.destroy');
        });
        Route::middleware('permission:ads.manage')->group(function () {
            Route::get('ads/dashboard', [AdSlotController::class, 'dashboard'])->name('ads.dashboard');
            Route::get('ads/settings', [AdSlotController::class, 'settings'])->name('ads.settings');
            Route::put('ads/settings', [AdSlotController::class, 'updateSettings'])->name('ads.settings.update');
            Route::get('ads/ads-txt', [AdSlotController::class, 'adsTxt'])->name('ads.ads-txt');
            Route::put('ads/ads-txt', [AdSlotController::class, 'updateAdsTxt'])->name('ads.ads-txt.update');
            Route::get('ads/reports', [AdSlotController::class, 'reports'])->name('ads.reports');
            Route::get('ads', [AdSlotController::class, 'index'])->name('ads.index');
            Route::get('ads/create', [AdSlotController::class, 'create'])->name('ads.create');
            Route::post('ads/toggle-master', [AdSlotController::class, 'toggleMaster'])->name('ads.toggle-master');
            Route::post('ads', [AdSlotController::class, 'store'])->name('ads.store');
            Route::get('ads/{ad}/edit', [AdSlotController::class, 'edit'])->name('ads.edit');
            Route::put('ads/{ad}', [AdSlotController::class, 'update'])->name('ads.update');
            Route::delete('ads/{ad}', [AdSlotController::class, 'destroy'])->name('ads.destroy');
        });
        Route::middleware('permission:affiliate.manage')->group(function () {
            Route::get('affiliate/dashboard', [AffiliateController::class, 'dashboard'])->name('affiliate.dashboard');
            Route::get('affiliate/partners', [AffiliateController::class, 'partners'])->name('affiliate.partners');
            Route::post('affiliate/partners', [AffiliateController::class, 'storePartner'])->name('affiliate.partners.store');
            Route::put('affiliate/partners/{partner}', [AffiliateController::class, 'updatePartner'])->name('affiliate.partners.update');
            Route::delete('affiliate/partners/{partner}', [AffiliateController::class, 'destroyPartner'])->name('affiliate.partners.destroy');
            Route::get('affiliate/clicks', [AffiliateController::class, 'clicks'])->name('affiliate.clicks');
            Route::get('affiliate/clicks/export', [AffiliateController::class, 'exportClicks'])->name('affiliate.clicks.export');
            Route::get('affiliate/conversions', [AffiliateController::class, 'conversions'])->name('affiliate.conversions');
            Route::post('affiliate/conversions', [AffiliateController::class, 'storeConversion'])->name('affiliate.conversions.store');
            Route::patch('affiliate/conversions/{conversion}/status', [AffiliateController::class, 'updateConversionStatus'])->name('affiliate.conversions.status');
            Route::post('affiliate/conversions/import', [AffiliateController::class, 'importConversions'])->name('affiliate.conversions.import');
            Route::get('affiliate/payouts', [AffiliateController::class, 'payouts'])->name('affiliate.payouts');
            Route::post('affiliate/payouts', [AffiliateController::class, 'storePayout'])->name('affiliate.payouts.store');
            Route::delete('affiliate/payouts/{payout}', [AffiliateController::class, 'destroyPayout'])->name('affiliate.payouts.destroy');
            Route::get('affiliate/payouts/export', [AffiliateController::class, 'exportPayouts'])->name('affiliate.payouts.export');
            Route::get('affiliate/campaigns', [AffiliateController::class, 'campaigns'])->name('affiliate.campaigns');
            Route::post('affiliate/campaigns', [AffiliateController::class, 'storeCampaign'])->name('affiliate.campaigns.store');
            Route::delete('affiliate/campaigns/{campaign}', [AffiliateController::class, 'destroyCampaign'])->name('affiliate.campaigns.destroy');
            Route::get('affiliate/settings', [AffiliateController::class, 'settings'])->name('affiliate.settings');
            Route::put('affiliate/settings', [AffiliateController::class, 'updateSettings'])->name('affiliate.settings.update');
            Route::post('affiliate/bulk', [AffiliateController::class, 'bulk'])->name('affiliate.bulk');
            Route::get('affiliate', [AffiliateController::class, 'index'])->name('affiliate.index');
            Route::get('affiliate/create', [AffiliateController::class, 'create'])->name('affiliate.create');
            Route::post('affiliate', [AffiliateController::class, 'store'])->name('affiliate.store');
            Route::get('affiliate/{link}/edit', [AffiliateController::class, 'edit'])->name('affiliate.edit');
            Route::post('affiliate/{link}/toggle', [AffiliateController::class, 'toggle'])->name('affiliate.toggle');
            Route::get('affiliate/{link}', [AffiliateController::class, 'show'])->name('affiliate.show');
            Route::put('affiliate/{link}', [AffiliateController::class, 'update'])->name('affiliate.update');
            Route::delete('affiliate/{link}', [AffiliateController::class, 'destroy'])->name('affiliate.destroy');
        });
        Route::middleware('permission:settings.manage')->group(function () {
            Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
            Route::post('settings/test-email', [SettingController::class, 'sendTestEmail'])->name('settings.test-email');
            Route::get('settings/backup', [SettingController::class, 'downloadBackup'])->name('settings.backup');
        });
        Route::middleware('permission:cookies.manage')->group(function () {
            Route::get('cookies', [CookieManagementController::class, 'index'])->name('cookies.index');
            Route::put('cookies/settings', [CookieManagementController::class, 'updateSettings'])->name('cookies.settings');
            Route::post('cookies/items', [CookieManagementController::class, 'storeCookie'])->name('cookies.items.store');
            Route::post('cookies/items/{item}/toggle', [CookieManagementController::class, 'toggleCookie'])->name('cookies.items.toggle');
            Route::delete('cookies/items/{item}', [CookieManagementController::class, 'destroyCookie'])->name('cookies.items.destroy');
            Route::get('cookies/export', [CookieManagementController::class, 'export'])->name('cookies.export');
        });
        Route::middleware('permission:builder.manage')->group(function () {
            Route::get('platform/content-types', [PlatformController::class, 'contentTypes'])->name('platform.content-types');
            Route::post('platform/content-types', [PlatformController::class, 'storeContentType'])->name('platform.content-types.store');
            Route::post('platform/content-types/{contentType}/toggle', [PlatformController::class, 'toggleContentType'])->name('platform.content-types.toggle');
            Route::post('platform/content-types/{contentType}/fields', [PlatformController::class, 'storeContentField'])->name('platform.content-fields.store');
            Route::delete('platform/content-fields/{field}', [PlatformController::class, 'destroyContentField'])->name('platform.content-fields.destroy');
            Route::get('platform/homepage', [PlatformController::class, 'homepage'])->name('platform.homepage');
            Route::put('platform/homepage', [PlatformController::class, 'updateHomepage'])->name('platform.homepage.update');
        });
        Route::middleware('permission:automations.manage')->group(function () {
            Route::get('platform/modules', [PlatformController::class, 'modules'])->name('platform.modules');
            Route::post('platform/modules/{module}/toggle', [PlatformController::class, 'toggleModule'])->name('platform.modules.toggle');
            Route::get('platform/automations', [PlatformController::class, 'automations'])->name('platform.automations');
            Route::post('platform/automations/{rule}/toggle', [PlatformController::class, 'toggleAutomation'])->name('platform.automations.toggle');
        });
        Route::middleware('permission:finance.manage')->group(function () {
            Route::get('platform/finance', [PlatformController::class, 'finance'])->name('platform.finance');
            Route::get('platform/finance/export', [PlatformController::class, 'exportFinance'])->name('platform.finance.export');
            Route::post('platform/revenue-sources', [PlatformController::class, 'storeRevenueSource'])->name('platform.revenue-sources.store');
            Route::post('platform/transactions', [PlatformController::class, 'storeTransaction'])->name('platform.transactions.store');
            Route::patch('platform/transactions/{transaction}/status', [PlatformController::class, 'updateTransactionStatus'])->name('platform.transactions.status');
        });
        Route::middleware('permission:leads.manage')->group(function () {
            Route::get('platform/leads', [PlatformController::class, 'leads'])->name('platform.leads');
            Route::post('platform/leads', [PlatformController::class, 'storeLead'])->name('platform.leads.store');
            Route::patch('platform/leads/{lead}/status', [PlatformController::class, 'updateLeadStatus'])->name('platform.leads.status');
            Route::delete('platform/leads/{lead}', [PlatformController::class, 'destroyLead'])->name('platform.leads.destroy');
        });

        Route::middleware('permission:users.view')->group(function () {
            Route::get('users', [UserController::class, 'index'])->name('users.index');
        });
        Route::middleware('permission:users.create')->group(function () {
            Route::get('users/create', [UserController::class, 'create'])->name('users.create');
            Route::post('users', [UserController::class, 'store'])->name('users.store');
        });
        Route::middleware('permission:users.update')->group(function () {
            Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::post('users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');
        });
        Route::delete('users/{user}', [UserController::class, 'destroy'])
            ->middleware('permission:users.delete')
            ->name('users.destroy');

        Route::middleware('permission:roles.view')->group(function () {
            Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
            Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        });
        Route::middleware('permission:roles.manage')->group(function () {
            Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
            Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
            Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
            Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
            Route::post('roles/{role}/toggle', [RoleController::class, 'toggle'])->name('roles.toggle');
            Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
            Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
            Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
        });

        Route::middleware('permission:articles.view')->group(function () {
            Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');
            Route::post('articles/bulk', [ArticleController::class, 'bulk'])->name('articles.bulk');
            Route::get('articles/{article}/preview', [ArticleController::class, 'preview'])->name('articles.preview');
        });
        Route::middleware('permission:articles.create')->group(function () {
            Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
            Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
            Route::post('articles/{article}/duplicate', [ArticleController::class, 'duplicate'])->name('articles.duplicate');
        });
        Route::middleware('permission:articles.update')->group(function () {
            Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
            Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
        });
        Route::post('articles/{article}/translations/{translation}/submit', [ArticleController::class, 'submit'])
            ->middleware('permission:articles.submit')
            ->name('articles.submit');
        Route::post('articles/{article}/toggle', [ArticleController::class, 'toggleStatus'])
            ->middleware('permission:articles.publish')
            ->name('articles.toggle');
        Route::post('articles/{article}/translations/{translation}/publish', [ArticleController::class, 'publish'])
            ->middleware('permission:articles.publish')
            ->name('articles.publish');
        Route::post('articles/{article}/translations/{translation}/schedule', [ArticleController::class, 'schedule'])
            ->middleware('permission:articles.publish')
            ->name('articles.schedule');
        Route::post('articles/{article}/translations/{translation}/reject', [ArticleController::class, 'reject'])
            ->middleware('permission:articles.review')
            ->name('articles.reject');
        Route::middleware('permission:articles.delete')->group(function () {
            Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
            Route::post('articles/{article}/restore', [ArticleController::class, 'restore'])->name('articles.restore');
        });

        Route::middleware('permission:categories.manage')->group(function () {
            Route::resource('categories', CategoryController::class)->except(['show']);
            Route::post('categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
        });
        Route::middleware('permission:tags.manage')->group(function () {
            Route::get('tags', [TagController::class, 'index'])->name('tags.index');
            Route::post('tags', [TagController::class, 'store'])->name('tags.store');
            Route::put('tags/{tag}', [TagController::class, 'update'])->name('tags.update');
            Route::post('tags/{tag}/toggle', [TagController::class, 'toggle'])->name('tags.toggle');
            Route::delete('tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');
        });
        Route::middleware('permission:media.manage')->group(function () {
            Route::get('media', [MediaController::class, 'index'])->name('media.index');
            Route::post('media', [MediaController::class, 'store'])->name('media.store');
            Route::post('media/editor-upload', [MediaController::class, 'editorUpload'])->name('media.editor-upload');
            Route::put('media/{medium}', [MediaController::class, 'update'])->name('media.update');
            Route::post('media/{medium}/toggle', [MediaController::class, 'toggle'])->name('media.toggle');
            Route::delete('media/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');
        });

        Route::middleware('permission:users.view')->group(function () {
            Route::get('authors', [AuthorController::class, 'index'])->name('authors.index');
        });
        Route::put('authors/{author}', [AuthorController::class, 'update'])
            ->middleware('permission:users.update')
            ->name('authors.update');

        Route::get('activity', [ActivityLogController::class, 'index'])
            ->middleware('permission:activity.view')
            ->name('activity.index');
    });
});
