<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    protected $fillable = [
        'event_id',
        'category_id',
        'name',
        'candidate_number',
        'photo',
        'description',
    ];

    /**
     * Get the event that owns the candidate.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the category that owns the candidate.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }

    /**
     * Get the votes for the candidate.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class)->where('payment_status', 'completed');
    }

    /**
     * Deterministic rich color palette for auto-generated typographic school/team covers (no icon/logo).
     */
    public function getCardThemeAttribute(): array
    {
        $themes = [
            ['from' => '#0f1b38', 'to' => '#1e3a8a', 'accent' => '#fbbf24'], // Deep Navy
            ['from' => '#1d4ed8', 'to' => '#0284c7', 'accent' => '#fde047'], // Royal Blue
            ['from' => '#065f46', 'to' => '#0d9488', 'accent' => '#fcd34d'], // Emerald Teal
            ['from' => '#78350f', 'to' => '#d97706', 'accent' => '#fef08a'], // Warm Amber
            ['from' => '#881337', 'to' => '#e11d48', 'accent' => '#fde047'], // Crimson Rose
            ['from' => '#312e81', 'to' => '#4f46e5', 'accent' => '#fbbf24'], // Royal Indigo
            ['from' => '#134e4a', 'to' => '#0f766e', 'accent' => '#fde047'], // Deep Teal
            ['from' => '#581c87', 'to' => '#7e22ce', 'accent' => '#fcd34d'], // Imperial Violet
        ];

        $seed = ($this->id ?? 0) . '-' . ($this->candidate_number ?? 0) . '-' . ($this->name ?? '');
        $index = abs((int) crc32($seed)) % count($themes);

        return $themes[$index];
    }

    /**
     * Short typographic initials derived from school/team name.
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        $letters = '';
        foreach ($words as $word) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $word);
            if ($clean !== '') {
                $letters .= strtoupper(substr($clean, 0, 1));
            }
            if (strlen($letters) >= 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : sprintf('%02d', $this->candidate_number ?? 0);
    }
}
