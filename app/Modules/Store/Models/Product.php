<?php

namespace App\Modules\Store\Models;

use App\Models\Concerns\Auditable;
use App\Modules\Content\Concerns\HasSlug;
use App\Modules\Content\Concerns\Publishable;
use App\Modules\Content\Support\MediaUrl;
use App\Modules\Store\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Something the store sells: files to download, a licence key, or a subscription (expiring licence). */
class Product extends Model
{
    use Auditable, HasSlug, Publishable;

    public const KIND_DOWNLOAD = 'download';

    public const KIND_LICENSE = 'license';

    public const KIND_SUBSCRIPTION = 'subscription';

    public const KINDS = [
        self::KIND_DOWNLOAD => 'Download (files)',
        self::KIND_LICENSE => 'Licence key (one time)',
        self::KIND_SUBSCRIPTION => 'Subscription (licence key that expires)',
    ];

    protected $fillable = [
        'title', 'slug', 'tagline', 'description', 'cover_image', 'kind', 'price', 'compare_price',
        'billing_days', 'files', 'download_limit', 'status', 'is_featured', 'sort_order', 'published_at',
        'seo_title', 'seo_description', 'og_image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_price' => 'integer',
            'billing_days' => 'integer',
            'download_limit' => 'integer',
            'files' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isSubscription(): bool
    {
        return $this->kind === self::KIND_SUBSCRIPTION;
    }

    public function issuesLicense(): bool
    {
        return in_array($this->kind, [self::KIND_LICENSE, self::KIND_SUBSCRIPTION], true);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => MediaUrl::for($this->cover_image));
    }

    protected function priceLabel(): Attribute
    {
        return Attribute::get(fn () => $this->price > 0 ? Money::format($this->price) : __('Free'));
    }

    protected function comparePriceLabel(): Attribute
    {
        return Attribute::get(fn () => $this->compare_price && $this->compare_price > $this->price ? Money::format($this->compare_price) : null);
    }

    /**
     * Files as a list of ['index' => position, 'name' => shown name, 'path' => private path].
     * Customers only ever pass the position, never a path.
     *
     * @return array<int, array{index:int,name:string,path:string}>
     */
    public function fileList(): array
    {
        $list = [];

        foreach (array_values($this->files ?? []) as $i => $path) {
            $list[] = [
                'index' => $i,
                'name' => preg_replace('/^[A-Za-z0-9]{8}-/', '', basename((string) $path)),
                'path' => (string) $path,
            ];
        }

        return $list;
    }
}
