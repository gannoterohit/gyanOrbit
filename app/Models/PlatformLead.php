<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['form_type', 'name', 'email', 'phone', 'company', 'amount', 'message', 'status', 'notes'])]
class PlatformLead extends Model
{
    public const FORM_TYPES = [
        'general' => 'General Inquiry',
        'sponsored' => 'Sponsored Content',
        'advertiser' => 'Direct Advertiser',
        'guest_post' => 'Guest Post',
        'donation' => 'Donation / Support',
    ];

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'approved' => 'Approved',
        'closed' => 'Closed',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }
}
