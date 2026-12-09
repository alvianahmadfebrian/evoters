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
        'voted_at' => 'datetime',
        'payment_expired_at' => 'datetime',
    ];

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
