<?php

namespace App\Services\Admin;

use App\Models\Post;
use App\Models\PostRevision;
use App\Models\PostTranslation;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostManager
{
    public function __construct(private readonly ActivityLogger $logger) {}

    /**
     * Create an article with one or more language tabs filled (6amMart-style).
     *
     * @param  array<string, mixed>  $shared
     * @param  array<string, array<string, mixed>>  $translations
     */
    public function createWithTranslations(User $actor, array $shared, array $translations): Post
    {
        return DB::transaction(function () use ($actor, $shared, $translations) {
            $post = Post::query()->create([
                'author_id' => $actor->hasPermission('articles.publish') && ! empty($shared['author_id'])
                    ? (int) $shared['author_id']
                    : $actor->id,
                'category_id' => $shared['category_id'] ?? null,
                'featured_media_id' => $shared['featured_media_id'] ?? null,
                'is_featured' => $actor->hasPermission('articles.publish') && (bool) ($shared['is_featured'] ?? false),
                'is_editors_pick' => $actor->hasPermission('articles.publish') && (bool) ($shared['is_editors_pick'] ?? false),
                'allow_comments' => (bool) ($shared['allow_comments'] ?? false),
            ]);

            $post->tags()->sync($shared['tags'] ?? []);

            $status = $this->resolveInitialStatus($actor, $shared['status'] ?? 'draft');
            $savedLocales = [];
            $englishTitle = trim((string) ($translations['en']['title'] ?? ''));

            foreach ($translations as $locale => $data) {
                $title = trim((string) ($data['title'] ?? ''));
                if ($title === '') {
                    continue;
                }

                $rawSlug = trim((string) ($data['slug'] ?? ''));
                $slugSource = $rawSlug !== '' ? $rawSlug : $title;
                if (Str::slug($slugSource) === '' && $englishTitle !== '') {
                    $slugSource = $englishTitle.'-'.strtolower($locale);
                }
                $slug = $this->uniqueSlug($locale, $slugSource);

                $translation = $post->translations()->create([
                    'locale' => $locale,
                    'title' => $title,
                    'slug' => $slug,
                    'excerpt' => $data['excerpt'] ?? null,
                    'content' => $data['content'] ?? null,
                    'featured_image_alt' => $data['featured_image_alt'] ?? null,
                    'seo_title' => $data['seo_title'] ?? null,
                    'seo_description' => $data['seo_description'] ?? null,
                    'seo_keywords' => $data['seo_keywords'] ?? null,
                    'canonical_url' => $data['canonical_url'] ?? null,
                    'no_index' => (bool) ($data['no_index'] ?? false),
                    'is_sponsored' => (bool) ($data['is_sponsored'] ?? false),
                    'status' => $status,
                    'published_at' => $status === 'published' ? now() : null,
                    'scheduled_at' => $status === 'scheduled' && ! empty($shared['scheduled_at'])
                        ? Carbon::parse($shared['scheduled_at'])
                        : null,
                ]);

                $this->snapshot($translation, $actor);
                $savedLocales[] = $locale;
            }

            $first = $post->primaryTranslation();
            $this->logger->log(
                'article.created',
                'Created article "'.($first?->title ?? '#'.$post->id).'" ('.implode(', ', $savedLocales).')',
                $post,
                [],
                $actor
            );
            \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);

            return $post;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $actor, array $data): Post
    {
        return DB::transaction(function () use ($actor, $data) {
            $post = Post::query()->create([
                'author_id' => $actor->hasPermission('articles.publish') && ! empty($data['author_id'])
                    ? (int) $data['author_id']
                    : $actor->id,
                'category_id' => $data['category_id'] ?? null,
                'featured_media_id' => $data['featured_media_id'] ?? null,
                'is_featured' => $actor->hasPermission('articles.publish') && (bool) ($data['is_featured'] ?? false),
                'is_editors_pick' => $actor->hasPermission('articles.publish') && (bool) ($data['is_editors_pick'] ?? false),
                'allow_comments' => (bool) ($data['allow_comments'] ?? false),
            ]);

            $post->tags()->sync($data['tags'] ?? []);

            $locale = $data['locale'];
            $slug = $this->uniqueSlug($locale, ($data['slug'] ?? null) ?: $data['title']);
            $status = $this->resolveInitialStatus($actor, $data['status'] ?? 'draft');

            $translation = $post->translations()->create([
                'locale' => $locale,
                'title' => $data['title'],
                'slug' => $slug,
                'excerpt' => $data['excerpt'] ?? null,
                'content' => $data['content'] ?? null,
                'featured_image_alt' => $data['featured_image_alt'] ?? null,
                'seo_title' => $data['seo_title'] ?? null,
                'seo_description' => $data['seo_description'] ?? null,
                'seo_keywords' => $data['seo_keywords'] ?? null,
                'canonical_url' => $data['canonical_url'] ?? null,
                    'no_index' => (bool) ($data['no_index'] ?? false),
                    'is_sponsored' => (bool) ($data['is_sponsored'] ?? false),
                    'status' => $status,
                'published_at' => $status === 'published' ? now() : null,
                'scheduled_at' => $status === 'scheduled' && ! empty($data['scheduled_at'])
                    ? Carbon::parse($data['scheduled_at'])
                    : null,
            ]);

            $this->snapshot($translation, $actor);
            $this->logger->log('article.created', "Created article \"{$translation->title}\" ({$locale})", $post, [], $actor);

            return $post;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $actor, Post $post, array $data): PostTranslation
    {
        return DB::transaction(function () use ($actor, $post, $data) {
            $postUpdates = [
                'category_id' => $data['category_id'] ?? null,
                'featured_media_id' => $data['featured_media_id'] ?? null,
                'allow_comments' => (bool) ($data['allow_comments'] ?? false),
            ];

            if ($actor->hasPermission('articles.publish')) {
                $postUpdates['is_featured'] = (bool) ($data['is_featured'] ?? false);
                $postUpdates['is_editors_pick'] = (bool) ($data['is_editors_pick'] ?? false);
                if (! empty($data['author_id'])) {
                    $postUpdates['author_id'] = (int) $data['author_id'];
                }
            }

            $post->update($postUpdates);
            $post->tags()->sync($data['tags'] ?? []);

            $locale = $data['locale'];
            $existing = $post->translations()->where('locale', $locale)->first();
            $slug = $this->uniqueSlug($locale, ($data['slug'] ?? null) ?: $data['title'], $existing?->id);

            $status = $existing?->status ?? 'draft';
            $publishedAt = $existing?->published_at;
            $scheduledAt = $existing?->scheduled_at;

            if ($actor->hasPermission('articles.publish') && isset($data['status'])) {
                $status = $data['status'];
                if ($status === 'published' && $publishedAt === null) {
                    $publishedAt = now();
                }
                $scheduledAt = $status === 'scheduled' && ! empty($data['scheduled_at'])
                    ? Carbon::parse($data['scheduled_at'])
                    : null;
            } elseif (! $existing && isset($data['status'])) {
                $status = $this->resolveInitialStatus($actor, $data['status']);
            }

            $translation = $post->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $data['title'],
                    'slug' => $slug,
                    'excerpt' => $data['excerpt'] ?? null,
                    'content' => $data['content'] ?? null,
                    'featured_image_alt' => $data['featured_image_alt'] ?? null,
                    'seo_title' => $data['seo_title'] ?? null,
                    'seo_description' => $data['seo_description'] ?? null,
                    'seo_keywords' => $data['seo_keywords'] ?? null,
                    'canonical_url' => $data['canonical_url'] ?? null,
                    'no_index' => (bool) ($data['no_index'] ?? false),
                    'is_sponsored' => (bool) ($data['is_sponsored'] ?? false),
                    'status' => $status,
                    'published_at' => $publishedAt,
                    'scheduled_at' => $scheduledAt,
                ],
            );

            $this->snapshot($translation, $actor);
            $this->logger->log('article.updated', "Updated article \"{$translation->title}\" ({$locale})", $post, [], $actor);
            \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);

            return $translation;
        });
    }

    public function submitForReview(User $actor, PostTranslation $translation): void
    {
        $translation->update([
            'status' => 'in_review',
            'rejection_reason' => null,
        ]);

        $this->snapshot($translation, $actor);
        $this->logger->log('article.submitted', "Submitted \"{$translation->title}\" ({$translation->locale}) for review", $translation->post, [], $actor);
    }

    public function publish(User $actor, PostTranslation $translation): void
    {
        $translation->update([
            'status' => 'published',
            'reviewed_by' => $actor->id,
            'reviewed_at' => now(),
            'published_at' => $translation->published_at ?? now(),
            'scheduled_at' => null,
            'rejection_reason' => null,
        ]);

        $this->snapshot($translation, $actor);
        $this->logger->log('article.published', "Published \"{$translation->title}\" ({$translation->locale})", $translation->post, [], $actor);
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);
    }

    public function schedule(User $actor, PostTranslation $translation, Carbon $when): void
    {
        $translation->update([
            'status' => 'scheduled',
            'reviewed_by' => $actor->id,
            'reviewed_at' => now(),
            'scheduled_at' => $when,
            'rejection_reason' => null,
        ]);

        $this->snapshot($translation, $actor);
        $this->logger->log('article.scheduled', "Scheduled \"{$translation->title}\" ({$translation->locale}) for {$when->toDateTimeString()}", $translation->post, [], $actor);
    }

    public function reject(User $actor, PostTranslation $translation, string $reason): void
    {
        $translation->update([
            'status' => 'rejected',
            'reviewed_by' => $actor->id,
            'reviewed_at' => now(),
            'rejection_reason' => trim($reason),
            'scheduled_at' => null,
        ]);

        $this->snapshot($translation, $actor);
        $this->logger->log('article.rejected', "Rejected \"{$translation->title}\" ({$translation->locale})", $translation->post, [], $actor);
    }

    public function delete(User $actor, Post $post): void
    {
        $title = $post->primaryTranslation()?->title ?? "Article #{$post->id}";
        $post->delete();
        $this->logger->log('article.deleted', "Deleted article \"{$title}\"", $post, [], $actor);
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);
    }

    public function restore(User $actor, Post $post): void
    {
        $post->restore();
        $title = $post->primaryTranslation()?->title ?? "Article #{$post->id}";
        $this->logger->log('article.restored', "Restored article \"{$title}\"", $post, [], $actor);
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\SeoController::SITEMAP_CACHE_KEY);
    }

    private function resolveInitialStatus(User $actor, string $requested): string
    {
        if ($actor->hasPermission('articles.publish') && in_array($requested, ['draft', 'in_review', 'published', 'scheduled'], true)) {
            return $requested;
        }

        $requireApproval = \App\Models\Setting::value('require_admin_approval', '1') === '1';

        if (! $requireApproval && in_array($requested, ['published', 'in_review'], true)) {
            return 'published';
        }

        if ($requireApproval && in_array($requested, ['published', 'in_review'], true)) {
            return 'in_review';
        }

        return 'draft';
    }

    private function snapshot(PostTranslation $translation, User $actor): void
    {
        PostRevision::query()->create([
            'post_translation_id' => $translation->id,
            'user_id' => $actor->id,
            'title' => $translation->title,
            'excerpt' => $translation->excerpt,
            'content' => $translation->content,
            'status' => $translation->status,
        ]);
    }

    private function uniqueSlug(string $locale, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'article';
        $slug = $base;
        $counter = 2;

        while (
            PostTranslation::query()
                ->where('locale', $locale)
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
