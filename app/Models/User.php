<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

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

    /* ================= JWT ================= */

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    /* ================= Casts ================= */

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

    /* ================= Accessors ================= */

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    /* ================= Relationships ================= */

    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /* ================= Instructor ================= */

    public function isInstructor(): bool
    {
        return $this->hasRole('instructor');
    }

    public function taughtCourses()
    {
        return $this->belongsToMany(
            Course::class,
            'course_instructor',
            'instructor_id',
            'course_id'
        )->withTimestamps();
    }

    public function instructedLiveClasses()
    {
        return $this->hasMany(LiveClass::class, 'instructor_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function liveClassEnrollments()
    {
        return $this->hasMany(Enrollment::class)->whereNotNull('live_class_id');
    }

    public function liveClasses()
    {
        return $this->belongsToMany(LiveClass::class, 'enrollments')
            ->wherePivotNotNull('live_class_id')
            ->withPivot('status', 'purchased_at')
            ->withTimestamps();
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->wherePivotNull('live_class_id')
            ->withPivot('status', 'purchased_at')
            ->withTimestamps();
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public function processedRefunds()
    {
        return $this->hasMany(Refund::class, 'processed_by');
    }
}
