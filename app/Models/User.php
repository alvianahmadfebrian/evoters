<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'event_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the event assigned to this event admin account.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Check if user has full super-admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is an event-scoped admin account.
     */
    public function isEventAdmin(): bool
    {
        return $this->role === 'event_admin' && !empty($this->event_id);
    }

    /**
     * Check if user can enter the CMS panel (super admin or event admin).
     */
    public function canAccessCms(): bool
    {
        return $this->isAdmin() || $this->isEventAdmin();
    }

    /**
     * Check if user is allowed to manage a specific event.
     */
    public function canManageEvent(int|Event $event): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isEventAdmin()) {
            $eventId = $event instanceof Event ? $event->id : $event;
            return (int) $this->event_id === (int) $eventId;
        }

        return false;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
