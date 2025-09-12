<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Aparatur extends Model
{
    /**
     * Table name
     */
    protected $table = 'aparatur';

    /**
     * Mass assignable
     */
    protected $fillable = [
        'name',
        'position',
        'phone',
        'email',
        'photo',
        'group',
        'sort_order',
        'thumb',
    ];


    /**
     * Get the photo URL attribute.
     *
     * @return string
     */
    public function getPhotoUrlAttribute(): string
    {
        // Prioritaskan thumb, lalu photo
        $photoPath = $this->thumb ?? $this->photo;

        if ($photoPath) {
            // Jika path adalah URL lengkap (dimulai dengan http)
            if (str_starts_with($photoPath, 'http')) {
                return $photoPath;
            }
            // Jika path adalah file di storage
            return Storage::url($photoPath);
        }

        // Jika tidak ada foto sama sekali, kembalikan URL avatar default
        return asset('images/avatar-default.svg');
    }
}
