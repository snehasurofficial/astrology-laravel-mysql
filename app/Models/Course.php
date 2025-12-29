<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'instructor_id',
        'title',
        'summary',
        'price',
        'status',
        'slug',
        'cover_path',
    ];

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->cover_path) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->cover_path);
        }

        return null;
    }

    protected static function booted()
    {
        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $base = Str::slug($course->title ?: 'course');
                $slug = $base;
                $i = 1;
                while (Course::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $course->slug = $slug;
            }
        });
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }
}
