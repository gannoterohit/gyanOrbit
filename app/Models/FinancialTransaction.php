<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'revenue_source_id',
    'transaction_ref',
    'type',
    'description',
    'gross_amount',
    'tax_amount',
    'fee_amount',
    'net_amount',
    'currency',
    'status',
    'transaction_date',
    'received_date',
    'payment_method',
    'notes',
])]
class FinancialTransaction extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'estimated' => 'Estimated',
        'pending' => 'Pending',
        'approved' => 'Approved',
        'received' => 'Received',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
        'reversed' => 'Reversed',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'fee_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'transaction_date' => 'date',
            'received_date' => 'date',
        ];
    }

    public function revenueSource(): BelongsTo
    {
        return $this->belongsTo(RevenueSource::class);
    }
}
