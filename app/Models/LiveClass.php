<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiveClass extends Model
{
    use HasFactory;

    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_LIVE = 'live';
    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_SCHEDULED,
        self::STATUS_LIVE,
        self::STATUS_COMPLETED,
    ];

    protected $fillable = [
        'title',
        'description',
        'course_id',
        'instructor_id',
        'meeting_id',
        'start_time',
        'end_time',
        'status',
        'is_recorded',
        'recording_url',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_recorded' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class)->whereNotNull('live_class_id');
    }

    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', [self::STATUS_SCHEDULED, self::STATUS_LIVE])
            ->where('end_time', '>=', now());
    }

    public function scopeOwnedBy($query, User $user)
    {
        if ($user->hasRole(['Admin', 'admin', 'Super Admin'])) {
            return $query;
        }

        return $query->where('instructor_id', $user->id);
    }

    public function getIsStandaloneAttribute(): bool
    {
        return $this->course_id === null;
    }

    public function getCanJoinNowAttribute(): bool
    {
        $now = now();

        return $now->greaterThanOrEqualTo($this->start_time) && $now->lessThanOrEqualTo($this->end_time);
    }
}
