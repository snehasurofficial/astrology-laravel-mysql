<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserOnlineStatus extends Model
{
    protected $table = 'user_online_status';

    protected $fillable = [
        'user_id',
        'is_online',
        'last_seen_at',
    ];

    protected $casts = [
        'is_online' => 'boolean',
        'last_seen_at' => 'datetime',
    ];

    /**
     * Get the user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Update online status
     */
    public static function updateStatus(int $userId, bool $isOnline): void
    {
        static::updateOrCreate(
            ['user_id' => $userId],
            [
                'is_online' => $isOnline,
                'last_seen_at' => now(),
            ]
        );
    }

    /**
     * Get online users
     */
    public static function getOnlineUsers()
    {
        return static::where('is_online', true)
            ->with('user')
            ->get();
    }
}
