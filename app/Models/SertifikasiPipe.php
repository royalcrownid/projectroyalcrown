<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SertifikasiPipe extends Model
{
    protected $table = 'sertifikasi_pipe';

    protected $fillable = [
        'name',
        'icon_path',
    ];

    const CREATED_AT = 'create_at';
    const UPDATED_AT = 'update_at';
}
