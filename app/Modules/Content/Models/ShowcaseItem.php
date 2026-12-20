<?php

namespace App\Modules\Content\Models;

use App\Models\Concerns\Auditable;
use App\Modules\Content\Concerns\HasSlug;
use App\Modules\Content\Concerns\Publishable;
use App\Modules\Content\Support\MediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * One project, bot or service shown on the website.
 */
class ShowcaseItem extends Model
{
    use Auditable, HasSlug, Publishable;

    public const TYPE_PROJECT = 'project';

    public const TYPE_BOT = 'bot';

    public const TYPE_SERVICE = 'service';

    public const TYPES = [
        self::TYPE_PROJECT => 'Project',
        self::TYPE_BOT => 'Bot',
        self::TYPE_SERVICE => 'Service',
    ];

    /** Small label shown on the card. */
    public const STATES = [
        'active' => 'Active',
        'beta' => 'Beta',
        'coming_soon' => 'Coming soon',
        'archived' => 'Archived',
    ];

    protected $fillable = [
        'type', 'title', 'slug', 'tagline', 'description', 'features', 'state', 'status',
        'is_featured', 'sort_order', 'published_at', 'cover_image', 'gallery',
        'external_url', 'external_label', 'category_id',
        'seo_title', 'seo_description', 'og_image',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => MediaUrl::for($this->cover_image));
    }

    /** @return array<int, string> */
    protected function galleryUrls(): Attribute
    {
        return Attribute::get(fn () => array_values(array_filter(array_map(
            fn ($path) => MediaUrl::for($path),
            $this->gallery ?? [],
        ))));
    }
}
