<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerSetting extends Model
{
    protected $fillable = [
        'id',
        'badge_text',
        'title_prefix',
        'title_highlight',
        'subtitle',
        'description',
        'highlights',
        'primary_btn_text',
        'primary_btn_url',
        'secondary_btn_text',
        'secondary_btn_url',
        'banner_image',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
        ];
    }
}
