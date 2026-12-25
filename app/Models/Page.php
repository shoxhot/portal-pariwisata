<?php

namespace App\Models;

use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public const KEY_SAMBUTAN = 'sambutan';

    public const KEY_VISI_MISI = 'visi_misi';

    /** @use HasFactory<PageFactory> */
    use HasFactory;

    protected $fillable = [
        'key',
        'title',
        'body',
        'image',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }
}
