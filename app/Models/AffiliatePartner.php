<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'company_name',
    'logo_url',
    'network_name',
    'dashboard_url',
    'account_id',
    'tracking_id',
    'commission_type',
    'default_commission_rate',
    'payment_threshold',
    'payment_frequency',
    'currency',
    'status',
    'notes',
])]
class AffiliatePartner extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'default_commission_rate' => 'decimal:2',
            'payment_threshold' => 'decimal:2',
        ];
    }

    public function links(): HasMany
    {
        return $this->hasMany(AffiliateLink::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(AffiliateCampaign::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class);
    }

    public function conversions(): HasMany
    {
        return $this->hasMany(AffiliateConversion::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(AffiliatePayout::class);
    }
}
