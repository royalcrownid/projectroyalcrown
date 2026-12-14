<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataProduct extends Model
{
    protected $table = 'data_product';

    protected $fillable = [
        'name',
        'slug',
        'image_path',
        'type',
        'model',
        'material',
        'purpose',
        'colour',
        'product_detail',
        'is_front',
        'status',
        'image_gallery',
    ];

    protected $casts = [
        'is_front' => 'boolean',
        'image_gallery' => 'array',
    ];
}
