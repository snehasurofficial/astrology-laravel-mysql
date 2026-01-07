<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatConversation extends Model
{
    protected $fillable = [
        'user_id',
        'admin_id',
        'subject',
        'status',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    /**
     * Get the user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the assigned admin
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Get all messages
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id');
    }

    /**
     * Get unread messages count
     */
    public function getUnreadCountAttribute(): int
    {
        return $this->messages()->where('is_read', false)->count();
    }

    /**
     * Get last message
     */
    public function getLastMessageAttribute(): ?ChatMessage
    {
        return $this->messages()->latest()->first();
    }

    /**
     * Scope for open conversations
     */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    /**
     * Scope for active conversations
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['open', 'active']);
    }
}
