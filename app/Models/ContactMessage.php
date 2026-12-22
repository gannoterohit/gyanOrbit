<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'inquiry_type', 'subject', 'message', 'is_read', 'replied_at', 'ip_address'])]
class ContactMessage extends Model
{
    public const INQUIRY_TYPES = [
        'general' => 'General Inquiry',
        'business_advertising' => 'Business / Advertising',
        'guest_post' => 'Guest Post',
        'content_correction' => 'Content Correction',
        'technical_support' => 'Technical Support',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'replied_at' => 'datetime',
        ];
    }
}
