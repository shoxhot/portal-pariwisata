<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'level',
        'description',
        'image',
    ];

    public function slugSource(): string
    {
        return 'name';
    }
}
