<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountPipe extends Model
{
    protected $table = 'count_pipe';

    protected $fillable = [
        'total',
    ];

    const CREATED_AT = 'create_at';
    const UPDATED_AT = 'update_at';
}
