<?php

namespace App\Modules\Store\Models;

use App\Models\Concerns\Auditable;
use App\Modules\Store\Support\Money;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    use Auditable;

    public const STATUS_PENDING = 'pending';

    public const STATUS_AWAITING = 'awaiting_verification';

    public const STATUS_PAID = 'paid';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Waiting for payment',
        self::STATUS_AWAITING => 'Payment to verify',
        self::STATUS_PAID => 'Paid',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    protected $fillable = [
        'number', 'token', 'customer_name', 'customer_email', 'customer_phone', 'status', 'total', 'currency',
        'payment_method', 'payment_sender', 'payment_trx_id', 'payment_submitted_at', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'payment_submitted_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->number ??= self::newNumber();
            $order->token ??= Str::random(40);
        });
    }

    /** Customer data and the secret link token never go into the audit log. */
    public function auditExcluded(): array
    {
        return ['password', 'remember_token', 'created_at', 'updated_at', 'token', 'customer_email', 'customer_phone', 'payment_sender'];
    }

    public static function newNumber(): string
    {
        do {
            $number = 'SC-'.strtoupper(Str::random(8));
        } while (self::query()->where('number', $number)->exists());

        return $number;
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function licenses(): HasMany
    {
        return $this->hasMany(License::class);
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function canBeMarkedPaid(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_AWAITING], true);
    }

    protected function totalLabel(): Attribute
    {
        return Attribute::get(fn () => Money::format($this->total));
    }

    /**
     * Admin confirmed the money arrived. Creates licence keys for licence/subscription products.
     * Safe to call twice: a paid order is left as it is and licences are never duplicated.
     */
    public function markPaid(): void
    {
        if ($this->isPaid()) {
            return;
        }

        DB::transaction(function () {
            $this->forceFill(['status' => self::STATUS_PAID, 'paid_at' => now()])->save();

            foreach ($this->items()->with('product')->get() as $item) {
                $product = $item->product;

                if (! $product || ! $product->issuesLicense()) {
                    continue;
                }
                if ($this->licenses()->where('order_item_id', $item->id)->exists()) {
                    continue;
                }

                License::create([
                    'order_id' => $this->id,
                    'order_item_id' => $item->id,
                    'product_id' => $product->id,
                    'key' => License::newKey(),
                    'email' => $this->customer_email,
                    'status' => License::STATUS_ACTIVE,
                    'expires_at' => $product->isSubscription() && $product->billing_days
                        ? now()->addDays($product->billing_days)
                        : null,
                ]);
            }
        });
    }

    public function cancel(): void
    {
        if (! $this->isPaid()) {
            $this->update(['status' => self::STATUS_CANCELLED]);
        }
    }
}
