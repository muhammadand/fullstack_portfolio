<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceOrder extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_DP_PAID = 'dp_paid';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';

    protected $guarded = ['id'];

    protected $casts = [
        'items' => 'array',
        'quote' => 'array',
        'raw_response' => 'array',
        'expires_at' => 'datetime',
        'dp_paid_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function remaining(): int
    {
        return max(0, (int) $this->total - (int) $this->paid_amount);
    }
}
