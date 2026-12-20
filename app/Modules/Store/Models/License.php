<?php

namespace App\Modules\Store\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class License extends Model
{
    use Auditable;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_REVOKED = 'revoked';

    protected $fillable = ['order_id', 'order_item_id', 'product_id', 'key', 'email', 'status', 'expires_at'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime'];
    }

    public function auditExcluded(): array
    {
        return ['password', 'remember_token', 'created_at', 'updated_at', 'key', 'email'];
    }

    /** e.g. ABCDE-FGHIJ-KLMNO-PQRST */
    public static function newKey(): string
    {
        do {
            $key = implode('-', str_split(strtoupper(Str::random(20)), 5));
        } while (self::query()->where('key', $key)->exists());

        return $key;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isValid(): bool
    {
        return $this->status === self::STATUS_ACTIVE && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
