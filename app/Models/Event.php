<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner_image',
        'status',
        'voting_type',
        'show_results',
        'price',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * Get the event-scoped admin accounts for this event.
     */
    public function accounts(): HasMany
    {
        return $this->hasMany(User::class, 'event_id')->where('role', 'event_admin')->orderBy('created_at', 'desc');
    }

    /**
     * Get the categories for the event.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(EventCategory::class)->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Get the candidates for the event (ordered by category sort_order, then ballot number).
     */
    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class)
            ->orderByRaw('COALESCE((SELECT sort_order FROM event_categories WHERE event_categories.id = candidates.category_id), 999999) ASC')
            ->orderByRaw('COALESCE(candidates.category_id, 999999) ASC')
            ->orderBy('candidates.candidate_number', 'asc');
    }

    /**
     * Get the tokens for the event.
     */
    public function tokens(): HasMany
    {
        return $this->hasMany(Token::class);
    }

    /**
     * Get the votes for the event.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class)->where('payment_status', 'completed');
    }

    /**
     * Get total quantity of completed votes.
     */
    public function getTotalVotesSumAttribute(): int
    {
        if (array_key_exists('votes_sum_quantity', $this->attributes)) {
            return (int) ($this->attributes['votes_sum_quantity'] ?? 0);
        }
        return (int) $this->votes()->sum('quantity');
    }

    /**
     * Check if the event is active and open for voting.
     */
    public function isOpen(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now();

        if ($this->start_time && $now->lt($this->start_time)) {
            return false;
        }

        if ($this->end_time && $now->gt($this->end_time)) {
            return false;
        }

        return true;
    }

    /**
     * Check whether the voting period for this event has officially ended.
     */
    public function hasEnded(): bool
    {
        if ($this->status === 'closed') {
            return true;
        }

        return $this->end_time !== null && now()->greaterThanOrEqualTo($this->end_time);
    }
}
