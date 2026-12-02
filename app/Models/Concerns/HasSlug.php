<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Isi slug otomatis dari judul/nama bila kosong, dan pastikan unik.
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->title ?? $model->name ?? 'item';
            $base = Str::slug($model->slug ?: $source) ?: 'item';
            $slug = $base;
            $i = 2;

            while (static::where('slug', $slug)->when($model->exists, fn ($q) => $q->whereKeyNot($model->getKey()))->exists()) {
                $slug = $base.'-'.$i++;
            }

            $model->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
