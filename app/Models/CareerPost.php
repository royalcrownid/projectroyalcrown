<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerPost extends Model
{
    protected $fillable = [
        'name',
        'id_category_career',
        'banner_image',
        'slug',
        'decs',
        'contact',
        'expired',
        'status',
    ];

    protected $casts = [
        'decs' => 'array',
        'contact' => 'array',
        'expired' => 'date',
    ];

    public function categoryCareer()
    {
        return $this->belongsTo(CategoryCareer::class, 'id_category_career');
    }
}
