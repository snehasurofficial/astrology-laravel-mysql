<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'donation_campaign_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'reference',
        'note',
        'donated_at',
    ];

    protected $casts = [
        'donated_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function campaign()
    {
        return $this->belongsTo(DonationCampaign::class, 'donation_campaign_id');
    }
}
