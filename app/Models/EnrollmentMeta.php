<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentMeta extends Model
{
    use HasFactory;

    protected $table = 'enrollment_meta';

    protected $fillable = [
        'enrollment_id',
        'meta_key',
        'meta_value',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}
