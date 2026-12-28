<?php

namespace App\Models;

use App\Models\Concerns\ClearsSitemapCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'post_id',
    'locale',
    'title',
    'slug',
    'excerpt',
    'content',
    'featured_image_alt',
    'seo_title',
    'seo_description',
    'seo_keywords',
    'canonical_url',
    'no_index',
    'is_sponsored',
    'status',
    'rejection_reason',
    'reviewed_by',
    'reviewed_at',
    'published_at',
    'scheduled_at',
])]
class PostTranslation extends Model
{
    use ClearsSitemapCache;

    public const STATUSES = [
        'draft' => 'Draft',
        'in_review' => 'In Review',
        'published' => 'Published',
        'scheduled' => 'Scheduled',
        'rejected' => 'Rejected',
    ];

    protected function casts(): array
    {
        return [
            'no_index' => 'boolean',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(PostRevision::class)->latest('id');
    }
}
