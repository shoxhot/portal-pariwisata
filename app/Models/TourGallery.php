<?php

namespace App\Models;

use Database\Factories\TourGalleryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourGallery extends Model
{
    /** @use HasFactory<TourGalleryFactory> */
    use HasFactory;

    protected $fillable = [
        'tour_package_id',
        'image',
        'caption',
    ];

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }
}
