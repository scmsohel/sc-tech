<?php

namespace App\Modules\Content\Models;

use App\Models\Concerns\Auditable;
use App\Models\User;
use App\Modules\Content\Concerns\HasSlug;
use App\Modules\Content\Concerns\Publishable;
use App\Modules\Content\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/** A blog article. */
class Article extends Model
{
    use Auditable, HasSlug, Publishable;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'cover_image', 'status', 'published_at',
        'category_id', 'author_id', 'seo_title', 'seo_description', 'og_image',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function showcaseItems(): BelongsToMany
    {
        return $this->belongsToMany(ShowcaseItem::class);
    }

    /** Short text for cards and search results: the summary, or the start of the article. */
    protected function summary(): Attribute
    {
        return Attribute::get(fn () => filled($this->excerpt) ? $this->excerpt : \App\Modules\Content\Support\RichText::plain($this->body));
    }

    protected function readingMinutes(): Attribute
    {
        return Attribute::get(fn () => max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200)));
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => MediaUrl::for($this->cover_image));
    }
}
