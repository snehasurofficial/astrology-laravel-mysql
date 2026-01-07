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
        'wallet_balance',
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
            'wallet_balance' => 'decimal:2',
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

    /** Instructor-related relationships */
    
    /** Check if user is an instructor */
    public function isInstructor(): bool
    {
        return $this->hasRole('instructor');
    }

    /** Courses taught by this instructor */
    public function taughtCourses()
    {
        return $this->belongsToMany(Course::class, 'course_instructor', 'instructor_id', 'course_id')
                    ->withTimestamps();
    }

    /** Enrollments for students */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /** Courses enrolled (for students) */
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status', 'purchased_at')
            ->withTimestamps();
    }

    /** Wallet transactions */
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    /** Notifications */
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    /** Refunds requested by this user */
    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    /** Refunds processed by this admin */
    public function processedRefunds()
    {
        return $this->hasMany(Refund::class, 'processed_by');
    }
}
