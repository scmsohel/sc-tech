<?php

namespace App\Modules\Settings\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Site-wide setting stored in the database and edited in the admin.
 * Read with Setting::value('contact_email', 'fallback').
 */
class Setting extends Model
{
    use Auditable;

    private const CACHE_KEY = 'sctech.settings';

    protected $fillable = ['key', 'label', 'group', 'type', 'value'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    public static function value(string $key, ?string $default = null): ?string
    {
        try {
            $all = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
        } catch (Throwable) {
            return $default; // table missing (before migration) or cache down
        }

        $value = $all[$key] ?? null;

        return filled($value) ? $value : $default;
    }
}
