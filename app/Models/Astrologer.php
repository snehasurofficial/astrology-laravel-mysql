<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Astrologer extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'experience',
        'languages',
        'rate',
        'kyc_status',
        'online_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
