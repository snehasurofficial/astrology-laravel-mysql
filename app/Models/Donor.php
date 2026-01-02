<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'country',
        'state',
        'city',
        'postal_code',
        'address_line1',
        'address_line2',
        'notes',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}
