<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AstrologerAvailability extends Model
{
    protected $fillable = [
        'astrologer_id',
        'day',
        'from_time',
        'to_time',
    ];

    public function astrologer()
    {
        return $this->belongsTo(Astrologer::class);
    }
}
