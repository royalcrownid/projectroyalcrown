<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingWebsite extends Model
{
    protected $table = 'setting_website';

    protected $fillable = [
        'site_name',
        'favicon',
        'logo',
        'code',
        'email',
        'contact',
        'location',
        'social_media',
    ];

    protected $casts = [
        'social_media' => 'array',
    ];
}
