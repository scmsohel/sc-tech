<?php

namespace App\Modules\Content\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Fills `slug` from the title/name when it is empty, and keeps it unique (adds -2, -3 ...).
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slugSource();

            if (blank($model->slug) && filled($model->{$source})) {
                $model->slug = $model->makeUniqueSlug(Str::slug($model->{$source}));
            }
        });
    }

    /** Column the slug is built from. */
    public function slugSource(): string
    {
        return 'title';
    }

    /** Extra limits for uniqueness (for example the category type). */
    protected function slugScope(Builder $query): Builder
    {
        return $query;
    }

    public function makeUniqueSlug(string $base): string
    {
        $base = $base !== '' ? $base : 'item';
        $slug = $base;
        $i = 2;

        while ($this->slugScope(static::query())
            ->where('slug', $slug)
            ->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
