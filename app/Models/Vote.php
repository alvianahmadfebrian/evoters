<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $fillable = [
        'event_id',
        'candidate_id',
        'voter_name',
        'voter_identifier',
        'payment_status',
        'is_locked',
        'amount',
        'ipaymu_fee',
        'payment_ref',
        'ipaymu_trx_id',
        'payment_url',
        'qr_image',
        'qr_string',
        'payment_expired_at',
        'quantity',
        'voted_at',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'ipaymu_fee' => 'float',
        'voted_at' => 'datetime',
        'payment_expired_at' => 'datetime',
    ];

    /**
     * Net amount received by merchant after deducting iPaymu transaction fee.
     */
    public function getNetAmountAttribute(): float
    {
        return max(0, (float) $this->amount - (float) ($this->ipaymu_fee ?? 0));
    }

    /**
     * Get the event that owns the vote.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the candidate that was voted for.
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
