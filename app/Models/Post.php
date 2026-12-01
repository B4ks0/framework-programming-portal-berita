<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    // Kolom yang boleh diisi lewat create() / update()
    // user_id SENGAJA tidak dicantumkan: diisi otomatis lewat relasi user
    protected $fillable = [
        'category_id',
        'title',
        'slug',

        'excerpt',
        'body',
        'image',
        'is_featured',
        'is_published',
        'published_at',
    ];

    // Ubah tipe data kolom secara otomatis
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Relasi: setiap berita MILIK SATU kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: setiap berita DITULIS OLEH SATU user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: hanya berita yang sudah terbit.
     * Cara pakai: Post::published()->get()
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Accessor: alamat gambar lengkap. Cara pakai: $post->image_url
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}
