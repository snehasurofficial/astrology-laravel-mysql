<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Course extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
        'summary',
        'price',
        'status',
        'slug',
        'course_category_id',
    ];

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }

    public function instructors()
    {
        return $this->belongsToMany(User::class, 'course_instructor', 'course_id', 'instructor_id')
                    ->withTimestamps();
    }

    public function getPrimaryInstructorAttribute()
    {
        // Get the first instructor (primary instructor)
        return $this->instructors()->first();
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function liveClasses()
    {
        return $this->hasMany(LiveClass::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        $url = $this->getFirstMediaUrl('covers');

        return $url ?: null;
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

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }

    public function topics()
    {
        return $this->hasMany(Topic::class)->orderBy('position');
    }
}
