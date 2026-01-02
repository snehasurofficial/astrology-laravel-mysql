<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    protected $fillable = [
        'astrologer_id',
        'start_time',
        'end_time',
        'is_booked',
    ];

    public function astrologer()
    {
        return $this->belongsTo(Astrologer::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
