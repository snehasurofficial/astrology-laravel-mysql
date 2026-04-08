<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AstrologerModerationHistory extends Model
{
    protected $fillable = [
        'astrologer_id',
        'old_status',
        'new_status',
        'action',
        'changed_by',
        'changed_role',
        'issue_fields',
        'moderation_note',
    ];

    protected $casts = [
        'issue_fields' => 'array',
    ];

    public function astrologer()
    {
        return $this->belongsTo(Astrologer::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
