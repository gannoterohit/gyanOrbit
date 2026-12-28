<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'affiliate_link_id',
    'affiliate_partner_id',
    'post_id',
    'visitor_hash',
    'ip_address',
    'user_agent',
    'referrer_url',
    'campaign',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'device_type',
    'browser',
    'os',
    'country',
    'is_unique',
    'clicked_at',
])]
class AffiliateClick extends Model
{
    public $timestamps = false;

    protected $table = 'affiliate_clicks';

    protected function casts(): array
    {
        return [
            'is_unique' => 'boolean',
            'clicked_at' => 'datetime',
        ];
    }

    public function link(): BelongsTo
    {
        return $this->belongsTo(AffiliateLink::class, 'affiliate_link_id');
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(AffiliatePartner::class, 'affiliate_partner_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
