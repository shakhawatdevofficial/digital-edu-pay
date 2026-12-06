<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    protected $fillable = [
        'description',
        'quick_links',
        'platform_links',
        'phone',
        'email',
        'address',
        'social_links',
        'facebook_url',
        'youtube_url',
        'linkedin_url',
        'copyright_text',
    ];

    protected $casts = [
        'quick_links' => 'array',
        'platform_links' => 'array',
        'social_links' => 'array',
    ];
}
