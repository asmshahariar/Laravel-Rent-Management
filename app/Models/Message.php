<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'receiver_id',
        'sender_type',
        'is_reply',
        'parent_message_id',
        'tenant_id',
        'owner_id',
        'property_id',
        'message',
        'tenant_phone',
        'tenant_email',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_reply' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Get the sender of the message
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the receiver of the message
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Get the parent message (for replies)
     */
    public function parentMessage()
    {
        return $this->belongsTo(Message::class, 'parent_message_id');
    }

    /**
     * Get replies to this message
     */
    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_message_id');
    }

    /**
     * Get the tenant who sent the message (backward compatibility)
     */
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    /**
     * Get the owner who received the message (backward compatibility)
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the property this message is about
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Mark message as read
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Scope for unread messages
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for read messages
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Scope for conversation messages
     */
    public function scopeConversation($query, $conversationId)
    {
        return $query->where('conversation_id', $conversationId);
    }

    /**
     * Scope for messages between two users
     */
    public function scopeBetweenUsers($query, $userId1, $userId2)
    {
        return $query->where(function($q) use ($userId1, $userId2) {
            $q->where('sender_id', $userId1)->where('receiver_id', $userId2)
              ->orWhere('sender_id', $userId2)->where('receiver_id', $userId1);
        });
    }

    /**
     * Generate conversation ID
     */
    public static function generateConversationId($userId1, $userId2, $propertyId = null)
    {
        $ids = [$userId1, $userId2];
        sort($ids);
        $baseId = implode('_', $ids);
        return $propertyId ? "{$baseId}_{$propertyId}" : $baseId;
    }

    /**
     * Check if message is from tenant
     */
    public function isFromTenant()
    {
        return $this->sender_type === 'tenant';
    }

    /**
     * Check if message is from owner
     */
    public function isFromOwner()
    {
        return $this->sender_type === 'owner';
    }
}