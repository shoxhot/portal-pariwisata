<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    /** @use HasFactory<PostFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'category',
        'author',
        'excerpt',
        'body',
        'image',
        'image_alt',
        'image_caption',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function scopeBerita(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_BERITA);
    }

    public function scopePengumuman(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PENGUMUMAN);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function slugSource(): string
    {
        return 'title';
    }
}
