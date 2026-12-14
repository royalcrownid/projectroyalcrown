<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'image_path',
        'is_front',
        'status',
    ];

    protected $casts = [
        'is_front' => 'boolean',
    ];
}
