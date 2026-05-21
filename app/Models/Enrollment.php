<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE    = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_COMPLETED,
        self::STATUS_SUSPENDED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'user_id',
        'course_id',
        'live_class_id',
        'status',
        'purchased_at',
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
    ];

    // =========================================================================
    // Relations
    // =========================================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function liveClass(): BelongsTo
    {
        return $this->belongsTo(LiveClass::class);
    }

    public function meta(): HasMany
    {
        return $this->hasMany(EnrollmentMeta::class, 'enrollment_id');
    }

    // =========================================================================
    // Scopes
    // =========================================================================

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', self::STATUS_SUSPENDED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeForCourse($query)
    {
        return $query->whereNotNull('course_id')->whereNull('live_class_id');
    }

    public function scopeForLiveClass($query)
    {
        return $query->whereNotNull('live_class_id')->whereNull('course_id');
    }

    // =========================================================================
    // Meta — WordPress-style helpers
    // =========================================================================

    public function getMeta(string $key, mixed $default = null, bool $single = true): mixed
    {
        $query = $this->meta()->where('meta_key', $key)->orderBy('id');

        if ($single) {
            $row = $query->first();
            return $row ? $this->decodeMetaValue($row->meta_value) : $default;
        }

        $rows = $query->get(['meta_value']);

        return $rows->isEmpty()
            ? $default
            : $rows->map(fn($r) => $this->decodeMetaValue($r->meta_value))->values()->all();
    }

    public function addMeta(string $key, mixed $value, bool $unique = false): bool
    {
        if ($unique && $this->meta()->where('meta_key', $key)->exists()) {
            return false;
        }

        $this->meta()->create([
            'meta_key'   => $key,
            'meta_value' => $this->encodeMetaValue($value),
        ]);

        return true;
    }

    public function updateMeta(string $key, mixed $value, mixed $prevValue = null): int
    {
        $query = $this->meta()->where('meta_key', $key);

        if (func_num_args() >= 3) {
            $query->where('meta_value', $this->encodeMetaValue($prevValue));
        }

        $updated = $query->update(['meta_value' => $this->encodeMetaValue($value)]);

        if ($updated === 0) {
            $this->addMeta($key, $value);
            return 1;
        }

        return $updated;
    }

    public function setMeta(string $key, mixed $value): void
    {
        $encoded = $this->encodeMetaValue($value);
        $first   = $this->meta()->where('meta_key', $key)->orderBy('id')->first();

        if ($first) {
            $first->update(['meta_value' => $encoded]);
            $this->meta()->where('meta_key', $key)->where('id', '!=', $first->id)->delete();
            return;
        }

        $this->meta()->create(['meta_key' => $key, 'meta_value' => $encoded]);
    }

    public function syncMeta(array $meta): void
    {
        foreach ($meta as $key => $value) {
            $this->setMeta((string) $key, $value);
        }
    }

    public function deleteMeta(string $key, mixed $value = null): int
    {
        $query = $this->meta()->where('meta_key', $key);

        if (func_num_args() >= 2) {
            $query->where('meta_value', $this->encodeMetaValue($value));
        }

        return $query->delete();
    }

    public function forgetMeta(string $key): int
    {
        return $this->deleteMeta($key);
    }

    // =========================================================================
    // Meta encoding / decoding
    // =========================================================================

    protected function encodeMetaValue(mixed $value): ?string
    {
        if ($value === null)                                           return null;
        if (is_bool($value))                                          return $value ? '1' : '0';
        if (is_int($value) || is_float($value) || is_string($value)) return (string) $value;

        return serialize($value);
    }

    protected function decodeMetaValue(?string $value): mixed
    {
        if ($value === null) return null;

        if ($this->isSerializedString($value)) {
            $unserialized = @unserialize($value, ['allowed_classes' => false]);
            if ($unserialized !== false || $value === 'b:0;') {
                return $unserialized;
            }
        }

        return $value;
    }

    protected function isSerializedString(string $value): bool
    {
        $value = trim($value);

        if ($value === 'N;')    return true;
        if (strlen($value) < 4) return false;
        if ($value[1] !== ':')  return false;

        if (!in_array($value[0], ['a', 'O', 's', 'b', 'i', 'd'], true)) return false;

        return str_ends_with($value, ';') || str_ends_with($value, '}');
    }
}
