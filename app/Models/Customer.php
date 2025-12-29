<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'plan_validity',
        'admin_note',
        'newsletter',
        'how_did_know',
    ];

    /**
     * Each customer belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Customer belongs to a plan (if you have a Plan model).
     */
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
