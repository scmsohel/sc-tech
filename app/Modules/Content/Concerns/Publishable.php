<?php

namespace App\Modules\Content\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * draft / published workflow. A published item with a future `published_at`
 * stays hidden until that time (scheduled publishing).
 */
trait Publishable
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_PUBLISHED => 'Published',
    ];

    protected static function bootPublishable(): void
    {
        static::saving(function ($model) {
            if ($model->status === self::STATUS_PUBLISHED && $model->published_at === null) {
                $model->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && ($this->published_at === null || $this->published_at->lte(now()));
    }
}
