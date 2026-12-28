<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'affiliate_partner_id',
    'affiliate_campaign_id',
    'post_id',
    'code',
    'title',
    'destination_url',
    'product_name',
    'product_image',
    'product_price',
    'product_category',
    'description',
    'click_count',
    'unique_click_count',
    'is_active',
    'starts_at',
    'expires_at',
])]
class AffiliateLink extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'click_count' => 'integer',
            'unique_click_count' => 'integer',
            'product_price' => 'decimal:2',
            'starts_at' => 'date',
            'expires_at' => 'date',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(AffiliatePartner::class, 'affiliate_partner_id');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(AffiliateCampaign::class, 'affiliate_campaign_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class);
    }

    public function conversions(): HasMany
    {
        return $this->hasMany(AffiliateConversion::class);
    }

    public function shortUrl(): string
    {
        return url('/go/'.$this->code);
    }

    public function isAvailable(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->endOfDay()->isPast()) {
            return false;
        }

        return true;
    }

    public function hasSafeDestination(): bool
    {
        $scheme = strtolower((string) parse_url($this->destination_url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) && filter_var($this->destination_url, FILTER_VALIDATE_URL) !== false;
    }
}
