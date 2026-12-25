<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStorage
{
    public static function disk(): Filesystem
    {
        return Storage::disk(config('portal.upload_disk', 'public'));
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, config('portal.upload_disk', 'public'));
    }

    public static function replace(?UploadedFile $file, string $directory, ?string $oldPath): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $newPath = self::store($file, $directory);
        self::delete($oldPath);

        return $newPath;
    }

    public static function delete(?string $path): void
    {
        if (! self::isManaged($path)) {
            return;
        }

        self::disk()->delete($path);
    }

    public static function url(?string $path, string $fallback = 'images/hero_banua_river.jpg'): string
    {
        if (blank($path)) {
            return asset($fallback);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return self::disk()->url($path);
    }

    public static function isManaged(?string $path): bool
    {
        return filled($path)
            && ! str_starts_with($path, 'images/')
            && ! str_starts_with($path, 'http://')
            && ! str_starts_with($path, 'https://');
    }
}
