<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'goal_amount',
        'amount_raised',
        'status',
        'starts_at',
        'ends_at',
        'is_featured',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_featured' => 'boolean',
        'goal_amount' => 'decimal:2',
        'amount_raised' => 'decimal:2',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donation_campaign_id');
    }
}
