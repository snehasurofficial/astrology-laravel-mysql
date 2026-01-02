<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'astrologer_id',
        'slot_id',
        'type', // instant or scheduled
        'status', // pending, confirmed, cancelled, completed
        'scheduled_at',
        'duration',
        'rate',
        'name',
        'phone',
        'email',
        'consultation_type',
        'birth_date',
        'birth_time',
        'place',
        'notes',
        'payment_method',
        'promo_code',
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
}
