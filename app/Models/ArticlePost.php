<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticlePost extends Model
{
    protected $fillable = [
        'id_category',
        'title',
        'seo_title',
        'short_desc',
        'slug',
        'content',
        'view_count',
        'banner_image',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category');
    }
}
