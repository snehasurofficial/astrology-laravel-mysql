<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'email',
        'consultation_type',
        'astrologer_id',
        'duration',
        'scheduled_at',
        'slot_id',
        'birth_date',
        'birth_time',
        'place',
        'notes',
        'payment_method',
        'status',
        'type',
        'rate',
        'meeting_id',
        'meeting_started_at',
        'razorpay_payment_id',
        'razorpay_order_id',
        'astrologer_note',
        'astrologer_note_status',
        'final_confirmation_from_astrologer',
    ];

    protected $casts = [
        'meeting_started_at' => 'datetime',
        'final_confirmation_from_astrologer' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function astrologer()
    {
        return $this->belongsTo(Astrologer::class);
    }
    public function slot()
    {
        return $this->belongsTo(Slot::class);
    }

    public function bookingLogs()
    {
        return $this->hasMany(BookingLog::class);
    }
}
