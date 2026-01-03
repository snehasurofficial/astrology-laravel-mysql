<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'user_code',
        'first_name',
        'middle_name',
        'last_name',
        'user_name',
        'status',

        'mobile_no',
        'email',
        'alt_ph',

        'education',
        'address',
        'city',
        'state',
        'country_id',
        'pincode',
        'dob',

        'skill',
        'strength',
        'hobbies',

        'designation',
        'department',
        'alias_name',
        'date_of_joining',
        'corp_email',
        'alt_email',
        'shift',
        'warning',

        'password',
        'create_date',
        'created_by',
        'last_modified_by',
        'last_modified_date'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'date_of_joining' => 'date',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Full Name Accessor */
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    /** A user can have many coupon usages */
    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    /** A user may have a customer profile */
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
