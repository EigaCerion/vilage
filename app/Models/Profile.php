<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'id',
        'nama_desa',
        'sejarah',
        'visi',
        'misi',
        'geografis',
        'demografi',
        'alamat',
        'telepon',
        'email',
        'logo',
        'map_embed',
    ];
}
