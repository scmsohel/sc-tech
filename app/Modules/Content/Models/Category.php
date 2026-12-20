<?php

namespace App\Modules\Content\Models;

use App\Models\Concerns\Auditable;
use App\Modules\Content\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use Auditable, HasSlug;

    public const TYPES = [
        'showcase' => 'Projects, bots & services',
        'article' => 'Blog',
        'doc' => 'Docs',
    ];

    protected $fillable = ['name', 'slug', 'type'];

    public function slugSource(): string
    {
        return 'name';
    }

    /** The same slug may exist once per type. */
    protected function slugScope(Builder $query): Builder
    {
        return $query->where('type', $this->type);
    }
}
