<?php

namespace App\Modules\Content\Models;

use App\Models\Concerns\Auditable;
use App\Modules\Content\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * Editable text/image/button of one block of the homepage.
 * The blocks themselves are created by the seeder; the admin edits, hides and reorders them.
 */
class HomepageSection extends Model
{
    use Auditable;

    protected $fillable = [
        'key', 'name', 'eyebrow', 'heading', 'subheading', 'body', 'button_text', 'button_url',
        'secondary_button_text', 'secondary_button_url', 'image', 'is_enabled', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** The enabled section with this key, or null (also null if the table does not exist yet). */
    public static function forKey(string $key): ?self
    {
        try {
            return static::query()->where('key', $key)->where('is_enabled', true)->first();
        } catch (Throwable) {
            return null;
        }
    }

    /** The section with this key whether enabled or not (null if missing or the table does not exist yet). */
    public static function lookup(string $key): ?self
    {
        try {
            return static::query()->where('key', $key)->first();
        } catch (Throwable) {
            return null;
        }
    }

    /** Enabled blocks in the order set in the admin (empty if the table does not exist yet). */
    public static function visible(): \Illuminate\Support\Collection
    {
        try {
            return static::query()->where('is_enabled', true)->orderBy('sort_order')->get();
        } catch (Throwable) {
            return collect();
        }
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => MediaUrl::for($this->image));
    }
}
