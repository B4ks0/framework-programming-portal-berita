<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Kolom yang boleh diisi lewat create() / update()
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Relasi: satu kategori memiliki BANYAK berita.
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
