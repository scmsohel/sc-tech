<?php

namespace App\Modules\Content\Models;

use App\Models\Concerns\Auditable;
use App\Modules\Content\Concerns\HasSlug;
use App\Modules\Content\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A documentation page. Pages can sit under a parent page (a simple tree). */
class DocPage extends Model
{
    use Auditable, HasSlug, Publishable;

    protected $fillable = [
        'parent_id', 'title', 'slug', 'summary', 'body', 'status', 'sort_order',
        'published_at', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('title');
    }
}
