<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'membership',
        'download_count',
        'subscription_status',
        'subscription_proof',
        'subscription_decline_reason',
        'subscription_started_at',
        'subscription_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'subscription_started_at' => 'datetime',
            'subscription_expires_at' => 'datetime',
        ];
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Check if user is free member
     */
    public function isFreeMember(): bool
    {
        return $this->membership === 'free';
    }

    /**
     * Check if free member can download (max 1 download)
     */
    public function canDownload(): bool
    {
        // If user is subscribed, they can download unlimited
        if ($this->isSubscribed()) {
            return true;
        }
        
        // If free member, check download limit
        if (!$this->isFreeMember()) {
            return true; // Premium/Enterprise can download unlimited
        }
        return $this->download_count < 1;
    }

    /**
     * Increment download count
     */
    public function incrementDownloadCount(): void
    {
        $this->increment('download_count');
    }

    /**
     * Check if subscription is active and not expired
     */
    public function isSubscribed(): bool
    {
        if ($this->subscription_status !== 'subscribed') {
            return false;
        }
        
        // Check if expired
        if ($this->subscription_expires_at && now()->isAfter($this->subscription_expires_at)) {
            // Auto expire
            $this->subscription_status = 'free';
            $this->subscription_expires_at = null;
            $this->subscription_started_at = null;
            $this->save();
            return false;
        }
        
        return true;
    }

    /**
     * Check if subscription is in process (pending admin approval)
     */
    public function isSubscriptionPending(): bool
    {
        return $this->subscription_status === 'in_process';
    }

    /**
     * Get days remaining for subscription
     */
    public function getSubscriptionDaysRemaining(): int
    {
        if (!$this->isSubscribed() || !$this->subscription_expires_at) {
            return 0;
        }
        return now()->diffInDays($this->subscription_expires_at, false);
    }

    /**
     * Start subscription for 30 days
     */
    public function startSubscription(): void
    {
        $this->subscription_status = 'subscribed';
        $this->subscription_started_at = now();
        $this->subscription_expires_at = now()->addDays(30);
        $this->subscription_proof = null;
        $this->subscription_decline_reason = null;
        $this->save();
    }

    /**
     * Decline subscription
     */
    public function declineSubscription(string $reason): void
    {
        $this->subscription_status = 'free';
        $this->subscription_decline_reason = $reason;
        $this->subscription_proof = null;
        $this->subscription_started_at = null;
        $this->subscription_expires_at = null;
        $this->save();
    }
}
