<?php

namespace App\Modules\Content\Models;

use App\Models\Concerns\Auditable;
use App\Modules\Content\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Tag extends Model
{
    use Auditable, HasSlug;

    protected $fillable = ['name', 'slug'];

    public function slugSource(): string
    {
        return 'name';
    }

    public function showcaseItems(): MorphToMany
    {
        return $this->morphedByMany(ShowcaseItem::class, 'taggable');
    }

    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'taggable');
    }
}
