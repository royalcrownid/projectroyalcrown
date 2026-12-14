<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryCareer extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    public function careers()
    {
        return $this->hasMany(CareerPost::class, 'id_category_career');
    }
}
