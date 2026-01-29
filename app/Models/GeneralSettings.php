<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class GeneralSettings extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'general_settings';
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = [
        'social_links' => 'array',
        'other' => 'array',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('company_logo')->singleFile();
    }
}
