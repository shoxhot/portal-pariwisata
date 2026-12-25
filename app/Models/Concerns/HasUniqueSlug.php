<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::creating(function (self $model) {
            $current = trim((string) $model->getAttribute('slug'));

            if ($current !== '') {
                $base = Str::slug($current);
            } else {
                $source = method_exists($model, 'slugSource') ? $model->slugSource() : 'title';
                $base = Str::slug((string) $model->getAttribute($source));
            }

            $base = $base !== '' ? $base : 'item';

            $slug = $base;
            $counter = 2;

            while (static::query()->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$counter;
                $counter++;
            }

            $model->setAttribute('slug', $slug);
        });
    }
}
