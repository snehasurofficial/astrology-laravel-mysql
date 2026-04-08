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
        'duration',
        'kyc_status',
        'online_status',
        'is_active',
        'education',
        'aadhar_number',
        'pan_number',
        'display_name',
        'slug',
        'short_intro',
        'details_bio',
        'address',
        'state_id',
        'city_id',
        'pin_code',
        'consultation_mode',
        'ac_holder_name',
        'bank_name',
        'ac_number',
        'ifsc_code',
        'branch_name',
        'upi_id',
        'applicant_name',
    ];

    protected $casts = [
        'education' => 'array',
        'is_active' => 'boolean',
    ];

    public function availabilities()
    {
        return $this->hasMany(AstrologerAvailability::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile();
        $this->addMediaCollection('education_documents');
        $this->addMediaCollection('aadhar_document')->singleFile();
        $this->addMediaCollection('pan_document')->singleFile();
        $this->addMediaCollection('signature')->singleFile();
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

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function moderationHistories()
    {
        return $this->hasMany(AstrologerModerationHistory::class)->latest();
    }
}
