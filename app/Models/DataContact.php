<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataContact extends Model
{
    protected $table = 'data_contact';

    protected $fillable = [
        'name',
        'address',
        'email_contact',
        'phone',
        'type',
    ];
}
