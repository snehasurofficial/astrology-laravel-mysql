<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Astrologer extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'name',
        'experience',
        'rate',
        'kyc_status',
        'online_status',
        'education',
        'availability_date',
        'availability_time_from',
        'availability_time_to',
        'aadhar_number',
        'pan_number',
    ];

    protected $casts = [
        'education' => 'array',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile();
        $this->addMediaCollection('education_documents');
        $this->addMediaCollection('aadhar_document')->singleFile();
        $this->addMediaCollection('pan_document')->singleFile();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function languages()
    {
        return $this->belongsToMany(Language::class, 'astrologer_language');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'astrologer_skill');
    }
}
