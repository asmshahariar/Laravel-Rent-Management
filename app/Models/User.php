<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'subscription_status',
        'subscription_expires_at',
        'avatar',
        'bio',
        'is_verified',
        'verification_token',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'subscription_expires_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Check if user is a tenant
     */
    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }

    /**
     * Check if user is an owner
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user has pro subscription
     */
    public function isPro(): bool
    {
        return $this->subscription_status === 'pro' && 
               $this->subscription_expires_at && 
               $this->subscription_expires_at->isFuture();
    }

    /**
     * Check if user is on free plan
     */
    public function isFree(): bool
    {
        return $this->subscription_status === 'free' || !$this->isPro();
    }


    /**
     * Get user's subscription plan name
     */
    public function getSubscriptionPlanAttribute(): string
    {
        return $this->isPro() ? 'Pro' : 'Free';
    }

    /**
     * Check if user can create more properties (for owners)
     */
    public function canCreateProperty(): bool
    {
        if (!$this->isOwner()) {
            return false;
        }

        if ($this->isPro()) {
            return true; // Pro owners can create unlimited properties
        }

        // Free owners can only create 2 active properties
        $activePropertiesCount = $this->properties()
            ->where('status', 'approved')
            ->where('is_available', true)
            ->count();

        return $activePropertiesCount < 2;
    }

    /**
     * Get remaining property slots for free owners
     */
    public function getRemainingPropertySlotsAttribute(): int
    {
        if (!$this->isOwner() || $this->isPro()) {
            return 999; // Unlimited for non-owners or Pro users
        }

        $activePropertiesCount = $this->properties()
            ->where('status', 'approved')
            ->where('is_available', true)
            ->count();

        return max(0, 2 - $activePropertiesCount);
    }

    /**
     * Check if user can add more favorites (for tenants)
     */
    public function canAddFavorite(): bool
    {
        if (!$this->isTenant()) {
            return false;
        }

        if ($this->isPro()) {
            return true; // Pro tenants can add unlimited favorites
        }

        // Free tenants can only add 5 favorites
        $favoritesCount = $this->favorites()->count();
        return $favoritesCount < 5;
    }

    /**
     * Get remaining favorite slots for free tenants
     */
    public function getRemainingFavoriteSlotsAttribute(): int
    {
        if (!$this->isTenant() || $this->isPro()) {
            return 999; // Unlimited for non-tenants or Pro users
        }

        $favoritesCount = $this->favorites()->count();
        return max(0, 5 - $favoritesCount);
    }

    /**
     * Check if user can send messages (for tenants)
     */
    public function canSendMessage(): bool
    {
        if (!$this->isTenant()) {
            return true; // Owners and admins can always send messages
        }

        if ($this->isPro()) {
            return true; // Pro tenants can send unlimited messages
        }

        // Free tenants can only send 3 messages per month
        $currentMonth = now()->format('Y-m');
        $messagesThisMonth = $this->sentMessages()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return $messagesThisMonth < 3;
    }

    /**
     * Get remaining message slots for free tenants this month
     */
    public function getRemainingMessageSlotsAttribute(): int
    {
        if (!$this->isTenant() || $this->isPro()) {
            return 999; // Unlimited for non-tenants or Pro users
        }

        $messagesThisMonth = $this->sentMessages()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return max(0, 3 - $messagesThisMonth);
    }

    /**
     * Get user's properties
     */
    public function properties()
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    /**
     * Get user's favorites
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Get user's subscriptions
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get user's payments
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get messages sent by user
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'tenant_id');
    }

    /**
     * Get messages received by user
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'owner_id');
    }
}
